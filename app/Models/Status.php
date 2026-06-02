<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    use BelongsToTenant;

    protected $fillable = ['name', 'staus', 'company_id'];

public function leads()
{
    return $this->hasMany(Lead::class, 'status', 'name');
}
}
