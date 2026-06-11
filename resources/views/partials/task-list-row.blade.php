@php
    $isCompleted = $task->status === 'completed';
    $priorityKey = $task->priority ?? 'normal';
@endphp
<tr class="crm-task-list-row {{ $isCompleted ? 'is-completed' : '' }}">
    <td class="crm-task-list-subject">
        <span class="crm-task-list-title">{{ $task->subject }}</span>
        @if($task->description)
        <span class="crm-task-list-desc">{{ Str::limit($task->description, 80) }}</span>
        @endif
    </td>
    <td class="crm-task-list-lead">
        @if($task->lead)
        <a href="{{ route($leadShowRoute, $task->lead_id) }}">{{ $task->lead->name }}</a>
        @else
        <span class="text-muted">—</span>
        @endif
    </td>
    <td class="crm-task-list-due">
        <span>{{ $task->due_at->format('d M Y') }}</span>
        <span class="crm-task-list-time">{{ $task->due_at->format('g:i A') }}</span>
    </td>
    <td class="crm-task-list-priority priority-{{ $priorityKey }}">{{ $task->priorityLabel() }}</td>
    <td class="crm-task-list-status">
        @if($isCompleted)
        <span class="crm-task-list-status-text">{{ $task->statusLabel() }}</span>
        @else
        <select class="crm-task-list-status-select js-task-status" data-task-id="{{ $task->id }}" aria-label="Task status">
            @foreach(config('lead_tasks.statuses') as $key => $label)
            @if($key !== 'completed')
            <option value="{{ $key }}" @selected($task->status === $key)>{{ $label }}</option>
            @endif
            @endforeach
        </select>
        @endif
    </td>
    <td class="crm-task-list-owner">{{ $task->assignee?->name ?? '—' }}</td>
    <td class="crm-task-list-actions text-right">
        @if($task->isOpen())
        <button type="button" class="crm-task-list-complete js-task-complete" data-task-id="{{ $task->id }}" title="Mark complete">
            <i class="fas fa-check"></i>
        </button>
        @elseif($task->completed_at)
        <span class="crm-task-list-done-at" title="Completed">{{ $task->completed_at->format('d M') }}</span>
        @endif
    </td>
</tr>
