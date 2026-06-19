<?php

namespace App\Services;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class WhatsAppIntegrationSettingsService
{
    public function webhookUrl(): string
    {
        if ($url = config('whatsapp.webhook_url')) {
            return $url;
        }

        return url(config('whatsapp.webhook_path', '/webhooks/whatsapp'));
    }

    public function webhookUrlForCompany(Company $company): string
    {
        if ($url = config('whatsapp.webhook_url')) {
            return rtrim($url, '/').'/'.$company->slug;
        }

        $base = trim(config('whatsapp.webhook_path', '/webhooks/whatsapp'), '/');

        return url($base.'/'.$company->slug);
    }

    public function settings(Company $company): array
    {
        return $company->settings['whatsapp'] ?? [];
    }

    public function isEnabled(Company $company): bool
    {
        return (bool) ($this->settings($company)['enabled'] ?? false);
    }

    public function connectionSummary(Company $company): array
    {
        $wa = $this->settings($company);

        return [
            'enabled' => (bool) ($wa['enabled'] ?? false),
            'phone_number_id' => $wa['phone_number_id'] ?? null,
            'waba_id' => $wa['waba_id'] ?? null,
            'display_phone_number' => $wa['display_phone_number'] ?? null,
            'has_token' => ! empty($wa['access_token']),
            'verify_token' => $wa['verify_token'] ?? null,
        ];
    }

    public function updateFromRequest(Company $company, Request $request): void
    {
        $validated = $request->validate([
            'whatsapp_enabled' => ['nullable', 'boolean'],
            'whatsapp_phone_number_id' => ['nullable', 'string', 'max:100'],
            'whatsapp_waba_id' => ['nullable', 'string', 'max:100'],
            'whatsapp_display_phone_number' => ['nullable', 'string', 'max:30'],
            'whatsapp_access_token' => ['nullable', 'string', 'max:500'],
            'whatsapp_default_assign_user_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $settings = $company->settings ?? [];
        $previous = $settings['whatsapp'] ?? [];

        $settings['whatsapp'] = [
            'enabled' => $request->boolean('whatsapp_enabled'),
            'phone_number_id' => $validated['whatsapp_phone_number_id'] ?? null,
            'waba_id' => $validated['whatsapp_waba_id'] ?? null,
            'display_phone_number' => $validated['whatsapp_display_phone_number'] ?? null,
            'access_token' => $request->filled('whatsapp_access_token')
                ? $validated['whatsapp_access_token']
                : ($previous['access_token'] ?? null),
            'facebook_user_id' => $request->input('whatsapp_facebook_user_id') ?? ($previous['facebook_user_id'] ?? null),
            'verify_token' => $previous['verify_token'] ?? config('whatsapp.verify_token'),
            'default_assign_user_id' => $validated['whatsapp_default_assign_user_id'] ?? null,
        ];

        if (empty($settings['whatsapp']['verify_token'])) {
            $settings['whatsapp']['verify_token'] = Str::random(24);
        }

        $company->update(['settings' => $settings]);
    }
}
