@php
    $lead = $lead ?? null;
    $isAdmin = $isAdmin ?? (auth()->user()->role === 'admin');
    $canManageLeads = $canManageLeads ?? auth()->user()->canManageAllLeads();
    $dataPool = $dataPool ?? false;
    $hideFollowUp = ($hideFollowUp ?? false) || $dataPool;
    $defaultStatus = old('status', $lead->status ?? ($dataPool ? config('data_statuses.default', 'New') : (optional($statuses->first())->name ?? 'New')));
@endphp

<div class="crm-form-section">
    <div class="crm-form-section-header">
        <span class="crm-form-section-icon blue"><i class="fas fa-user"></i></span>
        <div>
            <h3 class="crm-form-section-title">Contact details</h3>
            <p class="crm-form-section-desc">Primary information to reach this lead</p>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 crm-form-field mb-3">
            <label>Full name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $lead->name ?? '') }}" required placeholder="e.g. Rahul Sharma">
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6 crm-form-field mb-3">
            <label>Primary phone <span class="text-danger">*</span></label>
            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                value="{{ old('phone', $lead->phone ?? '') }}" required placeholder="10-digit mobile">
            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6 crm-form-field mb-3">
            <label>Alternate phone</label>
            <input type="text" name="alternate_phone" class="form-control"
                value="{{ old('alternate_phone', $lead->alternate_phone ?? '') }}" placeholder="Optional">
        </div>
        <div class="col-md-6 crm-form-field mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email', $lead->email ?? '') }}" placeholder="email@example.com">
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6 crm-form-field mb-3">
            <label>Business / company name</label>
            <input type="text" name="business_name" class="form-control"
                value="{{ old('business_name', $lead->business_name ?? '') }}" placeholder="Optional">
        </div>
    </div>
</div>

<div class="crm-form-section">
    <div class="crm-form-section-header">
        <span class="crm-form-section-icon green"><i class="fas fa-map-marker-alt"></i></span>
        <div>
            <h3 class="crm-form-section-title">Location</h3>
            <p class="crm-form-section-desc">Where the lead is looking to buy</p>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6 crm-form-field mb-3">
            <label>Address / locality</label>
            <input type="text" name="location" class="form-control"
                value="{{ old('location', $lead->location ?? '') }}" placeholder="Sector, area, street">
        </div>
        <div class="col-md-6 crm-form-field mb-3">
            <label>City</label>
            <input type="text" name="city" class="form-control" value="{{ old('city', $lead->city ?? '') }}" placeholder="City">
        </div>
        <div class="col-md-4 crm-form-field mb-3">
            <label>State</label>
            <select name="state" class="form-control custom-select @error('state') is-invalid @enderror">
                @include('partials.form-select-option', [
                    'options' => $stateOptions ?? [],
                    'current' => old('state', $lead->state ?? ''),
                    'placeholder' => 'Select state',
                ])
            </select>
            @error('state') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-4 crm-form-field mb-3">
            <label>PIN code</label>
            <input type="text" name="pincode" class="form-control" value="{{ old('pincode', $lead->pincode ?? '') }}" maxlength="6" placeholder="6 digits">
        </div>
    </div>
</div>

