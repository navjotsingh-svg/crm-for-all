<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'name',
        'location',
        'project_type',
        'commercial_subtype',
        'description',
        'staus',
        'company_id',
    ];

    public function leads()
    {
        return $this->hasMany(Lead::class, 'project', 'name');
    }

    public function isCommercial(): bool
    {
        return $this->project_type === 'commercial';
    }

    public function isResidential(): bool
    {
        return $this->project_type === 'residential';
    }

    public function typeLabel(): string
    {
        return config('projects.types.'.$this->project_type, ucfirst($this->project_type ?? '—'));
    }

    public function subtypeLabel(): ?string
    {
        if (! $this->commercial_subtype) {
            return null;
        }

        return config('projects.commercial_subtypes.'.$this->commercial_subtype, ucfirst(str_replace('_', ' ', $this->commercial_subtype)));
    }

    public function typeDisplay(): string
    {
        if ($this->isCommercial() && $this->subtypeLabel()) {
            return $this->typeLabel().' — '.$this->subtypeLabel();
        }

        return $this->typeLabel();
    }
}
