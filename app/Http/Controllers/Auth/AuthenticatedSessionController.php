<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();
       // dd(auth()->user()->role);
        if (auth()->user()->role === 'super_admin') {
            return redirect()->intended(route('superadmin.dashboard', absolute: false));
        }

        if (auth()->user()->role === 'organization') {
            return redirect()->intended(route('organization.dashboard', absolute: false));
        }

        if (auth()->user()->isReceptionist()) {
            return redirect()->intended(route('reception.index', absolute: false));
        }

        if (in_array(auth()->user()->role, ['staff', 'sales_manager'], true)) {
            return redirect()->intended(route('company-dashboard', absolute: false));
        }

        return redirect()->intended(route('dashboard', absolute: false));

    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
