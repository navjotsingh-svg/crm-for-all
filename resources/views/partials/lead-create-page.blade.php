@include('partials.master-page-styles')
@include('partials.leads-page-styles')
@include('partials.lead-form-styles')

@php
    $isAdmin = $isAdmin ?? (auth()->user()->role === 'admin');
    $canManageLeads = $canManageLeads ?? auth()->user()->canManageAllLeads();
    $users = $users ?? collect();
    $projects = $projects ?? collect();
    $statuses = $statuses ?? collect();
    $sources = $sources ?? collect();
    $stages = $stages ?? collect();
    $propertyTypes = $propertyTypes ?? collect();
    $stateOptions = $stateOptions ?? collect();
    $budgetOptions = $budgetOptions ?? collect();
    $dataPool = $dataPool ?? false;
    $indexRoute = $dataPool && $isAdmin ? route('data.index') : ($isAdmin ? route('all-leads.index') : route('leads.index'));
    $storeRoute = $isAdmin ? route('all-leads.store') : route('leads.store');
    $importRoute = $isAdmin ? route('all-leads.import') : route('leads.import');
    $pasteRoute = $isAdmin ? route('leads.pasteImport') : route('staff.paste-import');
@endphp

<div class="crm-master-wrap">
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0" style="border-radius:12px;">
        <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
    @endif

    <div class="crm-master-hero mb-3">
        <div class="hero-inner">
            <div>
                <h1><i class="fas fa-user-plus mr-2"></i>{{ $dataPool ? 'Add to data pool' : 'Add lead' }}</h1>
                <p class="hero-sub">{{ $dataPool ? 'This lead stays in Data until converted to the active pipeline' : ($canManageLeads ? 'Create manually, import in bulk, or connect Meta lead ads' : 'Add a new prospect to your sales pipeline') }}</p>
            </div>
            <a href="{{ $indexRoute }}" class="btn btn-hero"><i class="fas fa-arrow-left mr-1"></i> {{ $dataPool ? 'Back to Data' : 'All leads' }}</a>
        </div>
    </div>

    @unless($dataPool)
    <ul class="nav crm-form-tabs" id="leadTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" href="#" data-tab="single" role="tab"><i class="fas fa-user-edit"></i> Single lead</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#" data-tab="bulk" role="tab"><i class="fas fa-file-excel"></i> Excel import</a>
        </li>
        @if($canManageLeads)
        <li class="nav-item">
            <a class="nav-link" href="#" data-tab="paste" role="tab"><i class="fas fa-paste"></i> Paste import</a>
        </li>
        @endif
        @if($isAdmin)
        <li class="nav-item">
            <a class="nav-link" href="{{ route('integrations.index') }}" role="tab"><i class="fas fa-plug"></i> Lead integrations</a>
        </li>
        @endif
    </ul>
    @endunless

    <div id="singleTab">
        <form method="POST" action="{{ $storeRoute }}">
            @csrf
            @if($dataPool)
            <input type="hidden" name="data_pool" value="1">
            @endif
            @include('partials.lead-form', [
                'isAdmin' => $isAdmin,
                'canManageLeads' => $canManageLeads,
                'dataPool' => $dataPool,
                'users' => $users,
                'projects' => $projects,
                'statuses' => $statuses,
                'sources' => $sources,
                'stages' => $stages,
                'propertyTypes' => $propertyTypes,
                'stateOptions' => $stateOptions,
                'budgetOptions' => $budgetOptions,
            ])
            <div class="crm-form-actions">
                <p class="hint mb-0"><i class="fas fa-info-circle mr-1"></i> Fields marked <span class="text-danger">*</span> are required.</p>
                <div>
                    <a href="{{ $indexRoute }}" class="btn btn-light border mr-2" style="border-radius:10px;">Cancel</a>
                    <button type="submit" class="btn btn-primary crm-btn-save text-white">
                        <i class="fas fa-check mr-1"></i> {{ $dataPool ? 'Add to data pool' : 'Create lead' }}
                    </button>
                </div>
            </div>
        </form>
    </div>

    @unless($dataPool)
    <div id="bulkTab" style="display:none;">
        <div class="crm-form-section">
            <form method="POST" action="{{ $importRoute }}" enctype="multipart/form-data">
                @csrf
                <div class="crm-import-card">
                    <div class="icon-wrap"><i class="fas fa-cloud-upload-alt"></i></div>
                    <h5 class="font-weight-bold mb-2">Upload Excel or CSV</h5>
                    <p class="text-muted small mb-3 mx-auto" style="max-width:420px;">
                        Columns: <strong>Name, Phone, Location, Email, Status, Project, Source, Notes, Origin (optional)</strong>
                    </p>
                    <input type="file" name="file" class="form-control mb-3 mx-auto" style="max-width:320px;" accept=".csv,.xlsx,.xls" required>
                    <div class="mx-auto mb-3" style="max-width:320px;">
                        @include('partials.import-origin-fields', ['fieldId' => 'leadBulkImportOrigin'])
                    </div>
                    <div>
                        <button type="submit" class="btn btn-success crm-btn-save text-white" style="background:linear-gradient(135deg,#16a34a,#22c55e);box-shadow:0 8px 24px rgba(22,163,74,0.35);">
                            <i class="fas fa-upload mr-1"></i> Import leads
                        </button>
                        <a href="{{ asset('leads.xlsx') }}" class="btn btn-link btn-sm d-block mt-2">Download sample file</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if($canManageLeads)
    <div id="pasteTab" style="display:none;">
        <div class="crm-form-section">
            <form method="POST" action="{{ $pasteRoute }}">
                @csrf
                <div class="crm-import-card paste">
                    <div class="icon-wrap"><i class="fas fa-paste"></i></div>
                    <h5 class="font-weight-bold mb-2">Paste from spreadsheet</h5>
                    <p class="text-muted small mb-3">One lead per line: <strong>Name · Phone · Location</strong> — duplicates skipped.</p>
                    <textarea name="paste_data" rows="7" class="form-control mb-3 text-left" required
                        placeholder="Rahul Sharma 9876543210 Mohali&#10;Priya Singh 9988776655 Chandigarh"></textarea>
                    <div class="row text-left mx-auto" style="max-width:520px;">
                        <div class="col-md-6 crm-form-field mb-3">
                            <label>Source for all rows</label>
                            <select name="source" class="form-control custom-select">
                                @foreach($sources as $src)
                                <option value="{{ $src }}">{{ $src }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 crm-form-field mb-3">
                            @include('partials.import-origin-fields', [
                                'fieldId' => 'leadPasteImportOrigin',
                                'selectedOrigin' => 'Paste Import',
                            ])
                        </div>
                        <div class="col-md-6 crm-form-field mb-3">
                            <label>Assign to</label>
                            <select name="user_id" class="form-control custom-select">
                                <option value="">Unassigned</option>
                                @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success crm-btn-save text-white" style="background:linear-gradient(135deg,#16a34a,#22c55e);">
                        <i class="fas fa-magic mr-1"></i> Process import
                    </button>
                </div>
            </form>
        </div>
    </div>

    @endif
    @endunless
</div>

@if(!$dataPool)
<script>
document.querySelectorAll('#leadTabs .nav-link[data-tab]').forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        const tab = this.dataset.tab;
        const single = document.getElementById('singleTab');
        const bulk = document.getElementById('bulkTab');
        const paste = document.getElementById('pasteTab');
        if (single) single.style.display = tab === 'single' ? 'block' : 'none';
        if (bulk) bulk.style.display = tab === 'bulk' ? 'block' : 'none';
        if (paste) paste.style.display = tab === 'paste' ? 'block' : 'none';
        document.querySelectorAll('#leadTabs .nav-link[data-tab]').forEach(l => l.classList.remove('active'));
        this.classList.add('active');
    });
});
</script>
@endif
