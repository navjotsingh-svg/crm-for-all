<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PlanController extends Controller
{
    public function index(): View
    {
        $plans = Plan::withCount('companies')
            ->orderBy('sort_order')
            ->get();

        return view('superadmin.plans.index', [
            'plans' => $plans,
            'stats' => [
                'total' => $plans->count(),
                'active' => $plans->where('is_active', true)->count(),
                'featured' => $plans->where('is_featured', true)->count(),
                'tenants_on_plans' => $plans->sum('companies_count'),
            ],
        ]);
    }

    public function edit(Plan $plan): View
    {
        return view('superadmin.plans.edit', compact('plan'));
    }

    public function update(Request $request, Plan $plan): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price_monthly' => 'required|numeric|min:0',
            'price_yearly' => 'required|numeric|min:0',
            'max_users' => 'required|integer|min:1',
            'max_leads' => 'required|integer|min:1',
            'max_projects' => 'required|integer|min:1',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ]);

        $plan->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name),
            'description' => $request->description,
            'price_monthly' => $request->price_monthly,
            'price_yearly' => $request->price_yearly,
            'max_users' => $request->max_users,
            'max_leads' => $request->max_leads,
            'max_projects' => $request->max_projects,
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
        ]);

        return redirect()->route('superadmin.plans.index')
            ->with('success', 'Plan updated.');
    }
}
