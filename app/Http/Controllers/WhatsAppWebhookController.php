<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Services\WhatsAppLeadSyncService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WhatsAppWebhookController extends Controller
{
    public function verify(Request $request, WhatsAppLeadSyncService $sync, ?Company $company = null)
    {
        $token = (string) $request->query('hub_verify_token', '');

        if ($sync->verifyToken($token, $company)) {
            return response($request->query('hub_challenge'), 200);
        }

        abort(403, 'Invalid verify token');
    }

    public function receive(Request $request, WhatsAppLeadSyncService $sync, ?Company $company = null)
    {
        if (($request->input('object') ?? '') !== 'whatsapp_business_account') {
            return response()->json(['success' => true]);
        }

        foreach ($request->input('entry', []) as $entry) {
            try {
                $sync->processWebhookEntry($entry, $company);
            } catch (\Throwable $e) {
                Log::error('WhatsApp webhook entry failed', [
                    'company_id' => $company?->id,
                    'message' => $e->getMessage(),
                ]);
            }
        }

        return response()->json(['success' => true]);
    }
}
