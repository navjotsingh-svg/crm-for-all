<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SiteVisit extends Model
{
    protected $fillable = [
        'lead_id',
        'user_id',
        'company_id',
        'visit_date',
        'visit_time',
        'location',
        'status',
        'notes',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'completed_at' => 'datetime',
        ];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isScheduled(): bool
    {
        return $this->status === 'scheduled';
    }
}
