<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $organization = auth()->user()->organization;

        $companyIds = Company::where('organization_id', $organization->id)->pluck('id');

        return view('organization.dashboard', [
            'organization' => $organization,
            'stats' => [
                'companies' => $companyIds->count(),
                'companies_remaining' => max(0, $organization->max_companies - $companyIds->count()),
                'staff' => User::whereIn('company_id', $companyIds)->where('role', 'staff')->count(),
                'active_staff' => User::whereIn('company_id', $companyIds)->where('role', 'staff')->where('is_active', true)->count(),
            ],
            'recentCompanies' => Company::with('plan')
                ->withCount(['users as staff_count' => fn ($q) => $q->where('role', 'staff')])
                ->where('organization_id', $organization->id)
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }
}
