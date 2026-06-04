<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\GoogleAdsApiClient;
use App\Services\GoogleAdsIntegrationSettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class GoogleAdsOAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')
            ->scopes(['https://www.googleapis.com/auth/adwords'])
            ->with([
                'access_type' => 'offline',
                'prompt' => 'consent',
            ])
            ->redirect();
    }

    public function callback(
        Request $request,
        GoogleAdsApiClient $api,
        GoogleAdsIntegrationSettingsService $settings
    ): RedirectResponse {
        $company = $request->user()?->company;
        if (! $company) {
            return redirect()->route('integrations.google')->with('error', 'No company linked to your account.');
        }

        if (! $api->platformConfigured()) {
            return redirect()->route('integrations.google')->with(
                'error',
                'Google Ads API is not configured on this server (GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRET, GOOGLE_ADS_DEVELOPER_TOKEN).'
            );
        }

        try {
            $socialUser = Socialite::driver('google')->stateless()->user();
        } catch (\Throwable) {
            return redirect()->route('integrations.google')->with('error', 'Google sign-in failed. Please try again.');
        }

        $refreshToken = $socialUser->refreshToken;
        if (! $refreshToken) {
            return redirect()->route('integrations.google')->with(
                'error',
                'Google did not return a refresh token. Disconnect the app in your Google Account permissions and connect again.'
            );
        }

        $accessToken = $socialUser->token;
        if (! $accessToken) {
            $json = app(\App\Services\GoogleAdsOAuthService::class)->refreshAccessToken($refreshToken);
            $accessToken = $json['access_token'] ?? null;
        }

        if (! $accessToken) {
            return redirect()->route('integrations.google')->with('error', 'Could not obtain Google Ads access token.');
        }

        try {
            $resourceNames = $api->listAccessibleCustomers($accessToken);
        } catch (\Throwable $e) {
            return redirect()->route('integrations.google')->with('error', $e->getMessage());
        }

        if ($resourceNames === []) {
            return redirect()->route('integrations.google')->with(
                'error',
                'No Google Ads accounts found for this Google user. Use an account with access to your Ads customer.'
            );
        }

        $customerId = $api->customerIdFromResourceName($resourceNames[0]);

        $settings->saveOAuthConnection(
            $company,
            $refreshToken,
            $socialUser->getId(),
            $socialUser->getEmail(),
            $customerId,
            null,
            config('google_ads.login_customer_id')
        );

        $accountNote = count($resourceNames) > 1
            ? ' Multiple Ads accounts detected — set the correct Customer ID in Advanced setup if needed.'
            : '';

        return redirect()
            ->route('integrations.google')
            ->with('success', 'Google Ads connected successfully. Customer ID '.$customerId.' saved.'.$accountNote);
    }
}
