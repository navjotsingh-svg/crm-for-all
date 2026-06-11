<?php

namespace App\Support;

use App\Models\Lead;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class LeadAttachmentStorage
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

    public static function store(Lead $lead, UploadedFile $file): string
    {
        $companyId = $lead->company_id ?? 'shared';

        return $file->store("leads/{$companyId}/{$lead->id}/attachments", self::DISK);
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
