@php
    $status = $lead->status ?? '';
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
    $options = $statusOptions ?? collect();
    if ($status && ! $options->contains($status)) {
        $options = $options->prepend($status)->unique()->values();
    }
@endphp
<select class="crm-status-select {{ $class }}"
        data-update-url="{{ $updateUrl }}"
        title="Change status"
        aria-label="Lead status for {{ $lead->name }}">
    @if(! $status)
    <option value="" disabled selected>— Select —</option>
    @endif
    @foreach($options as $opt)
    <option value="{{ $opt }}" @selected($status === $opt)>{{ $opt }}</option>
    @endforeach
</select>
