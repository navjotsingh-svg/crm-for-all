<?php

namespace App\Services;

use App\Models\Company;
use App\Models\User;

class PlanLimitService
{
    /** Roles that consume a staff seat on the company plan. */
    public function staffSeatRoles(): array
    {
        return ['staff', 'sales_manager'];
    }

    public function staffSeatCount(Company $company): int
    {
        return User::withoutGlobalScopes()
            ->where('company_id', $company->id)
            ->whereIn('role', $this->staffSeatRoles())
            ->count();
    }

    public function activeStaffCount(Company $company): int
    {
        return User::withoutGlobalScopes()
            ->where('company_id', $company->id)
            ->whereIn('role', $this->staffSeatRoles())
            ->where('is_active', true)
            ->count();
    }

    public function effectiveStaffLimit(Company $company): ?int
    {
        $limits = $company->limits();

        if (! empty($limits['max_users_unlimited'])) {
            return null;
        }

        return (int) $limits['max_users'] + (int) ($company->extra_staff_seats ?? 0);
    }

    public function canAddUser(Company $company): bool
    {
        $limit = $this->effectiveStaffLimit($company);

        if ($limit === null) {
            return true;
        }

        return $this->staffSeatCount($company) < $limit;
    }

    public function seatsRemaining(Company $company): int
    {
        $limit = $this->effectiveStaffLimit($company);

        if ($limit === null) {
            return PHP_INT_MAX;
        }

        return max(0, $limit - $this->staffSeatCount($company));
    }

    public function isOverStaffLimit(Company $company): bool
    {
        $limit = $this->effectiveStaffLimit($company);

        if ($limit === null) {
            return false;
        }

        return $this->staffSeatCount($company) > $limit;
    }

    public function extraSeatsNeeded(Company $company): int
    {
        $limit = $this->effectiveStaffLimit($company);

        if ($limit === null) {
            return 0;
        }

        return max(0, $this->staffSeatCount($company) - $limit);
    }

    public function extraSeatPrice(Company $company): float
    {
        $plan = $company->plan;

        if ($plan?->pricePerUserDisplay()) {
            return (float) $plan->pricePerUserDisplay();
        }

        if ($plan && ! $plan->hasUnlimitedUsers() && (float) $plan->price_monthly > 0) {
            return round((float) $plan->price_monthly / max(1, (int) $plan->max_users), 2);
        }

        return 0;
    }

    public function canAddLead(Company $company): bool
    {
        return true;
    }

    public function canAddProject(Company $company): bool
    {
        return true;
    }

    public function usage(Company $company): array
    {
        $limits = $company->limits();
        $effectiveLimit = $this->effectiveStaffLimit($company);

        return [
            'users' => $this->staffSeatCount($company),
            'active_users' => $this->activeStaffCount($company),
            'limits' => $limits,
            'extra_staff_seats' => (int) ($company->extra_staff_seats ?? 0),
            'effective_max_users' => $effectiveLimit,
            'seats_remaining' => $this->seatsRemaining($company),
            'over_limit' => $this->isOverStaffLimit($company),
        ];
    }
}
