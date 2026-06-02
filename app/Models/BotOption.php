<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BotOption extends Model
{
    protected $fillable = [
        'bot_flow_id',
        'option_text',
        'next_flow_id',
    ];


public function nextFlow()
{
    return $this->belongsTo(BotFlow::class, 'next_flow_id');
}

public function flow()
{
    return $this->belongsTo(BotFlow::class, 'bot_flow_id');
}

}
