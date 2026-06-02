<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\StaffService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(Request $request, StaffService $staffService): View
    {
        $company = auth()->user()->company;

        $query = User::where('company_id', $company->id)
            ->whereIn('role', ['staff', 'sales_manager']);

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

        $stats = [
            'total' => User::where('company_id', $company->id)->whereIn('role', ['staff', 'sales_manager'])->count(),
            'active' => User::where('company_id', $company->id)->whereIn('role', ['staff', 'sales_manager'])->where('is_active', true)->count(),
        ];

        return view('admin.staff.index', [
            'company' => $company,
            'staffMembers' => $staffMembers,
            'canAdd' => $staffService->canAddStaff($company),
            'stats' => $stats,
        ]);
    }

    public function create(StaffService $staffService): View
    {
        $company = auth()->user()->company;

        return view('admin.staff.create', [
            'company' => $company,
            'canAdd' => $staffService->canAddStaff($company),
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

    private function authorizeStaff(User $staff): void
    {
        if ($staff->company_id !== auth()->user()->company_id || ! in_array($staff->role, ['staff', 'sales_manager'], true)) {
            abort(404);
        }
    }
}
