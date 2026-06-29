<?php

namespace App\Http\Controllers;

use App\Models\ReceptionVisit;
use App\Services\ReceptionCheckInService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReceptionController extends Controller
{
    public function __construct(
        private ReceptionCheckInService $reception
    ) {}

    public function index(Request $request): View
    {
        $this->authorizeReception();

        $user = auth()->user();
        $companyId = $user->company_id;
        $today = today()->toDateString();
        $currentStatus = trim((string) $request->input('status', ''));
        $search = trim((string) $request->input('search', ''));
        $dateFrom = $request->filled('date_from') ? (string) $request->date_from : $today;
        $dateTo = $request->filled('date_to') ? (string) $request->date_to : $today;

        if ($dateFrom > $dateTo) {
            [$dateFrom, $dateTo] = [$dateTo, $dateFrom];
        }

        $baseQuery = ReceptionVisit::query()
            ->with(['lead', 'assignedUser', 'receptionist'])
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->whereDate('checked_in_at', '>=', $dateFrom)
            ->whereDate('checked_in_at', '<=', $dateTo);

        if ($user->isReceptionist()) {
            $baseQuery->where('receptionist_id', $user->id);
        }

        $countsQuery = clone $baseQuery;
        $statusCounts = $countsQuery
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $filteredQuery = clone $baseQuery;
        if ($currentStatus !== '' && array_key_exists($currentStatus, config('reception.statuses', []))) {
            $filteredQuery->where('status', $currentStatus);
        }

        if ($search !== '') {
            $filteredQuery->where(function ($q) use ($search) {
                $q->where('visitor_name', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%')
                    ->orWhere('project', 'like', '%'.$search.'%')
                    ->orWhere('notes', 'like', '%'.$search.'%');
            });
        }

        $visits = $filteredQuery
            ->orderByDesc('checked_in_at')
            ->paginate(15)
            ->appends($request->query());

        $agents = $this->reception->assignableAgents($companyId);
        $purposes = config('reception.purposes', []);
        $statuses = config('reception.statuses', []);
        $projects = \App\Models\Project::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->where('staus', 1)
            ->orderBy('name')
            ->pluck('name')
            ->all();

        $canManageReception = $user->canManageReception();
        $stats = [
            'total' => (int) $statusCounts->sum(),
            'waiting' => (int) (($statusCounts['waiting'] ?? 0) + ($statusCounts['assigned'] ?? 0)),
            'with_agent' => (int) ($statusCounts['in_meeting'] ?? 0),
            'completed' => (int) ($statusCounts['completed'] ?? 0),
        ];

        $dateFromLabel = \Carbon\Carbon::parse($dateFrom);
        $dateToLabel = \Carbon\Carbon::parse($dateTo);
        $dateLabel = $dateFrom === $dateTo
            ? $dateFromLabel->format('l, M d, Y')
            : $dateFromLabel->format('M d, Y').' – '.$dateToLabel->format('M d, Y');
        $isTodayFilter = $dateFrom === $today && $dateTo === $today;

        return view('reception.index', compact(
            'visits',
            'agents',
            'purposes',
            'statuses',
            'projects',
            'canManageReception',
            'stats',
            'statusCounts',
            'currentStatus',
            'search',
            'dateFrom',
            'dateTo',
            'dateLabel',
            'isTodayFilter',
            'today'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeReception();

        $request->validate([
            'visitor_name' => 'required|string|max:120',
            'phone' => 'required|string|max:20',
            'purpose' => 'nullable|string|in:'.implode(',', array_keys(config('reception.purposes', []))),
            'project' => 'nullable|string|max:120',
            'notes' => 'nullable|string|max:2000',
        ]);

        try {
            $result = $this->reception->checkIn($request->only([
                'visitor_name', 'phone', 'purpose', 'project', 'notes',
            ]), auth()->user());
        } catch (\InvalidArgumentException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $msg = 'Visitor entry saved successfully.';

        if ($result['matched_lead']) {
            $msg .= ' Existing lead found for this phone number.';
        }

        if ($result['visit']->token_no) {
            $msg .= ' Token #'.$result['visit']->token_no.'.';
        }

        return redirect()->route('reception.index')->with('success', $msg);
    }

    public function updateStatus(Request $request, ReceptionVisit $visit): RedirectResponse
    {
        $this->authorizeReceptionManager();
        $this->authorizeVisit($visit);

        $request->validate([
            'status' => 'required|string|in:'.implode(',', array_keys(config('reception.statuses', []))),
        ]);

        try {
            $this->reception->updateStatus($visit, $request->status);
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Visitor status updated.');
    }

    public function convert(Request $request, ReceptionVisit $visit): RedirectResponse|JsonResponse
    {
        $this->authorizeReceptionManager();
        $this->authorizeVisit($visit);

        $request->validate([
            'assigned_user_id' => 'nullable|exists:users,id',
        ]);

        try {
            $result = $this->reception->convertToLead(
                $visit,
                auth()->user(),
                $request->filled('assigned_user_id') ? (int) $request->assigned_user_id : null
            );
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        $message = $result['created_lead']
            ? 'Visitor converted to a new lead.'
            : 'Visitor linked to an existing lead.';

        if ($result['visit']->assignedUser) {
            $message .= ' Assigned to '.$result['visit']->assignedUser->name.'.';
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'message' => $message,
                'visit' => [
                    'id' => $result['visit']->id,
                    'name' => $result['visit']->visitor_name,
                ],
            ]);
        }

        return back()->with('success', $message);
    }

    public function editForm(ReceptionVisit $visit): Response
    {
        $this->authorizeReceptionManager();
        $this->authorizeVisit($visit);

        $agents = $this->reception->assignableAgents(auth()->user()->company_id);
        $purposes = config('reception.purposes', []);
        $statuses = config('reception.statuses', []);
        $projects = \App\Models\Project::query()
            ->where('company_id', auth()->user()->company_id)
            ->where('staus', 1)
            ->orderBy('name')
            ->pluck('name')
            ->all();

        return response()->view('reception.partials.edit-drawer-form', compact('visit', 'agents', 'purposes', 'statuses', 'projects'));
    }

    public function update(Request $request, ReceptionVisit $visit): JsonResponse
    {
        $this->authorizeReceptionManager();
        $this->authorizeVisit($visit);

        $request->validate([
            'visitor_name' => 'required|string|max:120',
            'phone' => 'required|string|max:20',
            'purpose' => 'nullable|string|in:'.implode(',', array_keys(config('reception.purposes', []))),
            'project' => 'nullable|string|max:120',
            'notes' => 'nullable|string|max:2000',
            'status' => 'nullable|string|in:'.implode(',', array_keys(config('reception.statuses', []))),
        ]);

        try {
            $updated = $this->reception->updateVisit($visit, $request->only([
                'visitor_name', 'phone', 'purpose', 'project', 'notes', 'status',
            ]), auth()->user()->company_id);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'errors' => ['phone' => [$e->getMessage()]],
            ], 422);
        }

        return response()->json([
            'message' => 'Visitor entry updated.',
            'visit' => [
                'id' => $updated->id,
                'name' => $updated->visitor_name,
            ],
        ]);
    }

    public function lookupPhone(Request $request): JsonResponse
    {
        $this->authorizeReception();

        $request->validate(['phone' => 'required|string|max:20']);

        $match = $this->reception->lookupPhone(
            $request->phone,
            auth()->user()->company_id
        );

        return response()->json(['match' => $match]);
    }

    private function authorizeReception(): void
    {
        abort_unless(auth()->user()?->canAccessReception(), 403);
    }

    private function authorizeReceptionManager(): void
    {
        abort_unless(auth()->user()?->canManageReception(), 403);
    }

    private function authorizeVisit(ReceptionVisit $visit): void
    {
        $companyId = auth()->user()->company_id;
        abort_unless($companyId && (int) $visit->company_id === (int) $companyId, 403);
    }
}
