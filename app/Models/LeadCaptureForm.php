<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use App\Support\CaptureFormStorage;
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
     * @return array<string, array{enabled: bool, required: bool}>
     */
    public static function defaultFields(): array
    {
        return static::normalizeFieldConfig(null);
    }

    /**
     * @param  array<string, mixed>|null  $fields
     * @return array<string, array{enabled: bool, required: bool}>
     */
    public static function normalizeFieldConfig(?array $fields): array
    {
        $catalog = config('capture_forms.field_catalog', []);
        $normalized = [];

        foreach ($catalog as $key => $meta) {
            $raw = $fields[$key] ?? null;

            if (is_bool($raw)) {
                $normalized[$key] = [
                    'enabled' => $raw,
                    'required' => (bool) ($meta['required_default'] ?? false),
                ];
            } elseif (is_array($raw)) {
                $normalized[$key] = [
                    'enabled' => (bool) ($raw['enabled'] ?? false),
                    'required' => (bool) ($raw['required'] ?? false),
                ];
            } else {
                $normalized[$key] = [
                    'enabled' => (bool) ($meta['default'] ?? false),
                    'required' => (bool) ($meta['required_default'] ?? false),
                ];
            }

            if (! $normalized[$key]['enabled']) {
                $normalized[$key]['required'] = false;
            }
        }

        return $normalized;
    }

    /**
     * @return array<string, array{enabled: bool, required: bool}>
     */
    public function resolvedFields(): array
    {
        return static::normalizeFieldConfig($this->fields);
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
        return collect($this->resolvedFields())
            ->filter(fn ($cfg) => $cfg['enabled'])
            ->keys()
            ->values()
            ->all();
    }

    /**
     * @return list<string>
     */
    public function requiredFieldKeys(): array
    {
        return collect($this->resolvedFields())
            ->filter(fn ($cfg) => $cfg['enabled'] && $cfg['required'])
            ->keys()
            ->values()
            ->all();
    }

    public function isFieldEnabled(string $key): bool
    {
        return (bool) ($this->resolvedFields()[$key]['enabled'] ?? false);
    }

    public function isFieldRequired(string $key): bool
    {
        return (bool) ($this->resolvedFields()[$key]['required'] ?? false);
    }

    public function setting(string $key, mixed $default = null): mixed
    {
        return ($this->settings ?? [])[$key] ?? $default;
    }

    public function designKey(): string
    {
        $key = (string) $this->setting('design', config('capture_forms.default_design', 'ocean'));
        $designs = config('capture_forms.designs', []);

        return array_key_exists($key, $designs) ? $key : config('capture_forms.default_design', 'ocean');
    }

    /**
     * @return array<string, mixed>
     */
    public function designConfig(): array
    {
        return config('capture_forms.designs.'.$this->designKey(), []);
    }

    public function logoUrl(): ?string
    {
        return CaptureFormStorage::url($this->setting('logo_path'));
    }
}
