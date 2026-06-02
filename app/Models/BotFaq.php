<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BotFaq extends Model
{
    protected $fillable = ['question','answer'];

    public function bot()
    {
        return $this->belongsTo(Bot::class);
    }
}
