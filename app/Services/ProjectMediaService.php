<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectMedia;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProjectMediaService
{
    public function syncFromRequest(Project $project, Request $request): void
    {
        $this->removeMarkedMedia($request);

        if ($request->hasFile('hero_image')) {
            $this->replaceHeroImage($project, $request->file('hero_image'));
        }

        if ($request->hasFile('gallery_files')) {
            $sort = (int) $project->gallery()->max('sort_order');
            foreach ($request->file('gallery_files') as $file) {
                if ($file instanceof UploadedFile && $file->isValid()) {
                    $sort++;
                    $this->storeMedia($project, $file, 'gallery', null, $sort);
                }
            }
        }

        if ($request->hasFile('floor_plan_files')) {
            $titles = $request->input('floor_plan_titles', []);
            $sort = (int) $project->floorPlans()->max('sort_order');
            foreach ($request->file('floor_plan_files') as $index => $file) {
                if ($file instanceof UploadedFile && $file->isValid()) {
                    $sort++;
                    $title = $titles[$index] ?? null;
                    $this->storeMedia($project, $file, 'floor_plan', $title ?: null, $sort);
                }
            }
        }

        if ($request->hasFile('brochure_file')) {
            $existing = $project->brochures()->get();
            foreach ($existing as $item) {
                $this->deleteFile($item->file_path);
                $item->delete();
            }
            $this->storeMedia($project, $request->file('brochure_file'), 'brochure', 'Brochure', 0);
        }
    }

    private function replaceHeroImage(Project $project, UploadedFile $file): void
    {
        if ($project->hero_image) {
            $this->deleteFile($project->hero_image);
        }

        $project->update([
            'hero_image' => $this->storeFile($project, $file, 'hero'),
        ]);
    }

    private function storeMedia(
        Project $project,
        UploadedFile $file,
        string $type,
        ?string $title,
        int $sort
    ): ProjectMedia {
        return ProjectMedia::create([
            'project_id' => $project->id,
            'company_id' => $project->company_id,
            'media_type' => $type,
            'title' => $title,
            'file_path' => $this->storeFile($project, $file, $type),
            'sort_order' => $sort,
        ]);
    }

    private function storeFile(Project $project, UploadedFile $file, string $folder): string
    {
        $companyId = $project->company_id ?? 'shared';

        return $file->store("projects/{$companyId}/{$project->id}/{$folder}", 'public');
    }

    private function removeMarkedMedia(Request $request): void
    {
        $ids = $request->input('remove_media', []);
        if ($ids === []) {
            return;
        }

        $items = ProjectMedia::whereIn('id', $ids)->get();
        foreach ($items as $item) {
            $this->deleteFile($item->file_path);
            $item->delete();
        }
    }

    private function deleteFile(?string $path): void
    {
        if ($path && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
