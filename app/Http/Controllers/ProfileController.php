<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use App\Models\Lead;
use App\Models\FollowUp;
use App\Models\DumpLead;
use App\Models\Project;
use App\Models\Status;
use App\Models\User;
use App\Services\AiFollowUpSchedulerService;
use App\Services\DataDistributionService;
use App\Services\DataDistributionSettingsService;
use App\Services\LeadDistributionService;
use App\Services\LeadDistributionSettingsService;
use App\Services\LeadService;
use App\Services\LeadTaskService;
use App\Services\ReportService;
use Carbon\Carbon;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function companyDashboard(Request $request)
    {
        $isAdmin = auth()->user()->role === 'admin';
        $data = $isAdmin
            ? $this->adminDashboardData()
            : $this->staffDashboardData();

        if ($this->isDashboardPartialRequest($request)) {
            return view(
                $isAdmin ? 'partials.dashboard-admin-body' : 'partials.dashboard-staff-body',
                $data
            );
        }

        return view($isAdmin ? 'admin.dashboard' : 'staff.dashboard', $data);
    }

    private function isDashboardPartialRequest(Request $request): bool
    {
        return $request->header('X-Dashboard-Refresh') === '1'
            || $request->ajax()
            || $request->boolean('partial');
    }

    private function staffDashboardData(): array
    {
        $dumpIds = DumpLead::pluck('lead_id');
            $totalLeads = Lead::where('user_id', Auth::id())->whereNotIn('id', function ($q) {
                $q->select('lead_id')->from('dump_leads');
            })->count();

            $todayLeads = Lead::where('user_id', Auth::id())->whereDate('created_at', Carbon::today())
                ->whereNotIn('id', function ($q) {
                $q->select('lead_id')->from('dump_leads');
            })->count();

            $todayFollowUps = FollowUp::whereDate('follow_up_date', '<=', today())
            ->where('complete', 0)
            ->whereHas('lead', function ($q) {
                $q->where('user_id', auth()->id())
                ->whereNotIn('id', function ($sub) {
                    $sub->select('lead_id')->from('dump_leads');
                });
            })->count();

            $projects = Project::withCount(['leads as leads_count' => function ($q) {
                $q->where('user_id', Auth::id())
                ->whereNotIn('id', function ($sub) {
                    $sub->select('lead_id')->from('dump_leads');
                });
            }])->get();

            $status = Status::withCount(['leads as leads_count' => function ($q) {
                $q->where('user_id', Auth::id())
                ->whereNotIn('id', function ($sub) {
                    $sub->select('lead_id')->from('dump_leads');
                });
            }])->get();
            $reportService = app(ReportService::class);
            $activity = $reportService->myActivity(auth()->user());
            $companyId = auth()->user()->company_id;
            $staffUserId = auth()->id();
            $dashboardSchedule = $reportService->dashboardSchedule($companyId, $staffUserId);
            $dashboardCalendar = $reportService->dashboardCalendarWeek($companyId, 14, $staffUserId);

            $leadService = app(LeadService::class);
            $myDataQuery = Lead::query()
                ->where('user_id', $staffUserId)
                ->whereIn('id', $dumpIds)
                ->when($companyId, fn ($q) => $q->where('company_id', $companyId));
            $myDataCount = (clone $myDataQuery)->count();
            $myDataInterested = (clone $myDataQuery)
                ->whereIn('status', $leadService->dataConvertibleStatuses())
                ->count();
            $myDataNew = (clone $myDataQuery)
                ->where('status', $leadService->defaultDataStatus())
                ->count();

            $dashboardTasks = app(LeadTaskService::class)->dashboardSummary(auth()->user());

            $aiScheduler = app(AiFollowUpSchedulerService::class);
            $aiFollowUpSuggestions = $aiScheduler->suggestions($companyId, $staffUserId);
            $aiFollowUpSummary = $aiScheduler->summary($aiFollowUpSuggestions);

            return compact(
                'totalLeads',
                'todayLeads',
                'todayFollowUps',
                'projects',
                'status',
                'activity',
                'dashboardSchedule',
                'dashboardCalendar',
                'myDataCount',
                'myDataInterested',
                'myDataNew',
                'dashboardTasks',
                'aiFollowUpSuggestions',
                'aiFollowUpSummary'
            );
    }

    private function adminDashboardData(): array
    {
        $dumpIds = DumpLead::pluck('lead_id');
        $companyId = auth()->user()->company_id;
            //$todayFollowUps = FollowUp::whereDate('follow_up_date', today())->count();
            $todayFollowUps = FollowUp::whereDate('follow_up_date', '<=', today())
                ->where('complete', 0)
                ->whereHas('lead', function ($q) use ($dumpIds) {
                    $q->whereNotIn('id', $dumpIds);
                })->count();
            $totalLeads = Lead::whereNotIn('id', $dumpIds)->count();
            $todayLeads = Lead::whereDate('created_at', Carbon::today())
                ->whereNotIn('id', $dumpIds)
                ->count();
            $dataPoolCount = Lead::query()
                ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
                ->whereIn('id', $dumpIds)
                ->count();
            $projects = Project::withCount(['leads as leads_count' => function ($q) use ($dumpIds) {
                $q->whereNotIn('id', $dumpIds);
            }])->get();
            $status = Status::withCount(['leads as leads_count' => function ($q) use ($dumpIds) {
                $q->whereNotIn('id', $dumpIds);
            }])->get();

            $staffCount = User::where('company_id', auth()->user()->company_id)
                ->where('role', 'staff')
                ->where('is_active', true)
                ->count();

            $reportService = app(ReportService::class);
            $leadStats = $reportService->leadReport($companyId);
            $staffStats = $reportService->staffPerformance($companyId, today()->startOfWeek(), today());
            $todayMetrics = $reportService->companyTodayMetrics($companyId);
            $activityCounts = $reportService->companyActivityCounts($companyId);
            $teamToday = [
                'calls' => $activityCounts['calls'],
                'whatsapp' => $activityCounts['whatsapp'],
                'follow_ups' => $activityCounts['follow_ups'],
                'visits' => $activityCounts['visits'],
            ];
            $reportTotals = [
                'calls_today' => $activityCounts['calls'],
                'whatsapp_today' => $activityCounts['whatsapp'],
                'follow_ups_today' => $activityCounts['follow_ups'],
                'follow_ups_tomorrow' => $staffStats->sum('follow_ups_tomorrow'),
                'follow_ups_overdue' => $activityCounts['overdue'],
                'visits_today' => $activityCounts['visits'],
                'visits_tomorrow' => $staffStats->sum('visits_tomorrow'),
            ];
            $unassignedLeads = Lead::whereNotIn('id', $dumpIds)->whereNull('user_id')->count();
            $statusMax = $status->max('leads_count') ?: 1;

            $company = auth()->user()->company;
            $distributionSettings = $company ? app(LeadDistributionSettingsService::class) : null;
            $distributionService = $company ? app(LeadDistributionService::class) : null;
            $leadDistribution = [
                'enabled' => $company && $distributionSettings->isEnabled($company),
                'unassigned' => $unassignedLeads,
                'next' => $company ? $distributionService->previewNextAssignee($company) : null,
                'last_run' => $company ? ($distributionSettings->settings($company)['last_run_at'] ?? null) : null,
                'interval' => LeadDistributionSettingsService::INTERVAL_MINUTES,
            ];

            $dataDistributionSettings = $company ? app(DataDistributionSettingsService::class) : null;
            $dataDistributionService = $company ? app(DataDistributionService::class) : null;
            $dataDistribution = [
                'enabled' => $company && $dataDistributionSettings->isEnabled($company),
                'unassigned' => $company ? $dataDistributionService->unassignedCount($company) : 0,
                'next' => $company ? $dataDistributionService->previewNextAssignee($company) : null,
                'last_run' => $company ? ($dataDistributionSettings->settings($company)['last_run_at'] ?? null) : null,
                'interval' => DataDistributionSettingsService::INTERVAL_MINUTES,
            ];

            $dashboardSchedule = $reportService->dashboardSchedule($companyId);
            $dashboardCalendar = $reportService->dashboardCalendarWeek($companyId);
            $bestCallingHours = $reportService->bestCallingHours($companyId);
            $dashboardTasks = app(LeadTaskService::class)->dashboardSummary(auth()->user());

            $aiScheduler = app(AiFollowUpSchedulerService::class);
            $aiFollowUpSuggestions = $aiScheduler->suggestions($companyId);
            $aiFollowUpSummary = $aiScheduler->summary($aiFollowUpSuggestions);

            return compact(
                'totalLeads',
                'todayLeads',
                'todayFollowUps',
                'dataPoolCount',
                'projects',
                'status',
                'staffCount',
                'teamToday',
                'todayMetrics',
                'leadStats',
                'staffStats',
                'reportTotals',
                'unassignedLeads',
                'statusMax',
                'leadDistribution',
                'dataDistribution',
                'dashboardSchedule',
                'dashboardCalendar',
                'bestCallingHours',
                'dashboardTasks',
                'aiFollowUpSuggestions',
                'aiFollowUpSummary'
            );
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
