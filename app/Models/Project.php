<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Support\ProjectMediaStorage;
use Illuminate\Support\Str;

class Project extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'name',
        'builder_name',
        'rera_number',
        'location',
        'city',
        'state',
        'pincode',
        'maps_url',
        'project_type',
        'commercial_subtype',
        'total_towers',
        'total_floors',
        'total_units',
        'unit_types',
        'area_min',
        'area_max',
        'price_min',
        'price_max',
        'possession_date',
        'possession_status',
        'amenities',
        'highlights',
        'hero_image',
        'description',
        'staus',
        'company_id',
        'share_token',
        'public_enabled',
    ];

    protected static function booted(): void
    {
        static::creating(function (Project $project) {
            if (empty($project->share_token)) {
                $project->share_token = static::generateShareToken();
            }
        });
    }

    public static function generateShareToken(): string
    {
        do {
            $token = Str::lower(Str::random(12));
        } while (static::withoutGlobalScopes()->where('share_token', $token)->exists());

        return $token;
    }

    protected function casts(): array
    {
        return [
            'unit_types' => 'array',
            'amenities' => 'array',
            'public_enabled' => 'boolean',
            'possession_date' => 'date',
            'area_min' => 'decimal:2',
            'area_max' => 'decimal:2',
            'price_min' => 'decimal:2',
            'price_max' => 'decimal:2',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function leads()
    {
        return $this->hasMany(Lead::class, 'project', 'name');
    }

    public function publicUrl(): string
    {
        return route('projects.public.show', $this->share_token);
    }

    public function isPubliclyVisible(): bool
    {
        return (bool) $this->public_enabled
            && (int) $this->staus === 1
            && ! empty($this->share_token);
    }

    public function amenityLabels(): array
    {
        $options = config('projects.amenity_options', []);

        return collect($this->amenities ?? [])
            ->map(fn ($key) => $options[$key] ?? ucfirst(str_replace('_', ' ', $key)))
            ->filter()
            ->values()
            ->all();
    }

    public function highlightLines(): array
    {
        if (! $this->highlights) {
            return [];
        }

        return collect(preg_split('/\r\n|\r|\n/', $this->highlights))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }

    public function media(): HasMany
    {
        return $this->hasMany(ProjectMedia::class)->orderBy('sort_order')->orderBy('id');
    }

    public function gallery(): HasMany
    {
        return $this->media()->where('media_type', 'gallery');
    }

    public function floorPlans(): HasMany
    {
        return $this->media()->where('media_type', 'floor_plan');
    }

    public function brochures(): HasMany
    {
        return $this->media()->where('media_type', 'brochure');
    }

    public function heroImageUrl(): ?string
    {
        if (! $this->hero_image) {
            return null;
        }

        return ProjectMediaStorage::url($this->hero_image);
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

    public function possessionLabel(): ?string
    {
        if (! $this->possession_status) {
            return null;
        }

        return config('projects.possession_statuses.'.$this->possession_status, ucfirst(str_replace('_', ' ', $this->possession_status)));
    }

    public function unitTypesDisplay(): string
    {
        $types = $this->unit_types ?? [];
        if ($types === []) {
            return '—';
        }

        $labels = config('projects.unit_type_options', []);

        return collect($types)
            ->map(fn ($key) => $labels[$key] ?? ucfirst(str_replace('_', ' ', $key)))
            ->implode(', ');
    }

    public function priceRangeDisplay(): ?string
    {
        if ($this->price_min === null && $this->price_max === null) {
            return null;
        }

        $fmt = fn ($v) => $v !== null ? '₹'.number_format((float) $v) : null;

        if ($this->price_min !== null && $this->price_max !== null) {
            return $fmt($this->price_min).' – '.$fmt($this->price_max);
        }

        return $fmt($this->price_min) ?? $fmt($this->price_max);
    }

    public function areaRangeDisplay(): ?string
    {
        if ($this->area_min === null && $this->area_max === null) {
            return null;
        }

        $fmt = fn ($v) => $v !== null ? number_format((float) $v).' sq.ft' : null;

        if ($this->area_min !== null && $this->area_max !== null) {
            return $fmt($this->area_min).' – '.$fmt($this->area_max);
        }

        return $fmt($this->area_min) ?? $fmt($this->area_max);
    }

    public function locationDisplay(): string
    {
        $parts = array_filter([
            $this->location,
            $this->city,
            $this->state,
            $this->pincode,
        ]);

        return $parts !== [] ? implode(', ', $parts) : '—';
    }
}
