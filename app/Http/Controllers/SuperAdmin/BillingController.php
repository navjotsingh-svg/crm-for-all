<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\PlanPayment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BillingController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $planId = $request->integer('plan_id') ?: null;
        $search = trim($request->string('q')->toString());
        $from = $request->date('from');
        $to = $request->date('to');

        $baseQuery = PlanPayment::query()
            ->with(['company', 'plan', 'user']);

        if ($status && in_array($status, ['paid', 'pending', 'failed'], true)) {
            $baseQuery->where('status', $status);
        }

        if ($planId) {
            $baseQuery->where('plan_id', $planId);
        }

        if ($search !== '') {
            $baseQuery->whereHas('company', function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%');
            });
        }

        if ($from) {
            $baseQuery->whereDate('created_at', '>=', $from);
        }

        if ($to) {
            $baseQuery->whereDate('created_at', '<=', $to);
        }

        $payments = (clone $baseQuery)
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $paidScope = PlanPayment::query()->where('status', PlanPayment::STATUS_PAID);

        $stats = [
            'total_revenue' => (clone $paidScope)->sum('amount'),
            'revenue_month' => (clone $paidScope)->where('paid_at', '>=', now()->startOfMonth())->sum('amount'),
            'revenue_year' => (clone $paidScope)->where('paid_at', '>=', now()->startOfYear())->sum('amount'),
            'paid_count' => PlanPayment::where('status', PlanPayment::STATUS_PAID)->count(),
            'pending_count' => PlanPayment::where('status', PlanPayment::STATUS_PENDING)->count(),
            'failed_count' => PlanPayment::where('status', PlanPayment::STATUS_FAILED)->count(),
            'filtered_total' => (clone $baseQuery)->where('status', PlanPayment::STATUS_PAID)->sum('amount'),
        ];

        $stats['avg_transaction'] = $stats['paid_count'] > 0
            ? round($stats['total_revenue'] / $stats['paid_count'], 2)
            : 0;

        $revenueByPlan = PlanPayment::query()
            ->selectRaw('plan_id, sum(amount) as revenue, count(*) as payments')
            ->where('status', PlanPayment::STATUS_PAID)
            ->groupBy('plan_id')
            ->orderByDesc('revenue')
            ->with('plan')
            ->get();

        $maxPlanRevenue = max(1, (float) $revenueByPlan->max('revenue'));

        return view('superadmin.billing.index', [
            'payments' => $payments,
            'stats' => $stats,
            'revenueByPlan' => $revenueByPlan,
            'maxPlanRevenue' => $maxPlanRevenue,
            'plans' => Plan::orderBy('sort_order')->get(),
            'filters' => [
                'status' => $status,
                'plan_id' => $planId,
                'q' => $search,
                'from' => $from?->format('Y-m-d'),
                'to' => $to?->format('Y-m-d'),
            ],
        ]);
    }
}
