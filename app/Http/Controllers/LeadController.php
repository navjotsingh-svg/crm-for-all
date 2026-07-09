<?php

namespace App\Http\Controllers;
use App\Http\Requests\LeadRequest;
use App\Models\Lead;
use App\Models\FollowUp;
use App\Models\User;
use App\Services\LeadService;
use App\Services\MetaLeadSyncService;
use App\Services\PlanLimitService;
use App\Services\ReportService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\LeadsImport;
use App\Models\DumpLead;
use App\Models\LeadCaptureForm;
use App\Models\Project;
use App\Models\Status;
use App\Support\LeadAuthorization;

class LeadController extends Controller
{
    private function canManageLeads(): bool
    {
        return auth()->user()->canManageAllLeads();
    }

    private function authorizeLead(Lead $lead): void
    {
        LeadAuthorization::ensureCanAccess(auth()->user(), $lead);
    }

    private function tenantUsers()
    {
        $query = User::query();

        if (auth()->user()->company_id) {
            $query->where('company_id', auth()->user()->company_id);
        }

        return $query->where('role', 'staff')
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('staff_level')
                    ->orWhereIn('staff_level', ['agent', 'senior']);
            });
    }

    private function leadFormData(bool $canManageLeads): array
    {
        $leadService = app(LeadService::class);

        return array_merge([
            'projects' => Project::where('staus', 1)->orderBy('name')->get(),
            'statuses' => Status::where('staus', 1)->orderBy('name')->get(),
            'sources' => $leadService->sources(),
            'originOptions' => $leadService->originFilterOptions(auth()->user()?->company_id),
            'stages' => $leadService->stages(),
            'propertyTypes' => $leadService->propertyTypes(),
            'stateOptions' => $leadService->states(),
            'budgetOptions' => $leadService->budgets(),
            'isAdmin' => auth()->user()->role === 'admin',
            'canManageLeads' => $canManageLeads,
        ], [
            'users' => $canManageLeads
                ? $this->tenantUsers()->orderBy('name')->get()
                : collect(),
        ]);
    }

    private function dumpLeadIds()
    {
        return DumpLead::pluck('lead_id');
    }

    private function leadIndexBaseQuery(bool $canManageLeads, $dumpIds)
    {
        $query = Lead::query()->whereNotIn('leads.id', $dumpIds);

        if (! $canManageLeads) {
            $query->where('user_id', auth()->id());
        }

        return $query;
    }

    private function applyLeadIndexFilters($query, Request $request, bool $canManageLeads, bool $applyStatus = true): void
    {
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('phone', 'like', '%'.$search.'%')
                    ->orWhere('email', 'like', '%'.$search.'%')
                    ->orWhere('city', 'like', '%'.$search.'%')
                    ->orWhere('business_name', 'like', '%'.$search.'%');
            });
        }

        if ($applyStatus && $request->status) {
            if ($request->status === '__other__') {
                $known = Status::where('staus', 1)->pluck('name')->all();
                $query->where(function ($q) use ($known) {
                    $q->whereNull('status')
                        ->orWhere('status', '')
                        ->orWhereNotIn('status', $known);
                });
            } else {
                $query->where('status', $request->status);
            }
        }

        if ($request->source) {
            $query->where('source', $request->source);
        }

        if ($request->project) {
            $query->where('project', $request->project);
        }

        if ($request->state) {
            $query->where('state', $request->state);
        }

        if ($request->filled('budget')) {
            $query->where('budget', $request->budget);
        }

        if ($request->filled('stage')) {
            $query->where('stage', $request->stage);
        }

        if ($request->filled('property_type')) {
            $query->where('property_type', $request->property_type);
        }

        if ($request->filled('city')) {
            $query->where('city', $request->city);
        }

        if ($request->filled('lead_origin')) {
            $query->where('lead_origin', $request->lead_origin);
        } elseif ($request->filled('sync_source')) {
            $query->where('sync_source', $request->sync_source);
        }

        if ($request->filled('capture_form')) {
            $query->where('capture_form_id', (int) $request->capture_form);
        }

        if ($request->filled('date_from')) {
            // Filter by last update (e.g. call/status updates), not creation time.
            $query->whereDate('updated_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('updated_at', '<=', $request->date_to);
        }

        if ($canManageLeads && $request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($canManageLeads && $request->input('unassigned') === '1') {
            $query->whereNull('user_id');
        }

        match ($request->input('follow_up')) {
            'pending' => $query->whereHas('followUps', fn ($q) => $q->where('complete', 0)),
            'overdue' => $query->whereHas('followUps', fn ($q) => $q
                ->where('complete', 0)
                ->whereDate('follow_up_date', '<', today())),
            'none' => $query->whereDoesntHave('followUps', fn ($q) => $q->where('complete', 0)),
            default => null,
        };

        $this->applyCallOutcomeFilter($query, $request, $canManageLeads);
    }

    private function applyCallOutcomeFilter($query, Request $request, bool $canManageLeads): void
    {
        if (! $request->filled('call_outcome')) {
            return;
        }

        $outcome = $request->call_outcome;
        $restrictToCaller = ! $canManageLeads;

        $query->whereRaw(
            "EXISTS (
                SELECT 1
                FROM lead_calls lc
                WHERE lc.lead_id = leads.id
                  AND lc.called_at = (
                      SELECT MAX(lc2.called_at)
                      FROM lead_calls lc2
                      WHERE lc2.lead_id = leads.id
                  )
                  AND lc.outcome = ?
                  ".($restrictToCaller ? 'AND lc.user_id = ?' : '').'
            )',
            $restrictToCaller ? [$outcome, auth()->id()] : [$outcome]
        );
    }

    private function leadStatusBreakdown($countBase, $statusOptions)
    {
        $known = $statusOptions->all();

        $breakdown = $statusOptions->map(function ($name) use ($countBase) {
            return [
                'name' => $name,
                'slug' => $name,
                'count' => (clone $countBase)->where('status', $name)->count(),
            ];
        });

        $otherCount = (clone $countBase)->where(function ($q) use ($known) {
            $q->whereNull('status')
                ->orWhere('status', '')
                ->orWhereNotIn('status', $known);
        })->count();

        if ($otherCount > 0) {
            $breakdown->push([
                'name' => 'Other',
                'slug' => '__other__',
                'count' => $otherCount,
                'is_other' => true,
            ]);
        }

        return $breakdown->values();
    }

