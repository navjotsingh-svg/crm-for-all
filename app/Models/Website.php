<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Website extends Model
{
    protected $fillable = [
        'company_id',
        'name',
        'domain',
        'widget_key',
        'status'
    ];
}
