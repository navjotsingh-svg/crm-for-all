@php
    $isAdmin = auth()->user()->role === 'admin';
    $followRoute = $isAdmin ? route('all-leads.followup', $lead->id) : route('leads.followup', $lead->id);
    $callRoute = $isAdmin ? route('all-leads.calls.store', $lead->id) : route('leads.calls.store', $lead->id);
    $visitRoute = $isAdmin ? route('all-leads.visits.store', $lead->id) : route('leads.visits.store', $lead->id);
    $updateVisitRoute = fn ($v) => $isAdmin ? route('all-leads.visits.update', $v) : route('leads.visits.update', $v);
    $completeFollowRoute = $isAdmin ? 'admin-complete-follow-up' : 'complete-follow-up';
@endphp

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row">
    <div class="col-lg-4 mb-3">
        <div class="card card-outline card-success h-100">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-phone"></i> Log call</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ $callRoute }}">
                    @csrf
                    <div class="form-group mb-2">
                        <select name="call_type" class="form-control form-control-sm" required>
                            <option value="outbound">Outbound</option>
                            <option value="inbound">Inbound</option>
                        </select>
                    </div>
                    <div class="form-group mb-2">
                        <input type="number" name="duration_minutes" class="form-control form-control-sm" placeholder="Duration (min)" min="0">
                    </div>
                    <div class="form-group mb-2">
                        <select name="outcome" class="form-control form-control-sm">
                            <option value="">Outcome</option>
                            <option value="connected">Connected</option>
                            <option value="no_answer">No answer</option>
                            <option value="busy">Busy</option>
                            <option value="voicemail">Voicemail</option>
                            <option value="callback">Callback requested</option>
                        </select>
                    </div>
                    <div class="form-group mb-2">
                        <textarea name="notes" class="form-control form-control-sm" rows="2" placeholder="Call notes"></textarea>
                    </div>
                    <button class="btn btn-success btn-sm btn-block">Log call</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4 mb-3">
        <div class="card card-outline card-primary h-100">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-calendar-check"></i> Follow-up</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ $followRoute }}">
                    @csrf
                    <div class="form-group mb-2">
                        <input type="date" name="follow_up_date" class="form-control form-control-sm" required>
                    </div>
                    <div class="form-group mb-2">
                        <input type="text" name="remark" class="form-control form-control-sm" placeholder="Remark">
                    </div>
                    <button class="btn btn-primary btn-sm btn-block">Schedule</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4 mb-3">
        <div class="card card-outline card-warning h-100">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-map-marker-alt"></i> Site visit</h3></div>
            <div class="card-body">
                <form method="POST" action="{{ $visitRoute }}">
                    @csrf
                    <div class="form-group mb-2">
                        <input type="date" name="visit_date" class="form-control form-control-sm" value="{{ today()->format('Y-m-d') }}" required>
                    </div>
                    <div class="form-group mb-2">
                        <input type="time" name="visit_time" class="form-control form-control-sm">
                    </div>
                    <div class="form-group mb-2">
                        <input type="text" name="location" class="form-control form-control-sm" placeholder="Location" value="{{ $lead->location }}">
                    </div>
                    <div class="form-group mb-2">
                        <select name="status" class="form-control form-control-sm">
                            <option value="scheduled">Scheduled</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                    <div class="form-group mb-2">
                        <textarea name="notes" class="form-control form-control-sm" rows="2" placeholder="Visit notes"></textarea>
                    </div>
                    <button class="btn btn-warning btn-sm btn-block">Save visit</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header p-2">
        <ul class="nav nav-pills card-header-pills">
            <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#tab-calls">Calls ({{ $lead->calls->count() }})</a></li>
            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-followups">Follow-ups ({{ $lead->followUps->count() }})</a></li>
            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#tab-visits">Visits ({{ $lead->visits->count() }})</a></li>
        </ul>
    </div>
    <div class="card-body tab-content">
        <div class="tab-pane active" id="tab-calls">
            @forelse($lead->calls->sortByDesc('called_at') as $call)
            <div class="border-bottom py-2">
                <strong>{{ $call->called_at->format('M d, Y H:i') }}</strong>
                <span class="badge badge-secondary">{{ ucfirst($call->call_type) }}</span>
                @if($call->outcome)<span class="badge badge-info">{{ $call->outcome }}</span>@endif
                <span class="text-muted small">— {{ $call->user->name ?? 'N/A' }}</span>
                @if($call->duration_minutes)<span class="small">({{ $call->duration_minutes }} min)</span>@endif
                @if($call->notes)<p class="mb-0 small text-muted">{{ $call->notes }}</p>@endif
            </div>
            @empty
            <p class="text-muted mb-0">No calls logged.</p>
            @endforelse
        </div>
        <div class="tab-pane" id="tab-followups">
            @forelse($lead->followUps->sortByDesc('follow_up_date') as $follow)
            <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                <div>
                    <strong>{{ $follow->follow_up_date?->format('M d, Y') ?? $follow->follow_up_date }}</strong>
                    <span class="text-muted small">— {{ $follow->user->name ?? 'N/A' }}</span>
                    <p class="mb-0 small">{{ $follow->remark }}</p>
                </div>
                @if(!$follow->complete)
                <a href="{{ route($completeFollowRoute, $follow->id) }}" class="btn btn-xs btn-outline-success">Complete</a>
                @else
                <span class="badge badge-success">Done</span>
                @endif
            </div>
            @empty
            <p class="text-muted mb-0">No follow-ups.</p>
            @endforelse
        </div>
        <div class="tab-pane" id="tab-visits">
            @forelse($lead->visits->sortByDesc('visit_date') as $visit)
            <div class="mb-3">
                @include('partials.site-visit-card', [
                    'visit' => $visit,
                    'updateRoute' => $updateVisitRoute($visit),
                    'isAdmin' => $isAdmin,
                    'showNotes' => false,
                ])
                <p class="small text-muted mb-0 mt-1 pl-1">Logged by {{ $visit->user->name ?? 'N/A' }}</p>
            </div>
            @empty
            <p class="text-muted mb-0">No site visits.</p>
            @endforelse
        </div>
    </div>
</div>
