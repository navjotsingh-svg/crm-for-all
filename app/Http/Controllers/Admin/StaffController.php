<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\PlanLimitService;
use App\Services\RazorpayService;
use App\Services\StaffService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(Request $request, StaffService $staffService, PlanLimitService $limits): View
    {
        $company = auth()->user()->company;
        $roles = $limits->staffSeatRoles();

        $query = User::where('company_id', $company->id)->whereIn('role', $roles);

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%');
            });
        }

        if ($request->filled('active')) {
            $query->where('is_active', (int) $request->input('active'));
        }

        $staffMembers = $query->orderBy('name')->get();
        $usage = $limits->usage($company);

        $staffDataCounts = [];
        foreach ($staffMembers as $member) {
            $staffDataCounts[$member->id] = $staffService->staffDataCounts($member);
        }

        return view('admin.staff.index', [
            'company' => $company,
            'staffMembers' => $staffMembers,
            'staffDataCounts' => $staffDataCounts,
            'canAdd' => $staffService->canAddStaff($company),
            'needsSeatPayment' => $staffService->needsSeatPayment($company),
            'seatPrice' => $limits->extraSeatPrice($company),
            'seatsNeeded' => max(1, $limits->extraSeatsNeeded($company) ?: 1),
            'usage' => $usage,
            'razorpayConfigured' => app(RazorpayService::class)->isConfigured(),
            'stats' => [
                'total' => $usage['users'],
                'active' => $usage['active_users'],
            ],
        ]);
    }

    public function create(StaffService $staffService, PlanLimitService $limits): View
    {
        $company = auth()->user()->company;
        $usage = $limits->usage($company);

        return view('admin.staff.create', [
            'company' => $company,
            'canAdd' => $staffService->canAddStaff($company),
            'needsSeatPayment' => $staffService->needsSeatPayment($company),
            'seatPrice' => $limits->extraSeatPrice($company),
            'seatsNeeded' => max(1, $limits->extraSeatsNeeded($company) ?: 1),
            'usage' => $usage,
            'razorpayConfigured' => app(RazorpayService::class)->isConfigured(),
        ]);
    }

    public function store(Request $request, StaffService $staffService): RedirectResponse
    {
        $company = auth()->user()->company;

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'nullable|string|min:8',
            'generate_password' => 'sometimes|boolean',
            'send_credentials_email' => 'sometimes|boolean',
            'role' => 'required|in:staff,sales_manager',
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
                : ' Could not send login email — share credentials manually or check mail settings.';
        }

        return redirect()->route('staff.index')->with('success', $message);
    }

    public function edit(User $staff): View
    {
        $this->authorizeStaff($staff);

        return view('admin.staff.edit', [
            'staff' => $staff,
            'company' => auth()->user()->company,
        ]);
    }

    public function update(Request $request, User $staff, StaffService $staffService): RedirectResponse
    {
        $this->authorizeStaff($staff);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$staff->id,
            'password' => 'nullable|string|min:8',
            'send_credentials_email' => 'sometimes|boolean',
            'is_active' => 'boolean',
            'role' => 'required|in:staff,sales_manager',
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

        return redirect()->route('staff.index')->with('success', $message);
    }

    public function destroy(Request $request, User $staff, StaffService $staffService): RedirectResponse
    {
        $this->authorizeStaff($staff);

        $company = auth()->user()->company;
        $roles = app(PlanLimitService::class)->staffSeatRoles();

        $request->validate([
            'transfer_to' => ['required', 'integer', 'exists:users,id'],
        ]);

        $transferTo = User::where('company_id', $company->id)
            ->whereIn('role', $roles)
            ->where('id', $request->integer('transfer_to'))
            ->firstOrFail();

        try {
            $staffService->deleteWithTransfer($staff, $transferTo);
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('staff.index')
            ->with('success', 'Staff member removed. Their data was transferred to '.$transferTo->name.'.');
    }

    private function authorizeStaff(User $staff): void
    {
        if ($staff->company_id !== auth()->user()->company_id || ! in_array($staff->role, ['staff', 'sales_manager'], true)) {
            abort(404);
        }
    }
}
