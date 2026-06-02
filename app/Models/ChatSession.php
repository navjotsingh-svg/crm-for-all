<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatSession extends Model
{
    protected $fillable = [
        'company_id',
        'website_id',
        'session_id'
    ];

    public function messages()
{
    return $this->hasMany(ChatMessage::class, 'session_id');
}


}
