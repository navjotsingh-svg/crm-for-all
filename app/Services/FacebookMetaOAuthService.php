<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FacebookMetaOAuthService
{
    public function exchangeForLongLivedToken(string $userAccessToken): ?string
    {
        $appId = config('services.facebook.client_id');
        $appSecret = config('services.facebook.client_secret');

        if (! $appId || ! $appSecret) {
            return null;
        }

        $res = Http::get('https://graph.facebook.com/oauth/access_token', [
            'grant_type' => 'fb_exchange_token',
            'client_id' => $appId,
            'client_secret' => $appSecret,
            'fb_exchange_token' => $userAccessToken,
        ]);

        if (! $res->ok()) {
            Log::warning('Meta OAuth: token exchange failed', ['status' => $res->status(), 'body' => $res->body()]);
            return null;
        }

        return $res->json('access_token');
    }

    /**
     * Fetch pages the user can manage and a page access token.
     * Returns array of: [id, name, access_token] items.
     */
    public function pages(string $userAccessToken): array
    {
        $res = Http::get('https://graph.facebook.com/me/accounts', [
            'access_token' => $userAccessToken,
            'fields' => 'id,name,access_token',
        ]);

        if (! $res->ok()) {
            Log::warning('Meta OAuth: page list failed', ['status' => $res->status(), 'body' => $res->body()]);
            return [];
        }

        return $res->json('data') ?? [];
    }

    /**
     * @return array{id: string, display_phone_number: string, verified_name: string, waba_id: string}|null
     */
    public function firstWhatsAppPhoneNumber(string $userAccessToken): ?array
    {
        $version = config('whatsapp.graph_version', 'v21.0');

        $res = Http::get("https://graph.facebook.com/{$version}/me", [
            'access_token' => $userAccessToken,
            'fields' => 'businesses{owned_whatsapp_business_accounts{id,name,phone_numbers{id,display_phone_number,verified_name}}}',
        ]);

        if (! $res->ok()) {
            Log::warning('WhatsApp OAuth: business lookup failed', ['status' => $res->status(), 'body' => $res->body()]);

            return null;
        }

        foreach ($res->json('businesses.data') ?? [] as $business) {
            foreach ($business['owned_whatsapp_business_accounts']['data'] ?? [] as $waba) {
                $phone = $waba['phone_numbers']['data'][0] ?? null;
                if ($phone && ! empty($phone['id'])) {
                    return [
                        'id' => (string) $phone['id'],
                        'display_phone_number' => (string) ($phone['display_phone_number'] ?? ''),
                        'verified_name' => (string) ($phone['verified_name'] ?? ''),
                        'waba_id' => (string) ($waba['id'] ?? ''),
                    ];
                }
            }
        }

        return null;
    }
}

