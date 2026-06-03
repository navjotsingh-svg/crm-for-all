@php
    $syncAction = $syncAction ?? null;
    $canSyncMeta = $canSyncMeta ?? false;
@endphp

@if($syncAction)
<div class="crm-meta-sync mb-4 pb-4 border-bottom">
    <h5 class="font-weight-bold mb-2"><i class="fas fa-sync text-success mr-2"></i>Sync leads now</h5>
    <p class="text-muted small mb-3">
        Fetches leads from all Lead Ad forms on your connected Page (backfill). New leads still arrive automatically via webhook.
    </p>
    @if($canSyncMeta)
    <form method="POST" action="{{ $syncAction }}" class="d-inline" onsubmit="return confirm('Pull leads from Meta now? This may take a minute.');">
        @csrf
        <button type="submit" class="btn btn-success">
            <i class="fas fa-sync mr-1"></i> Sync now
        </button>
    </form>
    @else
    <button type="button" class="btn btn-success" disabled title="Enable sync and save Page ID + token first">
        <i class="fas fa-sync mr-1"></i> Sync now
    </button>
    <p class="small text-muted mt-2 mb-0">Enable Meta sync above and connect your Page (OAuth or advanced setup) to use manual sync.</p>
    @endif
</div>
@endif
