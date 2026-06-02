<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Bot;
use App\Models\BotFaq;

class BotFaqController extends Controller
{
    public function index(Bot $bot)
    {
        $faqs = $bot->faqs;
        return view('admin.faqs.index', compact('bot', 'faqs'));
    }

    public function create(Bot $bot)
    {
        return view('admin.faqs.create', compact('bot'));
    }

    public function store(Request $request, Bot $bot)
    {
        $request->validate([
            'question' => 'required',
            'answer' => 'required'
        ]);

        $bot->faqs()->create($request->all());

        return redirect()->route('bots.faqs.index', $bot)->with('success', 'FAQ added');
    }

    public function edit(Bot $bot, BotFaq $faq)
    {
        return view('admin.faqs.edit', compact('bot', 'faq'));
    }

    public function update(Request $request, Bot $bot, BotFaq $faq)
    {
        $faq->update($request->all());
        return redirect()->route('bots.faqs.index', $bot)->with('success', 'FAQ updated');
    }

    public function destroy(Bot $bot, BotFaq $faq)
    {
        $faq->delete();
        return back()->with('success', 'FAQ deleted');
    }
}

