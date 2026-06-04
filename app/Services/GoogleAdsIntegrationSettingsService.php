<?php

namespace App\Services;

use App\Models\Company;
use Illuminate\Http\Request;

class GoogleAdsIntegrationSettingsService
{
    public function settings(Company $company): array
    {
        return $company->settings['google_ads'] ?? [];
    }

    public function isEnabled(Company $company): bool
    {
        return (bool) ($this->settings($company)['enabled'] ?? false);
    }

    public function connectionSummary(Company $company): array
    {
        $ads = $this->settings($company);

        return [
            'enabled' => (bool) ($ads['enabled'] ?? false),
            'customer_id' => $ads['customer_id'] ?? null,
            'has_refresh_token' => ! empty($ads['refresh_token']),
            'customer_name' => $ads['customer_descriptive_name'] ?? null,
        ];
    }

    public function updateFromRequest(Company $company, Request $request): void
    {
        $validated = $request->validate([
            'google_ads_enabled' => ['nullable', 'boolean'],
            'google_ads_customer_id' => ['nullable', 'string', 'max:20'],
            'google_ads_login_customer_id' => ['nullable', 'string', 'max:20'],
            'google_ads_default_assign_user_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $settings = $company->settings ?? [];
        $previous = $settings['google_ads'] ?? [];

        $customerId = $validated['google_ads_customer_id'] ?? null;
        if ($customerId !== null && $customerId !== '') {
            $customerId = preg_replace('/\D/', '', $customerId);
        } else {
            $customerId = $previous['customer_id'] ?? null;
        }

        $loginCustomerId = $validated['google_ads_login_customer_id'] ?? null;
        if ($loginCustomerId !== null && $loginCustomerId !== '') {
            $loginCustomerId = preg_replace('/\D/', '', $loginCustomerId);
        } else {
            $loginCustomerId = $previous['login_customer_id'] ?? null;
        }

        $settings['google_ads'] = [
            'enabled' => $request->boolean('google_ads_enabled'),
            'refresh_token' => $previous['refresh_token'] ?? null,
            'google_user_id' => $previous['google_user_id'] ?? null,
            'google_email' => $previous['google_email'] ?? null,
            'customer_id' => $customerId ?: null,
            'customer_descriptive_name' => $previous['customer_descriptive_name'] ?? null,
            'login_customer_id' => $loginCustomerId ?: null,
            'default_assign_user_id' => $validated['google_ads_default_assign_user_id'] ?? null,
            'last_sync_at' => $previous['last_sync_at'] ?? null,
        ];

        $company->update(['settings' => $settings]);
    }

    public function saveOAuthConnection(
        Company $company,
        string $refreshToken,
        ?string $googleUserId,
        ?string $googleEmail,
        ?string $customerId,
        ?string $customerName,
        ?string $loginCustomerId = null
    ): void {
        $settings = $company->settings ?? [];
        $previous = $settings['google_ads'] ?? [];

        $settings['google_ads'] = [
            'enabled' => true,
            'refresh_token' => $refreshToken,
            'google_user_id' => $googleUserId ?? ($previous['google_user_id'] ?? null),
            'google_email' => $googleEmail ?? ($previous['google_email'] ?? null),
            'customer_id' => $customerId ? preg_replace('/\D/', '', $customerId) : ($previous['customer_id'] ?? null),
            'customer_descriptive_name' => $customerName ?? ($previous['customer_descriptive_name'] ?? null),
            'login_customer_id' => $loginCustomerId
                ? preg_replace('/\D/', '', $loginCustomerId)
                : ($previous['login_customer_id'] ?? config('google_ads.login_customer_id')),
            'default_assign_user_id' => $previous['default_assign_user_id'] ?? null,
            'last_sync_at' => $previous['last_sync_at'] ?? null,
        ];

        $company->update(['settings' => $settings]);
    }
}
