<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\GoogleAdsIntegrationSettingsService;
use App\Services\GoogleAdsLeadSyncService;
use App\Services\LinkedInIntegrationSettingsService;
use App\Services\LinkedInLeadSyncService;
use App\Services\LeadSourceIntegrationService;
use App\Services\MetaIntegrationSettingsService;
use App\Services\MetaLeadSyncService;
use App\Services\WhatsAppIntegrationSettingsService;
use App\Services\WhatsAppLeadSyncService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use InvalidArgumentException;

class LeadIntegrationController extends Controller
{
    public function index(LeadSourceIntegrationService $integrations): View
    {
        $company = auth()->user()->company;

        return view('admin.integrations.index', [
            'company' => $company,
            'grouped' => $integrations->groupedForCompany($company),
            'categories' => config('integrations.categories', []),
        ]);
    }

    public function show(string $integration, LeadSourceIntegrationService $integrations): View|RedirectResponse
    {
        try {
            $provider = $integrations->provider($integration);
        } catch (InvalidArgumentException) {
            abort(404);
        }

        if (($provider['type'] ?? '') === 'meta') {
            return redirect()->route('integrations.meta');
        }

        if (($provider['type'] ?? '') === 'google_ads') {
            return redirect()->route('integrations.google');
        }

        if (($provider['type'] ?? '') === 'linkedin') {
            return redirect()->route('integrations.linkedin');
        }

        if (($provider['type'] ?? '') === 'whatsapp') {
            return redirect()->route('integrations.whatsapp');
        }

        $company = auth()->user()->company;
        if (! $company) {
            return redirect()->route('integrations.index')->with('error', 'No company linked to your account.');
        }

        return view('admin.integrations.show', [
            'company' => $company,
            'provider' => $provider,
            'settings' => $integrations->settings($company, $integration),
            'webhookUrl' => $integrations->inboundWebhookUrl($company, $integration),
            'staff' => User::where('company_id', $company->id)
                ->whereIn('role', ['staff', 'sales_manager'])
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function update(string $integration, Request $request, LeadSourceIntegrationService $integrations): RedirectResponse
    {
        $company = auth()->user()->company;
        if (! $company) {
            return back()->with('error', 'No company linked to your account.');
        }

        try {
            $provider = $integrations->provider($integration);
        } catch (InvalidArgumentException) {
            abort(404);
        }

        if (($provider['type'] ?? '') === 'meta') {
            return redirect()->route('integrations.meta');
        }

        if (($provider['type'] ?? '') === 'google_ads') {
            return redirect()->route('integrations.google');
        }

        if (($provider['type'] ?? '') === 'linkedin') {
            return redirect()->route('integrations.linkedin');
        }

        if (($provider['type'] ?? '') === 'whatsapp') {
            return redirect()->route('integrations.whatsapp');
        }

        $integrations->updateFromRequest($company, $integration, $request);

        return redirect()
            ->route('integrations.show', $integration)
            ->with('success', $provider['name'].' integration settings saved.');
    }

    public function meta(MetaIntegrationSettingsService $settings, MetaLeadSyncService $metaSync): View
    {
        $company = auth()->user()->company;

        return view('admin.integrations.meta', [
            'company' => $company,
            'canSyncMeta' => $company ? $metaSync->companyCanSyncMeta($company) : false,
            'meta' => $company ? $settings->metaSettings($company) : [],
            'webhookUrl' => $company ? $settings->webhookUrlForCompany($company) : $settings->webhookUrl(),
            'sharedWebhookUrl' => $settings->webhookUrl(),
            'staff' => User::where('company_id', $company?->id)
                ->whereIn('role', ['staff', 'sales_manager'])
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
            'formAction' => route('integrations.meta.update'),
            'backUrl' => route('integrations.index'),
        ]);
    }

    public function metaUpdate(Request $request, MetaIntegrationSettingsService $settings): RedirectResponse
    {
        $company = auth()->user()->company;
        if (! $company) {
            return back()->with('error', 'No company linked to your account.');
        }

        $settings->updateFromRequest($company, $request);

        return redirect()
            ->route('integrations.meta')
            ->with('success', 'Meta integration settings saved.');
    }

    public function metaSync(MetaLeadSyncService $metaSync): RedirectResponse
    {
        $company = auth()->user()->company;
        if (! $company) {
            return back()->with('error', 'No company linked to your account.');
        }

        if (! $metaSync->companyCanSyncMeta($company)) {
            return back()->with('error', 'Enable Meta sync and save Page ID with an access token first.');
        }

        $stats = $metaSync->syncLeadsFromForms($company);

        if ($stats['errors'] !== []) {
            return redirect()
                ->route('integrations.meta')
                ->with('error', implode(' ', $stats['errors']));
        }

        $message = sprintf(
            'Sync complete: %d new, %d updated, %d skipped (%d forms scanned).',
            $stats['imported'],
            $stats['updated'],
            $stats['skipped'],
            $stats['forms']
        );

        $max = (int) config('meta.sync_max_leads_per_run', 500);
        if (($stats['imported'] + $stats['updated'] + $stats['skipped']) >= $max) {
            $message .= ' Limit of '.$max.' leads per run reached — run sync again for more.';
        }

        return redirect()->route('integrations.meta')->with('success', $message);
    }

    public function google(
        GoogleAdsIntegrationSettingsService $settings,
        GoogleAdsLeadSyncService $googleSync
    ): View {
        $company = auth()->user()->company;

        return view('admin.integrations.google', [
            'company' => $company,
            'canSyncGoogle' => $company ? $googleSync->companyCanSyncGoogleAds($company) : false,
            'googleAds' => $company ? $settings->settings($company) : [],
            'connection' => $company ? $settings->connectionSummary($company) : [],
            'staff' => User::where('company_id', $company?->id)
                ->whereIn('role', ['staff', 'sales_manager'])
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
            'formAction' => route('integrations.google.update'),
            'backUrl' => route('integrations.index'),
        ]);
    }

    public function googleUpdate(Request $request, GoogleAdsIntegrationSettingsService $settings): RedirectResponse
    {
        $company = auth()->user()->company;
        if (! $company) {
            return back()->with('error', 'No company linked to your account.');
        }

        $settings->updateFromRequest($company, $request);

        return redirect()
            ->route('integrations.google')
            ->with('success', 'Google Ads integration settings saved.');
    }

    public function googleSync(GoogleAdsLeadSyncService $googleSync): RedirectResponse
    {
        $company = auth()->user()->company;
        if (! $company) {
            return back()->with('error', 'No company linked to your account.');
        }

        if (! $googleSync->companyCanSyncGoogleAds($company)) {
            return back()->with('error', 'Connect Google Ads and enable sync first (OAuth button).');
        }

        $stats = $googleSync->syncLeadSubmissions($company);

        if ($stats['errors'] !== []) {
            return redirect()
                ->route('integrations.google')
                ->with('error', implode(' ', $stats['errors']));
        }

        $message = sprintf(
            'Sync complete: %d new, %d updated, %d skipped.',
            $stats['imported'],
            $stats['updated'],
            $stats['skipped']
        );

        $max = (int) config('google_ads.sync_max_leads_per_run', 500);
        if (($stats['imported'] + $stats['updated'] + $stats['skipped']) >= $max) {
            $message .= ' Limit of '.$max.' leads per run reached — run sync again for more.';
        }

        return redirect()->route('integrations.google')->with('success', $message);
    }

    public function linkedin(
        LinkedInIntegrationSettingsService $settings,
        LinkedInLeadSyncService $linkedInSync
    ): View {
        $company = auth()->user()->company;

        return view('admin.integrations.linkedin', [
            'company' => $company,
            'canSyncLinkedIn' => $company ? $linkedInSync->companyCanSyncLinkedIn($company) : false,
            'linkedin' => $company ? $settings->settings($company) : [],
            'connection' => $company ? $settings->connectionSummary($company) : [],
            'staff' => User::where('company_id', $company?->id)
                ->whereIn('role', ['staff', 'sales_manager'])
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
            'formAction' => route('integrations.linkedin.update'),
            'backUrl' => route('integrations.index'),
        ]);
    }

    public function linkedinUpdate(Request $request, LinkedInIntegrationSettingsService $settings): RedirectResponse
    {
        $company = auth()->user()->company;
        if (! $company) {
            return back()->with('error', 'No company linked to your account.');
        }

        $settings->updateFromRequest($company, $request);

        return redirect()
            ->route('integrations.linkedin')
            ->with('success', 'LinkedIn integration settings saved.');
    }

    public function linkedinSync(LinkedInLeadSyncService $linkedInSync): RedirectResponse
    {
        $company = auth()->user()->company;
        if (! $company) {
            return back()->with('error', 'No company linked to your account.');
        }

        if (! $linkedInSync->companyCanSyncLinkedIn($company)) {
            return back()->with('error', 'Connect LinkedIn and enable sync first (OAuth button).');
        }

        $stats = $linkedInSync->syncLeadFormResponses($company);

        if ($stats['errors'] !== []) {
            return redirect()
                ->route('integrations.linkedin')
                ->with('error', implode(' ', $stats['errors']));
        }

        $message = sprintf(
            'Sync complete: %d new, %d updated, %d skipped.',
            $stats['imported'],
            $stats['updated'],
            $stats['skipped']
        );

        $max = (int) config('linkedin.sync_max_leads_per_run', 500);
        if (($stats['imported'] + $stats['updated'] + $stats['skipped']) >= $max) {
            $message .= ' Limit of '.$max.' leads per run reached — run sync again for more.';
        }

        return redirect()->route('integrations.linkedin')->with('success', $message);
    }

    public function whatsapp(WhatsAppIntegrationSettingsService $settings, WhatsAppLeadSyncService $whatsappSync): View
    {
        $company = auth()->user()->company;

        return view('admin.integrations.whatsapp', [
            'company' => $company,
            'canSyncWhatsapp' => $company ? $whatsappSync->companyCanSync($company) : false,
            'whatsapp' => $company ? $settings->settings($company) : [],
            'webhookUrl' => $company ? $settings->webhookUrlForCompany($company) : $settings->webhookUrl(),
            'sharedWebhookUrl' => $settings->webhookUrl(),
            'staff' => User::where('company_id', $company?->id)
                ->whereIn('role', ['staff', 'sales_manager'])
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
            'formAction' => route('integrations.whatsapp.update'),
            'backUrl' => route('integrations.index'),
        ]);
    }

    public function whatsappUpdate(Request $request, WhatsAppIntegrationSettingsService $settings): RedirectResponse
    {
        $company = auth()->user()->company;
        if (! $company) {
            return back()->with('error', 'No company linked to your account.');
        }

        $settings->updateFromRequest($company, $request);

        return redirect()
            ->route('integrations.whatsapp')
            ->with('success', 'WhatsApp integration settings saved.');
    }
}
