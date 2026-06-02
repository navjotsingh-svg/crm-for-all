<?php

namespace App\Services;

use App\Models\Company;
use App\Models\User;
use App\Support\PasswordGenerator;
use Illuminate\Support\Facades\Hash;

class StaffService
{
    public function __construct(
        private PlanLimitService $planLimits
    ) {}

    public function canAddStaff(Company $company): bool
    {
        return $this->planLimits->canAddUser($company);
    }

    public function createStaff(Company $company, array $data): User
    {
        if (! $this->canAddStaff($company)) {
            throw new \RuntimeException('Staff limit reached for this company plan.');
        }

        $role = $data['role'] ?? 'staff';
        if (! in_array($role, ['staff', 'sales_manager'], true)) {
            $role = 'staff';
        }

        $level = $data['staff_level'] ?? config('staff.default_level', 'agent');
        if (! array_key_exists($level, config('staff.levels', []))) {
            $level = config('staff.default_level', 'agent');
        }

        $plainPassword = $this->resolvePlainPassword($data);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($plainPassword),
            'role' => $role,
            'staff_level' => $role === 'staff' ? $level : config('staff.default_level', 'agent'),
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

        if (array_key_exists('role', $data) && in_array($data['role'], ['staff', 'sales_manager'], true)) {
            $staff->role = $data['role'];
            if ($staff->role === 'sales_manager') {
                $staff->staff_level = config('staff.default_level', 'agent');
            }
        }

        if (array_key_exists('is_active', $data)) {
            $staff->is_active = (bool) $data['is_active'];
        }

        if (array_key_exists('staff_level', $data) && $staff->isStaff()) {
            $level = $data['staff_level'];
            if (array_key_exists($level, config('staff.levels', []))) {
                $staff->staff_level = $level;
            }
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

    public function staffForCompany(Company $company)
    {
        return User::where('company_id', $company->id)
            ->where('role', 'staff')
            ->orderBy('name')
            ->get();
    }
}
