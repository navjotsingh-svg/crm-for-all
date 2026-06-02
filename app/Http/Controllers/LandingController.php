<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $plans = Plan::active()->get();

        return view('landing.index', [
            'plans' => $plans,
            'appName' => config('saas.name'),
            'tagline' => config('saas.tagline'),
        ]);
    }

    public function pricing(): View
    {
        return view('landing.pricing', [
            'plans' => Plan::active()->get(),
            'appName' => config('saas.name'),
        ]);
    }
}
