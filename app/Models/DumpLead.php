<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DumpLead extends Model
{
    protected $fillable = ['lead_id', 'user_id', 'remark'];

    protected $attributes = [
        'remark' => '',
    ];
}
