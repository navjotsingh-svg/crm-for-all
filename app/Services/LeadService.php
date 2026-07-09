<?php

namespace App\Services;

use App\Models\DumpLead;
use App\Models\FollowUp;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LeadService
{
    public function __construct(
        private PlanLimitService $planLimits
    ) {}

    public function sources(): array
    {
        return config('lead_sources.sources', []);
    }

    public function originOptions(): array
    {
        return config('lead_origins.options', []);
    }

    public function resolveImportOrigin(?string $selected, ?string $custom = null): string
    {
        $selected = trim((string) $selected);

        if ($selected === '__custom__') {
            $custom = trim((string) $custom);

            return $custom !== '' ? mb_substr($custom, 0, 120) : 'Other';
        }

        if ($selected !== '') {
            return mb_substr($selected, 0, 120);
        }

        return 'Excel Import';
    }

    public function resolveStoredOrigin(?string $origin, string $syncSource = 'manual'): ?string
    {
        if ($origin !== null && trim($origin) !== '') {
            return mb_substr(trim($origin), 0, 120);
        }

        return config("lead_origins.sync_labels.{$syncSource}");
    }

    public function originLabel(Lead $lead): string
    {
        if ($lead->lead_origin) {
            return $lead->lead_origin;
        }

        $sync = (string) ($lead->sync_source ?? 'manual');

        return config('lead_origins.sync_labels.'.$sync)
            ?? ucfirst(str_replace('_', ' ', $sync) ?: 'Manual Entry');
    }

    /**
     * @param  callable|null  $scope  Optional query scope (e.g. active lead index base)
     * @return list<string>
     */
    public function originFilterOptions(?int $companyId, ?callable $scope = null): array
    {
        $query = Lead::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->whereNotNull('lead_origin')
            ->where('lead_origin', '!=', '');

        if ($scope) {
            $scope($query);
        }

        $fromDb = $query->distinct()->orderBy('lead_origin')->pluck('lead_origin')->all();

        return collect($this->originOptions())
            ->merge($fromDb)
            ->unique()
            ->sort()
            ->values()
            ->all();
    }

    public function dataStatuses(): array
    {
        return config('data_statuses.statuses', ['New', 'Not connected', 'Interested', 'Not interested']);
    }

    public function dataConvertibleStatuses(): array
    {
        return config('data_statuses.convertible', ['Interested']);
    }

    public function defaultDataStatus(): string
    {
        return config('data_statuses.default', 'New');
    }

    public function stages(): array
    {
        $company = auth()->user()?->company;

        if ($company) {
            return app(\App\Services\IndustryService::class)->leadStages($company);
        }

        return config('lead_stages.stages', []);
    }

    public function propertyTypes(): array
    {
        $company = auth()->user()?->company;

        if ($company) {
            return app(\App\Services\IndustryService::class)->leadCategories($company);
        }

        return config('crm.lead_categories', []);
    }

    public function states(): array
    {
        return config('lead_options.states', []);
    }

    public function budgets(): array
    {
        return config('lead_options.budgets', []);
    }

    public function canAddLead(?User $user = null): bool
    {
        $user = $user ?? Auth::user();
        $company = $user?->company;

        return ! $company || $this->planLimits->canAddLead($company);
    }

    public function create(array $data, string $syncSource = 'manual'): Lead
    {
        $user = Auth::user();
        $companyId = $user?->company_id;

        $phone = $this->normalizePhone($data['phone'] ?? '');
        if ($phone && $this->phoneExists($phone, $companyId, $data['meta_lead_id'] ?? null)) {
            throw new \InvalidArgumentException('A lead with this phone number already exists.');
        }

        $assigneeId = ! empty($data['user_id']) ? (int) $data['user_id'] : null;
        if ($user?->isStaff() && ! $user->canManageAllLeads() && ! $user->isReceptionist()) {
            $assigneeId = $user->id;
        }

        $lead = Lead::create([
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $phone,
            'alternate_phone' => $this->normalizePhone($data['alternate_phone'] ?? '') ?: null,
            'business_name' => $data['business_name'] ?? null,
            'location' => $data['location'] ?? null,
            'city' => $data['city'] ?? null,
            'state' => $data['state'] ?? null,
            'pincode' => $data['pincode'] ?? null,
            'status' => $data['status'] ?? config('meta.default_status', 'New'),
            'stage' => $data['stage'] ?? null,
            'notes' => $data['notes'] ?? null,
            'project' => $this->nullIfEmpty($data['project'] ?? null),
            'budget' => $data['budget'] ?? null,
            'property_type' => $data['property_type'] ?? null,
            'source' => $data['source'] ?? 'Website',
            'lead_origin' => $this->resolveStoredOrigin($data['lead_origin'] ?? null, $syncSource),
            'utm_source' => $data['utm_source'] ?? null,
            'utm_medium' => $data['utm_medium'] ?? null,
            'utm_campaign' => $data['utm_campaign'] ?? null,
            'user_id' => $assigneeId,
            'created_by' => $user?->id,
            'company_id' => $companyId,
            'meta_lead_id' => $data['meta_lead_id'] ?? null,
            'meta_form_id' => $data['meta_form_id'] ?? null,
            'meta_ad_name' => $data['meta_ad_name'] ?? null,
            'meta_campaign_name' => $data['meta_campaign_name'] ?? null,
            'meta_payload' => $data['meta_payload'] ?? null,
            'sync_source' => $syncSource,
            'last_synced_at' => $syncSource === 'meta' ? now() : null,
        ]);

        if (! empty($data['follow_up_date'])) {
            FollowUp::create([
                'lead_id' => $lead->id,
                'user_id' => $assigneeId ?? $user?->id,
                'company_id' => $lead->company_id,
                'follow_up_date' => $data['follow_up_date'],
                'remark' => $data['remark'] ?? null,
            ]);
        }

        app(LeadActivityLogger::class)->logCreated($lead);
        app(LeadScoreService::class)->refresh($lead);

        return $lead->fresh();
    }

    public function convertDataToLead(Lead $lead): Lead
    {
        DumpLead::where('lead_id', $lead->id)->delete();

        return $lead->fresh();
    }

    public function createInDataPool(array $data, string $syncSource = 'import'): Lead
    {
        if (empty($data['status'])) {
            $data['status'] = $this->defaultDataStatus();
        }

        $lead = $this->create($data, $syncSource);

        DumpLead::firstOrCreate(
            ['lead_id' => $lead->id],
            ['user_id' => Auth::id(), 'remark' => '']
        );

        return $lead;
    }

    public function update(Lead $lead, array $data): Lead
    {
        $phone = isset($data['phone']) ? $this->normalizePhone($data['phone']) : $lead->phone;
        if ($phone && $this->phoneExists($phone, $lead->company_id, $lead->meta_lead_id, $lead->id)) {
            throw new \InvalidArgumentException('A lead with this phone number already exists.');
        }

        $fromUserId = $lead->user_id;
        $fromStatus = $lead->status;

        $payload = [
            'name' => $data['name'] ?? $lead->name,
            'email' => $data['email'] ?? $lead->email,
            'phone' => $phone,
            'alternate_phone' => array_key_exists('alternate_phone', $data)
                ? ($this->normalizePhone($data['alternate_phone'] ?? '') ?: null)
                : $lead->alternate_phone,
            'business_name' => $data['business_name'] ?? $lead->business_name,
            'location' => $data['location'] ?? $lead->location,
            'city' => $data['city'] ?? $lead->city,
            'state' => $data['state'] ?? $lead->state,
            'pincode' => $data['pincode'] ?? $lead->pincode,
            'status' => $data['status'] ?? $lead->status,
            'stage' => $data['stage'] ?? $lead->stage,
            'notes' => $data['notes'] ?? $lead->notes,
            'project' => array_key_exists('project', $data) ? $this->nullIfEmpty($data['project']) : $lead->project,
            'budget' => $data['budget'] ?? $lead->budget,
            'property_type' => $data['property_type'] ?? $lead->property_type,
            'source' => $data['source'] ?? $lead->source,
            'utm_source' => $data['utm_source'] ?? $lead->utm_source,
            'utm_medium' => $data['utm_medium'] ?? $lead->utm_medium,
            'utm_campaign' => $data['utm_campaign'] ?? $lead->utm_campaign,
        ];

        if (array_key_exists('user_id', $data) && Auth::user()?->canManageAllLeads()) {
            $payload['user_id'] = ! empty($data['user_id']) ? (int) $data['user_id'] : null;
        }

        $lead->update($payload);

        $lead = $lead->fresh();

        if (array_key_exists('user_id', $data) && Auth::user()?->canManageAllLeads()) {
            app(LeadActivityLogger::class)->logAssignmentChange(
                $lead,
                $fromUserId,
                $lead->user_id ? (int) $lead->user_id : null
            );
        }

        if (array_key_exists('status', $data) && ($data['status'] ?? $fromStatus) !== $fromStatus) {
            app(LeadActivityLogger::class)->logStatusChange($lead, $fromStatus, $lead->status);
        }

        app(LeadScoreService::class)->refresh($lead);

        return $lead->fresh();
    }

    public function phoneExists(string $phone, ?int $companyId, ?string $metaLeadId = null, ?int $exceptLeadId = null): bool
    {
        $query = Lead::withoutGlobalScopes()->where('phone', $phone);

        if ($companyId) {
            $query->where('company_id', $companyId);
        }
        if ($exceptLeadId) {
            $query->where('id', '!=', $exceptLeadId);
        }
        if ($metaLeadId) {
            $query->where(function ($q) use ($metaLeadId) {
                $q->whereNull('meta_lead_id')->orWhere('meta_lead_id', '!=', $metaLeadId);
            });
        }

        return $query->exists();
    }

    public function normalizePhone(string $phone): string
    {
        return preg_replace('/\D+/', '', $phone) ?? '';
    }

    public function whatsappIntlNumber(?string $phone, ?string $countryCode = null): ?string
    {
        if ($phone === null || $phone === '') {
            return null;
        }

        $digits = $this->normalizePhone($phone);
        if ($digits === '') {
            return null;
        }

        $digits = ltrim($digits, '0');
        $cc = ltrim($countryCode ?? config('lead_options.whatsapp_country_code', '91'), '+');

        if (strlen($digits) <= 10 && $cc !== '' && ! str_starts_with($digits, $cc)) {
            return $cc.$digits;
        }

        return $digits;
    }

    private function nullIfEmpty(?string $value): ?string
    {
        if ($value === null || $value === '' || $value === 'None specified') {
            return null;
        }

        return $value;
    }
}
