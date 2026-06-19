<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LeadCaptureFormRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        $sources = config('capture_forms.source_options', ['Website', 'Landing Page']);
        $designs = array_keys(config('capture_forms.designs', []));

        return [
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'lead_source' => ['required', 'string', 'max:120', Rule::in($sources)],
            'lead_origin' => ['nullable', 'string', 'max:120'],
            'heading' => ['nullable', 'string', 'max:160'],
            'subheading' => ['nullable', 'string', 'max:300'],
            'success_message' => ['nullable', 'string', 'max:500'],
            'redirect_url' => ['nullable', 'url', 'max:500'],
            'assign_user_id' => ['nullable', 'integer'],
            'design' => ['nullable', 'string', Rule::in($designs)],
            'is_active' => ['nullable', 'boolean'],
            'remove_logo' => ['nullable', 'boolean'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'fields' => ['nullable', 'array'],
            'fields.*.enabled' => ['nullable', 'boolean'],
            'fields.*.required' => ['nullable', 'boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $fields = $this->input('fields', []);
        $normalized = [];

        foreach (config('capture_forms.field_catalog', []) as $key => $meta) {
            $normalized[$key] = [
                'enabled' => ! empty($fields[$key]['enabled']),
                'required' => ! empty($fields[$key]['required']),
            ];
            if (! $normalized[$key]['enabled']) {
                $normalized[$key]['required'] = false;
            }
        }

        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'remove_logo' => $this->boolean('remove_logo'),
            'fields' => $normalized,
        ]);
    }
}
