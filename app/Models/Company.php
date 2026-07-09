<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $fillable = [
        'organization_id',
        'name',
        'slug',
        'industry',
        'domain',
        'email',
        'phone',
        'plan_id',
        'subscription_status',
        'trial_ends_at',
        'subscribed_at',
        'subscription_ends_at',
        'extra_staff_seats',
        'is_active',
        'settings',
    ];

    protected function casts(): array
    {
        return [
            'trial_ends_at' => 'datetime',
            'subscribed_at' => 'datetime',
            'subscription_ends_at' => 'datetime',
            'is_active' => 'boolean',
            'settings' => 'array',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function staff(): HasMany
    {
        return $this->hasMany(User::class)->where('role', 'staff');
    }

    public function admins(): HasMany
    {
        return $this->hasMany(User::class)->where('role', 'admin');
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function statuses(): HasMany
    {
        return $this->hasMany(Status::class);
    }

    public function isOnTrial(): bool
    {
        return $this->subscription_status === 'trialing'
            && $this->trial_ends_at
            && $this->trial_ends_at->isFuture();
    }

    public function hasActiveSubscription(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->subscription_status === 'active') {
            if ($this->subscription_ends_at && $this->subscription_ends_at->isPast()) {
                return false;
            }

            return true;
        }

        return $this->isOnTrial();
    }

    public function limits(): array
    {
        $plan = $this->plan;

        return [
            'max_users' => $plan?->effectiveMaxUsers() ?? 3,
            'max_users_unlimited' => $plan?->hasUnlimitedUsers() ?? false,
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function hasModule(string $module): bool
    {
        return app(\App\Services\IndustryService::class)->companyHasModule($this, $module);
    }

    public function industryName(): string
    {
        return app(\App\Services\IndustryService::class)->profileFor($this)['name'] ?? 'General';
    }
}
