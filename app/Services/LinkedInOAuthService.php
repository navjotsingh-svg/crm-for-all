<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class LinkedInOAuthService
{
    public function platformConfigured(): bool
    {
        return (bool) config('services.linkedin.client_id')
            && (bool) config('services.linkedin.client_secret');
    }

    public function authorizationUrl(string $state): string
    {
        $query = http_build_query([
            'response_type' => 'code',
            'client_id' => config('services.linkedin.client_id'),
            'redirect_uri' => config('services.linkedin.redirect'),
            'state' => $state,
            'scope' => implode(' ', config('linkedin.scopes', [])),
        ]);

        return 'https://www.linkedin.com/oauth/v2/authorization?'.$query;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function exchangeAuthorizationCode(string $code): ?array
    {
        $response = Http::asForm()->post('https://www.linkedin.com/oauth/v2/accessToken', [
            'grant_type' => 'authorization_code',
            'code' => $code,
            'redirect_uri' => config('services.linkedin.redirect'),
            'client_id' => config('services.linkedin.client_id'),
            'client_secret' => config('services.linkedin.client_secret'),
        ]);

        if (! $response->successful()) {
            return null;
        }

        return $response->json();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function refreshAccessToken(string $refreshToken): ?array
    {
        $response = Http::asForm()->post('https://www.linkedin.com/oauth/v2/accessToken', [
            'grant_type' => 'refresh_token',
            'refresh_token' => $refreshToken,
            'client_id' => config('services.linkedin.client_id'),
            'client_secret' => config('services.linkedin.client_secret'),
        ]);

        if (! $response->successful()) {
            return null;
        }

        return $response->json();
    }
}
