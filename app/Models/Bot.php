<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bot extends Model
{
    protected $fillable = ['company_id','name','bot_key','welcome_message','active'];

    public function faqs()
    {
        return $this->hasMany(BotFaq::class);
    }
}
