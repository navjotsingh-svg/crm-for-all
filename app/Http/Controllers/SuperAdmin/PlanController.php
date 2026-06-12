<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PlanController extends Controller
{
    public function index(): View
    {
        $plans = Plan::withCount('companies')
            ->orderBy('sort_order')
            ->orderBy('max_users')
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

    public function create(): View
    {
        return view('superadmin.plans.create', [
            'tierPresets' => config('plan_tiers.defaults', []),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedPlanData($request);
        $data['slug'] = $this->uniqueSlug($data['name']);

        Plan::create($data);

        return redirect()->route('superadmin.plans.index')
            ->with('success', 'Plan created.');
    }

    public function edit(Plan $plan): View
    {
        return view('superadmin.plans.edit', [
            'plan' => $plan,
            'tierPresets' => config('plan_tiers.defaults', []),
        ]);
    }

    public function update(Request $request, Plan $plan): RedirectResponse
    {
        $data = $this->validatedPlanData($request, $plan);
        $data['slug'] = $this->uniqueSlug($data['name'], $plan->id);

        $plan->update($data);

        return redirect()->route('superadmin.plans.index')
            ->with('success', 'Plan updated.');
    }

    public function destroy(Plan $plan): RedirectResponse
    {
        if ($plan->companies()->exists()) {
            return back()->with('error', 'Cannot delete a plan that has tenants. Deactivate it instead.');
        }

        $plan->delete();

        return redirect()->route('superadmin.plans.index')
            ->with('success', 'Plan deleted.');
    }

    private function validatedPlanData(Request $request, ?Plan $plan = null): array
    {
        $unlimited = $request->boolean('unlimited_users');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'price_monthly' => 'required|numeric|min:0',
            'price_yearly' => 'required|numeric|min:0',
            'price_per_user' => 'nullable|numeric|min:0',
            'max_users' => [
                Rule::requiredIf(! $unlimited),
                'nullable',
                'integer',
                'min:1',
                'max:9999',
            ],
            'unlimited_users' => 'boolean',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ]);

        $maxUsers = $unlimited ? 9999 : (int) ($validated['max_users'] ?? 5);

        return [
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'price_monthly' => $validated['price_monthly'],
            'price_yearly' => $validated['price_yearly'],
            'price_per_user' => $unlimited ? null : ($validated['price_per_user'] ?? null),
            'max_users' => $maxUsers,
            'unlimited_users' => $unlimited,
            'sort_order' => $validated['sort_order'] ?? ($plan?->sort_order ?? 0),
            'is_active' => $request->boolean('is_active'),
            'is_featured' => $request->boolean('is_featured'),
        ];
    }

    private function uniqueSlug(string $name, ?int $exceptId = null): string
    {
        $base = Str::slug($name) ?: 'plan';
        $slug = $base;
        $i = 1;

        while (Plan::where('slug', $slug)->when($exceptId, fn ($q) => $q->where('id', '!=', $exceptId))->exists()) {
            $slug = $base.'-'.$i;
            $i++;
        }

        return $slug;
    }
}
