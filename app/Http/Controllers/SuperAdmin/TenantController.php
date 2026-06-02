<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\Lead;
use App\Models\Plan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TenantController extends Controller
{
    public function index(): View
    {
        $query = Company::with('plan')
            ->withCount('users', 'leads')
            ->latest();

        if ($search = request('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($status = request('status')) {
            $query->where('subscription_status', $status);
        }

        if (request()->filled('active')) {
            $query->where('is_active', request('active') === '1');
        }

        $tenants = $query->paginate(15)->withQueryString();

        return view('superadmin.tenants.index', [
            'tenants' => $tenants,
            'stats' => [
                'total' => Company::count(),
                'active' => Company::where('is_active', true)->count(),
                'trialing' => Company::where('subscription_status', 'trialing')->count(),
                'leads' => Lead::withoutGlobalScopes()->count(),
            ],
        ]);
    }

    public function show(Company $tenant): View
    {
        $tenant->load(['plan', 'users']);

        return view('superadmin.tenants.show', ['tenant' => $tenant]);
    }

    public function edit(Company $tenant): View
    {
        return view('superadmin.tenants.edit', [
            'tenant' => $tenant,
            'plans' => Plan::active()->get(),
        ]);
    }

    public function update(Request $request, Company $tenant): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:30',
            'plan_id' => 'nullable|exists:plans,id',
            'subscription_status' => 'required|in:trialing,active,cancelled,past_due',
            'is_active' => 'boolean',
        ]);

        $tenant->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'plan_id' => $request->plan_id,
            'subscription_status' => $request->subscription_status,
            'is_active' => $request->boolean('is_active'),
            'trial_ends_at' => $request->trial_ends_at,
        ]);

        return redirect()->route('superadmin.tenants.show', $tenant)
            ->with('success', 'Tenant updated successfully.');
    }
}
