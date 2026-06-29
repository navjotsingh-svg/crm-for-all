<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'role',
        'staff_level',
        'password',
        'company_id',
        'organization_id',
        'is_active',
        'preferences',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'preferences' => 'array',
        ];
    }

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }

    public function calls()
    {
        return $this->hasMany(LeadCall::class);
    }

    public function visits()
    {
        return $this->hasMany(SiteVisit::class);
    }

    public function followUps()
    {
        return $this->hasMany(FollowUp::class);
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function isOrganizationAdmin(): bool
    {
        return $this->role === 'organization';
    }

    public function isStaff(): bool
    {
        return $this->role === 'staff';
    }

    public function isSalesManager(): bool
    {
        return $this->role === 'sales_manager';
    }

    public function isSeniorStaff(): bool
    {
        return $this->isStaff() && $this->staff_level === 'senior';
    }

    public function isReceptionist(): bool
    {
        return $this->isStaff() && $this->staff_level === 'receptionist';
    }

    public function isSalesAgent(): bool
    {
        return $this->isStaff() && ! $this->isReceptionist();
    }

    public function canAccessReception(): bool
    {
        return $this->isTenantAdmin() || $this->isReceptionist();
    }

    public function canManageReception(): bool
    {
        return $this->isTenantAdmin();
    }

    /** Agency admin / sales manager / senior staff — full lead pipeline for the company. */
    public function canManageAllLeads(): bool
    {
        return $this->isTenantAdmin() || $this->isSalesManager() || $this->isSeniorStaff();
    }

    /** Admin or sales manager — convert data pool leads into the active pipeline. */
    public function canConvertLeads(): bool
    {
        return $this->isTenantAdmin() || $this->isSalesManager();
    }

    public function staffLevelLabel(): ?string
    {
        if (! $this->isStaff()) {
            return null;
        }

        return config('staff.levels.'.$this->staff_level, ucfirst($this->staff_level ?? 'agent'));
    }

    public function staffTypeKey(): string
    {
        if ($this->isSalesManager()) {
            return 'sales_manager';
        }

        if ($this->isReceptionist()) {
            return 'receptionist';
        }

        if ($this->isSeniorStaff()) {
            return 'senior_agent';
        }

        return 'sales_agent';
    }

    public function staffTypeLabel(): string
    {
        if ($this->isSalesManager()) {
            return config('staff.types.sales_manager.label', 'Sales Manager');
        }

        return config('staff.types.'.$this->staffTypeKey().'.label', $this->staffLevelLabel() ?? 'Staff');
    }

    public static function staffTypeFromRoleLevel(string $role, ?string $staffLevel): string
    {
        if ($role === 'sales_manager') {
            return 'sales_manager';
        }

        return match ($staffLevel) {
            'senior' => 'senior_agent',
            'receptionist' => 'receptionist',
            default => 'sales_agent',
        };
    }

    public static function resolveStaffType(string $type): array
    {
        $types = config('staff.types', []);

        return $types[$type] ?? $types[config('staff.default_type', 'sales_agent')];
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isTenantAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function adminlte_desc(): string
    {
        return match ($this->role) {
            'super_admin' => 'Platform Administrator',
            'organization' => 'Channel Partner',
            'admin' => 'Agency Administrator',
            'sales_manager' => 'Sales Manager',
            'staff' => $this->isReceptionist()
                ? 'Receptionist'
                : ($this->isSeniorStaff() ? 'Senior Agent' : 'Sales Agent'),
            default => ucfirst(str_replace('_', ' ', $this->role ?? 'user')),
        };
    }
}
