<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conversation extends Model
{
    protected $fillable = [
        'bot_id',
        'session_id',
        'sender',
        'message'
    ];
}
