<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Website;

class WidgetController extends Controller
{
    public function load(Request $request)
    {
        $websiteKey = $request->query('key', 'default_key');
        return response()->view('widget.chat', compact('websiteKey'))
            ->header('Content-Type', 'application/javascript')
            ->header('Access-Control-Allow-Origin', '*');
    }
}

