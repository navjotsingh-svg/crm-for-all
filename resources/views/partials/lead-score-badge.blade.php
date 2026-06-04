@php
    $score = (int) ($lead->lead_score ?? 0);
    $scoreService = $scoreService ?? app(\App\Services\LeadScoreService::class);
    $tone = $scoreService->scoreTone($score);
    $label = $scoreService->scoreLabel($score);
@endphp
<span class="crm-lead-score-pill tone-{{ $tone }}" title="Likelihood to close (Booked / Ready to Invest)">
    <i class="fas fa-chart-line"></i> {{ $score }} · {{ $label }}
</span>
