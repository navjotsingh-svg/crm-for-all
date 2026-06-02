<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BotFlow extends Model
{
    protected $fillable = [
        'company_id',
        'website_id',
        'question',
        'type',
        'is_start'
    ];

public function website()
{
    return $this->belongsTo(\App\Models\Website::class);
}


public function options()
{
    return $this->hasMany(BotOption::class);
}

}
