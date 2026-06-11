@php
    $compact = $compact ?? false;
    $priorityKey = $task->priority ?? 'normal';
    $priorityClass = match($priorityKey) {
        'high' => 'priority-high',
        'low' => 'priority-low',
        default => 'priority-normal',
    };
@endphp
<div class="crm-task-card {{ $compact ? 'is-compact' : '' }}">
    <div class="crm-task-card-top">
        <span class="crm-task-subject">{{ $task->subject }}</span>
        @unless($compact)
        <select class="crm-task-status-select js-task-status" data-task-id="{{ $task->id }}" aria-label="Task status">
            @foreach(config('lead_tasks.statuses') as $key => $label)
            @if($key !== 'completed')
            <option value="{{ $key }}" @selected($task->status === $key)>{{ $label }}</option>
            @endif
            @endforeach
        </select>
        @endunless
    </div>
    <div class="crm-task-meta">
        <span class="crm-task-meta-item"><i class="far fa-clock"></i> {{ $task->due_at->format('d M, g:i A') }}</span>
        <span class="crm-task-priority-pill {{ $priorityClass }}">{{ $task->priorityLabel() }}</span>
    </div>
    @if($task->lead)
    <div class="crm-task-lead">
        <i class="fas fa-user text-muted mr-1" style="font-size:0.7rem;"></i>
        <a href="{{ route($leadShowRoute, $task->lead_id) }}">{{ $task->lead->name }}</a>
    </div>
    @endif
    @if($task->description)
    <p class="crm-task-desc">{{ Str::limit($task->description, 100) }}</p>
    @endif
    <div class="crm-task-footer">
        <span class="crm-task-owner" title="{{ $task->assignee?->name }}">
            <i class="fas fa-user-check"></i> {{ $task->assignee?->name }}
        </span>
        @if($task->isOpen())
        <button type="button" class="crm-task-complete-btn js-task-complete" data-task-id="{{ $task->id }}">
            <i class="fas fa-check mr-1"></i>Complete
        </button>
        @endif
    </div>
</div>