public function index(Request $request)
{
    $viewData = $this->leadIndexViewData($request);

    if ($request->ajax()) {
        return response()->view('partials.leads-list-ajax', $viewData);
    }

    return view($viewData['isAdmin'] ? 'admin_leads.index' : 'leads.index', $viewData);
}

private function leadIndexViewData(Request $request): array
{
    $canManageLeads = $this->canManageLeads();
    $isAdmin = auth()->user()->role === 'admin';
    $perPage = (int) $request->input('per_page', 15);
    $dumpIds = $this->dumpLeadIds();

    $query = $this->leadIndexBaseQuery($canManageLeads, $dumpIds);
    $this->applyLeadIndexFilters($query, $request, $canManageLeads, true);

    $leads = $query->with('user')->latest()->paginate($perPage)->withQueryString();

    $countBase = $this->leadIndexBaseQuery($canManageLeads, $dumpIds);
    $this->applyLeadIndexFilters($countBase, $request, $canManageLeads, false);

    $statusOptions = Status::where('staus', 1)->orderBy('name')->pluck('name');
    $statusBreakdown = $this->leadStatusBreakdown($countBase, $statusOptions);
    $filteredTotal = (clone $countBase)->count();

    $activityToday = app(ReportService::class)->leadsContactActivityToday(
        auth()->user()->company_id,
        $canManageLeads ? null : auth()->id()
    );

    $stats = [
        'total' => $filteredTotal,
        'today' => (clone $countBase)->whereDate('updated_at', today())->count(),
        'unassigned' => $canManageLeads ? (clone $countBase)->whereNull('user_id')->count() : 0,
        'activity_today' => $activityToday,
    ];

    $filterBase = $this->leadIndexBaseQuery($canManageLeads, $dumpIds);
    $projects = (clone $filterBase)->whereNotNull('project')->distinct()->orderBy('project')->pluck('project');
    $cities = (clone $filterBase)->whereNotNull('city')->where('city', '!=', '')->distinct()->orderBy('city')->pluck('city');
    $users = $this->tenantUsers()->orderBy('name')->get();
    $leadService = app(LeadService::class);
    $sourceOptions = $leadService->sources();
    $originOptions = $leadService->originFilterOptions(
        auth()->user()->company_id,
        fn ($q) => $q->whereNotIn('leads.id', $dumpIds)
    );
    $stateOptions = $leadService->states();
    $budgetOptions = $leadService->budgets();
    $stageOptions = $leadService->stages();
    $propertyTypeOptions = $leadService->propertyTypes();
    $captureFormOptions = LeadCaptureForm::query()
        ->orderBy('name')
        ->get(['id', 'name', 'lead_origin']);

    $columnService = app(\App\Services\LeadListColumnService::class);
    $listColumns = $columnService->resolvedColumns(auth()->user(), $canManageLeads);
    $columnCatalog = array_values($columnService->catalog($canManageLeads));
    $taskAssignableUsers = app(\App\Services\LeadTaskService::class)->assignableUsers(auth()->user());

    return compact(
        'leads', 'users', 'projects', 'cities', 'sourceOptions', 'originOptions', 'statusOptions',
        'stateOptions', 'budgetOptions', 'stageOptions', 'propertyTypeOptions',
        'stats', 'statusBreakdown', 'filteredTotal', 'isAdmin', 'canManageLeads',
        'listColumns', 'columnCatalog', 'taskAssignableUsers', 'captureFormOptions'
    );
}

