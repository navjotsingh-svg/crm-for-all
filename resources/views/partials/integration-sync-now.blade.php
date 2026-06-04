@php
    $syncAction = $syncAction ?? null;
    $canSync = $canSync ?? false;
    $providerLabel = $providerLabel ?? 'integration';
    $disabledHelp = $disabledHelp ?? 'Connect and enable sync first.';
@endphp

@if($syncAction)
<div class="crm-meta-sync mb-4 pb-4 border-bottom">
    <h5 class="font-weight-bold mb-2"><i class="fas fa-sync text-success mr-2"></i>Sync leads now</h5>
    <p class="text-muted small mb-3">
        Pulls recent lead form submissions from {{ $providerLabel }} into your CRM (backfill / manual refresh).
    </p>
    @if($canSync)
    <form method="POST" action="{{ $syncAction }}" class="d-inline" onsubmit="return confirm('Pull leads from {{ $providerLabel }} now? This may take a minute.');">
        @csrf
        <button type="submit" class="btn btn-success">
            <i class="fas fa-sync mr-1"></i> Sync now
        </button>
    </form>
    @else
    <button type="button" class="btn btn-success" disabled title="Connect and enable sync first">
        <i class="fas fa-sync mr-1"></i> Sync now
    </button>
    <p class="small text-muted mt-2 mb-0">{{ $disabledHelp }}</p>
    @endif
</div>
@endif
