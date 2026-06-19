<?php

namespace App\Http\Requests;

use App\Models\LeadCaptureForm;
use App\Services\LeadCaptureSubmissionService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PublicLeadCaptureSubmissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $token = (string) $this->route('token');
        $form = app(LeadCaptureSubmissionService::class)->findActiveForm($token);
        $this->attributes->set('capture_form', $form);
    }

    public function rules(): array
    {
        /** @var LeadCaptureForm|null $form */
        $form = $this->attributes->get('capture_form');
        $enabled = $form?->enabledFieldKeys() ?? [];

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'company_website' => ['nullable', 'string', 'max:0'],
        ];

        if (in_array('email', $enabled, true)) {
            $rules['email'] = ['nullable', 'email', 'max:255'];
        }
        if (in_array('city', $enabled, true)) {
            $rules['city'] = ['nullable', 'string', 'max:120'];
        }
        if (in_array('location', $enabled, true)) {
            $rules['location'] = ['nullable', 'string', 'max:255'];
        }
        if (in_array('budget', $enabled, true)) {
            $rules['budget'] = ['nullable', 'string', 'max:100', Rule::in(app(\App\Services\LeadService::class)->budgets())];
        }
        if (in_array('property_type', $enabled, true)) {
            $rules['property_type'] = ['nullable', 'string', 'max:100'];
        }
        if (in_array('project', $enabled, true)) {
            $rules['project'] = ['nullable', 'string', 'max:255'];
        }
        if (in_array('notes', $enabled, true)) {
            $rules['notes'] = ['nullable', 'string', 'max:5000'];
        }

        return $rules;
    }
}
