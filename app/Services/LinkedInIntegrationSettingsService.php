<?php

namespace App\Services;

use App\Models\Company;
use Illuminate\Http\Request;

class LinkedInIntegrationSettingsService
{
    public function settings(Company $company): array
    {
        return $company->settings['linkedin'] ?? [];
    }

    public function connectionSummary(Company $company): array
    {
        $li = $this->settings($company);

        return [
            'enabled' => (bool) ($li['enabled'] ?? false),
            'sponsored_account_id' => $li['sponsored_account_id'] ?? null,
            'has_token' => ! empty($li['refresh_token']) || ! empty($li['access_token']),
            'account_name' => $li['sponsored_account_name'] ?? null,
        ];
    }

    public function updateFromRequest(Company $company, Request $request): void
    {
        $validated = $request->validate([
            'linkedin_enabled' => ['nullable', 'boolean'],
            'linkedin_sponsored_account_id' => ['nullable', 'string', 'max:30'],
            'linkedin_default_assign_user_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $settings = $company->settings ?? [];
        $previous = $settings['linkedin'] ?? [];

        $accountId = $validated['linkedin_sponsored_account_id'] ?? null;
        if ($accountId !== null && $accountId !== '') {
            $accountId = preg_replace('/\D/', '', $accountId);
        } else {
            $accountId = $previous['sponsored_account_id'] ?? null;
        }

        $settings['linkedin'] = [
            'enabled' => $request->boolean('linkedin_enabled'),
            'access_token' => $previous['access_token'] ?? null,
            'refresh_token' => $previous['refresh_token'] ?? null,
            'token_expires_at' => $previous['token_expires_at'] ?? null,
            'linkedin_member_id' => $previous['linkedin_member_id'] ?? null,
            'linkedin_email' => $previous['linkedin_email'] ?? null,
            'sponsored_account_id' => $accountId ?: null,
            'sponsored_account_name' => $previous['sponsored_account_name'] ?? null,
            'sponsored_account_urn' => $previous['sponsored_account_urn'] ?? null,
            'default_assign_user_id' => $validated['linkedin_default_assign_user_id'] ?? null,
            'last_sync_at' => $previous['last_sync_at'] ?? null,
        ];

        $company->update(['settings' => $settings]);
    }

    public function saveOAuthConnection(
        Company $company,
        string $accessToken,
        ?string $refreshToken,
        ?int $expiresIn,
        ?string $memberId,
        ?string $email,
        ?string $sponsoredAccountId,
        ?string $sponsoredAccountName,
        ?string $sponsoredAccountUrn
    ): void {
        $settings = $company->settings ?? [];
        $previous = $settings['linkedin'] ?? [];

        $settings['linkedin'] = [
            'enabled' => true,
            'access_token' => $accessToken,
            'refresh_token' => $refreshToken ?? ($previous['refresh_token'] ?? null),
            'token_expires_at' => $expiresIn
                ? now()->addSeconds($expiresIn)->toIso8601String()
                : ($previous['token_expires_at'] ?? null),
            'linkedin_member_id' => $memberId ?? ($previous['linkedin_member_id'] ?? null),
            'linkedin_email' => $email ?? ($previous['linkedin_email'] ?? null),
            'sponsored_account_id' => $sponsoredAccountId
                ? preg_replace('/\D/', '', $sponsoredAccountId)
                : ($previous['sponsored_account_id'] ?? null),
            'sponsored_account_name' => $sponsoredAccountName ?? ($previous['sponsored_account_name'] ?? null),
            'sponsored_account_urn' => $sponsoredAccountUrn ?? ($previous['sponsored_account_urn'] ?? null),
            'default_assign_user_id' => $previous['default_assign_user_id'] ?? null,
            'last_sync_at' => $previous['last_sync_at'] ?? null,
        ];

        $company->update(['settings' => $settings]);
    }

    public function persistTokens(Company $company, array $tokenPayload): void
    {
        $settings = $company->settings ?? [];
        $linkedin = $settings['linkedin'] ?? [];

        $linkedin['access_token'] = $tokenPayload['access_token'] ?? $linkedin['access_token'] ?? null;
        if (! empty($tokenPayload['refresh_token'])) {
            $linkedin['refresh_token'] = $tokenPayload['refresh_token'];
        }
        if (! empty($tokenPayload['expires_in'])) {
            $linkedin['token_expires_at'] = now()
                ->addSeconds((int) $tokenPayload['expires_in'])
                ->toIso8601String();
        }

        $settings['linkedin'] = $linkedin;
        $company->update(['settings' => $settings]);
    }
}
