<?php

namespace App\Http\Controllers;

use App\Services\LeadListColumnService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LeadListColumnController extends Controller
{
    public function update(Request $request, LeadListColumnService $columns): JsonResponse
    {
        $user = $request->user();
        $canManageLeads = $user->canManageAllLeads();

        $request->validate([
            'columns' => ['required', 'array', 'min:1'],
            'columns.*' => ['required', 'string', 'max:64'],
        ]);

        $saved = $columns->save($user, $request->input('columns', []), $canManageLeads);

        return response()->json([
            'message' => 'Column layout saved.',
            'columns' => $saved,
        ]);
    }

    public function reset(Request $request, LeadListColumnService $columns): JsonResponse
    {
        $user = $request->user();
        $canManageLeads = $user->canManageAllLeads();

        $defaults = $columns->reset($user, $canManageLeads);

        return response()->json([
            'message' => 'Column layout reset to default.',
            'columns' => $defaults,
        ]);
    }
}
