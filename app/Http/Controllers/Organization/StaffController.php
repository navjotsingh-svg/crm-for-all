<?php

namespace App\Http\Controllers\Organization;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use App\Services\StaffService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(Company $company): View
    {
        $this->authorizeCompany($company);

        return view('organization.staff.index', [
            'company' => $company,
            'staffMembers' => app(StaffService::class)->staffForCompany($company),
            'organization' => auth()->user()->organization,
        ]);
    }

    public function create(Company $company): View
    {
        $this->authorizeCompany($company);

        return view('organization.staff.create', [
            'company' => $company,
            'canAdd' => app(StaffService::class)->canAddStaff($company),
        ]);
    }

    public function store(Request $request, Company $company, StaffService $staffService): RedirectResponse
    {
        $this->authorizeCompany($company);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'nullable|string|min:8',
            'generate_password' => 'sometimes|boolean',
            'send_credentials_email' => 'sometimes|boolean',
            'staff_level' => 'nullable|in:'.implode(',', array_keys(config('staff.levels', ['agent' => '', 'senior' => '']))),
        ]);

        try {
            $user = $staffService->createStaff($company, $request->all());
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        $message = 'Staff member added.';
        if ($request->boolean('send_credentials_email')) {
            $message .= ! empty($user->credentialsEmailSent)
                ? ' Login details were sent by email.'
                : ' Could not send login email — share credentials manually.';
        }

        return redirect()
            ->route('organization.companies.staff.index', $company)
            ->with('success', $message);
    }

    public function edit(Company $company, User $staff): View
    {
        $this->authorizeCompany($company);
        $this->authorizeStaff($company, $staff);

        return view('organization.staff.edit', compact('company', 'staff'));
    }

    public function update(Request $request, Company $company, User $staff, StaffService $staffService): RedirectResponse
    {
        $this->authorizeCompany($company);
        $this->authorizeStaff($company, $staff);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$staff->id,
            'password' => 'nullable|string|min:8',
            'send_credentials_email' => 'sometimes|boolean',
            'is_active' => 'boolean',
            'staff_level' => 'nullable|in:'.implode(',', array_keys(config('staff.levels', ['agent' => '', 'senior' => '']))),
        ]);

        $staff = $staffService->updateStaff($staff, array_merge($request->all(), [
            'is_active' => $request->boolean('is_active'),
        ]));

        $message = 'Staff updated.';
        if ($request->filled('password') && $request->boolean('send_credentials_email')) {
            $message .= ! empty($staff->credentialsEmailSent)
                ? ' New login details were sent by email.'
                : ' Could not send login email.';
        }

        return redirect()
            ->route('organization.companies.staff.index', $company)
            ->with('success', $message);
    }

    private function authorizeCompany(Company $company): void
    {
        if ($company->organization_id !== auth()->user()->organization_id) {
            abort(403);
        }
    }

    private function authorizeStaff(Company $company, User $staff): void
    {
        if ($staff->company_id !== $company->id || $staff->role !== 'staff') {
            abort(404);
        }
    }
}
