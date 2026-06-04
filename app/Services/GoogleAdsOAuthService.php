<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class GoogleAdsOAuthService
{
    public function refreshAccessToken(string $refreshToken): ?array
    {
        $clientId = config('services.google.client_id');
        $clientSecret = config('services.google.client_secret');

        if (! $clientId || ! $clientSecret) {
            return null;
        }

        $response = Http::asForm()->post('https://oauth2.googleapis.com/token', [
            'client_id' => $clientId,
            'client_secret' => $clientSecret,
            'refresh_token' => $refreshToken,
            'grant_type' => 'refresh_token',
        ]);

        if (! $response->successful()) {
            return null;
        }

        return $response->json();
    }
}
