<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $merge = [
            'state' => $this->state ?: null,
            'budget' => $this->budget ?: null,
            'stage' => $this->stage ?: null,
            'project' => $this->project ?: null,
            'property_type' => $this->property_type ?: null,
        ];

        if ($this->user()?->canManageAllLeads() && $this->has('user_id')) {
            $merge['user_id'] = $this->filled('user_id') ? $this->user_id : null;
        }

        $this->merge($merge);
    }

    public function rules(): array
    {
        $sources = config('lead_sources.sources', []);
        $stages = config('lead_stages.stages', []);
        $states = config('lead_options.states', []);
        $budgets = config('lead_options.budgets', []);

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'alternate_phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'business_name' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'max:120', Rule::in($states)],
            'pincode' => ['nullable', 'string', 'max:20'],
            'status' => ['required', 'string', 'max:100'],
            'stage' => ['nullable', Rule::in($stages)],
            'source' => ['required', Rule::in($sources)],
            'project' => ['nullable', 'string', 'max:255'],
            'budget' => ['nullable', 'string', 'max:100', Rule::in($budgets)],
            'property_type' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'follow_up_date' => ['nullable', 'date'],
            'remark' => ['nullable', 'string', 'max:500'],
            'utm_source' => ['nullable', 'string', 'max:120'],
            'utm_medium' => ['nullable', 'string', 'max:120'],
            'utm_campaign' => ['nullable', 'string', 'max:120'],
        ];

        if ($this->user()?->canManageAllLeads()) {
            $rules['user_id'] = ['nullable', 'integer', 'exists:users,id'];
        }

        return $rules;
    }
}
