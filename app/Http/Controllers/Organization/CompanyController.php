<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Plan;
use App\Services\IndustryService;
use App\Services\OrganizationCompanyService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CompanyController extends Controller
{
    public function index(): View
    {
        $companies = Company::with('plan')
            ->withCount(['users as staff_count' => fn ($q) => $q->where('role', 'staff')])
            ->where('organization_id', auth()->user()->organization_id)
            ->latest()
            ->paginate(15);

        return view('organization.companies.index', [
            'companies' => $companies,
            'organization' => auth()->user()->organization,
        ]);
    }

    public function create(IndustryService $industries): View
    {
        $organization = auth()->user()->organization;

        return view('organization.companies.create', [
            'organization' => $organization,
            'plans' => Plan::active()->get(),
            'canAdd' => $organization->canAddCompany(),
            'industries' => $industries->allProfiles(),
            'defaultIndustry' => $industries->defaultKey(),
        ]);
    }

    public function store(Request $request, OrganizationCompanyService $service, IndustryService $industries): RedirectResponse
    {
        $organization = auth()->user()->organization;

        if (! $organization->canAddCompany()) {
            return back()->with('error', 'You have reached the maximum number of company accounts for your organization.');
        }

        $request->validate([
            'company_name' => 'required|string|max:255',
            'industry' => ['required', 'string', Rule::in($industries->validKeys())],
            'company_email' => 'nullable|email',
            'company_phone' => 'nullable|string|max:30',
            'plan_slug' => 'nullable|exists:plans,slug',
            'admin_name' => 'nullable|string|max:255',
            'admin_email' => 'required|email|unique:users,email',
            'admin_password' => 'nullable|string|min:8',
            'generate_password' => 'sometimes|boolean',
            'send_credentials_email' => 'sometimes|boolean',
        ]);

        $company = $service->createCompany($organization, $request->all());

        $message = 'Company account created.';
        if ($request->boolean('send_credentials_email')) {
            $message .= ! empty($company->adminCredentialsEmailSent)
                ? ' Login details were sent to '.$request->admin_email.'.'
                : ' Could not send login email — please share credentials manually or check mail settings.';
        }

        return redirect()
            ->route('organization.companies.show', $company)
            ->with('success', $message);
    }

    public function show(Company $company): View
    {
        $this->authorizeCompany($company);

        $company->load(['plan', 'users' => fn ($q) => $q->whereIn('role', ['admin', 'staff'])]);

        return view('organization.companies.show', compact('company'));
    }

    private function authorizeCompany(Company $company): void
    {
        if ($company->organization_id !== auth()->user()->organization_id) {
            abort(403);
        }
    }
}
