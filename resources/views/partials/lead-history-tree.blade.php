@php
    $timelineByDate = $timelineByDate ?? collect();
    $isAdmin = $isAdmin ?? (auth()->user()->role === 'admin');
    $isInDataPool = $isInDataPool ?? false;
    $completeFollowRoute = $isAdmin ? 'admin-complete-follow-up' : 'complete-follow-up';

    $typeIcon = [
        'created' => ['fas fa-seedling', 'tone-created'],
        'sync' => ['fas fa-sync', 'tone-sync'],
        'call' => ['fas fa-phone', 'tone-call'],
        'whatsapp' => ['fab fa-whatsapp', 'tone-whatsapp'],
        'followup' => ['fas fa-calendar-check', 'tone-followup'],
        'visit' => ['fas fa-map-marker-alt', 'tone-visit'],
        'transfer' => ['fas fa-exchange-alt', 'tone-transfer'],
        'status' => ['fas fa-flag', 'tone-status'],
        'activity' => ['fas fa-history', 'tone-activity'],
    ];
@endphp

<div class="crm-panel crm-history-panel p-4 mb-3">
    <h5 class="crm-lead-section-title mb-4">
        <i class="fas fa-stream text-primary mr-2"></i>{{ $isInDataPool ? 'Call & status history' : 'Full lead history' }}
    </h5>

    @if($timelineByDate->isEmpty())
    <p class="text-muted mb-0 pl-2">{{ $isInDataPool ? 'No calls or status changes yet — log your first call above.' : 'No activity recorded yet.' }}</p>
    @else
    <div class="crm-history-tree">
        @foreach($timelineByDate as $dateKey => $events)
        @php
            $day = \Carbon\Carbon::parse($dateKey);
            if ($day->isToday()) {
                $dateLabel = 'Today · '.$day->format('M d, Y');
            } elseif ($day->isYesterday()) {
                $dateLabel = 'Yesterday · '.$day->format('M d, Y');
            } else {
                $dateLabel = $day->format('l, M d, Y');
            }
        @endphp
        <div class="crm-history-date-branch">
            <div class="crm-history-date-node">
                <span class="crm-history-date-badge">
                    <i class="far fa-calendar-alt mr-1"></i>{{ $dateLabel }}
                </span>
            </div>
            <div class="crm-history-children">
                @foreach($events as $event)
                @php
                    [$icon, $tone] = $typeIcon[$event['type']] ?? ['fas fa-circle', 'tone-default'];
                @endphp
                <div class="crm-history-event {{ $tone }}">
                    <div class="crm-history-line">
                        <span class="crm-history-dot"></span>
                    </div>
                    <div class="crm-history-card">
                        <div class="crm-history-card-head">
                            <span class="crm-history-icon"><i class="{{ $icon }}"></i></span>
                            <div class="crm-history-card-title">
                                <strong>{{ $event['title'] }}</strong>
                                <span class="crm-history-time">{{ $event['at']->format('h:i A') }}</span>
                            </div>
                            @if(!empty($event['complete']))
                            <span class="badge badge-success badge-sm">Done</span>
                            @elseif(($event['type'] ?? '') === 'followup' && empty($event['complete']))
                            <a href="{{ route($completeFollowRoute, $event['id']) }}" class="btn btn-xs btn-outline-success ml-auto">Complete</a>
                            @endif
                        </div>
                        @if(!empty($event['subtitle']))
                        <p class="crm-history-sub mb-1">{{ $event['subtitle'] }}</p>
                        @endif
                        @if(!empty($event['meta']))
                        <p class="crm-history-meta mb-0">{{ $event['meta'] }}</p>
                        @endif
                        @if(!empty($event['user']))
                        <p class="crm-history-user mb-0"><i class="fas fa-user mr-1"></i>{{ $event['user'] }}</p>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>
