<?php

namespace App\Http\Controllers;
use App\Models\BotFlow;
use App\Models\Website;
use Illuminate\Http\Request;

class BotFlowController extends Controller
{
    
    public function index()
    {
        $flows = BotFlow::where('company_id', auth()->user()->company_id)->with('website')->get();
        return view('admin.bot-flows.index', compact('flows'));
    }

    public function create()
    {
        $websites = Website::where('company_id', auth()->user()->company_id)->get();
        return view('admin.bot-flows.create', compact('websites'));
    }

    public function store(Request $request)
    {
        //dd(auth()->user()->company_id);
        BotFlow::create([
            'company_id' => auth()->user()->company_id,
            'website_id' => $request->website_id,
            'question'   => $request->question,
            'is_start'   => $request->is_start ?? false,
        ]);

        return redirect()->route('bot-flows.index');
    }

    public function edit($id)
    {
        $flow = BotFlow::findOrFail($id);
        return view('admin.bot-flows.edit', compact('flow'));
    }

    public function update(Request $request, $id) {
    $request->validate([
        'question' => 'required|string',
    ]);

    $flow = BotFlow::findOrFail($id);

    $flow->question = $request->question;
    $flow->is_start = $request->has('is_start') ? 1 : 0;

    $flow->save();

    return redirect()
        ->route('bot-flows.index')
        ->with('success', 'Bot Flow updated successfully!');
}


}
