@php
    $class = match($status) {
        'New' => 'status-new',
        'Not connected' => 'status-muted',
        'Cold' => 'status-cold',
        'Exploring' => 'status-exploring',
        'Interested' => 'status-interested',
        'Ready to Invest' => 'status-hot',
        'Site Visit' => 'status-visit',
        'Negotiation' => 'status-negotiation',
        'Booked' => 'status-booked',
        'On Hold' => 'status-hold',
        'Dead' => 'status-dead',
        'Not interested' => 'status-dead',
        default => 'status-default',
    };
@endphp
<span class="crm-lead-status {{ $class }}">{{ $status ?: '—' }}</span>
