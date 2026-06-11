@extends('adminlte::page')

@section('title', 'Property links')

@section('content_header')@stop

@section('content')
@include('partials.master-page-styles')

<div class="crm-master-wrap">
    <div class="crm-master-hero">
        <div class="hero-inner">
            <div>
                <h1><i class="fas fa-link mr-2"></i>Property links</h1>
                <p class="hero-sub">Share beautiful project pages with buyers on WhatsApp or email</p>
            </div>
            @if($isAdmin)
            <a href="{{ route('projects.index') }}" class="btn btn-hero btn-hero-outline">
                <i class="fas fa-cog mr-1"></i> Manage projects
            </a>
            @endif
        </div>
    </div>

    <div class="crm-master-filter">
        <form method="GET" action="{{ route($propertyLinksRoute) }}">
            <div class="row align-items-end">
                <div class="col-md-6 mb-2 mb-md-0">
                    <label class="filter-label">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Project name, city, location">
                </div>
                <div class="col-md-6 text-md-right">
                    <button type="submit" class="btn btn-primary btn-filter"><i class="fas fa-search mr-1"></i> Search</button>
                    <a href="{{ route($propertyLinksRoute) }}" class="btn btn-light btn-filter border">Reset</a>
                </div>
            </div>
        </form>
    </div>

    <div class="pp-share-grid">
        @forelse($projects as $project)
        <article class="pp-share-card">
            <div class="pp-share-thumb-wrap">
                @if($project->heroImageUrl())
                <img src="{{ $project->heroImageUrl() }}" alt="" class="pp-share-thumb">
                @else
                <div class="pp-share-thumb pp-share-thumb--empty"><i class="fas fa-building"></i></div>
                @endif
            </div>
            <div class="pp-share-body">
                <h3 class="pp-share-name">{{ $project->name }}</h3>
                <p class="pp-share-meta"><i class="fas fa-map-marker-alt"></i> {{ $project->locationDisplay() }}</p>
                @if($project->priceRangeDisplay())
                <p class="pp-share-price">{{ $project->priceRangeDisplay() }}</p>
                @endif
                <div class="pp-share-url">
                    <input type="text" class="form-control form-control-sm js-share-url" readonly value="{{ $project->publicUrl() }}">
                </div>
                <div class="pp-share-actions">
                    <button type="button" class="btn btn-sm btn-primary js-copy-share-url"><i class="fas fa-copy mr-1"></i> Copy link</button>
                    <a href="{{ $project->publicUrl() }}" class="btn btn-sm btn-outline-secondary" target="_blank" rel="noopener"><i class="fas fa-external-link-alt mr-1"></i> Open</a>
                    @php
                        $waText = rawurlencode("Check out {$project->name}: {$project->publicUrl()}");
                        $waPhone = preg_replace('/\D+/', '', auth()->user()->company?->phone ?? '');
                        if (strlen($waPhone) === 10) { $waPhone = '91'.$waPhone; }
                    @endphp
                    @if($waPhone)
                    <a href="https://wa.me/?text={{ $waText }}" class="btn btn-sm btn-success" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i></a>
                    @endif
                </div>
            </div>
        </article>
        @empty
        <div class="pp-share-empty">
            <i class="fas fa-building"></i>
            <p>No active projects available to share.</p>
            @if($isAdmin)
            <a href="{{ route('projects.create') }}" class="btn btn-primary btn-sm">Add a project</a>
            @endif
        </div>
        @endforelse
    </div>
</div>
@stop

@section('css')
<style>
.pp-share-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 1rem;
}
.pp-share-card {
    background: #fff;
    border: 1px solid #e8eef4;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(15,23,42,0.05);
    display: flex;
    flex-direction: column;
}
.pp-share-thumb-wrap { height: 140px; overflow: hidden; }
.pp-share-thumb {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.pp-share-thumb--empty {
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #e0f2fe, #dbeafe);
    color: #3b82f6;
    font-size: 2rem;
}
.pp-share-body { padding: 1rem 1.1rem 1.1rem; flex: 1; display: flex; flex-direction: column; }
.pp-share-name { font-size: 1rem; font-weight: 600; margin: 0 0 0.35rem; color: #0f172a; }
.pp-share-meta { font-size: 0.8rem; color: #64748b; margin: 0 0 0.25rem; }
.pp-share-price { font-size: 0.86rem; font-weight: 600; color: #1d4ed8; margin: 0 0 0.65rem; }
.pp-share-url { margin-bottom: 0.65rem; }
.pp-share-url input { font-size: 0.75rem; background: #f8fafc; }
.pp-share-actions { display: flex; flex-wrap: wrap; gap: 0.4rem; margin-top: auto; }
.pp-share-empty {
    grid-column: 1 / -1;
    text-align: center;
    padding: 3rem 1rem;
    color: #94a3b8;
}
.pp-share-empty i { font-size: 2rem; margin-bottom: 0.75rem; display: block; opacity: 0.5; }
.btn-hero-outline {
    background: rgba(255,255,255,0.12) !important;
    border: 1px solid rgba(255,255,255,0.35) !important;
    color: #fff !important;
}
</style>
@stop

@section('js')
<script>
document.querySelectorAll('.js-copy-share-url').forEach(function (btn) {
    btn.addEventListener('click', function () {
        var input = btn.closest('.pp-share-card').querySelector('.js-share-url');
        if (!input) return;
        input.select();
        input.setSelectionRange(0, 99999);
        var copy = function () {
            btn.innerHTML = '<i class="fas fa-check mr-1"></i> Copied';
            setTimeout(function () { btn.innerHTML = '<i class="fas fa-copy mr-1"></i> Copy link'; }, 2000);
        };
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(input.value).then(copy);
        } else {
            document.execCommand('copy');
            copy();
        }
    });
});
</script>
@stop
