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
        $possessionStatuses = array_keys(config('projects.possession_statuses', []));
        $unitTypes = array_keys(config('projects.unit_type_options', []));
        $amenities = array_keys(config('projects.amenity_options', []));

        return [
            'name' => ['required', 'string', 'max:255'],
            'builder_name' => ['nullable', 'string', 'max:255'],
            'rera_number' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:120'],
            'state' => ['nullable', 'string', 'max:120'],
            'pincode' => ['nullable', 'string', 'max:20'],
            'maps_url' => ['nullable', 'url', 'max:500'],
            'project_type' => ['required', Rule::in(array_keys(config('projects.types', [])))],
            'commercial_subtype' => [
                'nullable',
                Rule::requiredIf(fn () => $this->input('project_type') === 'commercial'),
                Rule::in($commercialSubtypes),
            ],
            'total_towers' => ['nullable', 'integer', 'min:0', 'max:500'],
            'total_floors' => ['nullable', 'integer', 'min:0', 'max:200'],
            'total_units' => ['nullable', 'integer', 'min:0'],
            'unit_types' => ['nullable', 'array'],
            'unit_types.*' => [Rule::in($unitTypes)],
            'area_min' => ['nullable', 'numeric', 'min:0'],
            'area_max' => ['nullable', 'numeric', 'min:0', Rule::when(
                fn () => $this->filled('area_min'),
                'gte:area_min'
            )],
            'price_min' => ['nullable', 'numeric', 'min:0'],
            'price_max' => ['nullable', 'numeric', 'min:0', Rule::when(
                fn () => $this->filled('price_min'),
                'gte:price_min'
            )],
            'possession_date' => ['nullable', 'date'],
            'possession_status' => ['nullable', Rule::in($possessionStatuses)],
            'amenities' => ['nullable', 'array'],
            'amenities.*' => [Rule::in($amenities)],
            'highlights' => ['nullable', 'string', 'max:3000'],
            'description' => ['nullable', 'string', 'max:2000'],
            'staus' => ['nullable', 'in:0,1'],
            'public_enabled' => ['nullable', 'boolean'],
            'hero_image' => ['nullable', 'image', 'max:5120'],
            'gallery_files' => ['nullable', 'array'],
            'gallery_files.*' => ['image', 'max:5120'],
            'floor_plan_files' => ['nullable', 'array'],
            'floor_plan_files.*' => ['file', 'mimes:jpg,jpeg,png,pdf,webp', 'max:10240'],
            'floor_plan_titles' => ['nullable', 'array'],
            'floor_plan_titles.*' => ['nullable', 'string', 'max:120'],
            'brochure_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:15360'],
            'remove_media' => ['nullable', 'array'],
            'remove_media.*' => ['integer'],
        ];
    }

    public function messages(): array
    {
        return [
            'commercial_subtype.required' => 'Please select a commercial property type (e.g. retail shop, office).',
            'area_max.gte' => 'Maximum area must be greater than or equal to minimum area.',
            'price_max.gte' => 'Maximum price must be greater than or equal to minimum price.',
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

        $this->merge(['public_enabled' => $this->boolean('public_enabled')]);

        if (! $this->has('unit_types')) {
            $this->merge(['unit_types' => []]);
        }

        if (! $this->has('amenities')) {
            $this->merge(['amenities' => []]);
        }

        foreach (['total_towers', 'total_floors', 'total_units'] as $intField) {
            if ($this->has($intField) && $this->input($intField) === '') {
                $this->merge([$intField => null]);
            }
        }

        foreach (['area_min', 'area_max', 'price_min', 'price_max'] as $numField) {
            if ($this->has($numField) && $this->input($numField) === '') {
                $this->merge([$numField => null]);
            }
        }
    }
}
