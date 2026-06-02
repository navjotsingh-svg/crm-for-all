@include('partials.master-page-styles')
@include('partials.leads-page-styles')

@php
    $isAdmin = $isAdmin ?? (auth()->user()->role === 'admin');
    $indexRoute = $isAdmin ? route('all-leads.index') : route('leads.index');
    $editRoute = $isAdmin ? route('all-leads.edit', $lead->id) : route('leads.edit', $lead->id);
    $initials = collect(explode(' ', $lead->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
@endphp

<div class="crm-master-wrap">
    <div class="crm-master-hero mb-3">
        <div class="hero-inner">
            <div class="d-flex align-items-center" style="gap:1rem;">
                <span class="crm-lead-avatar" style="width:56px;height:56px;font-size:1.1rem;">{{ $initials }}</span>
                <div>
                    <h1 class="mb-1">{{ $lead->name }}</h1>
                    <p class="hero-sub mb-0">
                        @include('partials.lead-status-badge', ['status' => $lead->status])
                        @if($lead->stage)<span class="ml-2 badge badge-light">{{ $lead->stage }}</span>@endif
                        @if($lead->sync_source === 'meta')<span class="ml-1 crm-source-tag meta"><i class="fab fa-facebook-f"></i> Meta</span>@endif
                    </p>
                </div>
            </div>
            <div class="d-flex flex-wrap" style="gap:0.5rem;">
                <a href="{{ $indexRoute }}" class="crm-quick-btn"><i class="fas fa-arrow-left"></i> Back</a>
                <a href="{{ $editRoute }}" class="btn btn-hero"><i class="fas fa-edit mr-1"></i> Edit</a>
                @if($lead->phone)
                <a href="tel:{{ $lead->phone }}" class="btn btn-hero" style="background:rgba(34,197,94,0.9)!important;color:#fff!important;"><i class="fas fa-phone mr-1"></i> Call</a>
                <button type="button" class="btn btn-hero crm-hero-btn-whatsapp" data-compose-tab="#tab-whatsapp"><i class="fab fa-whatsapp mr-1"></i> WhatsApp</button>
                @endif
                @if($lead->email)
                <button type="button" class="btn btn-hero crm-hero-btn-email" data-compose-tab="#tab-email"><i class="far fa-envelope mr-1"></i> Email</button>
                @endif
            </div>
        </div>
    </div>

    @include('partials.lead-contact-compose', [
        'whatsappLogUrl' => $isAdmin
            ? route('all-leads.whatsapp.log', $lead->id)
            : route('leads.whatsapp.log', $lead->id),
    ])

    <div class="row">
        <div class="col-lg-4 mb-3">
            <div class="crm-panel p-4 h-100">
                <h6 class="text-uppercase text-muted small font-weight-bold mb-3">Contact</h6>
                <p class="mb-2"><i class="fas fa-phone text-primary mr-2"></i><a href="tel:{{ $lead->phone }}" class="crm-phone-link">{{ $lead->phone }}</a></p>
                @if($lead->alternate_phone)<p class="mb-2 text-muted small">Alt: {{ $lead->alternate_phone }}</p>@endif
                @if($lead->email)
                <p class="mb-2">
                    <i class="far fa-envelope text-primary mr-2"></i>
                    <a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a>
                </p>
                @endif
                @if($lead->business_name)<p class="mb-2"><i class="fas fa-briefcase text-primary mr-2"></i>{{ $lead->business_name }}</p>@endif
                <hr>
                <h6 class="text-uppercase text-muted small font-weight-bold mb-3">Location</h6>
                <p class="mb-0 text-muted">{{ collect([$lead->location, $lead->city, $lead->state, $lead->pincode])->filter()->join(', ') ?: '—' }}</p>
            </div>
        </div>
        <div class="col-lg-4 mb-3">
            <div class="crm-panel p-4 h-100">
                <h6 class="text-uppercase text-muted small font-weight-bold mb-3">Deal</h6>
                <dl class="row mb-0 small">
                    <dt class="col-5 text-muted">Source</dt>
                    <dd class="col-7">{{ $lead->source ?? '—' }}</dd>
                    <dt class="col-5 text-muted">Project</dt>
                    <dd class="col-7">{{ $lead->project ?? '—' }}</dd>
                    <dt class="col-5 text-muted">Property</dt>
                    <dd class="col-7">{{ $lead->property_type ?? '—' }}</dd>
                    <dt class="col-5 text-muted">Budget</dt>
                    <dd class="col-7">{{ $lead->budget ?? '—' }}</dd>
                    <dt class="col-5 text-muted">Assigned</dt>
                    <dd class="col-7">{{ $lead->user->name ?? 'Unassigned' }}</dd>
                    <dt class="col-5 text-muted">Created</dt>
                    <dd class="col-7">{{ $lead->created_at->format('M d, Y h:i A') }}</dd>
                </dl>
                @if($lead->meta_campaign_name || $lead->meta_ad_name)
                <hr>
                <h6 class="text-uppercase text-muted small font-weight-bold mb-2">Meta ads</h6>
                @if($lead->meta_campaign_name)<p class="small mb-1"><strong>Campaign:</strong> {{ $lead->meta_campaign_name }}</p>@endif
                @if($lead->meta_ad_name)<p class="small mb-0"><strong>Ad:</strong> {{ $lead->meta_ad_name }}</p>@endif
                @endif
            </div>
        </div>
        <div class="col-lg-4 mb-3">
            <div class="crm-panel p-4 h-100">
                <h6 class="text-uppercase text-muted small font-weight-bold mb-3">Notes</h6>
                <p class="mb-0 text-muted" style="white-space:pre-wrap;font-size:0.9rem;">{{ $lead->notes ?? 'No notes yet.' }}</p>
            </div>
        </div>
    </div>

    <div class="crm-panel p-4">
        <h5 class="font-weight-bold mb-3"><i class="fas fa-tasks text-primary mr-2"></i>CRM activities</h5>
        @include('partials.lead-activities')
    </div>
</div>
