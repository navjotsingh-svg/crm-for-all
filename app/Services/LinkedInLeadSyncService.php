<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Lead;
use App\Models\Status;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class LinkedInLeadSyncService
{
    public function __construct(
        private LinkedInApiClient $api,
        private LinkedInOAuthService $oauth,
        private LeadService $leadService
    ) {}

    public function companyCanSyncLinkedIn(?Company $company): bool
    {
        if (! $company || ! $company->is_active) {
            return false;
        }

        if (! $this->oauth->platformConfigured()) {
            return false;
        }

        $li = $company->settings['linkedin'] ?? [];

        if (($li['enabled'] ?? null) === false) {
            return false;
        }

        return (! empty($li['access_token']) || ! empty($li['refresh_token']))
            && ! empty($li['sponsored_account_id']);
    }

    /**
     * @return array{imported: int, updated: int, skipped: int, errors: list<string>}
     */
    public function syncLeadFormResponses(Company $company): array
    {
        $stats = [
            'imported' => 0,
            'updated' => 0,
            'skipped' => 0,
            'errors' => [],
        ];

        if (! $this->companyCanSyncLinkedIn($company)) {
            $stats['errors'][] = 'Connect LinkedIn and enable sync first (OAuth button).';

            return $stats;
        }

        $max = (int) config('linkedin.sync_max_leads_per_run', 500);
        $processed = 0;
        $start = 0;
        $count = min(100, $max);

        try {
            $accessToken = $this->api->accessTokenForCompany($company);
            if (! $accessToken) {
                throw new \RuntimeException('Could not obtain a valid LinkedIn access token.');
            }

            $accountId = (string) $company->settings['linkedin']['sponsored_account_id'];
            $questionMap = $this->api->questionFieldMapForAccount($company, $accessToken, $accountId);

            do {
                $page = $this->api->fetchLeadFormResponses($company, $start, $count);

                foreach ($page['elements'] ?? [] as $element) {
                    if ($processed >= $max) {
                        break 2;
                    }

                    if (! empty($element['testLead'])) {
                        $stats['skipped']++;

                        continue;
                    }

                    $externalId = $this->externalLeadId($element);
                    if (! $externalId) {
                        $stats['skipped']++;

                        continue;
                    }

                    $existed = Lead::withoutGlobalScopes()
                        ->where('company_id', $company->id)
                        ->where('meta_lead_id', $externalId)
                        ->exists();

                    $lead = $this->upsertResponse($element, $company, $questionMap);

                    if ($lead === null) {
                        $stats['skipped']++;
                    } elseif ($existed) {
                        $stats['updated']++;
                    } else {
                        $stats['imported']++;
                    }

                    $processed++;
                }

                $start += $count;
                $total = (int) ($page['paging']['total'] ?? 0);
            } while ($start < $total && $processed < $max);
        } catch (\Throwable $e) {
            $stats['errors'][] = $e->getMessage();

            return $stats;
        }

        $this->touchLastSync($company);

        return $stats;
    }

    /**
     * @param  array<int, string>  $questionMap
     */
    public function upsertResponse(array $element, Company $company, array $questionMap): ?Lead
    {
        $data = $this->mapResponseToLeadData($element, $company, $questionMap);
        $externalId = $data['meta_lead_id'] ?? null;

        if (! $externalId) {
            return null;
        }

        $existing = Lead::withoutGlobalScopes()
            ->where('company_id', $company->id)
            ->where('meta_lead_id', $externalId)
            ->first();

        if ($existing) {
            $existing->update([
                'meta_payload' => $data['meta_payload'],
                'meta_campaign_name' => $data['meta_campaign_name'] ?? $existing->meta_campaign_name,
                'last_synced_at' => now(),
            ]);

            return $existing;
        }

        if (empty($data['phone'])) {
            Log::warning('LinkedIn lead skipped: no phone', ['meta_lead_id' => $externalId]);

            return null;
        }

        $assignee = $company->settings['linkedin']['default_assign_user_id'] ?? null;
        if ($assignee) {
            $valid = User::where('id', $assignee)->where('company_id', $company->id)->exists();
            if (! $valid) {
                $assignee = null;
            }
        }
        if (! $assignee) {
            $assignee = User::where('company_id', $company->id)->where('role', 'admin')->value('id');
        }

        $data['user_id'] = $assignee;
        $data['company_id'] = $company->id;
        $data['created_by'] = $assignee;

        if ($this->leadService->phoneExists($data['phone'], $company->id)) {
            Log::info('LinkedIn lead duplicate phone skipped', ['phone' => $data['phone']]);

            return null;
        }

        $lead = Lead::withoutGlobalScopes()->create(array_merge($data, [
            'sync_source' => 'linkedin',
            'last_synced_at' => now(),
        ]));

        app(LeadActivityLogger::class)->logCreated($lead);
        app(LeadScoreService::class)->refresh($lead);

        return $lead->fresh();
    }

    /**
     * @param  array<int, string>  $questionMap
     */
    public function mapResponseToLeadData(array $element, ?Company $company, array $questionMap): array
    {
        $fields = $this->parseFormAnswers($element['formResponse']['answers'] ?? [], $questionMap);

        $name = trim(($fields['FIRST_NAME'] ?? '').' '.($fields['LAST_NAME'] ?? ''))
            ?: ($fields['FULL_NAME'] ?? $fields['NAME'] ?? 'LinkedIn Lead');

        $defaultStatus = config('linkedin.default_status', 'New');
        if ($company) {
            $exists = Status::withoutGlobalScopes()
                ->where('company_id', $company->id)
                ->where('name', $defaultStatus)
                ->exists();
            if (! $exists) {
                $defaultStatus = Status::withoutGlobalScopes()
                    ->where('company_id', $company->id)
                    ->where('staus', 1)
                    ->orderBy('id')
                    ->value('name') ?? 'New';
            }
        }

        $campaignName = $element['leadMetadataInfo']['sponsoredLeadMetadataInfo']['campaign']['name'] ?? null;
        $submittedAt = isset($element['submittedAt'])
            ? date('Y-m-d H:i:s', (int) ($element['submittedAt'] / 1000))
            : null;

        return [
            'name' => $name,
            'email' => $fields['EMAIL'] ?? $fields['EMAIL_ADDRESS'] ?? null,
            'phone' => $this->leadService->normalizePhone(
                $fields['PHONE_NUMBER'] ?? $fields['PHONE'] ?? $fields['MOBILE'] ?? ''
            ),
            'city' => $fields['CITY'] ?? null,
            'state' => $fields['STATE'] ?? $fields['REGION'] ?? null,
            'pincode' => $fields['POSTAL_CODE'] ?? $fields['ZIP_CODE'] ?? null,
            'location' => $fields['CITY'] ?? null,
            'business_name' => $fields['COMPANY_NAME'] ?? $fields['BUSINESS_NAME'] ?? null,
            'notes' => $this->buildNotes($fields, $element, $submittedAt),
            'status' => $defaultStatus,
            'source' => config('linkedin.default_source', 'LinkedIn'),
            'meta_lead_id' => $this->externalLeadId($element),
            'meta_form_id' => $element['versionedLeadGenFormUrn'] ?? null,
            'meta_ad_name' => null,
            'meta_campaign_name' => $campaignName,
            'meta_payload' => $element,
            'utm_source' => 'linkedin',
            'utm_medium' => 'paid_social',
            'utm_campaign' => $campaignName,
        ];
    }

    private function externalLeadId(array $element): ?string
    {
        $id = $element['id'] ?? null;

        return $id ? 'li:'.(string) $id : null;
    }

    /**
     * @param  list<array<string, mixed>>  $answers
     * @param  array<int, string>  $questionMap
     * @return array<string, string>
     */
    private function parseFormAnswers(array $answers, array $questionMap): array
    {
        $out = [];

        foreach ($answers as $answer) {
            $qid = (int) ($answer['questionId'] ?? 0);
            $key = strtoupper((string) ($questionMap[$qid] ?? $qid));
            $details = $answer['answerDetails'] ?? [];

            $value = $details['textQuestionAnswer']['answer']
                ?? $details['emailAnswer']['answer']
                ?? $details['phoneAnswer']['answer']
                ?? null;

            if ($value === null && isset($details['multipleChoiceAnswer']['options'])) {
                $value = implode(', ', (array) $details['multipleChoiceAnswer']['options']);
            }

            if ($value !== null && $value !== '') {
                $out[$key] = (string) $value;
            }
        }

        return $out;
    }

    private function buildNotes(array $fields, array $element, ?string $submittedAt): ?string
    {
        $lines = [];
        if ($submittedAt) {
            $lines[] = 'LinkedIn submitted: '.$submittedAt;
        }

        $skip = [
            'FULL_NAME', 'FIRST_NAME', 'LAST_NAME', 'NAME', 'EMAIL', 'EMAIL_ADDRESS',
            'PHONE_NUMBER', 'PHONE', 'MOBILE', 'CITY', 'STATE', 'REGION',
            'POSTAL_CODE', 'ZIP_CODE', 'COMPANY_NAME', 'BUSINESS_NAME',
        ];

        foreach ($fields as $type => $value) {
            if (! in_array($type, $skip, true)) {
                $lines[] = ucwords(strtolower(str_replace('_', ' ', $type))).': '.$value;
            }
        }

        if (! empty($element['leadType'])) {
            $lines[] = 'Lead type: '.$element['leadType'];
        }

        return $lines ? implode("\n", $lines) : null;
    }

    private function touchLastSync(Company $company): void
    {
        $settings = $company->settings ?? [];
        $settings['linkedin'] = array_merge($settings['linkedin'] ?? [], [
            'last_sync_at' => now()->toIso8601String(),
        ]);
        $company->update(['settings' => $settings]);
    }
}
