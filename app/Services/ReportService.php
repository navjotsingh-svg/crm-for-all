<?php

namespace App\Services;

use App\Models\FollowUp;
use App\Models\Lead;
use App\Models\LeadCall;
use App\Models\SiteVisit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function companyId(): ?int
    {
        return auth()->user()?->company_id;
    }

    public function companyTodayMetrics(?int $companyId = null): array
    {
        $companyId = $companyId ?? $this->companyId();
        $today = today();

        $callsBase = LeadCall::query()->whereDate('called_at', $today);
        if ($companyId) {
            $callsBase->where('company_id', $companyId);
        }

        $visitsBase = SiteVisit::query()->whereDate('visit_date', $today);
        if ($companyId) {
            $visitsBase->where('company_id', $companyId);
        }

        return [
            'calls' => (clone $callsBase)->where('call_type', '!=', 'whatsapp')->count(),
            'whatsapp' => (clone $callsBase)->where('call_type', 'whatsapp')->count(),
            'visits' => (clone $visitsBase)->count(),
            'visits_scheduled' => (clone $visitsBase)->where('status', 'scheduled')->count(),
            'visits_completed' => (clone $visitsBase)->where('status', 'completed')->count(),
        ];
    }

    public function analyticsOverview(?int $companyId = null, ?Carbon $from = null, ?Carbon $to = null): array
    {
        $companyId = $companyId ?? $this->companyId();
        $from = ($from ?? today()->subDays(29))->copy()->startOfDay();
        $to = ($to ?? today())->copy()->endOfDay();

        return [
            'from' => $from,
            'to' => $to,
            'today' => $this->companyTodayMetrics($companyId),
            'leads' => $this->leadReport($companyId),
            'trends' => $this->dailyTrends($companyId, $from, $to),
            'activity_period' => $this->activityTotals($companyId, $from, $to),
            'staff_comparison' => $this->staffComparisonChart($companyId, $from, $to),
        ];
    }

    public function dailyTrends(?int $companyId, Carbon $from, Carbon $to): array
    {
        $companyId = $companyId ?? $this->companyId();
        $fromDate = $from->toDateString();
        $toDate = $to->toDateString();
        $dumpIds = DB::table('dump_leads')->pluck('lead_id');

        $leadsByDay = (clone $this->leadsBaseQuery($companyId, $dumpIds))
            ->whereBetween('created_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $callsByDay = $this->callsBaseQuery($companyId)
            ->where('call_type', '!=', 'whatsapp')
            ->whereBetween('called_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->selectRaw('DATE(called_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $whatsappByDay = $this->callsBaseQuery($companyId)
            ->where('call_type', 'whatsapp')
            ->whereBetween('called_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()])
            ->selectRaw('DATE(called_at) as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $visitsByDay = $this->visitsBaseQuery($companyId)
            ->whereBetween('visit_date', [$fromDate, $toDate])
            ->selectRaw('visit_date as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $followUpsByDay = FollowUp::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->where('complete', true)
            ->whereBetween('follow_up_date', [$fromDate, $toDate])
            ->selectRaw('follow_up_date as day, COUNT(*) as total')
            ->groupBy('day')
            ->pluck('total', 'day');

        $labels = [];
        $leads = [];
        $calls = [];
        $whatsapp = [];
        $visits = [];
        $followUps = [];

        for ($d = $from->copy()->startOfDay(); $d->lte($to); $d->addDay()) {
            $key = $d->toDateString();
            $labels[] = $d->format('M d');
            $leads[] = (int) ($leadsByDay[$key] ?? 0);
            $calls[] = (int) ($callsByDay[$key] ?? 0);
            $whatsapp[] = (int) ($whatsappByDay[$key] ?? 0);
            $visits[] = (int) ($visitsByDay[$key] ?? 0);
            $followUps[] = (int) ($followUpsByDay[$key] ?? 0);
        }

        return compact('labels', 'leads', 'calls', 'whatsapp', 'visits', 'followUps');
    }

    public function activityTotals(?int $companyId, Carbon $from, Carbon $to): array
    {
        $companyId = $companyId ?? $this->companyId();
        $fromDate = $from->toDateString();
        $toDate = $to->toDateString();

        $callsBase = $this->callsBaseQuery($companyId)
            ->whereBetween('called_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()]);

        return [
            'calls' => (clone $callsBase)->where('call_type', '!=', 'whatsapp')->count(),
            'whatsapp' => (clone $callsBase)->where('call_type', 'whatsapp')->count(),
            'visits' => $this->visitsBaseQuery($companyId)
                ->whereBetween('visit_date', [$fromDate, $toDate])
                ->count(),
            'visits_completed' => $this->visitsBaseQuery($companyId)
                ->whereBetween('visit_date', [$fromDate, $toDate])
                ->where('status', 'completed')
                ->count(),
            'follow_ups_done' => FollowUp::query()
                ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
                ->where('complete', true)
                ->whereBetween('follow_up_date', [$fromDate, $toDate])
                ->count(),
        ];
    }

    public function staffComparisonChart(?int $companyId, Carbon $from, Carbon $to): array
    {
        $companyId = $companyId ?? $this->companyId();
        $staff = User::where('company_id', $companyId)
            ->where('role', 'staff')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $labels = [];
        $calls = [];
        $whatsapp = [];
        $visits = [];
        $followUps = [];

        foreach ($staff as $user) {
            $labels[] = $user->name;
            $calls[] = $this->callCount($user->id, $from, $to, 'phone');
            $whatsapp[] = $this->callCount($user->id, $from, $to, 'whatsapp');
            $visits[] = $this->visitCount($user->id, $from, $to);
            $followUps[] = $this->followUpCount($user->id, $from, $to, true);
        }

        return compact('labels', 'calls', 'whatsapp', 'visits', 'followUps');
    }

    public function leadReport(?int $companyId = null): array
    {
        $companyId = $companyId ?? $this->companyId();
        $base = Lead::query()->when($companyId, fn ($q) => $q->where('company_id', $companyId));

        $dumpIds = DB::table('dump_leads')->pluck('lead_id');
        $active = (clone $base)->whereNotIn('id', $dumpIds);

        return [
            'total' => (clone $active)->count(),
            'today' => (clone $active)->whereDate('created_at', today())->count(),
            'this_week' => (clone $active)->where('created_at', '>=', now()->startOfWeek())->count(),
            'this_month' => (clone $active)->where('created_at', '>=', now()->startOfMonth())->count(),
            'by_status' => (clone $active)->select('status', DB::raw('count(*) as total'))
                ->whereNotNull('status')
                ->groupBy('status')
                ->orderByDesc('total')
                ->get(),
            'by_source' => (clone $active)->select('source', DB::raw('count(*) as total'))
                ->whereNotNull('source')
                ->groupBy('source')
                ->orderByDesc('total')
                ->limit(10)
                ->get(),
            'by_project' => (clone $active)->select('project', DB::raw('count(*) as total'))
                ->whereNotNull('project')
                ->groupBy('project')
                ->orderByDesc('total')
                ->limit(10)
                ->get(),
            'by_stage' => (clone $active)->select('stage', DB::raw('count(*) as total'))
                ->whereNotNull('stage')
                ->groupBy('stage')
                ->orderByDesc('total')
                ->get(),
        ];
    }

    public function staffPerformance(?int $companyId = null, ?Carbon $from = null, ?Carbon $to = null): Collection
    {
        $companyId = $companyId ?? $this->companyId();
        $from = $from ?? today()->startOfMonth();
        $to = $to ?? today()->endOfDay();

        $staff = User::where('company_id', $companyId)
            ->where('role', 'staff')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $today = today();
        $tomorrow = today()->addDay();

        return $staff->map(function (User $user) use ($from, $to, $today, $tomorrow) {
            return [
                'user' => $user,
                'calls_today' => $this->callCount($user->id, $today, $today, 'phone'),
                'whatsapp_today' => $this->callCount($user->id, $today, $today, 'whatsapp'),
                'calls_period' => $this->callCount($user->id, $from, $to, 'phone'),
                'whatsapp_period' => $this->callCount($user->id, $from, $to, 'whatsapp'),
                'follow_ups_today' => $this->followUpCount($user->id, $today, $today, false),
                'follow_ups_tomorrow' => $this->followUpCount($user->id, $tomorrow, $tomorrow, false),
                'follow_ups_overdue' => $this->overdueFollowUps($user->id),
                'follow_ups_completed_period' => $this->followUpCount($user->id, $from, $to, true),
                'visits_today' => $this->visitCount($user->id, $today, $today),
                'visits_tomorrow' => $this->visitCount($user->id, $tomorrow, $tomorrow),
                'visits_scheduled' => SiteVisit::where('user_id', $user->id)
                    ->where('status', 'scheduled')
                    ->where('visit_date', '>=', $today)
                    ->count(),
                'visits_completed_period' => SiteVisit::where('user_id', $user->id)
                    ->where('status', 'completed')
                    ->whereBetween('visit_date', [$from->toDateString(), $to->toDateString()])
                    ->count(),
                'assigned_leads' => Lead::where('user_id', $user->id)->count(),
            ];
        });
    }

    public function staffDetail(User $user, ?Carbon $from = null, ?Carbon $to = null): array
    {
        $from = $from ?? today()->subDays(30);
        $to = $to ?? today()->endOfDay();
        $today = today();
        $tomorrow = today()->addDay();

        $summary = [
            'user' => $user,
            'calls_today' => $this->callCount($user->id, $today, $today, 'phone'),
            'whatsapp_today' => $this->callCount($user->id, $today, $today, 'whatsapp'),
            'calls_period' => $this->callCount($user->id, $from, $to, 'phone'),
            'whatsapp_period' => $this->callCount($user->id, $from, $to, 'whatsapp'),
            'follow_ups_today' => $this->followUpCount($user->id, $today, $today, false),
            'follow_ups_tomorrow' => $this->followUpCount($user->id, $tomorrow, $tomorrow, false),
            'follow_ups_overdue' => $this->overdueFollowUps($user->id),
            'follow_ups_completed_period' => $this->followUpCount($user->id, $from, $to, true),
            'visits_today' => $this->visitCount($user->id, $today, $today),
            'visits_tomorrow' => $this->visitCount($user->id, $tomorrow, $tomorrow),
            'visits_scheduled' => SiteVisit::where('user_id', $user->id)->where('status', 'scheduled')->where('visit_date', '>=', $today)->count(),
            'visits_completed_period' => SiteVisit::where('user_id', $user->id)->where('status', 'completed')->whereBetween('visit_date', [$from->toDateString(), $to->toDateString()])->count(),
            'assigned_leads' => Lead::where('user_id', $user->id)->count(),
        ];

        return [
            'summary' => $summary,
            'recent_calls' => LeadCall::with('lead')
                ->where('user_id', $user->id)
                ->whereBetween('called_at', [$from->startOfDay(), $to->endOfDay()])
                ->latest('called_at')
                ->limit(20)
                ->get(),
            'upcoming_follow_ups' => FollowUp::with('lead')
                ->where('user_id', $user->id)
                ->where('complete', false)
                ->whereDate('follow_up_date', '>=', today())
                ->orderBy('follow_up_date')
                ->limit(20)
                ->get(),
            'upcoming_visits' => SiteVisit::with('lead')
                ->where('user_id', $user->id)
                ->where('status', 'scheduled')
                ->whereDate('visit_date', '>=', today())
                ->orderBy('visit_date')
                ->limit(20)
                ->get(),
            'period_visits' => SiteVisit::with('lead')
                ->where('user_id', $user->id)
                ->whereBetween('visit_date', [$from->toDateString(), $to->toDateString()])
                ->orderByDesc('visit_date')
                ->orderBy('visit_time')
                ->get(),
        ];
    }

    /**
     * Pending follow-ups and site visits for the company dashboard (today + tomorrow).
     */
    public function dashboardSchedule(?int $companyId = null): array
    {
        $companyId = $companyId ?? $this->companyId();
        $dumpIds = DB::table('dump_leads')->pluck('lead_id');
        $today = today();
        $tomorrow = today()->addDay();

        $followUpBase = FollowUp::with(['lead.user', 'user'])
            ->where('complete', false)
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->whereHas('lead', function ($q) use ($dumpIds) {
                if ($dumpIds->isNotEmpty()) {
                    $q->whereNotIn('id', $dumpIds);
                }
            });

        $visitBase = SiteVisit::with(['lead.user', 'user'])
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->whereHas('lead', function ($q) use ($dumpIds) {
                if ($dumpIds->isNotEmpty()) {
                    $q->whereNotIn('id', $dumpIds);
                }
            });

        return [
            'dates' => [
                'today' => $today,
                'tomorrow' => $tomorrow,
            ],
            'today' => [
                'follow_ups' => (clone $followUpBase)
                    ->whereDate('follow_up_date', '<=', $today)
                    ->orderBy('follow_up_date')
                    ->get(),
                'visits' => (clone $visitBase)
                    ->whereDate('visit_date', $today)
                    ->orderByRaw('visit_time IS NULL')
                    ->orderBy('visit_time')
                    ->get(),
            ],
            'tomorrow' => [
                'follow_ups' => (clone $followUpBase)
                    ->whereDate('follow_up_date', $tomorrow)
                    ->orderBy('follow_up_date')
                    ->get(),
                'visits' => (clone $visitBase)
                    ->whereDate('visit_date', $tomorrow)
                    ->orderByRaw('visit_time IS NULL')
                    ->orderBy('visit_time')
                    ->get(),
            ],
        ];
    }

    public function myActivity(User $user): array
    {
        $today = today();
        $tomorrow = today()->addDay();

        return [
            'calls_today' => LeadCall::with('lead')->where('user_id', $user->id)
                ->whereDate('called_at', $today)
                ->where('call_type', '!=', 'whatsapp')
                ->latest('called_at')->get(),
            'whatsapp_today' => LeadCall::with('lead')->where('user_id', $user->id)
                ->whereDate('called_at', $today)
                ->where('call_type', 'whatsapp')
                ->latest('called_at')->get(),
            'follow_ups_today' => FollowUp::with('lead')->where('user_id', $user->id)
                ->where('complete', false)->whereDate('follow_up_date', $today)->get(),
            'follow_ups_tomorrow' => FollowUp::with('lead')->where('user_id', $user->id)
                ->where('complete', false)->whereDate('follow_up_date', $tomorrow)->get(),
            'visits_today' => SiteVisit::with('lead')->where('user_id', $user->id)
                ->whereDate('visit_date', $today)->orderBy('visit_time')->get(),
            'visits_tomorrow' => SiteVisit::with('lead')->where('user_id', $user->id)
                ->whereDate('visit_date', $tomorrow)->orderBy('visit_time')->get(),
            'overdue_follow_ups' => FollowUp::with('lead')->where('user_id', $user->id)
                ->where('complete', false)->whereDate('follow_up_date', '<', $today)->get(),
        ];
    }

    private function leadsBaseQuery(?int $companyId, $dumpIds)
    {
        return Lead::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->whereNotIn('id', $dumpIds);
    }

    private function callsBaseQuery(?int $companyId)
    {
        return LeadCall::query()->when($companyId, fn ($q) => $q->where('company_id', $companyId));
    }

    private function visitsBaseQuery(?int $companyId)
    {
        return SiteVisit::query()->when($companyId, fn ($q) => $q->where('company_id', $companyId));
    }

    private function callCount(int $userId, Carbon $from, Carbon $to, ?string $channel = null): int
    {
        $query = LeadCall::where('user_id', $userId)
            ->whereBetween('called_at', [$from->copy()->startOfDay(), $to->copy()->endOfDay()]);

        if ($channel === 'whatsapp') {
            $query->where('call_type', 'whatsapp');
        } elseif ($channel === 'phone') {
            $query->where('call_type', '!=', 'whatsapp');
        }

        return $query->count();
    }

    private function followUpCount(int $userId, Carbon $from, Carbon $to, bool $completed): int
    {
        return FollowUp::where('user_id', $userId)
            ->where('complete', $completed)
            ->whereBetween('follow_up_date', [$from->toDateString(), $to->toDateString()])
            ->count();
    }

    private function overdueFollowUps(int $userId): int
    {
        return FollowUp::where('user_id', $userId)
            ->where('complete', false)
            ->whereDate('follow_up_date', '<', today())
            ->count();
    }

    private function visitCount(int $userId, Carbon $from, Carbon $to): int
    {
        return SiteVisit::where('user_id', $userId)
            ->whereBetween('visit_date', [$from->toDateString(), $to->toDateString()])
            ->count();
    }
}
