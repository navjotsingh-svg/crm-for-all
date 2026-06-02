<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bot;
use Illuminate\Support\Str;

class BotController extends Controller
{
    public function index()
    {
        $bots = Bot::where('company_id', auth()->user()->company_id)->get();
        return view('admin.bots.index', compact('bots'));
    }

    public function create()
    {
        return view('admin.bots.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required'
        ]);

        Bot::create([
            'company_id' => auth()->user()->company_id,
            'name' => $request->name,
            'bot_key' => Str::random(20),
            'welcome_message' => $request->welcome_message
        ]);

        return redirect()->route('bots.index')->with('success', 'Bot created');
    }

    public function edit(Bot $bot)
    {
        return view('admin.bots.edit', compact('bot'));
    }

    public function update(Request $request, Bot $bot)
    {
        $bot->update($request->only('name', 'welcome_message', 'active'));
        return redirect()->route('bots.index')->with('success', 'Bot updated');
    }

    public function destroy(Bot $bot)
    {
        $bot->delete();
        return back()->with('success', 'Bot deleted');
    }
}

