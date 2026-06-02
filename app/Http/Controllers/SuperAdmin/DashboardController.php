<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Lead;
use App\Models\Organization;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $tenantsThisMonth = Company::where('created_at', '>=', now()->startOfMonth())->count();

        $subscriptionBreakdown = Company::query()
            ->select('subscription_status', DB::raw('count(*) as total'))
            ->groupBy('subscription_status')
            ->orderByDesc('total')
            ->get();

        return view('superadmin.dashboard', [
            'stats' => [
                'tenants' => Company::count(),
                'active_tenants' => Company::where('is_active', true)->count(),
                'inactive_tenants' => Company::where('is_active', false)->count(),
                'tenants_this_month' => $tenantsThisMonth,
                'users' => User::where('role', '!=', 'super_admin')->count(),
                'admins' => User::where('role', 'admin')->count(),
                'staff' => User::where('role', 'staff')->count(),
                'leads' => Lead::withoutGlobalScopes()->count(),
                'plans' => Plan::count(),
                'organizations' => Organization::count(),
            ],
            'subscriptionBreakdown' => $subscriptionBreakdown,
            'plansByUsage' => Plan::withCount('companies')
                ->orderByDesc('companies_count')
                ->take(6)
                ->get(),
            'recentTenants' => Company::with('plan')
                ->withCount(['users', 'leads'])
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }
}
