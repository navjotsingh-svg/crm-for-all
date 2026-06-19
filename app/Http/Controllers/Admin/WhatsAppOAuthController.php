<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FacebookMetaOAuthService;
use App\Services\WhatsAppIntegrationSettingsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class WhatsAppOAuthController extends Controller
{
    public function redirect(): RedirectResponse
    {
        $scopes = [
            'business_management',
            'whatsapp_business_management',
            'whatsapp_business_messaging',
        ];

        return Socialite::driver('facebook')
            ->scopes($scopes)
            ->redirect();
    }

    public function callback(
        Request $request,
        FacebookMetaOAuthService $fb,
        WhatsAppIntegrationSettingsService $settings
    ): RedirectResponse {
        $company = $request->user()?->company;
        if (! $company) {
            return redirect()->route('integrations.whatsapp')->with('error', 'No company linked to your account.');
        }

        try {
            $socialUser = Socialite::driver('facebook')->stateless()->user();
        } catch (\Throwable) {
            return redirect()->route('integrations.whatsapp')->with('error', 'Facebook login failed. Please try again.');
        }

        $userToken = $socialUser->token;
        $longLived = $fb->exchangeForLongLivedToken($userToken) ?? $userToken;
        $phone = $fb->firstWhatsAppPhoneNumber($longLived);

        if (! $phone) {
            return redirect()->route('integrations.whatsapp')->with(
                'error',
                'No WhatsApp Business phone number found. Connect a WABA in Meta Business Suite, then try again.'
            );
        }

        $fake = new Request([
            'whatsapp_enabled' => true,
            'whatsapp_phone_number_id' => $phone['id'],
            'whatsapp_waba_id' => $phone['waba_id'],
            'whatsapp_display_phone_number' => $phone['display_phone_number'],
            'whatsapp_access_token' => $longLived,
            'whatsapp_facebook_user_id' => $socialUser->getId(),
            'whatsapp_default_assign_user_id' => ($company->settings['whatsapp']['default_assign_user_id'] ?? null),
        ]);
        $fake->setMethod('PUT');

        $settings->updateFromRequest($company, $fake);

        return redirect()
            ->route('integrations.whatsapp')
            ->with('success', 'WhatsApp connected successfully. Phone number and token saved.');
    }
}
