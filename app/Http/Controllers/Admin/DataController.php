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

    public function bulkConvertInterested(Request $request, LeadService $leadService): RedirectResponse
    {
        if (! auth()->user()->canConvertLeads()) {
            abort(403, 'Unauthorized');
        }

        $companyId = auth()->user()->company_id;
        $convertible = $leadService->dataConvertibleStatuses();
        $dumpIds = DumpLead::query()->pluck('lead_id');

        $query = Lead::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->whereIn('id', $dumpIds)
            ->whereIn('status', $convertible);

        if ($request->boolean('convert_all')) {
            // All interested rows in the data pool.
        } elseif ($request->filled('lead_ids')) {
            $request->validate([
                'lead_ids' => 'required|array|min:1',
                'lead_ids.*' => 'integer|exists:leads,id',
            ]);
            $validIds = DumpLead::query()
                ->whereIn('lead_id', $request->lead_ids)
                ->pluck('lead_id');
            $query->whereIn('id', $validIds);
        } else {
            return back()->with('error', 'Select data rows to convert, or use convert all interested.');
        }

        $leads = $query->get();

        if ($leads->isEmpty()) {
            return back()->with('error', 'No interested data rows found to convert.');
        }

        foreach ($leads as $lead) {
            $leadService->convertDataToLead($lead);
        }

        $count = $leads->count();

        return back()->with('success', "{$count} interested data row(s) converted to hot leads.");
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
            'canConvertLeads' => auth()->user()->canConvertLeads(),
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

}
