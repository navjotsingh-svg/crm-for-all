<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FacebookMetaOAuthService;
use App\Services\MetaIntegrationSettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class MetaOAuthController extends Controller
{
    // public function redirect(): RedirectResponse
    // {
    //     $scopes = [
    //         'pages_show_list',
    //         'pages_read_engagement',
    //         'leads_retrieval',
    //     ];

    //     return Socialite::driver('facebook')
    //         ->scopes($scopes)
    //         ->redirect();
    // }

    public function redirect(): RedirectResponse
    {
        return Socialite::driver('facebook')
            ->scopes([]) // Clear default Facebook scope (email)
            ->setScopes([
                'pages_show_list',
                'pages_read_engagement',
                'pages_manage_ads',
                'leads_retrieval',
                'business_management',
            ])
            ->redirect();
    }

    public function callback(
        Request $request,
        FacebookMetaOAuthService $fb,
        MetaIntegrationSettingsService $settings
    ): RedirectResponse {
        $company = $request->user()?->company;
        if (! $company) {
            return redirect()->route('integrations.meta')->with('error', 'No company linked to your account.');
        }

        try {
            $socialUser = Socialite::driver('facebook')->stateless()->user();
        } catch (\Throwable $e) {
            // dd([
            //     'message' => $e->getMessage(),
            //     'file' => $e->getFile(),
            //     'line' => $e->getLine(),
            // ]);

            return redirect()->route('integrations.meta')->with('error', 'Facebook login failed. Please try again.');
        }

        $userToken = $socialUser->token;
        $longLived = $fb->exchangeForLongLivedToken($userToken) ?? $userToken;

        $pages = $fb->pages($longLived);
        if (! $pages) {
            return redirect()->route('integrations.meta')->with('error', 'No Facebook Pages found. Make sure you selected the correct Business/Page permissions.');
        }

        // Use the first page by default; user can change later in Advanced section.
        $page = $pages[0];

        $fake = new Request([
            'meta_enabled' => true,
            'meta_page_id' => $page['id'] ?? null,
            'meta_access_token' => $page['access_token'] ?? null,
            'meta_facebook_user_id' => $socialUser->getId(),
            'meta_verify_token' => ($company->settings['meta']['verify_token'] ?? null) ?: config('meta.verify_token'),
            'meta_default_assign_user_id' => ($company->settings['meta']['default_assign_user_id'] ?? null),
        ]);
        $fake->setMethod('PUT');

        $settings->updateFromRequest($company, $fake);

        return redirect()
            ->route('integrations.meta')
            ->with('success', 'Meta connected successfully. Page ID and token saved.');
    }
}

