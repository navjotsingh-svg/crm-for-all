<?php

namespace App\Services;

use App\Models\LeadCaptureForm;
use App\Models\Project;
use App\Models\User;
use App\Support\CaptureFormStorage;
use Illuminate\Http\UploadedFile;

class LeadCaptureFormService
{
    /**
     * @return array<string, mixed>
     */
    public function formOptions(): array
    {
        $companyId = auth()->user()?->company_id;

        return [
            'fieldCatalog' => config('capture_forms.field_catalog', []),
            'designOptions' => config('capture_forms.designs', []),
            'sourceOptions' => config('capture_forms.source_options', ['Website', 'Landing Page']),
            'projects' => Project::query()
                ->where('staus', 1)
                ->orderBy('name')
                ->get(['id', 'name']),
            'agents' => User::query()
                ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
                ->where('role', 'staff')
                ->where('is_active', true)
                ->orderBy('name')
                ->get(['id', 'name']),
            'budgetOptions' => app(LeadService::class)->budgets(),
            'propertyTypes' => app(LeadService::class)->propertyTypes(),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data, ?UploadedFile $logo = null): LeadCaptureForm
    {
        $form = LeadCaptureForm::create($this->attributesFromInput($data));

        if ($logo) {
            $this->storeLogo($form, $logo);
        }

        return $form->fresh();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(LeadCaptureForm $form, array $data, ?UploadedFile $logo = null): LeadCaptureForm
    {
        $attributes = $this->attributesFromInput($data, $form);

        if (! empty($data['remove_logo'])) {
            CaptureFormStorage::delete($form->setting('logo_path'));
            $attributes['settings']['logo_path'] = null;
        }

        $form->update($attributes);

        if ($logo) {
            $this->storeLogo($form, $logo);
        }

        return $form->fresh();
    }

    private function storeLogo(LeadCaptureForm $form, UploadedFile $logo): void
    {
        $old = $form->setting('logo_path');
        $path = CaptureFormStorage::storeLogo($form, $logo);
        CaptureFormStorage::delete($old);

        $settings = $form->settings ?? [];
        $settings['logo_path'] = $path;
        $form->update(['settings' => $settings]);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function attributesFromInput(array $data, ?LeadCaptureForm $existing = null): array
    {
        $fields = LeadCaptureForm::normalizeFieldConfig($data['fields'] ?? $existing?->fields);

        $assignee = ! empty($data['assign_user_id']) ? (int) $data['assign_user_id'] : null;
        if ($assignee) {
            $valid = User::query()
                ->where('id', $assignee)
                ->where('company_id', auth()->user()?->company_id)
                ->exists();
            if (! $valid) {
                $assignee = null;
            }
        }

        $design = (string) ($data['design'] ?? $existing?->designKey() ?? config('capture_forms.default_design', 'ocean'));
        if (! array_key_exists($design, config('capture_forms.designs', []))) {
            $design = config('capture_forms.default_design', 'ocean');
        }

        $settings = array_merge($existing?->settings ?? [], [
            'heading' => trim((string) ($data['heading'] ?? '')) ?: null,
            'subheading' => trim((string) ($data['subheading'] ?? '')) ?: null,
            'success_message' => trim((string) ($data['success_message'] ?? ''))
                ?: 'Thank you! Our team will contact you shortly.',
            'assign_user_id' => $assignee,
            'redirect_url' => $this->nullIfEmpty($data['redirect_url'] ?? null),
            'design' => $design,
        ]);

        $origin = trim((string) ($data['lead_origin'] ?? ''));
        if ($origin === '') {
            $origin = 'Form: '.trim((string) ($data['name'] ?? $existing?->name ?? 'Untitled'));
        }

        return [
            'name' => trim((string) $data['name']),
            'description' => $this->nullIfEmpty($data['description'] ?? null),
            'fields' => $fields,
            'settings' => $settings,
            'lead_source' => $data['lead_source'] ?? config('capture_forms.default_source', 'Website'),
            'lead_origin' => mb_substr($origin, 0, 120),
            'is_active' => array_key_exists('is_active', $data)
                ? (bool) $data['is_active']
                : ($existing?->is_active ?? true),
        ];
    }

    private function nullIfEmpty(mixed $value): ?string
    {
        $value = is_string($value) ? trim($value) : $value;

        return $value === '' || $value === null ? null : (string) $value;
    }
}
