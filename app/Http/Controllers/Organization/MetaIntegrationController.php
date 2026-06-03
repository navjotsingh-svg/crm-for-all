<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use App\Services\MetaIntegrationSettingsService;
use App\Services\MetaLeadSyncService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MetaIntegrationController extends Controller
{
    public function index(MetaIntegrationSettingsService $settings): View
    {
        $organizationId = auth()->user()->organization_id;

        $companies = Company::query()
            ->where('organization_id', $organizationId)
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(function (Company $company) use ($settings) {
                return [
                    'company' => $company,
                    'meta' => $settings->connectionSummary($company),
                    'webhook_url' => $settings->webhookUrlForCompany($company),
                ];
            });

        return view('organization.integrations.meta-index', [
            'companies' => $companies,
            'sharedWebhookUrl' => $settings->webhookUrl(),
            'organization' => auth()->user()->organization,
        ]);
    }

    public function edit(Company $company, MetaIntegrationSettingsService $settings, MetaLeadSyncService $metaSync): View
    {
        $this->authorizeCompany($company);

        return view('organization.integrations.meta-edit', [
            'company' => $company,
            'canSyncMeta' => $metaSync->companyCanSyncMeta($company),
            'meta' => $settings->metaSettings($company),
            'webhookUrl' => $settings->webhookUrlForCompany($company),
            'sharedWebhookUrl' => $settings->webhookUrl(),
            'staff' => User::where('company_id', $company->id)
                ->where('role', 'staff')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function update(Request $request, Company $company, MetaIntegrationSettingsService $settings): RedirectResponse
    {
        $this->authorizeCompany($company);

        if ($request->filled('meta_default_assign_user_id')) {
            $valid = User::where('id', $request->meta_default_assign_user_id)
                ->where('company_id', $company->id)
                ->exists();
            if (! $valid) {
                return back()->withErrors(['meta_default_assign_user_id' => 'Invalid staff member for this agency.']);
            }
        }

        $settings->updateFromRequest($company, $request);

        return redirect()
            ->route('organization.integrations.meta.edit', $company)
            ->with('success', 'Meta integration saved for '.$company->name.'.');
    }

    public function sync(Company $company, MetaLeadSyncService $metaSync): RedirectResponse
    {
        $this->authorizeCompany($company);

        if (! $metaSync->companyCanSyncMeta($company)) {
            return back()->with('error', 'Enable Meta sync and save Page ID with an access token first.');
        }

        $stats = $metaSync->syncLeadsFromForms($company);

        if ($stats['errors'] !== []) {
            return back()->with('error', implode(' ', $stats['errors']));
        }

        $message = sprintf(
            'Sync complete for %s: %d new, %d updated, %d skipped (%d forms).',
            $company->name,
            $stats['imported'],
            $stats['updated'],
            $stats['skipped'],
            $stats['forms']
        );

        return redirect()
            ->route('organization.integrations.meta.edit', $company)
            ->with('success', $message);
    }

    private function authorizeCompany(Company $company): void
    {
        if ($company->organization_id !== auth()->user()->organization_id) {
            abort(403);
        }
    }
}
