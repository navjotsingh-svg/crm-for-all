<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\LeadScoreService;
use App\Services\ReportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request, ReportService $reports): View
    {
        $companyId = auth()->user()->company_id;
        $from = $request->filled('from') ? Carbon::parse($request->from) : today()->subDays(29);
        $to = $request->filled('to') ? Carbon::parse($request->to) : today();

        if ($from->gt($to)) {
            [$from, $to] = [$to, $from];
        }

        $analytics = $reports->analyticsOverview($companyId, $from, $to);
        $staffStats = $reports->staffPerformance($companyId, $from, $to);

        return view('reports.index', [
            'analytics' => $analytics,
            'leadStats' => $analytics['leads'],
            'staffStats' => $staffStats,
            'from' => $from->format('Y-m-d'),
            'to' => $to->format('Y-m-d'),
            'totals' => array_merge($analytics['today'], [
                'follow_ups_today' => $staffStats->sum('follow_ups_today'),
                'follow_ups_tomorrow' => $staffStats->sum('follow_ups_tomorrow'),
                'visits_tomorrow' => $staffStats->sum('visits_tomorrow'),
            ]),
            'activityPeriod' => $analytics['activity_period'],
        ]);
    }

    public function leads(ReportService $reports): View
    {
        return view('reports.leads', [
            'stats' => $reports->leadReport(),
        ]);
    }

    public function platforms(Request $request, LeadScoreService $scoring): View
    {
        $companyId = auth()->user()->company_id;
        $from = $request->filled('from') ? Carbon::parse($request->from) : today()->subMonths(3);
        $to = $request->filled('to') ? Carbon::parse($request->to) : today();

        if ($from->gt($to)) {
            [$from, $to] = [$to, $from];
        }

        $platforms = $scoring->platformQualityReport($companyId, $from, $to->endOfDay());
        $wonStatuses = config('lead_scoring.won_statuses', []);

        return view('reports.platforms', [
            'platforms' => $platforms,
            'from' => $from->format('Y-m-d'),
            'to' => $to->format('Y-m-d'),
            'wonStatuses' => $wonStatuses,
        ]);
    }

    public function staff(Request $request, ReportService $reports): View
    {
        $companyId = auth()->user()->company_id;
        $from = $request->filled('from') ? Carbon::parse($request->from) : today()->startOfMonth();
        $to = $request->filled('to') ? Carbon::parse($request->to) : today();

        if ($from->gt($to)) {
            [$from, $to] = [$to, $from];
        }

        $staffStats = $reports->staffPerformance($companyId, $from, $to);

        return view('reports.staff', [
            'staffStats' => $staffStats,
            'staffChart' => $reports->staffComparisonChart($companyId, $from, $to),
            'periodTotals' => [
                'staff_count' => $staffStats->count(),
                'calls' => $staffStats->sum('calls_period'),
                'whatsapp' => $staffStats->sum('whatsapp_period'),
                'visits_done' => $staffStats->sum('visits_completed_period'),
                'follow_ups_done' => $staffStats->sum('follow_ups_completed_period'),
                'assigned_leads' => $staffStats->sum('assigned_leads'),
                'overdue' => $staffStats->sum('follow_ups_overdue'),
            ],
            'from' => $from->format('Y-m-d'),
            'to' => $to->format('Y-m-d'),
        ]);
    }

    public function activityToday(Request $request, ReportService $reports): View
    {
        $companyId = auth()->user()->company_id;
        $activity = $reports->teamActivityToday($companyId);

        $typeMap = [
            'calls' => ['key' => 'calls_today', 'label' => 'Calls today'],
            'whatsapp' => ['key' => 'whatsapp_today', 'label' => 'WhatsApp today'],
            'follow_ups' => ['key' => 'follow_ups_today', 'label' => 'Follow-ups today'],
            'visits' => ['key' => 'visits_today', 'label' => 'Site visits today'],
            'overdue' => ['key' => 'overdue_follow_ups', 'label' => 'Overdue follow-ups'],
        ];

        $type = $request->query('type', 'calls');
        if (! isset($typeMap[$type])) {
            $type = 'calls';
        }

        $counts = $reports->companyActivityCounts($companyId);

        return view('reports.activity-today', [
            'type' => $type,
            'typeMap' => $typeMap,
            'counts' => $counts,
            'items' => $activity[$typeMap[$type]['key']],
            'title' => $typeMap[$type]['label'],
        ]);
    }

    public function staffShow(User $staff, Request $request, ReportService $reports): View
    {
        if ($staff->company_id !== auth()->user()->company_id || $staff->role !== 'staff') {
            abort(404);
        }

        $from = $request->filled('from') ? Carbon::parse($request->from) : today()->subDays(30);
        $to = $request->filled('to') ? Carbon::parse($request->to) : today();

        if ($from->gt($to)) {
            [$from, $to] = [$to, $from];
        }

        return view('reports.staff-show', [
            'staff' => $staff,
            'detail' => $reports->staffDetail($staff, $from, $to),
            'from' => $from->format('Y-m-d'),
            'to' => $to->format('Y-m-d'),
        ]);
    }
}
