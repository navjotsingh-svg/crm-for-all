@php
    $isAdmin = $isAdmin ?? (auth()->user()->role === 'admin');
    $updateRoute = $updateRoute ?? ($isAdmin
        ? route('all-leads.visits.update', $visit)
        : route('leads.visits.update', $visit));
    $statusBadge = match ($visit->status) {
        'completed' => 'success',
        'cancelled' => 'secondary',
        default => 'warning',
    };
    $timeLabel = $visit->visit_time
        ? (\Illuminate\Support\Str::length($visit->visit_time) <= 5
            ? substr($visit->visit_time, 0, 5)
            : $visit->visit_time)
        : null;
@endphp

<div class="crm-site-visit-card {{ $visit->status === 'scheduled' ? 'is-scheduled' : '' }}">
    <div class="crm-site-visit-head">
        <div class="crm-site-visit-lead">
            @if($visit->lead)
            <a href="{{ $isAdmin ? route('all-leads.show', $visit->lead_id) : route('leads.show', $visit->lead_id) }}" class="act-title">
                {{ $visit->lead->name }}
            </a>
            @else
            <span class="act-title">Lead #{{ $visit->lead_id }}</span>
            @endif
            <span class="crm-site-visit-date">
                <i class="far fa-calendar mr-1"></i>{{ $visit->visit_date?->format('D, M d, Y') }}
                @if($timeLabel)<span class="ml-1"><i class="far fa-clock mr-1"></i>{{ $timeLabel }}</span>@endif
            </span>
            @if($visit->location)
            <span class="crm-site-visit-location d-block"><i class="fas fa-map-pin mr-1"></i>{{ $visit->location }}</span>
            @endif
        </div>
        <span class="badge badge-{{ $statusBadge }} text-uppercase">{{ $visit->status }}</span>
    </div>

    @if($visit->notes && ($showNotes ?? true))
    <p class="crm-site-visit-existing-notes mb-2"><i class="fas fa-sticky-note text-muted mr-1"></i>{{ $visit->notes }}</p>
    @endif

    @if($showForm ?? true)
    <form method="POST" action="{{ $updateRoute }}" class="crm-site-visit-form">
        @csrf
        <div class="row">
            <div class="col-md-3 col-6 form-group mb-2 mb-md-0">
                <label class="small font-weight-bold text-muted mb-1">Status</label>
                <select name="status" class="form-control form-control-sm" required>
                    <option value="scheduled" @selected($visit->status === 'scheduled')>Scheduled</option>
                    <option value="completed" @selected($visit->status === 'completed')>Completed</option>
                    <option value="cancelled" @selected($visit->status === 'cancelled')>Cancelled</option>
                </select>
            </div>
            <div class="col-md-7 col-12 form-group mb-2 mb-md-0">
                <label class="small font-weight-bold text-muted mb-1">Notes</label>
                <textarea name="notes" class="form-control form-control-sm" rows="2" placeholder="Visit outcome, feedback, next steps…">{{ old('notes', $visit->notes) }}</textarea>
            </div>
            <div class="col-md-2 col-12 d-flex align-items-end">
                <button type="submit" class="btn btn-success btn-sm btn-block rounded-pill">
                    <i class="fas fa-check mr-1"></i> Save
                </button>
            </div>
        </div>
    </form>
    @endif
</div>
