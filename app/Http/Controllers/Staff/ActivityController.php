<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(ReportService $reports): View
    {
        return view('staff.activity', [
            'activity' => $reports->myActivity(auth()->user()),
        ]);
    }
}
