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
}