public function projectLeads($id)
{
    $project = Project::where('id', $id)->value('name');

    if (! $project) {
        abort(404);
    }

    return $this->index(request()->merge(['project' => $project]));
}

public function statusLeads($id)
{
    $status = Status::where('id', $id)->value('name');

    if (! $status) {
        abort(404);
    }

    return $this->index(request()->merge(['status' => $status]));
}

public function allNewLeads()
{
    $today = today()->toDateString();

    return $this->index(request()->merge([
        'date_from' => $today,
        'date_to' => $today,
    ]));
}

public function pasteImport(Request $request, LeadService $leadService)
{
    if (! auth()->user()->canManageAllLeads()) {
        abort(403, 'Unauthorized');
    }

    $request->validate([
        'paste_data' => 'required|string',
        'source' => ['required', 'string', 'max:120'],
        'lead_origin' => 'nullable|string|max:120',
        'lead_origin_custom' => 'nullable|string|max:120|required_if:lead_origin,__custom__',
        'user_id' => 'nullable|exists:users,id',
    ]);

    $importOrigin = $leadService->resolveImportOrigin(
        $request->input('lead_origin', 'Paste Import'),
        $request->input('lead_origin_custom')
    );

    $lines = explode("\n", $request->paste_data);
    $success = 0;
    $duplicates = [];
    $invalid = [];

    foreach ($lines as $index => $line) {
        $line = trim($line);
        if (! $line) {
            continue;
        }

        preg_match('/\+?\d[\d\s\-]{6,14}\d/', $line, $phoneMatch);
        if (! isset($phoneMatch[0])) {
            $invalid[] = 'Row '.($index + 1).' no phone found';
            continue;
        }

        $phone = preg_replace('/\D/', '', $phoneMatch[0]);
        $parts = explode($phoneMatch[0], $line);
        $name = trim($parts[0] ?? '');
        $location = trim($parts[1] ?? '');

        if (! $name || ! $phone) {
            $invalid[] = 'Row '.($index + 1).' missing data';
            continue;
        }

        try {
            $payload = [
                'name' => $name,
                'phone' => $phone,
                'location' => $location,
                'source' => $request->source,
                'lead_origin' => $importOrigin,
                'status' => $request->input('redirect') === 'data'
                    ? config('data_statuses.default', 'New')
                    : config('meta.default_status', 'New'),
                'user_id' => $request->filled('user_id') ? $request->user_id : null,
            ];
            if ($request->input('redirect') === 'data') {
                $leadService->createInDataPool($payload, 'import');
            } else {
                $leadService->create($payload, 'import');
            }
            $success++;
        } catch (\InvalidArgumentException) {
            $duplicates[] = $phone;
        }
    }

    $label = $request->input('redirect') === 'data' ? 'data row(s)' : 'leads';
    $msg = "{$success} {$label} imported.";
    if ($duplicates) {
        $msg .= ' Duplicates skipped: '.implode(', ', $duplicates);
    }
    if ($invalid) {
        $msg .= ' Invalid: '.implode(' | ', $invalid);
    }

    if ($request->input('redirect') === 'data' && auth()->user()->role === 'admin') {
        return redirect()->route('data.index')->with('success', $msg);
    }

    $route = auth()->user()->role === 'admin' ? 'all-leads.index' : 'leads.index';

    return redirect()->route($route)->with('success', $msg);
}
public function bulkAssign(Request $request)
{
    if (! auth()->user()->canManageAllLeads()) {
        abort(403, 'Unauthorized');
    }

    $request->validate([
        'lead_ids' => 'required|array|min:1',
        'lead_ids.*' => 'integer|exists:leads,id',
        'user_id' => 'required|exists:users,id',
    ]);

    $assignee = User::where('id', $request->user_id)
        ->where('company_id', auth()->user()->company_id)
        ->where('role', 'staff')
        ->firstOrFail();

    $leadIds = $request->lead_ids;
    Lead::whereIn('id', $leadIds)
        ->where('company_id', auth()->user()->company_id)
        ->update(['user_id' => $assignee->id]);

    app(\App\Services\LeadActivityLogger::class)->logBulkAssign($leadIds, $assignee->id);

    return back()->with('success', 'Leads assigned successfully!');
}
public function import(Request $request, LeadService $leadService)
{
    $request->validate([
        'file' => 'required|mimes:xlsx,xls',
        'lead_origin' => 'nullable|string|max:120',
        'lead_origin_custom' => 'nullable|string|max:120|required_if:lead_origin,__custom__',
    ]);

    if ($request->input('redirect') === 'data') {
        app()->instance('leads.import_to_data_pool', true);
    }

    $importOrigin = $leadService->resolveImportOrigin(
        $request->input('lead_origin', 'Excel Import'),
        $request->input('lead_origin_custom')
    );
    app()->instance('leads.import_origin', $importOrigin);

    Excel::import(new LeadsImport, $request->file('file'));

    if (app()->bound('leads.import_to_data_pool')) {
        app()->forgetInstance('leads.import_to_data_pool');
    }
    app()->forgetInstance('leads.import_origin');

    if ($request->input('redirect') === 'data' && auth()->user()->role === 'admin') {
        return redirect()->route('data.index')->with('success', 'Data imported successfully.');
    }

    if (auth()->user()->role != 'admin') {
        return redirect()->route('leads.index')->with('success', 'Leads imported successfully');
    }

    return redirect()->route('all-leads.index')->with('success', 'Leads imported successfully');
}

