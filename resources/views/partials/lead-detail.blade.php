@include('partials.master-page-styles')
@include('partials.leads-page-styles')
@include('partials.lead-detail-styles')

@php
    $isAdmin = $isAdmin ?? (auth()->user()->role === 'admin');
    $indexRoute = $isAdmin ? route('all-leads.index') : route('leads.index');
    $editRoute = $isAdmin ? route('all-leads.edit', $lead->id) : route('leads.edit', $lead->id);
    $initials = collect(explode(' ', $lead->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
    $timelineByDate = $timelineByDate ?? collect();
@endphp

<div class="crm-master-wrap crm-lead-detail-page">
    <div class="crm-panel crm-lead-profile mb-3">
        <div class="crm-lead-profile-head">
            <div class="crm-lead-profile-id">
                <span class="crm-lead-avatar-lg">{{ $initials }}</span>
                <div>
                    <h1 class="crm-lead-name">{{ $lead->name }}</h1>
                    <div class="crm-lead-tags">
                        @include('partials.lead-score-badge', ['lead' => $lead, 'scoreService' => $scoreService ?? null])
                        @include('partials.lead-status-badge', ['status' => $lead->status])
                        @if($lead->user)
                        <span class="crm-lead-tag agent"><i class="fas fa-user-tie"></i> {{ $lead->user->name }}</span>
                        @endif
                        @if($lead->sync_source === 'meta')
                        <span class="crm-lead-tag meta"><i class="fab fa-facebook-f"></i> Meta</span>
                        @elseif($lead->sync_source === 'google_ads')
                        <span class="crm-lead-tag google"><i class="fab fa-google"></i> Google Ads</span>
                        @elseif($lead->sync_source === 'linkedin')
                        <span class="crm-lead-tag linkedin"><i class="fab fa-linkedin-in"></i> LinkedIn</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="crm-lead-profile-actions">
                <a href="{{ $indexRoute }}" class="crm-lead-action-btn ghost"><i class="fas fa-arrow-left"></i> Back</a>
                <button type="button" class="crm-lead-action-btn primary js-lead-edit-drawer"
                    data-lead-id="{{ $lead->id }}" data-lead-name="{{ $lead->name }}"><i class="fas fa-edit"></i> Edit</button>
                @if($lead->phone)
                <a href="tel:{{ $lead->phone }}" class="crm-lead-action-btn call"><i class="fas fa-phone"></i></a>
                <button type="button" class="crm-lead-action-btn wa crm-hero-btn-whatsapp" data-compose-tab="#tab-whatsapp"><i class="fab fa-whatsapp"></i></button>
                @endif
                @if($lead->email)
                <button type="button" class="crm-lead-action-btn mail crm-hero-btn-email" data-compose-tab="#tab-email"><i class="far fa-envelope"></i></button>
                @endif
            </div>
        </div>
        @include('partials.lead-info-summary', ['lead' => $lead])
    </div>

    @include('partials.lead-history-tree', [
        'timelineByDate' => $timelineByDate,
        'isAdmin' => $isAdmin,
    ])

    <div class="row crm-lead-bottom-row">
        <div class="col-lg-6 mb-3">
            <div class="crm-panel crm-lead-side-panel h-100">
                @include('partials.lead-contact-compose', [
                    'editRoute' => $editRoute,
                    'whatsappLogUrl' => $isAdmin
                        ? route('all-leads.whatsapp.log', $lead->id)
                        : route('leads.whatsapp.log', $lead->id),
                ])
            </div>
        </div>
        <div class="col-lg-6 mb-3">
            <div class="crm-panel crm-lead-side-panel h-100 p-4">
                <h5 class="crm-lead-section-title mb-3">
                    <i class="fas fa-plus-circle text-primary mr-2"></i>Log activity
                </h5>
                @include('partials.lead-activities', ['isAdmin' => $isAdmin])
            </div>
        </div>
    </div>
</div>

@include('partials.lead-edit-drawer', ['isAdmin' => $isAdmin])