<div class="crm-form-section">
    <div class="crm-form-section-header">
        <span class="crm-form-section-icon amber"><i class="fas fa-filter"></i></span>
        <div>
            <h3 class="crm-form-section-title">{{ $dataPool ? 'Qualification' : 'Pipeline & deal' }}</h3>
            <p class="crm-form-section-desc">{{ $dataPool ? 'Simple call outcome and source' : 'Status, source, project interest and budget' }}</p>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4 crm-form-field mb-3">
            <label>Status <span class="text-danger">*</span></label>
            <select name="status" class="form-control custom-select @error('status') is-invalid @enderror" required>
                @foreach($statuses as $s)
                <option value="{{ $s->name }}" {{ $defaultStatus === $s->name ? 'selected' : '' }}>{{ $s->name }}</option>
                @endforeach
            </select>
            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        @unless($dataPool)
        <div class="col-md-4 crm-form-field mb-3">
            <label>Stage</label>
            <select name="stage" class="form-control custom-select">
                <option value="">Select stage</option>
                @foreach($stages as $stage)
                <option value="{{ $stage }}" {{ old('stage', $lead->stage ?? '') === $stage ? 'selected' : '' }}>{{ $stage }}</option>
                @endforeach
            </select>
        </div>
        @endunless
        <div class="col-md-4 crm-form-field mb-3">
            <label>Source <span class="text-danger">*</span></label>
            <select name="source" class="form-control custom-select @error('source') is-invalid @enderror" required>
                @foreach($sources as $src)
                <option value="{{ $src }}" {{ old('source', $lead->source ?? 'Website') === $src ? 'selected' : '' }}>{{ $src }}</option>
                @endforeach
            </select>
            @error('source')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        @unless($dataPool)
        <div class="col-md-4 crm-form-field mb-3">
            <label>Interested project</label>
            <select name="project" class="form-control custom-select">
                <option value="">None</option>
                @foreach($projects as $project)
                <option value="{{ $project->name }}" {{ old('project', $lead->project ?? '') === $project->name ? 'selected' : '' }}>{{ $project->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 crm-form-field mb-3">
            <label>{{ config('crm.labels.property_type', 'Category') }}</label>
            <select name="property_type" class="form-control custom-select">
                <option value="">Select type</option>
                @foreach($propertyTypes as $type)
                <option value="{{ $type }}" {{ old('property_type', $lead->property_type ?? '') === $type ? 'selected' : '' }}>{{ $type }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 crm-form-field mb-3">
            <label>Budget</label>
            <select name="budget" class="form-control custom-select @error('budget') is-invalid @enderror">
                @include('partials.form-select-option', [
                    'options' => $budgetOptions ?? [],
                    'current' => old('budget', $lead->budget ?? ''),
                    'placeholder' => 'Select budget',
                ])
            </select>
            @error('budget')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        @endunless
        @if($canManageLeads)
        <div class="col-md-6 crm-form-field mb-3">
            <label>Assign to agent</label>
            <select name="user_id" class="form-control custom-select">
                <option value="">Unassigned</option>
                @foreach($users ?? [] as $user)
                <option value="{{ $user->id }}" {{ old('user_id', $lead->user_id ?? '') == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                @endforeach
            </select>
        </div>
        @endif
    </div>
</div>

@if(!isset($hideFollowUp) || ! $hideFollowUp)
<div class="crm-form-section">
    <div class="crm-form-section-header">
        <span class="crm-form-section-icon violet"><i class="fas fa-calendar-check"></i></span>
        <div>
            <h3 class="crm-form-section-title">Follow-up</h3>
            <p class="crm-form-section-desc">Schedule the first touchpoint (optional)</p>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4 crm-form-field mb-3">
            <label>Follow-up date</label>
            <input type="date" name="follow_up_date" class="form-control" value="{{ old('follow_up_date') }}">
        </div>
        <div class="col-md-8 crm-form-field mb-3">
            <label>Remark</label>
            <input type="text" name="remark" class="form-control" value="{{ old('remark') }}" placeholder="e.g. Call back about meeting">
        </div>
    </div>
</div>
@endif

<div class="crm-form-section">
    <div class="crm-form-section-header">
        <span class="crm-form-section-icon slate"><i class="fas fa-sticky-note"></i></span>
        <div>
            <h3 class="crm-form-section-title">{{ $dataPool ? 'Notes' : 'Notes & marketing' }}</h3>
            <p class="crm-form-section-desc">{{ $dataPool ? 'Internal notes about this lead (optional)' : 'Internal notes and campaign tags (optional)' }}</p>
        </div>
    </div>
    <div class="row">
        <div class="col-12 crm-form-field mb-3">
            <label>Notes</label>
            <textarea name="notes" class="form-control" rows="3" placeholder="Requirements, preferences, conversation summary…">{{ old('notes', $lead->notes ?? '') }}</textarea>
        </div>
        @unless($dataPool)
        <div class="col-md-4 crm-form-field mb-3">
            <label>UTM source</label>
            <input type="text" name="utm_source" class="form-control" value="{{ old('utm_source', $lead->utm_source ?? '') }}" placeholder="google">
        </div>
        <div class="col-md-4 crm-form-field mb-3">
            <label>UTM medium</label>
            <input type="text" name="utm_medium" class="form-control" value="{{ old('utm_medium', $lead->utm_medium ?? '') }}" placeholder="cpc">
        </div>
        <div class="col-md-4 crm-form-field mb-3">
            <label>UTM campaign</label>
            <input type="text" name="utm_campaign" class="form-control" value="{{ old('utm_campaign', $lead->utm_campaign ?? '') }}" placeholder="summer-sale">
        </div>
        @endunless
    </div>
</div>

@if(($dataPool ?? false) && ($canConvertLeads ?? false))
<div class="crm-form-section">
    <div class="crm-form-section-header">
        <span class="crm-form-section-icon emerald"><i class="fas fa-exchange-alt"></i></span>
        <div>
            <h3 class="crm-form-section-title">Move to leads</h3>
            <p class="crm-form-section-desc">When the client is interested, convert this row to a hot lead in your pipeline</p>
        </div>
    </div>
    <div class="crm-form-field mb-0">
        <label class="d-flex align-items-start gap-2 mb-0" style="cursor:pointer;">
            <input type="checkbox" name="convert_to_lead" value="1" class="mt-1"
                {{ old('convert_to_lead') ? 'checked' : '' }}>
            <span>
                <strong>Convert to hot lead</strong>
                <span class="d-block text-muted small">Removes this row from Data and shows it in Leads after you save.</span>
            </span>
        </label>
    </div>
</div>
@endif
