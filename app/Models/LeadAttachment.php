<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use App\Support\LeadAttachmentStorage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadAttachment extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'lead_id',
        'company_id',
        'user_id',
        'original_name',
        'file_path',
        'mime_type',
        'file_size',
    ];

    protected static function booted(): void
    {
        static::deleting(function (LeadAttachment $attachment) {
            LeadAttachmentStorage::delete($attachment->file_path);
        });
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function url(): ?string
    {
        return LeadAttachmentStorage::url($this->file_path);
    }

    public function humanSize(): string
    {
        $bytes = (int) $this->file_size;
        if ($bytes < 1024) {
            return $bytes.' B';
        }
        if ($bytes < 1048576) {
            return round($bytes / 1024, 1).' KB';
        }

        return round($bytes / 1048576, 1).' MB';
    }
}
