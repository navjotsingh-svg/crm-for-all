<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Lead;
use App\Models\LeadCall;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class WhatsAppLeadSyncService
{
    public function __construct(
        private LeadService $leadService
    ) {}

    public function companyCanSync(?Company $company): bool
    {
        if (! $company || ! $company->is_active) {
            return false;
        }

        $wa = $company->settings['whatsapp'] ?? [];

        if (($wa['enabled'] ?? null) === false) {
            return false;
        }

        if (empty($wa['phone_number_id'])) {
            return false;
        }

        return ! empty($wa['access_token']) || ! empty(config('whatsapp.access_token'));
    }

    public function verifyToken(string $token, ?Company $company = null): bool
    {
        if ($company) {
            $companyToken = $company->settings['whatsapp']['verify_token'] ?? null;
            if ($companyToken && hash_equals((string) $companyToken, $token)) {
                return true;
            }
        }

        if ($token === config('whatsapp.verify_token')) {
            return true;
        }

        return Company::query()
            ->where('is_active', true)
            ->where('settings->whatsapp->verify_token', $token)
            ->exists();
    }

    public function resolveCompany(?string $phoneNumberId): ?Company
    {
        if ($phoneNumberId) {
            $match = Company::query()
                ->where('is_active', true)
                ->where('settings->whatsapp->phone_number_id', $phoneNumberId)
                ->first();

            if ($match && $this->companyCanSync($match)) {
                return $match;
            }
        }

        $defaultId = config('whatsapp.default_company_id');

        return $defaultId ? Company::find($defaultId) : null;
    }

    public function resolveCompanyForWebhook(?Company $routeCompany, ?string $phoneNumberId): ?Company
    {
        if ($routeCompany) {
            if (! $this->companyCanSync($routeCompany)) {
                Log::info('WhatsApp webhook: agency URL but sync not enabled', [
                    'company_id' => $routeCompany->id,
                ]);

                return null;
            }

            $configured = $routeCompany->settings['whatsapp']['phone_number_id'] ?? null;
            if ($phoneNumberId && $configured && $configured !== $phoneNumberId) {
                Log::warning('WhatsApp webhook: phone_number_id mismatch', [
                    'company_id' => $routeCompany->id,
                    'expected' => $configured,
                    'received' => $phoneNumberId,
                ]);

                return null;
            }

            return $routeCompany;
        }

        return $this->resolveCompany($phoneNumberId);
    }

    public function processWebhookEntry(array $entry, ?Company $routeCompany): void
    {
        foreach ($entry['changes'] ?? [] as $change) {
            if (($change['field'] ?? '') !== 'messages') {
                continue;
            }

            $value = $change['value'] ?? [];
            $phoneNumberId = $value['metadata']['phone_number_id'] ?? null;
            $company = $this->resolveCompanyForWebhook($routeCompany, $phoneNumberId);

            if (! $company) {
                Log::info('WhatsApp webhook: could not resolve agency', [
                    'phone_number_id' => $phoneNumberId,
                ]);

                continue;
            }

            $contacts = collect($value['contacts'] ?? [])->keyBy('wa_id');

            foreach ($value['messages'] ?? [] as $message) {
                if (($message['type'] ?? '') === 'system') {
                    continue;
                }

                try {
                    $this->upsertFromInboundMessage($message, $contacts->get($message['from'] ?? ''), $company, $value);
                } catch (\Throwable $e) {
                    Log::error('WhatsApp webhook message failed', [
                        'company_id' => $company->id,
                        'message_id' => $message['id'] ?? null,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }
    }

    public function upsertFromInboundMessage(array $message, ?array $contact, Company $company, array $value = []): ?Lead
    {
        $messageId = $message['id'] ?? null;
        $from = $message['from'] ?? null;

        if (! $messageId || ! $from) {
            return null;
        }

        $companyId = $company->id;

        $existingByMessage = Lead::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('whatsapp_message_id', $messageId)
            ->first();

        if ($existingByMessage) {
            return $existingByMessage;
        }

        $phone = $this->leadService->normalizePhone($from);
        if (strlen($phone) < 10) {
            Log::warning('WhatsApp lead skipped: invalid phone', ['from' => $from]);

            return null;
        }

        $name = trim($contact['profile']['name'] ?? '') ?: 'WhatsApp '.$phone;
        $body = $this->extractMessageText($message);
        $payload = [
            'message' => $message,
            'metadata' => $value['metadata'] ?? null,
        ];

        $leadByPhone = Lead::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('phone', $phone)
            ->first();

        if ($leadByPhone) {
            $this->logInboundWhatsApp($leadByPhone, $body);
            $leadByPhone->update([
                'whatsapp_message_id' => $messageId,
                'whatsapp_payload' => $payload,
                'last_synced_at' => now(),
            ]);

            return $leadByPhone;
        }

        $assignee = $company->settings['whatsapp']['default_assign_user_id'] ?? null;
        if ($assignee) {
            $valid = User::where('id', $assignee)->where('company_id', $companyId)->exists();
            if (! $valid) {
                $assignee = null;
            }
        }

        $lead = Lead::withoutGlobalScopes()->create([
            'name' => $name,
            'phone' => $phone,
            'status' => config('whatsapp.default_status', 'New'),
            'source' => config('whatsapp.default_source', 'WhatsApp'),
            'lead_origin' => 'WhatsApp',
            'notes' => $body ?: null,
            'user_id' => $assignee,
            'created_by' => $assignee,
            'company_id' => $companyId,
            'whatsapp_message_id' => $messageId,
            'whatsapp_payload' => $payload,
            'sync_source' => 'whatsapp',
            'last_synced_at' => now(),
        ]);

        app(LeadActivityLogger::class)->logCreated($lead);
        app(LeadScoreService::class)->refresh($lead);
        $this->logInboundWhatsApp($lead, $body);

        return $lead->fresh();
    }

    private function extractMessageText(array $message): string
    {
        return match ($message['type'] ?? '') {
            'text' => trim($message['text']['body'] ?? ''),
            'button' => trim($message['button']['text'] ?? ''),
            'interactive' => trim(
                $message['interactive']['button_reply']['title']
                ?? $message['interactive']['list_reply']['title']
                ?? ''
            ),
            default => trim($message['type'] ?? ''),
        };
    }

    private function logInboundWhatsApp(Lead $lead, string $body): void
    {
        $userId = $lead->user_id
            ?? $lead->created_by
            ?? User::query()
                ->where('company_id', $lead->company_id)
                ->whereIn('role', ['admin', 'sales_manager'])
                ->value('id');

        if (! $userId) {
            return;
        }

        LeadCall::create([
            'lead_id' => $lead->id,
            'user_id' => $userId,
            'company_id' => $lead->company_id,
            'call_type' => 'whatsapp',
            'outcome' => 'inbound',
            'notes' => $body ?: 'Inbound WhatsApp message',
            'called_at' => now(),
        ]);
    }
}
