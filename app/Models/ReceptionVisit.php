<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReceptionVisit extends Model
{
    protected $fillable = [
        'company_id',
        'lead_id',
        'receptionist_id',
        'assigned_user_id',
        'visitor_name',
        'phone',
        'purpose',
        'project',
        'notes',
        'status',
        'token_no',
        'checked_in_at',
        'handed_over_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'checked_in_at' => 'datetime',
            'handed_over_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function receptionist(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receptionist_id');
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_user_id');
    }

    public function purposeLabel(): string
    {
        return config('reception.purposes.'.$this->purpose, ucfirst(str_replace('_', ' ', $this->purpose)));
    }

    public function statusLabel(): string
    {
        return config('reception.statuses.'.$this->status, ucfirst(str_replace('_', ' ', $this->status)));
    }

    public function isOpen(): bool
    {
        return ! in_array($this->status, ['completed', 'cancelled'], true);
    }
}
