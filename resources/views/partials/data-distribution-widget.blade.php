@php
    $dataDistribution = $dataDistribution ?? [];
    $enabled = $dataDistribution['enabled'] ?? false;
    $unassigned = $dataDistribution['unassigned'] ?? 0;
    $next = $dataDistribution['next'] ?? null;
    $interval = $dataDistribution['interval'] ?? 15;
@endphp

<div class="crm-panel crm-dist-widget h-100">
    <div class="crm-panel-header d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div>
            <h5 class="mb-1"><i class="fas fa-random text-teal mr-2"></i>Data distribution</h5>
            <p class="crm-panel-sub mb-0">Round-robin every {{ $interval }} min · assign raw data to team</p>
        </div>
        <span class="badge {{ $enabled ? 'badge-success' : 'badge-secondary' }}">{{ $enabled ? 'Active' : 'Off' }}</span>
    </div>
    <div class="p-3">
        <div class="crm-dist-stats mb-3">
            <div class="crm-dist-stat">
                <div class="text-muted small">Unassigned data</div>
                <div class="font-weight-bold h5 mb-0 text-warning">{{ number_format($unassigned) }}</div>
            </div>
            <div class="crm-dist-stat">
                <div class="text-muted small">Next assignee</div>
                <div class="font-weight-bold mb-0 text-truncate">{{ $next['name'] ?? '—' }}</div>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('data-distribution.index') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-sliders-h mr-1"></i> Configure weights
            </a>
            @if($unassigned > 0)
            <a href="{{ route('data.index', ['unassigned' => 1]) }}" class="btn btn-sm btn-outline-secondary">View queue</a>
            @endif
        </div>
    </div>
</div>
