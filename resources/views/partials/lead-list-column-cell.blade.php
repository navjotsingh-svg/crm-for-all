@php
    $colKey = $column['key'];
    $mobileClass = ! empty($column['mobile']) ? 'crm-hide-mobile' : '';
    $stageStepIndex = $stageStepIndex ?? null;
@endphp

@if($colKey === 'name')
<td>
    <div class="crm-lead-cell">
        <div class="flex-grow-1 min-width-0">
            <a href="{{ route($showRoute, $lead->id) }}" class="crm-lead-name">{{ $lead->name }}</a>
            @if($stageStepIndex !== null)
            <div class="crm-stage-track" title="{{ $lead->stage }}">
                @foreach($leadPipelineSteps as $idx => $step)
                @php
                    $stepTone = $step['tone'] ?? '';
                    $isActive = $stageStepIndex === $idx;
                    $isDone = $stageStepIndex !== null && $idx < $stageStepIndex;
                    $dotClass = trim(($isDone ? 'done' : '').' '.($isActive ? 'active' : '').' '.($isActive && $stepTone === 'lost' ? 'lost' : '').' '.($isActive && $lead->stage === 'Closed won' ? 'won' : ''));
                @endphp
                <span class="crm-stage-dot {{ $dotClass }}">{{ $step['label'] }}</span>
                @if(!$loop->last)
                <span class="crm-stage-line {{ $isDone ? 'done' : '' }} {{ $isActive && $stepTone !== 'lost' ? 'active' : '' }}"></span>
                @endif
                @endforeach
            </div>
            @elseif($lead->stage)
            <small class="text-muted d-block mt-1"><i class="fas fa-flag mr-1"></i>{{ $lead->stage }}</small>
            @endif
        </div>
    </div>
</td>
@elseif($colKey === 'contact')
<td>
    @if($lead->phone)
    <a href="tel:{{ $lead->phone }}" class="crm-phone-link">
        <span class="call-icon"><i class="fas fa-phone-alt"></i></span>
        {{ $lead->phone }}
    </a>
    @else
    <span class="text-muted">—</span>
    @endif
</td>
@elseif($colKey === 'email')
<td class="{{ $mobileClass }}">
    @if($lead->email)
    <a href="mailto:{{ $lead->email }}" class="text-dark">{{ Str::limit($lead->email, 32) }}</a>
    @else
    <span class="text-muted">—</span>
    @endif
</td>
@elseif($colKey === 'alternate_phone')
<td class="{{ $mobileClass }}">
    {{ $lead->alternate_phone ?: '—' }}
</td>
@elseif($colKey === 'city')
<td class="{{ $mobileClass }}">{{ $lead->city ?: '—' }}</td>
@elseif($colKey === 'state')
<td class="{{ $mobileClass }}">{{ $lead->state ?: '—' }}</td>
@elseif($colKey === 'location')
<td class="{{ $mobileClass }}">{{ $lead->location ?: '—' }}</td>
@elseif($colKey === 'project')
<td class="{{ $mobileClass }}">
    @if($lead->project)
    <span class="crm-project-pill" title="{{ $lead->project }}">{{ $lead->project }}</span>
    @else
    <span class="text-muted">—</span>
    @endif
</td>
@elseif($colKey === 'status')
<td class="crm-status-cell">
    @include('partials.lead-status-select', [
        'lead' => $lead,
        'statusOptions' => $statusOptions,
        'updateUrl' => route($statusUpdateRoute, $lead->id),
    ])
</td>
@elseif($colKey === 'stage')
<td class="{{ $mobileClass }}">{{ $lead->stage ?: '—' }}</td>
@elseif($colKey === 'score')
<td class="{{ $mobileClass }}">
    @php $sc = (int) ($lead->lead_score ?? 0); $st = app(\App\Services\LeadScoreService::class)->scoreTone($sc); @endphp
    <span class="crm-lead-score-pill tone-{{ $st }}" style="font-size:0.72rem;padding:0.2rem 0.5rem;">{{ $sc }}</span>
</td>
@elseif($colKey === 'source')
<td class="{{ $mobileClass }}">
    @if($lead->source)
    <span class="crm-source-tag {{ $lead->sync_source === 'meta' ? 'meta' : '' }}">
        @if($lead->sync_source === 'meta')<i class="fab fa-facebook-f mr-1"></i>@endif
        {{ Str::limit($lead->source, 24) }}
    </span>
    @else
    <span class="text-muted">—</span>
    @endif
</td>
@elseif($colKey === 'origin')
<td class="{{ $mobileClass }}">
    @if($lead->sync_source === 'meta')
    <span class="crm-source-tag meta"><i class="fab fa-facebook-f mr-1"></i>Meta Ads</span>
    @elseif($lead->sync_source)
    {{ ucfirst($lead->sync_source) }}
    @else
    <span class="text-muted">Manual</span>
    @endif
</td>
@elseif($colKey === 'budget')
<td class="{{ $mobileClass }}">{{ $lead->budget ?: '—' }}</td>
@elseif($colKey === 'property_type')
<td class="{{ $mobileClass }}">{{ $lead->property_type ?: '—' }}</td>
@elseif($colKey === 'business_name')
<td class="{{ $mobileClass }}">{{ $lead->business_name ?: '—' }}</td>
@elseif($colKey === 'meta_campaign')
<td class="{{ $mobileClass }}">{{ $lead->meta_campaign_name ?: '—' }}</td>
@elseif($colKey === 'owner')
<td class="{{ $mobileClass }}">
    @if($lead->user)
    <span class="crm-owner-pill"><span class="dot"></span>{{ $lead->user->name }}</span>
    @else
    <span class="crm-owner-pill unassigned"><span class="dot"></span>Unassigned</span>
    @endif
</td>
@elseif($colKey === 'added')
<td class="{{ $mobileClass }}">
    <div class="crm-date-cell">
        <div class="date-main">{{ $lead->created_at->format('M d, Y') }}</div>
        <div class="date-sub">{{ $lead->created_at->diffForHumans() }}</div>
    </div>
</td>
@elseif($colKey === 'updated')
<td class="{{ $mobileClass }}">
    <div class="crm-date-cell">
        <div class="date-main">{{ $lead->updated_at->format('M d, Y') }}</div>
        <div class="date-sub">{{ $lead->updated_at->diffForHumans() }}</div>
    </div>
</td>
@elseif($colKey === 'notes')
<td class="{{ $mobileClass }}">
    @if($lead->notes)
    <span title="{{ $lead->notes }}">{{ Str::limit($lead->notes, 40) }}</span>
    @else
    <span class="text-muted">—</span>
    @endif
</td>
@elseif($colKey === 'actions')
<td class="text-right">
    <div class="crm-row-actions">
        <a href="{{ route($showRoute, $lead->id) }}" class="btn btn-sm btn-outline-info crm-btn-icon" title="View"><i class="fas fa-eye"></i></a>
        <button type="button" class="btn btn-sm btn-outline-primary crm-btn-icon js-lead-edit-drawer" title="Edit"
            data-lead-id="{{ $lead->id }}" data-lead-name="{{ $lead->name }}"><i class="fas fa-edit"></i></button>
    </div>
</td>
@endif
