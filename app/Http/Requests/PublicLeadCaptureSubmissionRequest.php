<?php

namespace App\Http\Requests;

use App\Models\LeadCaptureForm;
use App\Services\LeadCaptureSubmissionService;
use App\Services\LeadService;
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
        $leadService = app(LeadService::class);

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'company_website' => ['nullable', 'string', 'max:0'],
        ];

        $fieldRules = [
            'email' => ['email', 'max:255'],
            'city' => ['string', 'max:120'],
            'location' => ['string', 'max:255'],
            'budget' => ['string', 'max:100', Rule::in($leadService->budgets())],
            'property_type' => ['string', 'max:100'],
            'project' => ['string', 'max:255'],
            'notes' => ['string', 'max:5000'],
        ];

        foreach ($fieldRules as $key => $base) {
            if (! $form?->isFieldEnabled($key)) {
                continue;
            }

            $rules[$key] = $form->isFieldRequired($key)
                ? array_merge(['required'], $base)
                : array_merge(['nullable'], $base);
        }

        return $rules;
    }
}
