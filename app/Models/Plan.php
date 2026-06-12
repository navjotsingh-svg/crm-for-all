<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    public const UNLIMITED_USERS_CAP = 999_999;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'price_monthly',
        'price_yearly',
        'price_per_user',
        'max_users',
        'unlimited_users',
        'max_leads',
        'max_projects',
        'is_active',
        'is_featured',
        'features',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price_monthly' => 'decimal:2',
            'price_yearly' => 'decimal:2',
            'price_per_user' => 'decimal:2',
            'unlimited_users' => 'boolean',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'features' => 'array',
        ];
    }

    public function hasUnlimitedUsers(): bool
    {
        return (bool) $this->unlimited_users;
    }

    public function effectiveMaxUsers(): int
    {
        return $this->hasUnlimitedUsers()
            ? self::UNLIMITED_USERS_CAP
            : max(1, (int) $this->max_users);
    }

    public function staffLimitLabel(): string
    {
        if ($this->hasUnlimitedUsers()) {
            return 'Unlimited staff';
        }

        $count = (int) $this->max_users;

        return $count.' staff';
    }

    public function pricePerUserDisplay(): ?float
    {
        if ($this->price_per_user !== null && (float) $this->price_per_user > 0) {
            return (float) $this->price_per_user;
        }

        if ($this->hasUnlimitedUsers() || ! $this->max_users) {
            return null;
        }

        return round((float) $this->price_monthly / max(1, (int) $this->max_users), 2);
    }

    public function companies(): HasMany
    {
        return $this->hasMany(Company::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
