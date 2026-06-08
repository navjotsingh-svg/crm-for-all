@php
    $isInDataPool = $isInDataPool ?? ($lead->isInDataPool() ?? false);
    $location = collect([$lead->location, $lead->city, $lead->state, $lead->pincode])->filter()->join(', ');
    $chips = [
        ['Phone', $lead->phone ? '<a href="tel:'.e($lead->phone).'" class="crm-phone-link">'.e($lead->phone).'</a>' : '—', true],
    ];
    if ($lead->alternate_phone) {
        $chips[] = ['Alt phone', e($lead->alternate_phone), false];
    }
    $chips[] = ['Email', $lead->email ? '<a href="mailto:'.e($lead->email).'">'.e($lead->email).'</a>' : '—', true];
    if (! $isInDataPool && $lead->stage) {
        $chips[] = ['Stage', e($lead->stage), false];
    }
    if ($lead->business_name) {
        $chips[] = ['Business', e($lead->business_name), false];
    }
    $chips[] = ['Location', $location ?: '—', false];
    $chips[] = ['Source', e($lead->source ?? '—'), false];
    if (! $isInDataPool) {
        $chips[] = ['Project', e($lead->project ?? '—'), false];
        $chips[] = ['Property', e($lead->property_type ?? '—'), false];
        $chips[] = ['Budget', e($lead->budget ?? '—'), false];
    }
    $chips[] = ['Assigned', e($lead->user->name ?? 'Unassigned'), false];
    $chips[] = ['Created', $lead->created_at->format('M d, Y · h:i A'), false];
    if ($lead->meta_campaign_name) {
        $chips[] = ['Campaign', e($lead->meta_campaign_name), false];
    }
    if ($lead->meta_ad_name) {
        $chips[] = ['Ad', e($lead->meta_ad_name), false];
    }
@endphp

<div class="crm-lead-profile-meta">
    <div class="crm-lead-chips">
        @foreach($chips as [$label, $value, $html])
        <div class="crm-lead-chip">
            <span class="crm-lead-chip-label">{{ $label }}</span>
            <span class="crm-lead-chip-value">{!! $html ? $value : e($value) !!}</span>
        </div>
        @endforeach
    </div>
    @if($lead->notes)
    <div class="crm-lead-notes-block">
        <span class="crm-lead-chip-label">Notes</span>
        <p class="mb-0">{{ $lead->notes }}</p>
    </div>
    @endif
</div>
