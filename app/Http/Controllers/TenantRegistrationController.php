<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Services\IndustryService;
use App\Services\TenantRegistrationService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class TenantRegistrationController extends Controller
{
    public function create(IndustryService $industries): View
    {
        return view('auth.tenant-register', [
            'plans' => Plan::active()->get(),
            'appName' => config('saas.name'),
            'industries' => $industries->allProfiles(),
            'defaultIndustry' => $industries->defaultKey(),
        ]);
    }

    public function store(Request $request, TenantRegistrationService $registration, IndustryService $industries): RedirectResponse
    {
        $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'industry' => ['required', 'string', Rule::in($industries->validKeys())],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'plan_slug' => ['nullable', 'string', 'exists:plans,slug'],
        ]);

        $user = $registration->register([
            'company_name' => $request->company_name,
            'industry' => $request->industry,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'plan_slug' => $request->plan_slug,
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('dashboard')
            ->with('success', 'Welcome! Your '.($industries->profile($request->industry)['name'] ?? 'sales').' workspace is ready. You have a '.config('saas.trial_days').'-day free trial.');
    }
}