public function followUp(Request $request)
{
    $canManageLeads = $this->canManageLeads();
    $isAdmin = auth()->user()->role === 'admin';

    $query = FollowUp::with(['lead.user', 'user'])
        ->whereHas('lead');

    if (! $canManageLeads) {
        $query->whereHas('lead', fn ($q) => $q->where('user_id', auth()->id()));
    }

    $show = $request->input('show', 'pending');
    if ($show === 'pending') {
        $query->where('complete', 0);
    } elseif ($show === 'completed') {
        $query->where('complete', 1);
    }

    match ($request->input('date', 'due')) {
        'today' => $query->whereDate('follow_up_date', today()),
        'overdue' => $query->whereDate('follow_up_date', '<', today())->where('complete', 0),
        'upcoming' => $query->whereDate('follow_up_date', '>', today()),
        'week' => $query->whereBetween('follow_up_date', [today(), today()->addDays(7)]),
        'all' => null,
        default => $query->whereDate('follow_up_date', '<=', today()),
    };

    if ($search = $request->input('search')) {
        $query->whereHas('lead', function ($q) use ($search) {
            $q->where('name', 'like', '%'.$search.'%')
                ->orWhere('phone', 'like', '%'.$search.'%');
        });
    }

    if ($request->filled('status')) {
        $query->whereHas('lead', fn ($q) => $q->where('status', $request->input('status')));
    }

    if ($canManageLeads && $request->filled('user_id')) {
        $userId = $request->input('user_id');
        $query->where(function ($q) use ($userId) {
            $q->where('user_id', $userId)
                ->orWhereHas('lead', fn ($lq) => $lq->where('user_id', $userId));
        });
    }

    $followUps = $query->orderBy('follow_up_date')->orderBy('id')
        ->paginate($request->input('per_page', 15))
        ->withQueryString();

    $baseStatsQuery = FollowUp::query()->whereHas('lead');
    if (! $canManageLeads) {
        $baseStatsQuery->whereHas('lead', fn ($q) => $q->where('user_id', auth()->id()));
    }

    $stats = [
        'overdue' => (clone $baseStatsQuery)->where('complete', 0)->whereDate('follow_up_date', '<', today())->count(),
        'today' => (clone $baseStatsQuery)->where('complete', 0)->whereDate('follow_up_date', today())->count(),
        'pending' => (clone $baseStatsQuery)->where('complete', 0)->count(),
    ];

    $statusOptions = Status::where('staus', 1)->orderBy('name')->pluck('name');
    $users = $canManageLeads ? $this->tenantUsers()->select('id', 'name')->orderBy('name')->get() : collect();

    $view = $isAdmin ? 'admin_leads.follow_up' : 'leads.follow_up';

    return view($view, compact('followUps', 'stats', 'statusOptions', 'users', 'isAdmin', 'canManageLeads'));
}

