<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use App\Services\PlanLimitService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $query = Project::query()->latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('location', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%');
            });
        }

        if ($request->filled('project_type')) {
            $query->where('project_type', $request->input('project_type'));
        }

        if ($request->filled('active')) {
            $query->where('staus', (int) $request->input('active'));
        }

        $projects = $query->get();

        $stats = [
            'total' => Project::count(),
            'active' => Project::where('staus', 1)->count(),
            'residential' => Project::where('project_type', 'residential')->count(),
            'commercial' => Project::where('project_type', 'commercial')->count(),
        ];

        return view('projects.index', [
            'projects' => $projects,
            'stats' => $stats,
            'projectTypes' => config('projects.types'),
        ]);
    }

    public function create(): View
    {
        return view('projects.create', $this->formOptions());
    }

    public function store(ProjectRequest $request, PlanLimitService $limits): RedirectResponse
    {
        $company = auth()->user()->company;
        if ($company && ! $limits->canAddProject($company)) {
            return back()->with('error', 'Project limit reached for this plan. Ask your channel partner to upgrade billing.');
        }

        Project::create(array_merge($request->validated(), [
            'staus' => $request->input('staus', 1),
        ]));

        return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }

    public function edit(Project $project): View
    {
        return view('projects.edit', array_merge(
            ['project' => $project],
            $this->formOptions()
        ));
    }

    public function update(ProjectRequest $request, Project $project): RedirectResponse
    {
        $project->update($request->validated());

        return redirect()->route('projects.index')->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project deleted.');
    }

    private function formOptions(): array
    {
        return [
            'projectTypes' => config('projects.types'),
            'commercialSubtypes' => config('projects.commercial_subtypes'),
        ];
    }
}
