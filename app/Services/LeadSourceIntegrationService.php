<?php

namespace App\Services;

use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class LeadSourceIntegrationService
{
    public function providerSlugs(): array
    {
        return array_keys(config('integrations.providers', []));
    }

    public function provider(string $slug): array
    {
        $provider = config("integrations.providers.{$slug}");

        if (! $provider) {
            throw new InvalidArgumentException("Unknown integration: {$slug}");
        }

        return array_merge(['slug' => $slug], $provider);
    }

    public function catalogForCompany(?Company $company): Collection
    {
        return collect(config('integrations.providers', []))
            ->map(function (array $provider, string $slug) use ($company) {
                $settings = $company ? $this->settings($company, $slug) : [];

                return array_merge($provider, [
                    'slug' => $slug,
                    'enabled' => (bool) ($settings['enabled'] ?? false),
                    'configured' => $this->isConfigured($slug, $settings, $company),
                ]);
            });
    }

    public function groupedForCompany(?Company $company): Collection
    {
        $categories = config('integrations.categories', []);

        return $this->catalogForCompany($company)
            ->groupBy('category')
            ->mapWithKeys(fn ($items, $key) => [$categories[$key] ?? ucfirst($key) => $items]);
    }

    public function settings(Company $company, string $slug): array
    {
        if ($slug === 'meta') {
            return app(MetaIntegrationSettingsService::class)->metaSettings($company);
        }

        if ($slug === 'google_ads') {
            return app(GoogleAdsIntegrationSettingsService::class)->settings($company);
        }

        if ($slug === 'linkedin') {
            return app(LinkedInIntegrationSettingsService::class)->settings($company);
        }

        if ($slug === 'whatsapp') {
            return app(WhatsAppIntegrationSettingsService::class)->settings($company);
        }

        return $company->settings['integrations'][$slug] ?? [];
    }

    public function isEnabled(Company $company, string $slug): bool
    {
        return (bool) ($this->settings($company, $slug)['enabled'] ?? false);
    }

    public function updateFromRequest(Company $company, string $slug, Request $request): void
    {
        if ($slug === 'meta') {
            app(MetaIntegrationSettingsService::class)->updateFromRequest($company, $request);

            return;
        }

        $this->provider($slug);

        $validated = $request->validate([
            'enabled' => ['nullable', 'boolean'],
            'partner_id' => ['nullable', 'string', 'max:120'],
            'api_key' => ['nullable', 'string', 'max:255'],
            'api_secret' => ['nullable', 'string', 'max:255'],
            'webhook_email' => ['nullable', 'email', 'max:255'],
            'default_assign_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $settings = $company->settings ?? [];
        $previous = $settings['integrations'][$slug] ?? [];

        $settings['integrations'][$slug] = [
            'enabled' => $request->boolean('enabled'),
            'partner_id' => $validated['partner_id'] ?? null,
            'api_key' => $request->filled('api_key')
                ? $validated['api_key']
                : ($previous['api_key'] ?? null),
            'api_secret' => $request->filled('api_secret')
                ? $validated['api_secret']
                : ($previous['api_secret'] ?? null),
            'webhook_email' => $validated['webhook_email'] ?? null,
            'default_assign_user_id' => $validated['default_assign_user_id'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'lead_source' => config("integrations.providers.{$slug}.lead_source"),
            'updated_at' => now()->toIso8601String(),
        ];

        $company->update(['settings' => $settings]);
    }

    public function inboundWebhookUrl(Company $company, string $slug): string
    {
        return url('/webhooks/leads/'.$company->slug.'/'.$slug);
    }

    private function isConfigured(string $slug, array $settings, ?Company $company): bool
    {
        if ($slug === 'meta' && $company) {
            $summary = app(MetaIntegrationSettingsService::class)->connectionSummary($company);

            return $summary['enabled'] && $summary['page_id'] && $summary['has_token'];
        }

        if ($slug === 'google_ads' && $company) {
            $summary = app(GoogleAdsIntegrationSettingsService::class)->connectionSummary($company);

            return $summary['enabled'] && $summary['customer_id'] && $summary['has_refresh_token'];
        }

        if ($slug === 'linkedin' && $company) {
            $summary = app(LinkedInIntegrationSettingsService::class)->connectionSummary($company);

            return $summary['enabled'] && $summary['sponsored_account_id'] && $summary['has_token'];
        }

        if ($slug === 'whatsapp' && $company) {
            $summary = app(WhatsAppIntegrationSettingsService::class)->connectionSummary($company);

            return $summary['enabled'] && $summary['phone_number_id'] && $summary['has_token'];
        }

        if (! ($settings['enabled'] ?? false)) {
            return false;
        }

        return ! empty($settings['api_key'])
            || ! empty($settings['partner_id'])
            || ! empty($settings['webhook_email']);
    }
}
