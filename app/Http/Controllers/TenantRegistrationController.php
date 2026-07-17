<?php

namespace App\Http\Controllers;

use App\Services\IndustryService;
use App\Services\TenantRegistrationService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class TenantRegistrationController extends Controller
{
    public function create(): View
    {
        return view('auth.tenant-register', [
            'appName' => config('saas.name'),
        ]);
    }

    public function store(Request $request, TenantRegistrationService $registration, IndustryService $industries): RedirectResponse
    {
        $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // Industry is step 2 of onboarding (not signup). Default for now.
        $industry = $industries->defaultKey();

        $user = $registration->register([
            'company_name' => $request->company_name,
            'industry' => $industry,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('dashboard')
            ->with('success', 'Welcome! Your workspace is ready. You have a '.config('saas.trial_days').'-day free trial.');
    }
}
