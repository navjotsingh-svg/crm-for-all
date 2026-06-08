<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\DataDistributionService;
use App\Services\DataDistributionSettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DataDistributionController extends Controller
{
    public function index(
        DataDistributionSettingsService $settings,
        DataDistributionService $distribution
    ): View {
        $company = auth()->user()->company;
        abort_unless($company, 403);

        $dist = $settings->settings($company);
        $lastUser = isset($dist['last_assigned_user_id'])
            ? User::find($dist['last_assigned_user_id'])
            : null;

        return view('admin.data-distribution.index', [
            'company' => $company,
            'enabled' => $settings->isEnabled($company),
            'members' => $settings->membersForForm($company),
            'unassignedCount' => $distribution->unassignedCount($company),
            'nextAssignee' => $distribution->previewNextAssignee($company),
            'lastRunAt' => $dist['last_run_at'] ?? null,
            'lastAssignedName' => $lastUser?->name,
            'intervalMinutes' => DataDistributionSettingsService::INTERVAL_MINUTES,
        ]);
    }

    public function update(Request $request, DataDistributionSettingsService $settings): RedirectResponse
    {
        $company = auth()->user()->company;
        abort_unless($company, 403);

        try {
            $settings->updateFromRequest($company, $request);
        } catch (\InvalidArgumentException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('data-distribution.index')
            ->with('success', 'Data distribution settings saved.');
    }

    public function runNow(DataDistributionService $distribution): RedirectResponse
    {
        $company = auth()->user()->company;
        abort_unless($company, 403);

        if (! app(DataDistributionSettingsService::class)->isEnabled($company)) {
            return back()->with('error', 'Enable data distribution and save your team weights first.');
        }

        $result = $distribution->distributeForCompany($company);

        if ($result['assigned'] === 0 && $result['attempted'] === 0) {
            return back()->with('success', 'No unassigned data rows to distribute right now.');
        }

        $msg = sprintf(
            'Distributed %d data row(s). %d skipped.',
            $result['assigned'],
            $result['skipped']
        );
        if ($result['next_name']) {
            $msg .= ' Next in rotation: '.$result['next_name'].'.';
        }

        return back()->with('success', $msg);
    }
}
