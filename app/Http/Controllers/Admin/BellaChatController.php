<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\BellaChatService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BellaChatController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('dashboard')->with('open_bella', true);
    }

    public function ask(Request $request, BellaChatService $bella): JsonResponse
    {
        $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $companyId = auth()->user()->company_id;
        abort_unless($companyId, 403);

        $history = session('bella_history', []);
        $result = $bella->ask($request->message, $companyId, $history);

        $history[] = ['role' => 'user', 'content' => $request->message];
        $history[] = [
            'role' => 'assistant',
            'content' => $result['reply'],
            'stats' => $result['stats'],
            'links' => $result['links'],
        ];

        session([
            'bella_history' => array_slice($history, -config('bella.max_history', 20)),
        ]);

        return response()->json($result);
    }

    public function clear(): JsonResponse
    {
        session()->forget('bella_history');

        return response()->json(['message' => 'Conversation cleared.']);
    }
}
