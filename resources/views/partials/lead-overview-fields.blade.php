@php
    $isInDataPool = $isInDataPool ?? ($lead->isInDataPool() ?? false);
    $location = collect([$lead->location, $lead->city, $lead->state, $lead->pincode])->filter()->join(', ');
@endphp

<div class="crm-lead-overview-summary">
    <div class="crm-lead-overview-row">
        <span class="crm-lead-overview-label">Lead owner</span>
        <span class="crm-lead-overview-value">{{ $lead->user->name ?? 'Unassigned' }}</span>
    </div>
    <div class="crm-lead-overview-row">
        <span class="crm-lead-overview-label">Email</span>
        <span class="crm-lead-overview-value">
            @if($lead->email)
            <a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a>
            @else
            —
            @endif
        </span>
    </div>
    <div class="crm-lead-overview-row">
        <span class="crm-lead-overview-label">Phone</span>
        <span class="crm-lead-overview-value">
            @if($lead->phone)
            <a href="tel:{{ $lead->phone }}" class="crm-phone-link"><i class="fas fa-phone-alt text-success mr-1"></i>{{ $lead->phone }}</a>
            @else
            —
            @endif
        </span>
    </div>
    <div class="crm-lead-overview-row">
        <span class="crm-lead-overview-label">Lead status</span>
        <span class="crm-lead-overview-value">
            @include('partials.lead-status-badge', ['status' => $lead->status])
            <button type="button" class="crm-lead-overview-edit js-lead-edit-drawer"
                data-lead-id="{{ $lead->id }}" data-lead-name="{{ $lead->name }}" title="Edit lead">
                <i class="fas fa-pencil-alt"></i>
            </button>
        </span>
    </div>
</div>

<details class="crm-lead-details-block" open>
    <summary class="crm-lead-details-toggle">
        <span>Lead information</span>
        <span class="crm-lead-details-hint"></span>
    </summary>
    <div class="crm-lead-details-body">
        @include('partials.lead-info-summary', ['lead' => $lead, 'isInDataPool' => $isInDataPool])
    </div>
</details>
