<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    protected $fillable = [
        'company_id',
        'session_id',
        'sender',
        'message',
        'ip_address',
        'source'
    ];
}
