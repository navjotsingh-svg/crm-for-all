<?php

namespace App\Services;

use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class DataDistributionSettingsService
{
    public const INTERVAL_MINUTES = 15;

    public function settings(Company $company): array
    {
        return $company->settings['data_distribution'] ?? [];
    }

    public function isEnabled(Company $company): bool
    {
        return (bool) ($this->settings($company)['enabled'] ?? false);
    }

    public function members(Company $company): array
    {
        return $this->settings($company)['members'] ?? [];
    }

    public function cursor(Company $company): int
    {
        return (int) ($this->settings($company)['cursor'] ?? 0);
    }

    /**
     * @return Collection<int, User>
     */
    public function distributableStaff(Company $company): Collection
    {
        return User::query()
            ->where('company_id', $company->id)
            ->whereIn('role', ['staff', 'sales_manager'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    /**
     * @return array<int, array{user_id: int, name: string, weight: int, included: bool}>
     */
    public function membersForForm(Company $company): array
    {
        $saved = collect($this->members($company))->keyBy('user_id');
        $staff = $this->distributableStaff($company);

        if ($staff->isEmpty()) {
            return [];
        }

        $ordered = [];
        foreach ($staff as $user) {
            $row = $saved->get($user->id);
            $ordered[] = [
                'user_id' => $user->id,
                'name' => $user->name,
                'weight' => max(1, min(10, (int) ($row['weight'] ?? 1))),
                'included' => $row !== null,
            ];
        }

        return $ordered;
    }

    public function updateFromRequest(Company $company, Request $request): void
    {
        $request->validate([
            'distribution_enabled' => ['nullable', 'boolean'],
            'members' => ['nullable', 'array'],
            'members.*.user_id' => ['required', 'integer'],
            'members.*.weight' => ['nullable', 'integer', 'min:1', 'max:10'],
            'members.*.included' => ['nullable'],
        ]);

        $staffIds = $this->distributableStaff($company)->pluck('id')->all();
        $members = [];

        foreach ($request->input('members', []) as $row) {
            $userId = (int) ($row['user_id'] ?? 0);
            if (! in_array($userId, $staffIds, true)) {
                continue;
            }
            if (! filter_var($row['included'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
                continue;
            }
            $members[] = [
                'user_id' => $userId,
                'weight' => max(1, min(10, (int) ($row['weight'] ?? 1))),
                'included' => true,
            ];
        }

        if ($request->boolean('distribution_enabled') && $members === []) {
            throw new \InvalidArgumentException('Select at least one team member for data distribution.');
        }

        $previous = $this->settings($company);
        $settings = $company->settings ?? [];

        $settings['data_distribution'] = [
            'enabled' => $request->boolean('distribution_enabled'),
            'interval_minutes' => self::INTERVAL_MINUTES,
            'members' => $members,
            'cursor' => (int) ($previous['cursor'] ?? 0),
            'last_run_at' => $previous['last_run_at'] ?? null,
            'last_assigned_user_id' => $previous['last_assigned_user_id'] ?? null,
        ];

        $company->update(['settings' => $settings]);
    }

    public function persistRuntimeState(Company $company, int $cursor, ?int $lastUserId): void
    {
        $settings = $company->settings ?? [];
        $dist = $settings['data_distribution'] ?? [];
        $dist['cursor'] = $cursor;
        $dist['last_run_at'] = now()->toIso8601String();
        if ($lastUserId) {
            $dist['last_assigned_user_id'] = $lastUserId;
        }
        $settings['data_distribution'] = $dist;
        $company->update(['settings' => $settings]);
    }
}
