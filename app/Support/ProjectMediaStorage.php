<?php

namespace App\Support;

use App\Models\Project;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class ProjectMediaStorage
{
    public const DISK = 'uploads';

    public static function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        if (Storage::disk(self::DISK)->exists($path)) {
            return Storage::disk(self::DISK)->url($path);
        }

        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->url($path);
        }

        return Storage::disk(self::DISK)->url($path);
    }

    public static function store(Project $project, UploadedFile $file, string $folder): string
    {
        $companyId = $project->company_id ?? 'shared';

        return $file->store("projects/{$companyId}/{$project->id}/{$folder}", self::DISK);
    }

    public static function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        if (Storage::disk(self::DISK)->exists($path)) {
            Storage::disk(self::DISK)->delete($path);
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
