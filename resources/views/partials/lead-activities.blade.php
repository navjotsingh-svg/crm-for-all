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
            <div class="crm-field-row">
                <div class="crm-field-group">
                    <label class="crm-field-label" for="call_type_{{ $lead->id }}">Type</label>
                    <select name="call_type" id="call_type_{{ $lead->id }}" class="form-control form-control-sm" required>
                        <option value="outbound">Outbound</option>
                        <option value="inbound">Inbound</option>
                    </select>
                </div>
                <div class="crm-field-group">
                    <label class="crm-field-label" for="call_duration_{{ $lead->id }}">Duration (min)</label>
                    <input type="number" name="duration_minutes" id="call_duration_{{ $lead->id }}" class="form-control form-control-sm" placeholder="0" min="0">
                </div>
            </div>
            <div class="crm-field-group">
                <label class="crm-field-label" for="call_outcome_{{ $lead->id }}">Outcome</label>
                <select name="outcome" id="call_outcome_{{ $lead->id }}" class="form-control form-control-sm">
                    <option value="">Select outcome…</option>
                    <option value="connected">Connected</option>
                    <option value="no_answer">No answer</option>
                    <option value="busy">Busy</option>
                    <option value="voicemail">Voicemail</option>
                    <option value="callback">Callback</option>
                </select>
            </div>
            <div class="crm-field-group">
                <label class="crm-field-label" for="call_notes_{{ $lead->id }}">Notes</label>
                <textarea name="notes" id="call_notes_{{ $lead->id }}" class="form-control form-control-sm" rows="2" placeholder="Call summary…"></textarea>
            </div>
            <button type="submit" class="btn btn-sm btn-block crm-lead-submit tone-call-btn">Save call</button>
        </form>
    </details>

    <details class="crm-lead-action-block tone-followup" id="lead-followup-section">
        <summary><i class="fas fa-calendar-check"></i> Schedule follow-up</summary>
        <form method="POST" action="{{ $followRoute }}" class="crm-lead-action-form" id="lead-followup-form">
            @csrf
            <div class="crm-field-group">
                <label class="crm-field-label" for="follow_up_date_{{ $lead->id }}">Follow-up date</label>
                <input type="date" name="follow_up_date" id="follow_up_date_{{ $lead->id }}" class="form-control form-control-sm" required
                    min="{{ today()->format('Y-m-d') }}">
            </div>
            <div class="crm-field-group">
                <label class="crm-field-label" for="follow_remark_{{ $lead->id }}">Remark</label>
                <input type="text" name="remark" id="follow_remark_{{ $lead->id }}" class="form-control form-control-sm" placeholder="e.g. Call back about site visit">
            </div>
            <button type="submit" class="btn btn-sm btn-block crm-lead-submit tone-followup-btn">Schedule</button>
        </form>
    </details>

    <details class="crm-lead-action-block tone-visit">
        <summary><i class="fas fa-map-marker-alt"></i> Site visit</summary>
        <form method="POST" action="{{ $visitRoute }}" class="crm-lead-action-form">
            @csrf
            <div class="crm-field-row">
                <div class="crm-field-group crm-field-group--wide">
                    <label class="crm-field-label" for="visit_date_{{ $lead->id }}">Date</label>
                    <input type="date" name="visit_date" id="visit_date_{{ $lead->id }}" class="form-control form-control-sm" value="{{ today()->format('Y-m-d') }}" required>
                </div>
                <div class="crm-field-group crm-field-group--narrow">
                    <label class="crm-field-label" for="visit_time_{{ $lead->id }}">Time</label>
                    <input type="time" name="visit_time" id="visit_time_{{ $lead->id }}" class="form-control form-control-sm">
                </div>
            </div>
            <div class="crm-field-group">
                <label class="crm-field-label" for="visit_location_{{ $lead->id }}">Location</label>
                <input type="text" name="location" id="visit_location_{{ $lead->id }}" class="form-control form-control-sm" placeholder="Site / area" value="{{ $lead->location }}">
            </div>
            <div class="crm-field-group">
                <label class="crm-field-label" for="visit_status_{{ $lead->id }}">Status</label>
                <select name="status" id="visit_status_{{ $lead->id }}" class="form-control form-control-sm">
                    <option value="scheduled">Scheduled</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div class="crm-field-group">
                <label class="crm-field-label" for="visit_notes_{{ $lead->id }}">Notes</label>
                <textarea name="notes" id="visit_notes_{{ $lead->id }}" class="form-control form-control-sm" rows="2" placeholder="Visit details…"></textarea>
            </div>
            <button type="submit" class="btn btn-sm btn-block crm-lead-submit tone-visit-btn">Save visit</button>
        </form>
    </details>
</div>
@endif
