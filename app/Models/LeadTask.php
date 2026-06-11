<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadTask extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'batch_id',
        'company_id',
        'lead_id',
        'user_id',
        'created_by',
        'subject',
        'description',
        'status',
        'priority',
        'due_at',
        'reminder_enabled',
        'reminder_minutes_before',
        'reminder_at',
        'reminder_notified_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'due_at' => 'datetime',
            'reminder_enabled' => 'boolean',
            'reminder_at' => 'datetime',
            'reminder_notified_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isOpen(): bool
    {
        return ! in_array($this->status, ['completed'], true);
    }

    public function statusLabel(): string
    {
        return config('lead_tasks.statuses.'.$this->status, ucfirst(str_replace('_', ' ', $this->status)));
    }

    public function priorityLabel(): string
    {
        return config('lead_tasks.priorities.'.$this->priority, ucfirst($this->priority));
    }
}
