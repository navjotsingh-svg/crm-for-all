<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FollowUp extends Model
{
    protected $fillable = [
        'lead_id',
        'user_id',
        'company_id',
        'follow_up_date',
        'remark',
        'complete',
    ];

    protected function casts(): array
    {
        return [
            'follow_up_date' => 'date',
            'complete' => 'boolean',
        ];
    }

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
