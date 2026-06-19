<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\LeadCaptureForm;
use App\Models\User;

class LeadCaptureSubmissionService
{
    public function __construct(
        private LeadService $leadService
    ) {}

    public function findActiveForm(string $token): ?LeadCaptureForm
    {
        return LeadCaptureForm::withoutGlobalScopes()
            ->with('company')
            ->where('public_token', $token)
            ->where('is_active', true)
            ->first();
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  array<string, mixed>  $utm
     */
    public function submit(LeadCaptureForm $form, array $data, array $utm = []): Lead
    {
        $companyId = (int) $form->company_id;
        $phone = $this->leadService->normalizePhone((string) ($data['phone'] ?? ''));

        if (strlen($phone) < 10) {
            throw new \InvalidArgumentException('Please enter a valid phone number.');
        }

        $existing = Lead::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('phone', $phone)
            ->first();

        if ($existing) {
            $this->logResubmission($existing, $form, $data);

            return $existing;
        }

        $assignee = $form->setting('assign_user_id');
        if ($assignee) {
            $valid = User::query()
                ->where('id', $assignee)
                ->where('company_id', $companyId)
                ->exists();
            if (! $valid) {
                $assignee = null;
            }
        }

        $lead = Lead::withoutGlobalScopes()->create([
            'name' => trim((string) ($data['name'] ?? 'Website lead')) ?: 'Website lead',
            'phone' => $phone,
            'email' => $this->nullIfEmpty($data['email'] ?? null),
            'city' => $this->nullIfEmpty($data['city'] ?? null),
            'location' => $this->nullIfEmpty($data['location'] ?? null),
            'budget' => $this->nullIfEmpty($data['budget'] ?? null),
            'property_type' => $this->nullIfEmpty($data['property_type'] ?? null),
            'project' => $this->nullIfEmpty($data['project'] ?? null),
            'notes' => $this->nullIfEmpty($data['notes'] ?? null),
            'status' => config('capture_forms.default_status', 'New'),
            'source' => $form->lead_source ?: config('capture_forms.default_source', 'Website'),
            'lead_origin' => $form->resolvedOrigin(),
            'utm_source' => $this->nullIfEmpty($utm['utm_source'] ?? null),
            'utm_medium' => $this->nullIfEmpty($utm['utm_medium'] ?? null),
            'utm_campaign' => $this->nullIfEmpty($utm['utm_campaign'] ?? null),
            'user_id' => $assignee,
            'created_by' => $assignee,
            'company_id' => $companyId,
            'capture_form_id' => $form->id,
            'sync_source' => 'capture_form',
            'last_synced_at' => now(),
        ]);

        app(LeadActivityLogger::class)->logCreated($lead);
        app(LeadScoreService::class)->refresh($lead);

        $form->increment('submissions_count');

        return $lead->fresh();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function logResubmission(Lead $lead, LeadCaptureForm $form, array $data): void
    {
        $summary = 'Resubmitted capture form: '.$form->name;
        $note = $this->nullIfEmpty($data['notes'] ?? null);

        app(LeadActivityLogger::class)->log($lead, 'form_resubmit', $summary, [
            'capture_form_id' => $form->id,
            'capture_form_name' => $form->name,
            'notes' => $note,
        ]);

        if ($note) {
            $lead->update([
                'notes' => trim(collect([$lead->notes, $note])->filter()->implode("\n\n")),
                'last_synced_at' => now(),
            ]);
        }

        $form->increment('submissions_count');
    }

    private function nullIfEmpty(mixed $value): ?string
    {
        $value = is_string($value) ? trim($value) : $value;

        return $value === '' || $value === null ? null : (string) $value;
    }
}
