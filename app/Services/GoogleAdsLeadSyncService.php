<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Lead;
use App\Models\Status;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class GoogleAdsLeadSyncService
{
    public function __construct(
        private GoogleAdsApiClient $api,
        private LeadService $leadService
    ) {}

    public function companyCanSyncGoogleAds(?Company $company): bool
    {
        if (! $company || ! $company->is_active) {
            return false;
        }

        if (! $this->api->platformConfigured()) {
            return false;
        }

        $ads = $company->settings['google_ads'] ?? [];

        if (($ads['enabled'] ?? null) === false) {
            return false;
        }

        return ! empty($ads['refresh_token']) && ! empty($ads['customer_id']);
    }

    /**
     * @return array{imported: int, updated: int, skipped: int, errors: list<string>}
     */
    public function syncLeadSubmissions(Company $company): array
    {
        $stats = [
            'imported' => 0,
            'updated' => 0,
            'skipped' => 0,
            'errors' => [],
        ];

        if (! $this->companyCanSyncGoogleAds($company)) {
            $stats['errors'][] = 'Enable Google Ads sync and connect your account (OAuth) first.';

            return $stats;
        }

        $max = (int) config('google_ads.sync_max_leads_per_run', 500);
        $processed = 0;
        $pageToken = null;

        try {
            do {
                $page = $this->api->searchLeadSubmissions(
                    $company,
                    min(500, $max - $processed),
                    $pageToken
                );

                foreach ($page['results'] as $row) {
                    if ($processed >= $max) {
                        break 2;
                    }

                    $submission = $row['leadFormSubmissionData'] ?? $row['lead_form_submission_data'] ?? null;
                    if (! $submission) {
                        $stats['skipped']++;

                        continue;
                    }

                    $externalId = $this->externalLeadId($submission);
                    if (! $externalId) {
                        $stats['skipped']++;

                        continue;
                    }

                    $existed = Lead::withoutGlobalScopes()
                        ->where('company_id', $company->id)
                        ->where('meta_lead_id', $externalId)
                        ->exists();

                    $lead = $this->upsertSubmission($submission, $company);

                    if ($lead === null) {
                        $stats['skipped']++;
                    } elseif ($existed) {
                        $stats['updated']++;
                    } else {
                        $stats['imported']++;
                    }

                    $processed++;
                }

                $pageToken = $page['nextPageToken'] ?? null;
            } while ($pageToken && $processed < $max);
        } catch (\Throwable $e) {
            $stats['errors'][] = $e->getMessage();

            return $stats;
        }

        $this->touchLastSync($company);

        return $stats;
    }

    public function upsertSubmission(array $submission, Company $company): ?Lead
    {
        $data = $this->mapSubmissionToLeadData($submission, $company);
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
                'meta_ad_name' => $data['meta_ad_name'] ?? $existing->meta_ad_name,
                'last_synced_at' => now(),
            ]);

            return $existing;
        }

        if (empty($data['phone'])) {
            Log::warning('Google Ads lead skipped: no phone', ['meta_lead_id' => $externalId]);

            return null;
        }

        $assignee = $company->settings['google_ads']['default_assign_user_id'] ?? null;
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
            Log::info('Google Ads lead duplicate phone skipped', ['phone' => $data['phone']]);

            return null;
        }

        $lead = Lead::withoutGlobalScopes()->create(array_merge($data, [
            'sync_source' => 'google_ads',
            'last_synced_at' => now(),
        ]));

        app(LeadActivityLogger::class)->logCreated($lead);
        app(LeadScoreService::class)->refresh($lead);

        return $lead->fresh();
    }

    public function mapSubmissionToLeadData(array $submission, ?Company $company): array
    {
        $rawFields = array_merge(
            $submission['leadFormSubmissionFields']
                ?? $submission['lead_form_submission_fields']
                ?? [],
            $submission['customLeadFormSubmissionFields']
                ?? $submission['custom_lead_form_submission_fields']
                ?? []
        );

        $fields = $this->parseSubmissionFields($rawFields);

        $name = $fields['FULL_NAME']
            ?? trim(($fields['FIRST_NAME'] ?? '').' '.($fields['LAST_NAME'] ?? ''))
            ?: ($fields['NAME'] ?? 'Google Ads Lead');

        $defaultStatus = config('google_ads.default_status', 'New');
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

        $campaign = $submission['campaign'] ?? $submission['campaignResource'] ?? null;
        $adGroupAd = $submission['adGroupAd'] ?? $submission['ad_group_ad'] ?? null;

        return [
            'name' => $name,
            'email' => $fields['EMAIL'] ?? null,
            'phone' => $this->leadService->normalizePhone(
                $fields['PHONE_NUMBER'] ?? $fields['PHONE'] ?? $fields['MOBILE'] ?? ''
            ),
            'city' => $fields['CITY'] ?? null,
            'state' => $fields['REGION'] ?? $fields['STATE'] ?? null,
            'pincode' => $fields['POSTAL_CODE'] ?? $fields['ZIP_CODE'] ?? null,
            'location' => $fields['STREET_ADDRESS'] ?? $fields['CITY'] ?? null,
            'business_name' => $fields['COMPANY_NAME'] ?? $fields['BUSINESS_NAME'] ?? null,
            'notes' => $this->buildNotes($fields, $submission),
            'status' => $defaultStatus,
            'source' => config('google_ads.default_source', 'Google Ads'),
            'meta_lead_id' => $this->externalLeadId($submission),
            'meta_form_id' => isset($submission['asset']) ? (string) $submission['asset'] : null,
            'meta_ad_name' => is_string($adGroupAd) ? $adGroupAd : null,
            'meta_campaign_name' => is_string($campaign) ? $campaign : null,
            'meta_payload' => $submission,
            'utm_source' => 'google',
            'utm_medium' => 'cpc',
            'utm_campaign' => is_string($campaign) ? basename(str_replace('\\', '/', $campaign)) : null,
        ];
    }

    private function externalLeadId(array $submission): ?string
    {
        $id = $submission['id'] ?? null;
        if ($id !== null && $id !== '') {
            return 'ga:'.(string) $id;
        }

        $resource = $submission['resourceName'] ?? $submission['resource_name'] ?? null;
        if (is_string($resource) && preg_match('/leadFormSubmissionData\/(\d+)/', $resource, $m)) {
            return 'ga:'.$m[1];
        }

        return null;
    }

    /**
     * @param  list<array<string, mixed>>  $rawFields
     * @return array<string, string>
     */
    private function parseSubmissionFields(array $rawFields): array
    {
        $out = [];
        foreach ($rawFields as $item) {
            $type = strtoupper((string) ($item['fieldType'] ?? $item['field_type'] ?? ''));
            $value = $item['fieldValue'] ?? $item['field_value'] ?? null;
            if ($type !== '' && $value !== null && $value !== '') {
                $out[$type] = (string) $value;
            }
        }

        return $out;
    }

    private function buildNotes(array $fields, array $submission): ?string
    {
        $lines = [];
        $submitted = $submission['submissionDateTime'] ?? $submission['submission_date_time'] ?? null;
        if ($submitted) {
            $lines[] = 'Google Ads submitted: '.$submitted;
        }

        $skip = [
            'FULL_NAME', 'FIRST_NAME', 'LAST_NAME', 'NAME', 'EMAIL',
            'PHONE_NUMBER', 'PHONE', 'MOBILE', 'CITY', 'REGION', 'STATE',
            'POSTAL_CODE', 'ZIP_CODE', 'STREET_ADDRESS', 'COMPANY_NAME', 'BUSINESS_NAME',
        ];

        foreach ($fields as $type => $value) {
            if (! in_array($type, $skip, true)) {
                $lines[] = ucwords(strtolower(str_replace('_', ' ', $type))).': '.$value;
            }
        }

        return $lines ? implode("\n", $lines) : null;
    }

    private function touchLastSync(Company $company): void
    {
        $settings = $company->settings ?? [];
        $settings['google_ads'] = array_merge($settings['google_ads'] ?? [], [
            'last_sync_at' => now()->toIso8601String(),
        ]);
        $company->update(['settings' => $settings]);
    }
}
