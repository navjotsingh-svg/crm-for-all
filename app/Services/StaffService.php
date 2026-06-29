<?php

namespace App\Services;

use App\Models\Company;
use App\Models\FollowUp;
use App\Models\Lead;
use App\Models\LeadActivityLog;
use App\Models\LeadAttachment;
use App\Models\LeadCall;
use App\Models\LeadNote;
use App\Models\LeadTask;
use App\Models\SiteVisit;
use App\Models\User;
use App\Support\PasswordGenerator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class StaffService
{
    public function __construct(
        private PlanLimitService $planLimits
    ) {}

    public function canAddStaff(Company $company): bool
    {
        return $this->planLimits->canAddUser($company);
    }

    public function needsSeatPayment(Company $company): bool
    {
        $plan = $company->plan;

        if ($plan?->hasUnlimitedUsers()) {
            return false;
        }

        return ! $this->canAddStaff($company);
    }

    public function createStaff(Company $company, array $data): User
    {
        if (! $this->canAddStaff($company)) {
            throw new RuntimeException('Staff seat limit reached. Purchase an extra seat to add another team member.');
        }

        [$role, $level] = $this->resolveRoleAndLevel($data);

        $plainPassword = $this->resolvePlainPassword($data);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($plainPassword),
            'role' => $role,
            'staff_level' => $level,
            'company_id' => $company->id,
            'organization_id' => null,
            'is_active' => $data['is_active'] ?? true,
        ]);

        if ($this->shouldSendCredentialsEmail($data)) {
            $user->credentialsEmailSent = app(UserCredentialsMailService::class)
                ->sendLoginCredentials($user, $plainPassword, $company->name);
        }

        return $user;
    }

    public function updateStaff(User $staff, array $data): User
    {
        $staff->fill([
            'name' => $data['name'],
            'email' => $data['email'],
        ]);

        if (array_key_exists('staff_type', $data) || array_key_exists('role', $data)) {
            [$role, $level] = $this->resolveRoleAndLevel($data);
            $staff->role = $role;
            $staff->staff_level = $level;
        }

        if (array_key_exists('is_active', $data)) {
            $staff->is_active = (bool) $data['is_active'];
        }

        if (! empty($data['password'])) {
            $plainPassword = $data['password'];
            $staff->password = Hash::make($plainPassword);

            if ($this->shouldSendCredentialsEmail($data)) {
                $staff->credentialsEmailSent = app(UserCredentialsMailService::class)
                    ->sendLoginCredentials($staff, $plainPassword, $staff->company?->name);
            }
        }

        $staff->save();

        return $staff;
    }

    public function staffDataCounts(User $staff): array
    {
        $id = $staff->id;

        return [
            'leads' => Lead::withoutGlobalScopes()->where('user_id', $id)->count(),
            'tasks' => LeadTask::withoutGlobalScopes()->where('user_id', $id)->count(),
            'follow_ups' => FollowUp::query()->where('user_id', $id)->count(),
            'calls' => LeadCall::query()->where('user_id', $id)->count(),
            'visits' => SiteVisit::query()->where('user_id', $id)->count(),
            'notes' => LeadNote::query()->where('user_id', $id)->count(),
            'attachments' => LeadAttachment::query()->where('user_id', $id)->count(),
            'activity_logs' => LeadActivityLog::query()->where('user_id', $id)->count(),
        ];
    }

    public function deleteWithTransfer(User $staff, User $transferTo): void
    {
        if ($staff->id === $transferTo->id) {
            throw new RuntimeException('Choose a different staff member to transfer data to.');
        }

        if ($staff->company_id !== $transferTo->company_id) {
            throw new RuntimeException('Transfer target must belong to the same agency.');
        }

        if (! in_array($transferTo->role, $this->planLimits->staffSeatRoles(), true)) {
            throw new RuntimeException('Transfer target must be an active team member.');
        }

        DB::transaction(function () use ($staff, $transferTo) {
            $fromId = $staff->id;
            $toId = $transferTo->id;

            Lead::withoutGlobalScopes()->where('user_id', $fromId)->update(['user_id' => $toId]);
            Lead::withoutGlobalScopes()->where('created_by', $fromId)->update(['created_by' => $toId]);
            LeadTask::withoutGlobalScopes()->where('user_id', $fromId)->update(['user_id' => $toId]);
            FollowUp::query()->where('user_id', $fromId)->update(['user_id' => $toId]);
            LeadCall::query()->where('user_id', $fromId)->update(['user_id' => $toId]);
            SiteVisit::query()->where('user_id', $fromId)->update(['user_id' => $toId]);
            LeadNote::query()->where('user_id', $fromId)->update(['user_id' => $toId]);
            LeadAttachment::query()->where('user_id', $fromId)->update(['user_id' => $toId]);
            LeadActivityLog::query()->where('user_id', $fromId)->update(['user_id' => $toId]);
            LeadTask::withoutGlobalScopes()->where('created_by', $fromId)->update(['created_by' => $toId]);

            $staff->delete();
        });
    }

    private function resolvePlainPassword(array $data, string $field = 'password'): string
    {
        if (! empty($data['generate_password']) || empty($data[$field])) {
            return PasswordGenerator::make();
        }

        return (string) $data[$field];
    }

    private function shouldSendCredentialsEmail(array $data): bool
    {
        return filter_var($data['send_credentials_email'] ?? false, FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * @return array{0: string, 1: string} role, staff_level
     */
    private function resolveRoleAndLevel(array $data): array
    {
        $typeKey = $data['staff_type'] ?? null;
        if ($typeKey && array_key_exists($typeKey, config('staff.types', []))) {
            $mapped = User::resolveStaffType($typeKey);

            return [$mapped['role'], $mapped['staff_level']];
        }

        $role = $data['role'] ?? 'staff';
        if (! in_array($role, ['staff', 'sales_manager'], true)) {
            $role = 'staff';
        }

        $level = $data['staff_level'] ?? config('staff.default_level', 'agent');
        if (! array_key_exists($level, config('staff.levels', []))) {
            $level = config('staff.default_level', 'agent');
        }

        if ($role === 'sales_manager') {
            $level = config('staff.default_level', 'agent');
        }

        return [$role, $level];
    }

    public function staffForCompany(Company $company)
    {
        return User::where('company_id', $company->id)
            ->whereIn('role', $this->planLimits->staffSeatRoles())
            ->orderBy('name')
            ->get();
    }
}