public function create()
{
    $canManageLeads = $this->canManageLeads();
    $isAdmin = auth()->user()->role === 'admin';
    if (request('pool') === 'data' && $isAdmin) {
        return redirect()->route('data.create');
    }

    return view(
        $isAdmin ? 'admin_leads.create' : 'leads.create',
        $this->leadFormData($canManageLeads)
    );
}

public function store(LeadRequest $request, LeadService $leadService)
{
    try {
        if ($request->input('data_pool')) {
            $leadService->createInDataPool($request->validated(), 'manual');
        } else {
            $leadService->create($request->validated(), 'manual');
        }
    } catch (\InvalidArgumentException $e) {
        return back()->with('error', $e->getMessage())->withInput();
    }

    if ($request->input('data_pool') && auth()->user()->role === 'admin') {
        return redirect()->route('data.index')->with('success', 'Data row added successfully.');
    }

    return redirect()->route(auth()->user()->role === 'admin' ? 'all-leads.index' : 'leads.index')
        ->with('success', 'Lead created successfully.');
}

public function show($id)
{
    $lead = Lead::with([
        'followUps.user',
        'user',
        'calls.user',
        'visits.user',
        'activityLogs.user',
        'dumpLead',
        'leadNotes.author',
        'attachments.uploader',
    ])->findOrFail($id);
    $this->authorizeLead($lead);
    $isAdmin = auth()->user()->role === 'admin';
    $canManageLeads = $this->canManageLeads();

    $scoreService = app(\App\Services\LeadScoreService::class);
    if (! $lead->lead_scored_at || $lead->lead_scored_at->lt($lead->updated_at)) {
        $scoreService->refresh($lead);
        $lead->refresh();
    }

    $timelineByDate = app(\App\Services\LeadTimelineService::class)->groupedByDate($lead);

    $isInDataPool = $lead->isInDataPool();

    $propertyMatcher = app(\App\Services\AiPropertyMatchingService::class);
    $showAiMatching = auth()->user()->company?->hasModule('ai_matching') ?? false;
    $aiPropertyRequirements = ['has_criteria' => false];
    $aiPropertyMatches = [];

    if ($showAiMatching && ! $isInDataPool) {
        $aiPropertyRequirements = $propertyMatcher->requirements($lead);
        $aiPropertyMatches = $propertyMatcher->matches($lead);
    }

    return view($isAdmin ? 'admin_leads.show' : 'leads.show', compact(
        'lead',
        'isAdmin',
        'canManageLeads',
        'timelineByDate',
        'scoreService',
        'isInDataPool',
        'showAiMatching',
        'aiPropertyRequirements',
        'aiPropertyMatches'
    ));
}

