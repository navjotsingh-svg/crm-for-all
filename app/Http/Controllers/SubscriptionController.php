<?php

namespace App\Http\Controllers;

use App\Models\Company;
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

}
