@php
    $isAdmin = $isAdmin ?? (auth()->user()->role === 'admin');
    $isInDataPool = $isInDataPool ?? ($lead->isInDataPool() ?? false);
    $followRoute = $isAdmin ? route('all-leads.followup', $lead->id) : route('leads.followup', $lead->id);
    $callRoute = $isAdmin ? route('all-leads.calls.store', $lead->id) : route('leads.calls.store', $lead->id);
    $visitRoute = $isAdmin ? route('all-leads.visits.store', $lead->id) : route('leads.visits.store', $lead->id);
@endphp

@if($isInDataPool)
    @include('partials.lead-activities-data', ['isAdmin' => $isAdmin])
@else

@if(session('success'))
<div class="alert alert-success alert-sm py-2 mb-3">{{ session('success') }}</div>
@endif

<div class="crm-lead-activity-stack">
    <details class="crm-lead-action-block tone-call" open>
        <summary><i class="fas fa-phone"></i> Log call</summary>
        <form method="POST" action="{{ $callRoute }}" class="crm-lead-action-form">
            @csrf
            <div class="form-row">
                <div class="col-6 mb-2">
                    <select name="call_type" class="form-control form-control-sm" required>
                        <option value="outbound">Outbound</option>
                        <option value="inbound">Inbound</option>
                    </select>
                </div>
                <div class="col-6 mb-2">
                    <input type="number" name="duration_minutes" class="form-control form-control-sm" placeholder="Minutes" min="0">
                </div>
            </div>
            <select name="outcome" class="form-control form-control-sm mb-2">
                <option value="">Outcome</option>
                <option value="connected">Connected</option>
                <option value="no_answer">No answer</option>
                <option value="busy">Busy</option>
                <option value="voicemail">Voicemail</option>
                <option value="callback">Callback</option>
            </select>
            <textarea name="notes" class="form-control form-control-sm mb-2" rows="2" placeholder="Notes"></textarea>
            <button type="submit" class="btn btn-sm btn-block crm-lead-submit tone-call-btn">Save call</button>
        </form>
    </details>

    <details class="crm-lead-action-block tone-followup">
        <summary><i class="fas fa-calendar-check"></i> Schedule follow-up</summary>
        <form method="POST" action="{{ $followRoute }}" class="crm-lead-action-form">
            @csrf
            <input type="date" name="follow_up_date" class="form-control form-control-sm mb-2" required>
            <input type="text" name="remark" class="form-control form-control-sm mb-2" placeholder="Remark">
            <button type="submit" class="btn btn-sm btn-block crm-lead-submit tone-followup-btn">Schedule</button>
        </form>
    </details>

    <details class="crm-lead-action-block tone-visit">
        <summary><i class="fas fa-map-marker-alt"></i> Site visit</summary>
        <form method="POST" action="{{ $visitRoute }}" class="crm-lead-action-form">
            @csrf
            <div class="form-row">
                <div class="col-7 mb-2">
                    <input type="date" name="visit_date" class="form-control form-control-sm" value="{{ today()->format('Y-m-d') }}" required>
                </div>
                <div class="col-5 mb-2">
                    <input type="time" name="visit_time" class="form-control form-control-sm">
                </div>
            </div>
            <input type="text" name="location" class="form-control form-control-sm mb-2" placeholder="Location" value="{{ $lead->location }}">
            <select name="status" class="form-control form-control-sm mb-2">
                <option value="scheduled">Scheduled</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </select>
            <textarea name="notes" class="form-control form-control-sm mb-2" rows="2" placeholder="Notes"></textarea>
            <button type="submit" class="btn btn-sm btn-block crm-lead-submit tone-visit-btn">Save visit</button>
        </form>
    </details>
</div>
@endif
