<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $commercialSubtypes = array_keys(config('projects.commercial_subtypes', []));

        return [
            'name' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'project_type' => ['required', Rule::in(array_keys(config('projects.types', [])))],
            'commercial_subtype' => [
                'nullable',
                Rule::requiredIf(fn () => $this->input('project_type') === 'commercial'),
                Rule::in($commercialSubtypes),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'staus' => ['nullable', 'in:0,1'],
        ];
    }

    public function messages(): array
    {
        return [
            'commercial_subtype.required' => 'Please select a commercial property type (e.g. retail shop, office).',
        ];
    }

    protected function prepareForValidation(): void
    {
        if ($this->input('project_type') !== 'commercial') {
            $this->merge(['commercial_subtype' => null]);
        }

        if ($this->has('staus')) {
            $this->merge(['staus' => (int) $this->input('staus')]);
        }
    }
}
