<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\LinkedInApiClient;
use App\Services\LinkedInIntegrationSettingsService;
use App\Services\LinkedInOAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class LinkedInOAuthController extends Controller
{
    public function redirect(Request $request, LinkedInOAuthService $oauth): RedirectResponse
    {
        if (! $oauth->platformConfigured()) {
            return redirect()->route('integrations.linkedin')
                ->with('error', 'LinkedIn OAuth is not configured (LINKEDIN_CLIENT_ID / LINKEDIN_CLIENT_SECRET).');
        }

        $state = Str::random(40);
        $request->session()->put('linkedin_oauth_state', $state);

        return redirect()->away($oauth->authorizationUrl($state));
    }

    public function callback(
        Request $request,
        LinkedInOAuthService $oauth,
        LinkedInApiClient $api,
        LinkedInIntegrationSettingsService $settings
    ): RedirectResponse {
        $company = $request->user()?->company;
        if (! $company) {
            return redirect()->route('integrations.linkedin')->with('error', 'No company linked to your account.');
        }

        $expectedState = $request->session()->pull('linkedin_oauth_state');
        if (! $expectedState || $request->query('state') !== $expectedState) {
            return redirect()->route('integrations.linkedin')->with('error', 'LinkedIn sign-in state mismatch. Please try again.');
        }

        if ($request->filled('error')) {
            return redirect()->route('integrations.linkedin')->with(
                'error',
                'LinkedIn authorization denied: '.($request->query('error_description') ?? $request->query('error'))
            );
        }

        $code = $request->query('code');
        if (! $code) {
            return redirect()->route('integrations.linkedin')->with('error', 'LinkedIn did not return an authorization code.');
        }

        $tokenPayload = $oauth->exchangeAuthorizationCode($code);
        if (! $tokenPayload || empty($tokenPayload['access_token'])) {
            return redirect()->route('integrations.linkedin')->with('error', 'LinkedIn token exchange failed. Check app redirect URI and scopes.');
        }

        $accessToken = $tokenPayload['access_token'];

        try {
            $accounts = $api->listAuthenticatedAdAccounts($accessToken);
        } catch (\Throwable $e) {
            return redirect()->route('integrations.linkedin')->with('error', $e->getMessage());
        }

        if ($accounts === []) {
            return redirect()->route('integrations.linkedin')->with(
                'error',
                'No LinkedIn ad accounts found for this user. You need Campaign Manager access with Lead Sync API approved.'
            );
        }

        $first = $accounts[0];

        $settings->saveOAuthConnection(
            $company,
            $accessToken,
            $tokenPayload['refresh_token'] ?? null,
            isset($tokenPayload['expires_in']) ? (int) $tokenPayload['expires_in'] : null,
            null,
            null,
            $first['account_id'],
            $first['name'],
            $first['account_urn']
        );

        $note = count($accounts) > 1
            ? ' Multiple ad accounts detected — set the correct Sponsored Account ID in Advanced setup if needed.'
            : '';

        return redirect()
            ->route('integrations.linkedin')
            ->with('success', 'LinkedIn connected. Ad account '.$first['account_id'].' saved.'.$note);
    }
}
