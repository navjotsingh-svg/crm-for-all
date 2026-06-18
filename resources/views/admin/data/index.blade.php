@extends('adminlte::page')

@section('title', 'Data')

@section('content')
@include('partials.master-page-styles')
@include('partials.leads-page-styles')
@include('partials.lead-form-styles')

<div class="crm-master-wrap">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0" style="border-radius:12px;">
        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0" style="border-radius:12px;">
        <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
    @endif

    <div class="crm-master-hero mb-3">
        <div class="hero-inner d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1><i class="fas fa-database mr-2"></i>Data</h1>
                <p class="hero-sub mb-0">Raw row data from anywhere — assign to team, call to qualify, edit and convert hot enquiries to Leads.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('data.create') }}" class="btn btn-hero"><i class="fas fa-plus mr-1"></i> Add data</a>
                <a href="{{ route('data-distribution.index') }}" class="btn btn-outline-light btn-hero"><i class="fas fa-random mr-1"></i> Distribution</a>
                <a href="#import-data" class="btn btn-outline-light btn-hero"><i class="fas fa-file-import mr-1"></i> Import data</a>
            </div>
        </div>
    </div>

    @include('partials.data-list', [
        'indexRoute' => route('data.index'),
        'isAdmin' => true,
        'canManageLeads' => true,
    ])

    <div id="import-data" class="crm-form-section mt-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
            <div>
                <h5 class="font-weight-bold mb-1"><i class="fas fa-file-import mr-2 text-primary"></i>Import data</h5>
                <p class="text-muted small mb-0">Bulk import raw row data from Excel or paste</p>
            </div>
            <button type="button" class="btn btn-sm btn-light border" data-toggle="collapse" data-target="#importDataPanels" aria-expanded="{{ ($showImport ?? false) ? 'true' : 'false' }}">
                <i class="fas fa-chevron-down mr-1"></i> {{ ($showImport ?? false) ? 'Hide' : 'Show' }} import
            </button>
        </div>
        <div class="collapse {{ ($showImport ?? false) ? 'show' : '' }}" id="importDataPanels">
            <div class="row g-3">
                <div class="col-lg-6 mb-3">
                    <form method="POST" action="{{ route('all-leads.import') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="redirect" value="data">
                        <div class="crm-import-card">
                            <div class="icon-wrap"><i class="fas fa-cloud-upload-alt"></i></div>
                            <h5 class="font-weight-bold mb-2">Excel import</h5>
                            <p class="text-muted small mb-3">Upload <strong>.xlsx</strong> or <strong>.csv</strong></p>
                            <input type="file" name="file" class="form-control mb-3" accept=".csv,.xlsx,.xls" required>
                            @include('partials.import-origin-fields', ['fieldId' => 'dataExcelImportOrigin'])
                            <button type="submit" class="btn btn-success crm-btn-save text-white" style="background:linear-gradient(135deg,#16a34a,#22c55e);">
                                <i class="fas fa-upload mr-1"></i> Import data
                            </button>
                            <a href="{{ asset('leads.xlsx') }}" class="btn btn-link btn-sm d-block mt-2">Download sample file</a>
                        </div>
                    </form>
                </div>
                <div class="col-lg-6 mb-3">
                    <form method="POST" action="{{ route('leads.pasteImport') }}">
                        @csrf
                        <input type="hidden" name="redirect" value="data">
                        <div class="crm-import-card paste">
                            <div class="icon-wrap"><i class="fas fa-paste"></i></div>
                            <h5 class="font-weight-bold mb-2">Paste import</h5>
                            <p class="text-muted small mb-3">One lead per line: <strong>Name · Phone · Location</strong></p>
                            <textarea name="paste_data" rows="6" class="form-control mb-3" required placeholder="Rahul Sharma 9876543210 Mohali"></textarea>
                            <div class="row">
                                <div class="col-md-6 crm-form-field mb-3">
                                    <label>Source</label>
                                    <select name="source" class="form-control custom-select">
                                        @foreach($importSources as $src)
                                        <option value="{{ $src }}">{{ $src }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 crm-form-field mb-3">
                                    @include('partials.import-origin-fields', [
                                        'fieldId' => 'dataPasteImportOrigin',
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
                                <i class="fas fa-magic mr-1"></i> Import data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@include('partials.lead-edit-drawer', ['isAdmin' => true])
@stop
