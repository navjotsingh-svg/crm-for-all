<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\LeadRequest;
use App\Models\DumpLead;
use App\Models\Lead;
use App\Models\Project;
use App\Models\Status;
use App\Models\User;
use App\Services\LeadActivityLogger;
use App\Services\LeadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DataController extends Controller
{
    public function create(LeadService $leadService): View
    {
        $companyId = auth()->user()->company_id;

        $staff = User::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->where('role', 'staff')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.data.create', [
            'users' => $staff,
            'projects' => Project::where('staus', 1)->orderBy('name')->get(),
            'statuses' => $this->dataStatusOptions($leadService),
            'sources' => $leadService->sources(),
            'stages' => $leadService->stages(),
            'propertyTypes' => $leadService->propertyTypes(),
            'stateOptions' => $leadService->states(),
            'budgetOptions' => $leadService->budgets(),
        ]);
    }

    public function store(LeadRequest $request, LeadService $leadService): RedirectResponse
    {
        if (! $leadService->canAddLead()) {
            return back()->with('error', 'Row limit reached for this plan. Ask your channel partner to upgrade billing.')->withInput();
        }

        try {
            $leadService->createInDataPool($request->validated(), 'manual');
        } catch (\InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage())->withInput();
        }

        return redirect()->route('data.index')->with('success', 'Data row added successfully.');
    }

    public function index(Request $request, LeadService $leadService): View
    {
        return $this->renderDataPage($request, $leadService, [
            'view' => 'admin.data.index',
            'showImport' => $request->boolean('import') || $this->dataPoolQuery($request, $leadService, auth()->user()->company_id)['dumpCount'] === 0,
            'isAdmin' => true,
            'canManageLeads' => true,
            'importSources' => $leadService->sources(),
        ]);
    }

    public function staffIndex(Request $request, LeadService $leadService): View|RedirectResponse
    {
        if (auth()->user()->canManageAllLeads()) {
            return redirect()->route('view-data.index', $request->query());
        }

        return $this->renderDataPage($request, $leadService, [
            'view' => 'admin.data.my-data',
            'showImport' => false,
            'isAdmin' => false,
            'canManageLeads' => false,
            'scopedToUser' => true,
        ]);
    }

    public function viewIndex(Request $request, LeadService $leadService): View|RedirectResponse
    {
        if (! auth()->user()->canConvertLeads() && ! auth()->user()->canManageAllLeads()) {
            abort(403, 'Unauthorized');
        }

        if (auth()->user()->isTenantAdmin()) {
            return redirect()->route('data.index', $request->query());
        }

        if (! auth()->user()->canManageAllLeads()) {
            return redirect()->route('my-data.index', $request->query());
        }

        return $this->renderDataPage($request, $leadService, [
            'view' => 'admin.data.view',
            'showImport' => false,
            'isAdmin' => false,
            'canManageLeads' => auth()->user()->canManageAllLeads(),
        ]);
    }

    public function bulkAssign(Request $request): RedirectResponse
    {
        if (! auth()->user()->canManageAllLeads()) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'lead_ids' => 'required|array|min:1',
            'lead_ids.*' => 'integer|exists:leads,id',
            'user_id' => 'required|exists:users,id',
        ]);

        $companyId = auth()->user()->company_id;
        $assignee = User::query()
            ->where('id', $request->user_id)
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->where('role', 'staff')
            ->where('is_active', true)
            ->firstOrFail();

        $poolIds = DumpLead::query()
            ->whereIn('lead_id', $request->lead_ids)
            ->pluck('lead_id');

        $leadIds = Lead::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->whereIn('id', $poolIds)
            ->pluck('id')
            ->all();

        if (empty($leadIds)) {
            return back()->with('error', 'Select data pool leads to assign.');
        }

        Lead::whereIn('id', $leadIds)->update(['user_id' => $assignee->id]);
        app(LeadActivityLogger::class)->logBulkAssign($leadIds, $assignee->id);

        return back()->with('success', count($leadIds).' data row(s) assigned to '.$assignee->name.'.');
    }

    private function renderDataPage(Request $request, LeadService $leadService, array $options): View
    {
        $companyId = auth()->user()->company_id;
        $pool = $this->dataPoolQuery($request, $leadService, $companyId, $options['scopedToUser'] ?? false);

        $staff = User::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->where('role', 'staff')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view($options['view'], array_merge($pool, [
            'users' => $staff,
            'importSources' => $options['importSources'] ?? $leadService->sources(),
            'showImport' => $options['showImport'] ?? false,
            'isAdmin' => $options['isAdmin'] ?? false,
            'canManageLeads' => $options['canManageLeads'] ?? false,
            'statusOptions' => collect($leadService->dataStatuses()),
        ]));
    }

    private function dataStatusOptions(LeadService $leadService)
    {
        return collect($leadService->dataStatuses())->map(fn ($name) => (object) ['name' => $name]);
    }

    private function dataPoolQuery(Request $request, LeadService $leadService, ?int $companyId, bool $scopedToUser = false): array
    {
        $user = auth()->user();
        $canManageAll = $user->canManageAllLeads() && ! $scopedToUser;
        $dumpIds = DumpLead::query()->pluck('lead_id');
        $perPage = (int) $request->input('per_page', 25);
        $perPage = in_array($perPage, [10, 25, 50, 100], true) ? $perPage : 25;

        $applyFilters = function ($query) use ($request, $companyId, $dumpIds, $canManageAll, $scopedToUser, $user) {
            $query->when($companyId, fn ($q) => $q->where('company_id', $companyId))
                ->whereIn('id', $dumpIds);

            if ($scopedToUser || ! $canManageAll) {
                $query->where('user_id', $user->id);
            } elseif ($request->boolean('unassigned')) {
                $query->whereNull('user_id');
            } elseif ($request->filled('user_id')) {
                $query->where('user_id', $request->user_id);
            }

            $query->when($request->filled('search'), function ($q) use ($request) {
                $term = $request->search;
                $q->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', "%{$term}%")
                        ->orWhere('phone', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%")
                        ->orWhere('location', 'like', "%{$term}%");
                });
            })
                ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
                ->when($request->filled('source'), fn ($q) => $q->where('source', $request->source));
        };

        $leadsQuery = Lead::with('user');
        $applyFilters($leadsQuery);

        $leads = (clone $leadsQuery)->latest()->paginate($perPage)->withQueryString();

        $statsQuery = Lead::query();
        $applyFilters($statsQuery);

        $allPoolQuery = Lead::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->whereIn('id', $dumpIds);
        if ($scopedToUser || ! $canManageAll) {
            $allPoolQuery->where('user_id', $user->id);
        }

        $sources = (clone $allPoolQuery)
            ->whereNotNull('source')
            ->distinct()
            ->orderBy('source')
            ->pluck('source');

        return [
            'leads' => $leads,
            'dataCount' => (clone $allPoolQuery)->count(),
            'dumpCount' => $dumpIds->count(),
            'statuses' => $this->dataStatusOptions($leadService),
            'sources' => $sources,
            'stats' => [
                'total' => (clone $statsQuery)->count(),
                'unassigned' => $canManageAll ? (clone $allPoolQuery)->whereNull('user_id')->count() : 0,
                'interested' => (clone $statsQuery)->whereIn('status', $leadService->dataConvertibleStatuses())->count(),
            ],
        ];
    }

    public function convertIndex(Request $request, LeadService $leadService): View
    {
        if (! auth()->user()->canConvertLeads()) {
            abort(403, 'Unauthorized');
        }

        $companyId = auth()->user()->company_id;
        $dumpIds = DumpLead::query()->pluck('lead_id');
        $isAdmin = auth()->user()->isTenantAdmin();

        $dumpLeads = Lead::with('user')
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->whereIn('id', $dumpIds)
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = $request->search;
                $q->where(function ($sub) use ($term) {
                    $sub->where('name', 'like', "%{$term}%")
                        ->orWhere('phone', 'like', "%{$term}%");
                });
            })
            ->when($request->boolean('interested_only'), fn ($q) => $q->whereIn('status', $leadService->dataConvertibleStatuses()))
            ->latest()
            ->limit(100)
            ->get();

        $staff = User::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->where('role', 'staff')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.data.convert', [
            'isAdmin' => $isAdmin,
            'users' => $staff,
            'statuses' => Status::where('staus', 1)->orderBy('name')->get(),
            'dumpLeads' => $dumpLeads,
            'dumpCount' => $dumpIds->count(),
            'interestedOnly' => $request->boolean('interested_only'),
        ]);
    }

    public function convertLeads(Request $request): RedirectResponse
    {
        if (! auth()->user()->canConvertLeads()) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'lead_ids' => 'required|array|min:1',
            'lead_ids.*' => 'integer|exists:leads,id',
            'user_id' => 'nullable|exists:users,id',
            'status' => 'nullable|string|max:100',
        ]);

        $companyId = auth()->user()->company_id;
        $validDumpIds = DumpLead::query()
            ->whereIn('lead_id', $request->lead_ids)
            ->pluck('lead_id');

        $leadIds = Lead::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->whereIn('id', $validDumpIds)
            ->pluck('id')
            ->all();

        if (empty($leadIds)) {
            return back()->with('error', 'Select at least one data lead to convert.');
        }

        $updates = [];
        if ($request->filled('user_id')) {
            $assignee = User::query()
                ->where('id', $request->user_id)
                ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
                ->where('role', 'staff')
                ->firstOrFail();
            $updates['user_id'] = $assignee->id;
        }
        if ($request->filled('status')) {
            $updates['status'] = $request->status;
        }

        if ($updates !== []) {
            Lead::whereIn('id', $leadIds)->update($updates);
        }

        DumpLead::whereIn('lead_id', $leadIds)->delete();

        if (! empty($updates['user_id'])) {
            app(LeadActivityLogger::class)->logBulkAssign($leadIds, (int) $updates['user_id']);
        }

        $count = count($leadIds);

        return redirect()
            ->route('convert-leads.index')
            ->with('success', "{$count} data row(s) converted to hot Leads.");
    }
}
