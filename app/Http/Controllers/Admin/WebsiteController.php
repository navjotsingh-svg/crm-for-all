<?php

namespace App\Http\Controllers\Admin;
use App\Models\Website;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class WebsiteController extends Controller
{
    public function index(){

        $websites = Website::where('company_id', auth()->user()->id)->latest()->get();
        return view('websites.index', compact('websites'));
    }

    public function create(){

        return view('websites.create');
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'url' => 'required|url'
        ]);

        //dd(auth()->user()->id);

        Website::create([
            'company_id' => auth()->user()->id,
            'name' => $request->name,
            'domain' => $request->url,
            'widget_key' => \Str::random(12)
            //'description' => $request->description
        ]);

        return redirect()->route('websites.index')->with('success','Website added');
    }

    public function edit($id)
    {
        $website = Website::findOrFail($id);
        return view('websites.edit', compact('website'));
    }

    public function update(Request $request, $id)
    {
        $website = Website::findOrFail($id);

        $website->update([
            'name' => $request->name,
            'domain' => $request->url,
            //'description' => $request->description,
            'status' => $request->status
        ]);

        return redirect()->route('websites.index')->with('success','Website updated');
    }

}
