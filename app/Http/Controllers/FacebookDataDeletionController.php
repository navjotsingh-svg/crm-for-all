<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FacebookDataDeletionController extends Controller
{
    /**
     * Public instructions page — paste this URL in Meta → Settings → Basic → Data deletion.
     */
    public function instructions(): View
    {
        return view('landing.data-deletion', [
            'appName' => config('saas.name'),
            'supportEmail' => config('saas.support_email'),
        ]);
    }

    /**
     * Meta Data Deletion Callback (POST with signed_request).
     * Optional: use as "Data deletion callback URL" if Meta asks for a callback instead of instructions only.
     */
    public function callback(Request $request): JsonResponse
    {
        $signedRequest = $request->input('signed_request');
        $secret = config('services.facebook.client_secret');

        if (! $signedRequest || ! $secret) {
            return response()->json(['error' => 'Invalid request'], 400);
        }

        $data = $this->parseSignedRequest($signedRequest, $secret);
        if (! $data || empty($data['user_id'])) {
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        $facebookUserId = (string) $data['user_id'];
        $confirmationCode = Str::upper(Str::random(12));

        $this->purgeMetaDataForFacebookUser($facebookUserId);

        Log::info('Facebook data deletion request processed', [
            'facebook_user_id' => $facebookUserId,
            'confirmation_code' => $confirmationCode,
        ]);

        return response()->json([
            'url' => route('data-deletion.status', ['code' => $confirmationCode]),
            'confirmation_code' => $confirmationCode,
        ]);
    }

    public function status(string $code): View
    {
        return view('landing.data-deletion-status', [
            'code' => $code,
            'appName' => config('saas.name'),
        ]);
    }

    private function parseSignedRequest(string $signedRequest, string $secret): ?array
    {
        $parts = explode('.', $signedRequest, 2);
        if (count($parts) !== 2) {
            return null;
        }

        [$encodedSig, $payload] = $parts;

        $sig = base64_decode(strtr($encodedSig, '-_', '+/'), true);
        $data = json_decode(base64_decode(strtr($payload, '-_', '+/'), true), true);

        if (! is_array($data) || ! $sig) {
            return null;
        }

        $expectedSig = hash_hmac('sha256', $payload, $secret, true);

        if (! hash_equals($expectedSig, $sig)) {
            return null;
        }

        return $data;
    }

    private function purgeMetaDataForFacebookUser(string $facebookUserId): void
    {
        Company::query()
            ->where('settings->meta->facebook_user_id', $facebookUserId)
            ->each(function (Company $company) {
                $settings = $company->settings ?? [];
                unset($settings['meta']);
                $company->update(['settings' => $settings]);
            });
    }
}
