<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class LeadCaptureForm extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'company_id',
        'name',
        'public_token',
        'description',
        'fields',
        'settings',
        'lead_source',
        'lead_origin',
        'is_active',
        'submissions_count',
    ];

    protected function casts(): array
    {
        return [
            'fields' => 'array',
            'settings' => 'array',
            'is_active' => 'boolean',
            'submissions_count' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (LeadCaptureForm $form) {
            if (empty($form->public_token)) {
                $form->public_token = static::generatePublicToken();
            }
            if (empty($form->lead_origin)) {
                $form->lead_origin = 'Form: '.$form->name;
            }
            if (empty($form->fields)) {
                $form->fields = static::defaultFields();
            }
        });
    }

    public static function generatePublicToken(): string
    {
        do {
            $token = Str::lower(Str::random(16));
        } while (static::withoutGlobalScopes()->where('public_token', $token)->exists());

        return $token;
    }

    /**
     * @return array<string, bool>
     */
    public static function defaultFields(): array
    {
        $fields = [];
        foreach (config('capture_forms.field_catalog', []) as $key => $meta) {
            $fields[$key] = (bool) ($meta['default'] ?? false);
        }

        return $fields;
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class, 'capture_form_id');
    }

    public function publicUrl(): string
    {
        return route('capture-forms.public.show', $this->public_token);
    }

    public function resolvedOrigin(): string
    {
        return $this->lead_origin ?: ('Form: '.$this->name);
    }

    /**
     * @return list<string>
     */
    public function enabledFieldKeys(): array
    {
        $fields = $this->fields ?? static::defaultFields();

        return collect($fields)
            ->filter(fn ($enabled) => (bool) $enabled)
            ->keys()
            ->values()
            ->all();
    }

    public function setting(string $key, mixed $default = null): mixed
    {
        return ($this->settings ?? [])[$key] ?? $default;
    }
}
