@php
    $data = $bestCallingHours ?? [];
    $hours = $data['hours'] ?? [];
    $bestHours = $data['best_hours'] ?? [];
    $periodDays = $data['period_days'] ?? 60;
    $totalCalls = $data['total_calls'] ?? 0;
    $maxRate = max(1, collect($hours)->max('rate') ?: 1);
@endphp

<div class="crm-panel crm-call-hours-widget h-100">
    <div class="crm-panel-header d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div>
            <h5 class="mb-1"><i class="fas fa-clock text-success mr-2"></i>Best hours to call</h5>
            <p class="crm-panel-sub mb-0">Last {{ $periodDays }} days · connected &amp; callback rate</p>
        </div>
        @if($totalCalls > 0)
        <span class="badge badge-light border">{{ number_format($totalCalls) }} calls</span>
        @endif
    </div>
    <div class="p-3">
        @if($totalCalls > 0 && count($bestHours) > 0)
        <div class="crm-call-hours-best mb-3">
            @foreach($bestHours as $slot)
            <div class="crm-call-hours-chip" title="{{ $slot['positive'] }} connected of {{ $slot['total'] }} calls">
                <span class="chip-time">{{ $slot['label'] }}</span>
                <span class="chip-rate">{{ $slot['rate'] }}%</span>
                @if(($slot['visits'] ?? 0) > 0)
                <span class="chip-visits" title="Site visits at this hour"><i class="fas fa-map-marker-alt"></i> {{ $slot['visits'] }}</span>
                @endif
            </div>
            @endforeach
        </div>
        @endif

        @if($totalCalls > 0)
        <div class="crm-call-hours-chart" role="img" aria-label="Call success rate by hour">
            @foreach($hours as $slot)
            @php
                $barHeight = $slot['total'] > 0 ? max(8, round(($slot['rate'] / $maxRate) * 100)) : 4;
            @endphp
            <div class="crm-call-hours-bar-wrap" title="{{ $slot['label'] }}: {{ $slot['rate'] }}% connected ({{ $slot['positive'] }}/{{ $slot['total'] }})@if($slot['visits'] > 0) · {{ $slot['visits'] }} visits @endif">
                <div class="crm-call-hours-bar level-{{ $slot['level'] }}" style="height: {{ $barHeight }}%;">
                    @if($slot['total'] > 0 && $slot['rate'] >= 30)
                    <span class="bar-pct">{{ $slot['rate'] }}%</span>
                    @endif
                </div>
                <span class="crm-call-hours-label">{{ $slot['short_label'] ?? $slot['label'] }}</span>
            </div>
            @endforeach
        </div>
        <p class="crm-call-hours-legend mb-0 mt-2">
            <span><i class="fas fa-circle text-success" style="font-size:0.45rem;"></i> Connected / callback</span>
            <span class="ml-2"><i class="fas fa-map-marker-alt text-muted" style="font-size:0.65rem;"></i> Visits at hour</span>
        </p>
        @else
        <div class="crm-call-hours-empty text-center py-4">
            <i class="fas fa-phone-slash text-muted mb-2 d-block" style="font-size:1.5rem;"></i>
            <p class="text-muted small mb-0">Log calls with outcomes (connected, callback) to see your best calling hours.</p>
        </div>
        @endif
    </div>
</div>
