<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\LeadDistributionService;
use App\Services\LeadDistributionSettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeadDistributionController extends Controller
{
    public function index(
        LeadDistributionSettingsService $settings,
        LeadDistributionService $distribution
    ): View {
        $company = auth()->user()->company;
        abort_unless($company, 403);

        $dist = $settings->settings($company);
        $lastUser = isset($dist['last_assigned_user_id'])
            ? User::find($dist['last_assigned_user_id'])
            : null;

        return view('admin.lead-distribution.index', [
            'company' => $company,
            'enabled' => $settings->isEnabled($company),
            'members' => $settings->membersForForm($company),
            'unassignedCount' => $distribution->unassignedCount($company),
            'nextAssignee' => $distribution->previewNextAssignee($company),
            'lastRunAt' => $dist['last_run_at'] ?? null,
            'lastAssignedName' => $lastUser?->name,
            'intervalMinutes' => LeadDistributionSettingsService::INTERVAL_MINUTES,
        ]);
    }

    public function update(Request $request, LeadDistributionSettingsService $settings): RedirectResponse
    {
        $company = auth()->user()->company;
        abort_unless($company, 403);

        try {
            $settings->updateFromRequest($company, $request);
        } catch (\InvalidArgumentException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('lead-distribution.index')
            ->with('success', 'Lead distribution settings saved.');
    }

    public function runNow(LeadDistributionService $distribution): RedirectResponse
    {
        $company = auth()->user()->company;
        abort_unless($company, 403);

        if (! app(LeadDistributionSettingsService::class)->isEnabled($company)) {
            return back()->with('error', 'Enable lead distribution and save your team weights first.');
        }

        $result = $distribution->distributeForCompany($company);

        if ($result['assigned'] === 0 && $result['attempted'] === 0) {
            return back()->with('success', 'No unassigned leads to distribute right now.');
        }

        $msg = sprintf(
            'Distributed %d lead(s). %d skipped.',
            $result['assigned'],
            $result['skipped']
        );
        if ($result['next_name']) {
            $msg .= ' Next in rotation: '.$result['next_name'].'.';
        }

        return back()->with('success', $msg);
    }
}
