<?php

namespace App\Http\Controllers;

use App\Http\Requests\PublicLeadCaptureSubmissionRequest;
use App\Models\Project;
use App\Services\LeadCaptureSubmissionService;
use App\Services\LeadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicLeadCaptureFormController extends Controller
{
    public function show(Request $request, string $token, LeadCaptureSubmissionService $submissions, LeadService $leadService): View
    {
        $form = $submissions->findActiveForm($token);

        abort_unless($form, 404);

        $company = $form->company;
        $enabledFields = $form->enabledFieldKeys();
        $projects = [];

        if (in_array('project', $enabledFields, true)) {
            $projects = Project::withoutGlobalScopes()
                ->where('company_id', $form->company_id)
                ->where('staus', 1)
                ->orderBy('name')
                ->pluck('name')
                ->all();
        }

        $whatsappNumber = $this->whatsappDigits($company?->phone);
        $inquiryMessage = rawurlencode('Hi, I submitted an enquiry on your website. Please share more details.');
        $callUrl = $company?->phone ? 'tel:'.preg_replace('/\s+/', '', $company->phone) : null;

        $isEmbed = $request->boolean('embed') || $request->boolean('preview');
        $isPreview = $request->boolean('preview');

        $designKey = $form->designKey();
        if ($isPreview && $request->filled('design')) {
            $candidate = (string) $request->query('design');
            if (array_key_exists($candidate, config('capture_forms.designs', []))) {
                $designKey = $candidate;
            }
        }
        $design = config('capture_forms.designs.'.$designKey, $form->designConfig());

        $heading = $form->setting('heading', 'Get property details');
        $subheading = $form->setting('subheading') ?: $form->description;
        if ($isPreview) {
            if ($request->filled('heading')) {
                $heading = (string) $request->query('heading');
            }
            if ($request->filled('subheading')) {
                $subheading = (string) $request->query('subheading');
            } elseif ($request->filled('description')) {
                $subheading = (string) $request->query('description');
            }
        }

        return view('public.capture-form-show', [
            'form' => $form,
            'company' => $company,
            'enabledFields' => $enabledFields,
            'fieldCatalog' => config('capture_forms.field_catalog', []),
            'budgetOptions' => $leadService->budgets(),
            'propertyTypes' => $leadService->propertyTypes(),
            'projects' => $projects,
            'whatsappUrl' => $whatsappNumber ? "https://wa.me/{$whatsappNumber}?text={$inquiryMessage}" : null,
            'callUrl' => $callUrl,
            'design' => $design,
            'designKey' => $designKey,
            'heading' => $heading,
            'subheading' => $subheading,
            'isEmbed' => $isEmbed,
            'isPreview' => $isPreview,
        ]);
    }

    private function whatsappDigits(?string $phone): ?string
    {
        if (! $phone) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $phone);

        if ($digits === '') {
            return null;
        }

        if (strlen($digits) === 10) {
            return '91'.$digits;
        }

        return $digits;
    }

    public function submit(
        string $token,
        PublicLeadCaptureSubmissionRequest $request,
        LeadCaptureSubmissionService $submissions
    ): RedirectResponse {
        if ($request->filled('company_website')) {
            return back()->with('capture_success', true);
        }

        $form = $submissions->findActiveForm($token);
        abort_unless($form, 404);

        $request->attributes->set('capture_form', $form);

        try {
            $submissions->submit(
                $form,
                $request->validated(),
                $request->only(['utm_source', 'utm_medium', 'utm_campaign'])
            );
        } catch (\InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['phone' => $e->getMessage()]);
        }

        $redirect = $form->setting('redirect_url');
        if ($redirect) {
            return redirect()->away($redirect);
        }

        return redirect()
            ->route('capture-forms.public.show', $token)
            ->with('capture_success', true);
    }
}
