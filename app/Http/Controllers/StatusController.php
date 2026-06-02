<?php

namespace App\Http\Controllers;
use App\Models\Status;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    
    public function index(Request $request)
    {
        $query = Status::query()->orderBy('name');

        if ($search = $request->input('search')) {
            $query->where('name', 'like', '%'.$search.'%');
        }

        if ($request->filled('active')) {
            $query->where('staus', (int) $request->input('active'));
        }

        $status = $query->get();

        $stats = [
            'total' => Status::count(),
            'active' => Status::where('staus', 1)->count(),
            'inactive' => Status::where('staus', 0)->count(),
        ];

        return view('status.index', compact('status', 'stats'));
    }

    public function create()
    {
        return view('status.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);

        Status::create($request->all());

        return redirect()->route('status.index')->with('success', 'Status created');
    }

    public function edit(Status $status)
    {
        return view('status.edit', compact('status'));
    }

    public function update(Request $request, Status $status)
    {
        $request->validate([
            'name' => 'required',
        ]);

        $status->update($request->all());

        return redirect()->route('status.index')->with('success', 'Status updated');
    }

    public function destroy(Status $status)
    {
        $status->delete();
        return redirect()->route('status.index')->with('success', 'Status deleted');
    }



}
