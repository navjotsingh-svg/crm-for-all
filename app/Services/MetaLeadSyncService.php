<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Lead;
use App\Models\Status;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MetaLeadSyncService
{
    public function __construct(
        private LeadService $leadService
    ) {}

    public function resolveCompany(?string $pageId): ?Company
    {
        if ($pageId) {
            $match = Company::query()
                ->where('is_active', true)
                ->where('settings->meta->page_id', $pageId)
                ->first();

            if ($match && $this->companyCanSyncMeta($match)) {
                return $match;
            }
        }

        $defaultId = config('meta.default_company_id');
        $fallback = $defaultId ? Company::find($defaultId) : null;

        if ($fallback && $this->companyCanSyncMeta($fallback)) {
            return $fallback;
        }

        return null;
    }

    public function companyCanSyncMeta(?Company $company): bool
    {
        if (! $company || ! $company->is_active) {
            return false;
        }

        $meta = $company->settings['meta'] ?? [];

        if (($meta['enabled'] ?? null) === false) {
            return false;
        }

        if (empty($meta['page_id'])) {
            return false;
        }

        return ! empty($meta['access_token']) || ! empty(config('meta.access_token'));
    }

    public function verifyToken(string $token, ?Company $company = null): bool
    {
        if ($company) {
            $companyToken = $company->settings['meta']['verify_token'] ?? null;
            if ($companyToken && hash_equals((string) $companyToken, $token)) {
                return true;
            }
        }

        if ($token === config('meta.verify_token')) {
            return true;
        }

        return Company::query()
            ->where('is_active', true)
            ->where('settings->meta->verify_token', $token)
            ->exists();
    }

    public function resolveCompanyForWebhook(?Company $routeCompany, ?string $pageId): ?Company
    {
        if ($routeCompany) {
            if (! $this->companyCanSyncMeta($routeCompany)) {
                Log::info('Meta webhook: agency URL but sync not enabled or configured', [
                    'company_id' => $routeCompany->id,
                    'slug' => $routeCompany->slug,
                ]);

                return null;
            }

            $configuredPageId = $routeCompany->settings['meta']['page_id'] ?? null;
            if ($pageId && $configuredPageId && $configuredPageId !== $pageId) {
                Log::warning('Meta webhook: page_id does not match agency', [
                    'company_id' => $routeCompany->id,
                    'expected' => $configuredPageId,
                    'received' => $pageId,
                ]);

                return null;
            }

            return $routeCompany;
        }

        return $this->resolveCompany($pageId);
    }

    public function accessTokenForCompany(?Company $company): ?string
    {
        $token = $company?->settings['meta']['access_token'] ?? null;

        return $token ?: config('meta.access_token');
    }

    public function fetchLeadGraph(string $leadgenId, ?Company $company): ?array
    {
        $token = $this->accessTokenForCompany($company);
        if (! $token) {
            Log::warning('Meta lead sync: no access token configured', ['leadgen_id' => $leadgenId]);

            return null;
        }

        $version = config('meta.graph_version', 'v21.0');
        $response = Http::get("https://graph.facebook.com/{$version}/{$leadgenId}", [
            'access_token' => $token,
            'fields' => 'id,created_time,field_data,ad_id,ad_name,campaign_id,campaign_name,form_id,platform',
        ]);

        if (! $response->successful()) {
            Log::error('Meta Graph API error', [
                'leadgen_id' => $leadgenId,
                'body' => $response->json(),
            ]);

            return null;
        }

        return $response->json();
    }

    public function mapGraphToLeadData(array $graph, ?Company $company): array
    {
        $fields = $this->parseFieldData($graph['field_data'] ?? []);

        $name = $fields['full_name']
            ?? trim(($fields['first_name'] ?? '').' '.($fields['last_name'] ?? ''))
            ?: ($fields['name'] ?? 'Meta Lead');

        $defaultStatus = config('meta.default_status', 'New');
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

        return [
            'name' => $name,
            'email' => $fields['email'] ?? $fields['email_address'] ?? null,
            'phone' => $fields['phone_number'] ?? $fields['phone'] ?? $fields['mobile'] ?? '',
            'alternate_phone' => $fields['alternate_phone'] ?? null,
            'city' => $fields['city'] ?? null,
            'state' => $this->normalizeState($fields['state'] ?? $fields['province'] ?? null),
            'pincode' => $fields['zip_code'] ?? $fields['postal_code'] ?? $fields['pincode'] ?? null,
            'location' => $fields['street_address'] ?? $fields['location'] ?? $fields['city'] ?? null,
            'business_name' => $fields['company_name'] ?? $fields['business_name'] ?? null,
            'budget' => $this->normalizeBudget($fields['budget'] ?? $fields['desired_budget'] ?? null),
            'property_type' => $fields['property_type'] ?? $fields['what_type_of_property_are_you_looking_for?'] ?? null,
            'project' => $fields['project'] ?? $fields['preferred_project'] ?? null,
            'notes' => $this->buildNotesFromMeta($fields, $graph),
            'status' => $defaultStatus,
            'source' => config('meta.default_source', 'Meta (Facebook / Instagram)'),
            'meta_lead_id' => (string) ($graph['id'] ?? ''),
            'meta_form_id' => isset($graph['form_id']) ? (string) $graph['form_id'] : null,
            'meta_ad_name' => $graph['ad_name'] ?? null,
            'meta_campaign_name' => $graph['campaign_name'] ?? null,
            'meta_payload' => $graph,
            'utm_source' => 'meta',
            'utm_medium' => $graph['platform'] ?? 'paid_social',
            'utm_campaign' => $graph['campaign_name'] ?? null,
        ];
    }

    public function upsertFromWebhook(string $leadgenId, ?Company $company, ?int $assignUserId = null): ?Lead
    {
        $graph = $this->fetchLeadGraph($leadgenId, $company);
        if (! $graph) {
            return null;
        }

        return $this->upsertFromGraph($graph, $company, $assignUserId);
    }

    /**
     * Pull leads from all Lead Ad forms on the connected Page (bulk / backfill).
     *
     * @return array{imported: int, updated: int, skipped: int, forms: int, errors: list<string>}
     */
    public function syncLeadsFromForms(Company $company): array
    {
        $stats = [
            'imported' => 0,
            'updated' => 0,
            'skipped' => 0,
            'forms' => 0,
            'errors' => [],
        ];

        if (! $this->companyCanSyncMeta($company)) {
            $stats['errors'][] = 'Meta sync is not enabled or Page ID / access token is missing.';

            return $stats;
        }

        $token = $this->accessTokenForCompany($company);
        $pageId = $company->settings['meta']['page_id'] ?? null;

        if (! $token || ! $pageId) {
            $stats['errors'][] = 'Page ID and access token are required.';

            return $stats;
        }

        $maxLeads = (int) config('meta.sync_max_leads_per_run', 500);
        $processed = 0;

        try {
            $forms = $this->fetchGraphPaginated("{$pageId}/leadgen_forms", $token, [
                'fields' => 'id,name',
                'limit' => 50,
            ]);
        } catch (\Throwable $e) {
            $stats['errors'][] = $e->getMessage();

            return $stats;
        }

        $stats['forms'] = count($forms);
        $leadFields = 'id,created_time,field_data,ad_id,ad_name,campaign_id,campaign_name,form_id,platform';

        foreach ($forms as $form) {
            if ($processed >= $maxLeads) {
                break;
            }

            $formId = $form['id'] ?? null;
            if (! $formId) {
                continue;
            }

            try {
                $leads = $this->fetchGraphPaginated("{$formId}/leads", $token, [
                    'fields' => $leadFields,
                    'limit' => 100,
                ]);
            } catch (\Throwable $e) {
                $stats['errors'][] = 'Form '.$formId.': '.$e->getMessage();

                continue;
            }

            foreach ($leads as $graph) {
                if ($processed >= $maxLeads) {
                    break;
                }

                $graph['form_id'] = $graph['form_id'] ?? $formId;
                $metaLeadId = (string) ($graph['id'] ?? '');
                if ($metaLeadId === '') {
                    $stats['skipped']++;

                    continue;
                }

                $existed = Lead::withoutGlobalScopes()
                    ->where('company_id', $company->id)
                    ->where('meta_lead_id', $metaLeadId)
                    ->exists();

                $lead = $this->upsertFromGraph($graph, $company, null);

                if ($lead === null) {
                    $stats['skipped']++;
                } elseif ($existed) {
                    $stats['updated']++;
                } else {
                    $stats['imported']++;
                }

                $processed++;
            }
        }

        return $stats;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function fetchGraphPaginated(string $path, string $token, array $query = []): array
    {
        $version = config('meta.graph_version', 'v21.0');
        $url = "https://graph.facebook.com/{$version}/{$path}";
        $params = array_merge(['access_token' => $token], $query);
        $items = [];
        $useQueryParams = true;

        while ($url) {
            $response = $useQueryParams
                ? Http::get($url, $params)
                : Http::get($url);

            if (! $response->successful()) {
                $message = $response->json('error.message') ?? $response->body();
                Log::error('Meta Graph API paginated error', [
                    'path' => $path,
                    'body' => $response->json(),
                ]);

                throw new \RuntimeException(is_string($message) ? $message : 'Meta API request failed.');
            }

            $json = $response->json();
            $items = array_merge($items, $json['data'] ?? []);
            $url = $json['paging']['next'] ?? null;
            $useQueryParams = false;
        }

        return $items;
    }

    public function upsertFromGraph(array $graph, ?Company $company, ?int $assignUserId = null): ?Lead
    {
        $data = $this->mapGraphToLeadData($graph, $company);
        $metaLeadId = $data['meta_lead_id'] ?: null;

        if (! $metaLeadId) {
            return null;
        }

        $companyId = $company?->id;

        $existing = Lead::withoutGlobalScopes()
            ->where('company_id', $companyId)
            ->where('meta_lead_id', $metaLeadId)
            ->first();

        if ($existing) {
            $existing->update([
                'meta_payload' => $data['meta_payload'],
                'meta_ad_name' => $data['meta_ad_name'],
                'meta_campaign_name' => $data['meta_campaign_name'],
                'last_synced_at' => now(),
            ]);

            return $existing;
        }

        if (empty($data['phone'])) {
            Log::warning('Meta lead skipped: no phone', ['meta_lead_id' => $metaLeadId]);

            return null;
        }

        $assignee = $assignUserId
            ?? $company?->settings['meta']['default_assign_user_id'] ?? null;

        if ($assignee && $companyId) {
            $valid = User::where('id', $assignee)->where('company_id', $companyId)->exists();
            if (! $valid) {
                $assignee = null;
            }
        }

        if (! $assignee && $companyId) {
            $assignee = User::where('company_id', $companyId)->where('role', 'admin')->value('id');
        }

        $data['user_id'] = $assignee;
        $data['company_id'] = $companyId;
        $data['created_by'] = $assignee;

        if ($companyId && $this->leadService->phoneExists($data['phone'], $companyId)) {
            Log::info('Meta lead duplicate phone skipped', ['phone' => $data['phone']]);

            return null;
        }

        $lead = Lead::withoutGlobalScopes()->create(array_merge($data, [
            'sync_source' => 'meta',
            'last_synced_at' => now(),
        ]));

        app(LeadActivityLogger::class)->logCreated($lead);
        app(LeadScoreService::class)->refresh($lead);

        return $lead->fresh();
    }

    private function parseFieldData(array $fieldData): array
    {
        $out = [];
        foreach ($fieldData as $item) {
            $key = strtolower(str_replace(' ', '_', $item['name'] ?? ''));
            $values = $item['values'] ?? [];
            $out[$key] = is_array($values) ? ($values[0] ?? null) : $values;
        }

        return $out;
    }

    private function buildNotesFromMeta(array $fields, array $graph): ?string
    {
        $extras = collect($fields)->except([
            'full_name', 'first_name', 'last_name', 'name', 'email', 'email_address',
            'phone_number', 'phone', 'mobile', 'city', 'state', 'province', 'zip_code',
            'postal_code', 'pincode', 'street_address', 'location', 'company_name',
            'business_name', 'budget', 'property_type', 'project',
        ])->filter();

        $lines = [];
        if (! empty($graph['created_time'])) {
            $lines[] = 'Meta submitted: '.$graph['created_time'];
        }
        foreach ($extras as $k => $v) {
            $lines[] = ucwords(str_replace('_', ' ', $k)).': '.$v;
        }

        return $lines ? implode("\n", $lines) : null;
    }

    private function normalizeState(?string $value): ?string
    {
        if (! $value) {
            return null;
        }

        $value = trim($value);
        $states = config('lead_options.states', []);

        foreach ($states as $state) {
            if (strcasecmp($state, $value) === 0) {
                return $state;
            }
        }

        $aliases = [
            'punjab' => 'Punjab',
            'up' => 'Uttar Pradesh',
            'uttar pradesh' => 'Uttar Pradesh',
            'delhi' => 'Delhi',
            'new delhi' => 'Delhi',
            'mumbai' => 'Maharashtra',
            'maharashtra' => 'Maharashtra',
            'haryana' => 'Haryana',
            'hp' => 'Himachal Pradesh',
        ];

        $key = strtolower($value);

        return $aliases[$key] ?? (in_array($value, $states, true) ? $value : null);
    }

    private function normalizeBudget(?string $value): ?string
    {
        if (! $value) {
            return null;
        }

        $value = trim($value);
        $budgets = config('lead_options.budgets', []);

        foreach ($budgets as $budget) {
            if (strcasecmp($budget, $value) === 0) {
                return $budget;
            }
        }

        $lower = strtolower($value);
        if (str_contains($lower, 'not decided') || str_contains($lower, 'not sure')) {
            return 'Not decided yet';
        }

        return $value;
    }
}
