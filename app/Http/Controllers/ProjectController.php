<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProjectRequest;
use App\Models\Project;
use App\Models\ProjectMedia;
use App\Services\PlanLimitService;
use App\Services\ProjectMediaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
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
                    ->orWhere('city', 'like', '%'.$search.'%')
                    ->orWhere('builder_name', 'like', '%'.$search.'%')
                    ->orWhere('rera_number', 'like', '%'.$search.'%')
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

    public function store(ProjectRequest $request, PlanLimitService $limits, ProjectMediaService $media): RedirectResponse
    {
        $company = auth()->user()->company;
        if ($company && ! $limits->canAddProject($company)) {
            return back()->with('error', 'Project limit reached for this plan. Ask your channel partner to upgrade billing.');
        }

        $project = Project::create($this->projectAttributes($request));

        $media->syncFromRequest($project, $request);

        return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }

    public function edit(Project $project): View
    {
        $project->load(['media']);

        return view('projects.edit', array_merge(
            ['project' => $project],
            $this->formOptions()
        ));
    }

    public function update(ProjectRequest $request, Project $project, ProjectMediaService $media): RedirectResponse
    {
        $project->update($this->projectAttributes($request));
        $media->syncFromRequest($project->fresh(), $request);

        return redirect()->route('projects.index')->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->load('media');

        if ($project->hero_image) {
            Storage::disk('public')->delete($project->hero_image);
        }

        foreach ($project->media as $item) {
            Storage::disk('public')->delete($item->file_path);
        }
        ProjectMedia::withoutGlobalScopes()->where('project_id', $project->id)->delete();

        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project deleted.');
    }

    private function projectAttributes(ProjectRequest $request): array
    {
        $data = $request->safe()->except([
            'hero_image',
            'gallery_files',
            'floor_plan_files',
            'floor_plan_titles',
            'brochure_file',
            'remove_media',
        ]);

        return array_merge($data, [
            'staus' => $request->input('staus', 1),
        ]);
    }

    private function formOptions(): array
    {
        return [
            'projectTypes' => config('projects.types'),
            'commercialSubtypes' => config('projects.commercial_subtypes'),
            'possessionStatuses' => config('projects.possession_statuses'),
            'unitTypeOptions' => config('projects.unit_type_options'),
            'amenityOptions' => config('projects.amenity_options'),
        ];
    }
}
