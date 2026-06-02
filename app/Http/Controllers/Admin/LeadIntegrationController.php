<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\LeadSourceIntegrationService;
use App\Services\MetaIntegrationSettingsService;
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

        $integrations->updateFromRequest($company, $integration, $request);

        return redirect()
            ->route('integrations.show', $integration)
            ->with('success', $provider['name'].' integration settings saved.');
    }

    public function meta(MetaIntegrationSettingsService $settings): View
    {
        $company = auth()->user()->company;

        return view('admin.integrations.meta', [
            'company' => $company,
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
}
