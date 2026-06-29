<form id="receptionEditDrawerForm" class="crm-lead-drawer-form" method="POST" action="{{ route('reception.update', $visit) }}">
    @csrf
    <div id="receptionEditDrawerErrors" class="alert alert-danger d-none"></div>

    <div class="crm-form-section">
        <div class="crm-form-section-header">
            <h3 class="crm-form-section-title">Visitor details</h3>
        </div>
        <div class="form-group">
            <label>Visitor name <span class="text-danger">*</span></label>
            <input type="text" name="visitor_name" class="form-control" value="{{ $visit->visitor_name }}" required>
        </div>
        <div class="form-group">
            <label>Phone <span class="text-danger">*</span></label>
            <input type="text" name="phone" class="form-control" value="{{ $visit->phone }}" required>
        </div>
        <div class="form-group">
            <label>Purpose</label>
            <select name="purpose" class="form-control custom-select">
                @foreach($purposes as $key => $label)
                <option value="{{ $key }}" @selected($visit->purpose === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Interested project</label>
            <input type="text" name="project" class="form-control" list="drawerReceptionProjects" value="{{ $visit->project }}">
            <datalist id="drawerReceptionProjects">
                @foreach($projects as $project)
                <option value="{{ $project }}">
                @endforeach
            </datalist>
        </div>
        <div class="form-group">
            <label>Status</label>
            <select name="status" class="form-control custom-select">
                @foreach($statuses as $key => $label)
                <option value="{{ $key }}" @selected($visit->status === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group mb-0">
            <label>Notes</label>
            <textarea name="notes" rows="3" class="form-control">{{ $visit->notes }}</textarea>
        </div>
    </div>

    <div class="crm-form-section">
        <div class="crm-form-section-header">
            <h3 class="crm-form-section-title">Lead conversion</h3>
        </div>
        @if($visit->lead)
        <div class="alert alert-success">
            Linked to lead <strong>{{ $visit->lead->name }}</strong>.
        </div>
        @else
        <p class="text-muted small mb-3">Convert this visitor into a lead and choose the sales agent during conversion.</p>
        @endif
        <div class="form-group mb-0">
            <label>Assign to agent on convert</label>
            <select name="assigned_user_id" class="form-control custom-select">
                <option value="">Choose agent</option>
                @foreach($agents as $agent)
                <option value="{{ $agent->id }}" @selected($visit->assigned_user_id == $agent->id)>{{ $agent->name }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="crm-drawer-form-footer">
        <div class="text-muted small">
            Token #{{ $visit->token_no }} · {{ $visit->checked_in_at?->format('M d, Y h:i A') }}
        </div>
        <div class="crm-drawer-form-btns">
            <button type="button" class="btn btn-light border js-reception-drawer-close js-lead-drawer-close">Close</button>
            @if(! $visit->lead)
            <button type="submit" formaction="{{ route('reception.convert', $visit) }}" class="btn btn-success">Convert to lead</button>
            @endif
            <button type="submit" class="btn btn-primary" id="receptionEditDrawerSubmit">Save changes</button>
        </div>
    </div>
</form>
