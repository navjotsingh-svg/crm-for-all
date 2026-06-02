<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BotReply extends Model
{
    protected $fillable = [
        'company_id',
        'keyword',
        'match_type',
        'reply',
        'status'
    ];
}
