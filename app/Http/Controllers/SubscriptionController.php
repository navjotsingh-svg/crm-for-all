<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Plan;
use App\Services\PlanLimitService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function expired(): View
    {
        return view('subscription.expired', [
            'company' => auth()->user()?->company,
            'appName' => config('saas.name'),
        ]);
    }

    public function organizationBillingIndex(): View
    {
        $companies = Company::with('plan')
            ->withCount(['users as staff_count' => fn ($q) => $q->where('role', 'staff')])
            ->where('organization_id', auth()->user()->organization_id)
            ->orderBy('name')
            ->get();

        return view('organization.billing.index', [
            'companies' => $companies,
            'organization' => auth()->user()->organization,
        ]);
    }

    public function organizationCompanyBilling(Company $company, PlanLimitService $limits): View
    {
        $this->authorizeOrganizationCompany($company);

        return view('subscription.billing', [
            'company' => $company,
            'plan' => $company->plan,
            'usage' => $limits->usage($company),
            'plans' => Plan::active()->get(),
            'billingBackUrl' => route('organization.billing.index'),
        ]);
    }

    private function authorizeOrganizationCompany(Company $company): void
    {
        if ($company->organization_id !== auth()->user()->organization_id) {
            abort(403);
        }
    }
}
