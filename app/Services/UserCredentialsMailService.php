<?php

namespace App\Services;

use App\Mail\UserLoginCredentialsMail;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class UserCredentialsMailService
{
    public function sendLoginCredentials(
        User $user,
        string $plainPassword,
        ?string $companyName = null,
        ?string $roleLabel = null,
    ): bool {
        $roleLabel = $roleLabel ?? $user->adminlte_desc();

        try {
            Mail::to($user->email)->send(new UserLoginCredentialsMail(
                user: $user,
                plainPassword: $plainPassword,
                loginUrl: route('login'),
                companyName: $companyName,
                roleLabel: $roleLabel,
            ));

            return true;
        } catch (\Throwable $e) {
            Log::error('Failed to send login credentials email', [
                'user_id' => $user->id,
                'email' => $user->email,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }
}