public function completeFollowUp($id){
    $followUp = FollowUp::with('lead')->findOrFail($id);
    if ($followUp->lead) {
        $this->authorizeLead($followUp->lead);
    }
    FollowUp::where('id', $id)->update(['complete' => 1]);
    if(auth()->user()->role != 'admin'){
        return redirect()->route('follow-up');
    } else {
        return redirect()->route('all-follow-up');
    }
}

public function edit($id)
{
    $lead = Lead::findOrFail($id);
    $this->authorizeLead($lead);
    $isAdmin = auth()->user()->role === 'admin';

    return redirect()->route(
        $isAdmin ? 'all-leads.show' : 'leads.show',
        $lead->id
    )->with('open_lead_edit', $lead->id);
}

public function editForm($id)
{
    $lead = Lead::with('dumpLead')->findOrFail($id);
    $this->authorizeLead($lead);
    $isAdmin = auth()->user()->role === 'admin';

    $formData = $this->leadFormData($this->canManageLeads());
    $inDataPool = $lead->isInDataPool();
    if ($inDataPool) {
        $formData['statuses'] = collect(app(LeadService::class)->dataStatuses())
            ->map(fn ($name) => (object) ['name' => $name]);
    }

    return view('partials.lead-edit-drawer-form', array_merge(
        [
            'lead' => $lead,
            'dataPool' => $inDataPool,
            'canConvertLeads' => auth()->user()->canConvertLeads(),
            'updateRoute' => $isAdmin
                ? route('all-leads.update', $lead->id)
                : route('leads.update', $lead->id),
        ],
        $formData
    ));
}

