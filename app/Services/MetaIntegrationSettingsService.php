<?php

namespace App\Services;

use App\Models\Company;
use Illuminate\Http\Request;

class MetaIntegrationSettingsService
{
    public function webhookUrl(): string
    {
        if ($url = config('meta.webhook_url')) {
            return $url;
        }

        return url(config('meta.webhook_path', '/webhooks/meta'));
    }

    public function webhookUrlForCompany(Company $company): string
    {
        if ($url = config('meta.webhook_url')) {
            return rtrim($url, '/').'/'.$company->slug;
        }

        $base = trim(config('meta.webhook_path', '/webhooks/meta'), '/');

        return url($base.'/'.$company->slug);
    }

    public function metaSettings(Company $company): array
    {
        return $company->settings['meta'] ?? [];
    }

    public function isEnabled(Company $company): bool
    {
        return (bool) ($this->metaSettings($company)['enabled'] ?? false);
    }

    public function connectionSummary(Company $company): array
    {
        $meta = $this->metaSettings($company);

        return [
            'enabled' => (bool) ($meta['enabled'] ?? false),
            'page_id' => $meta['page_id'] ?? null,
            'has_token' => ! empty($meta['access_token']),
            'verify_token' => $meta['verify_token'] ?? null,
        ];
    }

    public function updateFromRequest(Company $company, Request $request): void
    {
        $validated = $request->validate([
            'meta_enabled' => ['nullable', 'boolean'],
            'meta_page_id' => ['nullable', 'string', 'max:100'],
            'meta_access_token' => ['nullable', 'string', 'max:500'],
            'meta_verify_token' => ['nullable', 'string', 'max:100'],
            'meta_default_assign_user_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $settings = $company->settings ?? [];
        $previous = $settings['meta'] ?? [];

        $settings['meta'] = [
            'enabled' => $request->boolean('meta_enabled'),
            'page_id' => $validated['meta_page_id'] ?? null,
            'access_token' => $request->filled('meta_access_token')
                ? $validated['meta_access_token']
                : ($previous['access_token'] ?? null),
            'facebook_user_id' => $request->input('meta_facebook_user_id') ?? ($previous['facebook_user_id'] ?? null),
            'verify_token' => $validated['meta_verify_token'] ?? config('meta.verify_token'),
            'default_assign_user_id' => $validated['meta_default_assign_user_id'] ?? null,
        ];

        $company->update(['settings' => $settings]);
    }
}
