<?php

namespace App\Http\Controllers;
use App\Models\BotOption;
use App\Models\BotFlow;
use Illuminate\Http\Request;

class BotOptionController extends Controller
{
    // INDEX - Show list
    public function index()
    {
        $options = BotOption::with(['flow', 'nextFlow'])
        ->whereHas('flow', function ($q) {
        $q->where('company_id', auth()->user()->company_id);
        })->latest()->get();
       // dd($options);
        return view('admin.bot-options.index', compact('options'));
    }

    // CREATE FORM
    public function create()
    {
        $flows = BotFlow::all();
        return view('admin.bot-options.create', compact('flows'));
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'bot_flow_id' => 'required|exists:bot_flows,id',
            'option_text' => 'required|string',
            'next_flow_id' => 'nullable|exists:bot_flows,id',
        ]);

        BotOption::create($request->all());

        return redirect()->route('bot-options.index')
            ->with('success', 'Option created successfully.');
    }

    public function edit($id)
    {
        $option = BotOption::findOrFail($id);
        $flows = BotFlow::all();

        return view('admin.bot-options.edit', compact('option', 'flows'));
    }

    public function destroy($id)
    {
        BotOption::findOrFail($id)->delete();
        return redirect()->route('bot-options.index')
            ->with('success', 'Option deleted successfully.');
    }

    public function update(Request $request, $id)
    {
        $option = BotOption::findOrFail($id);

        $request->validate([
            'bot_flow_id' => 'required',
            'option_text' => 'required|string|max:255',
            'next_flow_id' => 'nullable',
        ]);

        $option->update([
            'bot_flow_id' => $request->bot_flow_id,
            'option_text' => $request->option_text,
            'next_flow_id' => $request->next_flow_id,
        ]);

        return redirect()->route('bot-options.index')
            ->with('success', 'Option updated successfully.');
    }
}