public function update(LeadRequest $request, $id, LeadService $leadService)
{
    $lead = Lead::with('dumpLead')->findOrFail($id);
    $this->authorizeLead($lead);
    $isAdmin = auth()->user()->role === 'admin';
    $fromDrawer = $request->header('X-Lead-Edit-Drawer') || $request->boolean('from_drawer');
    $convertToLead = $request->boolean('convert_to_lead')
        && $lead->isInDataPool()
        && auth()->user()->canConvertLeads();

    if ($convertToLead) {
        abort_unless(auth()->user()->canConvertLeads(), 403);
    }

    try {
        $data = $request->validated();
        if (! auth()->user()->canManageAllLeads()) {
            unset($data['user_id']);
        }
        $leadService->update($lead, $data);
    } catch (\InvalidArgumentException $e) {
        if ($fromDrawer && $request->expectsJson()) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return back()->with('error', $e->getMessage())->withInput();
    }

    if ($convertToLead) {
        $leadService->convertDataToLead($lead->fresh());
    }

    $showRoute = $isAdmin ? 'all-leads.show' : 'leads.show';
    $message = $convertToLead
        ? 'Converted to hot lead successfully.'
        : 'Lead updated successfully.';

    if ($fromDrawer) {
        if ($request->expectsJson()) {
            session()->flash('success', $message);

            return response()->json([
                'success' => true,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    if ($convertToLead) {
        return redirect()->route($showRoute, $lead->id)->with('success', $message);
    }

    return redirect()->route($isAdmin ? 'all-leads.index' : 'leads.index')
        ->with('success', $message);
}

public function updateStatus(Request $request, $id): JsonResponse|RedirectResponse
{
    $lead = Lead::with('dumpLead')->findOrFail($id);
    $this->authorizeLead($lead);

    $leadService = app(LeadService::class);
    $validStatuses = $lead->isInDataPool()
        ? $leadService->dataStatuses()
        : Status::where('staus', 1)->orderBy('name')->pluck('name')->all();

    $request->validate([
        'status' => ['required', 'string', 'max:100', Rule::in($validStatuses)],
    ]);

    $fromStatus = $lead->status;
    $lead->update(['status' => $request->status]);
    app(\App\Services\LeadActivityLogger::class)->logStatusChange($lead, $fromStatus, $request->status);
    app(\App\Services\LeadScoreService::class)->refresh($lead->fresh());

    if ($request->expectsJson() || $request->ajax()) {
        return response()->json([
            'success' => true,
            'status' => $lead->status,
            'message' => 'Status updated.',
        ]);
    }

    return back()->with('success', 'Lead status updated.');
}

public function destroy($id){
    Lead::destroy($id);
    return back();
}

public function storeFollowUp(Request $request, $id){
    $lead = Lead::with('dumpLead')->findOrFail($id);
    $this->authorizeLead($lead);

    if ($lead->isInDataPool()) {
        abort(403, 'Follow-ups are not available for data pool leads. Convert to active leads first.');
    }

    FollowUp::create([
        'lead_id' => $id,
        'user_id' => Auth::id(),
        'company_id' => $lead->company_id ?? auth()->user()->company_id,
        'follow_up_date' => $request->follow_up_date,
        'remark' => $request->remark,
    ]);

    return back();
}
public function verify(Request $request, MetaLeadSyncService $metaSync, ?Company $company = null)
{
    $token = (string) $request->query('hub_verify_token', '');

    if ($metaSync->verifyToken($token, $company)) {
        return response($request->query('hub_challenge'), 200);
    }

    abort(403, 'Invalid verify token');
}

public function receive(Request $request, MetaLeadSyncService $metaSync, ?Company $company = null)
{
    if (! $request->has('entry')) {
        return response()->json(['success' => true]);
    }

    $tenantSlug = $company?->slug;

    foreach ($request->input('entry', []) as $entry) {
        foreach ($entry['changes'] ?? [] as $change) {
            if (($change['field'] ?? '') !== 'leadgen') {
                continue;
            }

            $leadgenId = $change['value']['leadgen_id'] ?? null;
            if (! $leadgenId) {
                continue;
            }

            $pageId = $change['value']['page_id'] ?? null;
            $resolved = $metaSync->resolveCompanyForWebhook($company, $pageId);

            if (! $resolved) {
                Log::info('Meta webhook: could not resolve agency', [
                    'page_id' => $pageId,
                    'leadgen_id' => $leadgenId,
                    'tenant_slug' => $tenantSlug,
                ]);

                continue;
            }

            try {
                $metaSync->upsertFromWebhook((string) $leadgenId, $resolved);
            } catch (\Throwable $e) {
                Log::error('Meta webhook lead failed', [
                    'leadgen_id' => $leadgenId,
                    'company_id' => $resolved->id,
                    'message' => $e->getMessage(),
                ]);
            }
        }
    }

    return response()->json(['success' => true]);
}


}
