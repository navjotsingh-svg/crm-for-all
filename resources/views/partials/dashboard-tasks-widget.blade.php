@php
    $tasksData = $dashboardTasks ?? [];
    $counts = $tasksData['counts'] ?? ['open' => 0, 'due_today' => 0, 'overdue' => 0];
    $todayTasks = $tasksData['today'] ?? collect();
    $overdueTasks = $tasksData['overdue'] ?? collect();
    $upcomingTasks = $tasksData['upcoming'] ?? collect();
    $leadShowRoute = $leadShowRoute ?? (auth()->user()->canManageAllLeads() ? 'all-leads.show' : 'leads.show');
    $showOwner = $showOwner ?? auth()->user()->canManageAllLeads();

    $priorityClass = fn ($task) => match($task->priority ?? 'normal') {
        'high' => 'priority-high',
        'low' => 'priority-low',
        default => 'priority-normal',
    };

    $columns = [
        [
            'key' => 'today',
            'label' => 'Due today',
            'icon' => 'fas fa-sun',
            'iconTone' => 'tone-today',
            'count' => $todayTasks->count(),
            'tasks' => $todayTasks,
            'empty' => 'No tasks due today',
            'timeFormat' => 'g:i A',
            'overdue' => false,
        ],
        [
            'key' => 'overdue',
            'label' => 'Overdue',
            'icon' => 'fas fa-exclamation-circle',
            'iconTone' => 'tone-overdue',
            'count' => $overdueTasks->count(),
            'tasks' => $overdueTasks,
            'empty' => 'You are all caught up',
            'timeFormat' => 'M j, g:i A',
            'overdue' => true,
        ],
        [
            'key' => 'upcoming',
            'label' => 'Upcoming',
            'icon' => 'fas fa-calendar-plus',
            'iconTone' => 'tone-upcoming',
            'count' => $upcomingTasks->count(),
            'tasks' => $upcomingTasks,
            'empty' => 'Nothing scheduled ahead',
            'timeFormat' => 'M j, g:i A',
            'overdue' => false,
        ],
    ];
@endphp

<div class="crm-panel crm-panel-elevated crm-dashboard-tasks" id="dashboard-tasks">
    <div class="crm-panel-header">
        <div>
            <h5><i class="fas fa-tasks text-primary mr-2"></i>Tasks</h5>
            <p class="crm-panel-sub mb-0">Your open work — due today, overdue, and coming up</p>
        </div>
        <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-primary rounded-pill px-3">
            <i class="fas fa-external-link-alt mr-1"></i> Open tasks board
        </a>
    </div>

    <div class="crm-tasks-dash-body">
        <div class="crm-tasks-dash-metrics">
            <div class="crm-tasks-dash-metric">
                <span class="crm-tasks-dash-metric-value">{{ number_format($counts['open']) }}</span>
                <span class="crm-tasks-dash-metric-label">Open</span>
            </div>
            <div class="crm-tasks-dash-metric crm-tasks-dash-metric--today">
                <span class="crm-tasks-dash-metric-value">{{ number_format($counts['due_today']) }}</span>
                <span class="crm-tasks-dash-metric-label">Due today</span>
            </div>
            <div class="crm-tasks-dash-metric crm-tasks-dash-metric--overdue {{ $counts['overdue'] > 0 ? 'has-alert' : '' }}">
                <span class="crm-tasks-dash-metric-value">{{ number_format($counts['overdue']) }}</span>
                <span class="crm-tasks-dash-metric-label">Overdue</span>
            </div>
        </div>

        <div class="row g-3">
            @foreach($columns as $column)
            <div class="col-lg-4">
                <div class="crm-tasks-dash-block crm-tasks-dash-block--{{ $column['key'] }}">
                    <div class="crm-tasks-dash-block-head">
                        <span class="crm-tasks-dash-block-icon {{ $column['iconTone'] }}">
                            <i class="{{ $column['icon'] }}"></i>
                        </span>
                        <div class="crm-tasks-dash-block-titles">
                            <span class="crm-tasks-dash-block-label">{{ $column['label'] }}</span>
                            <span class="crm-tasks-dash-block-count">{{ $column['count'] }} {{ $column['count'] === 1 ? 'task' : 'tasks' }}</span>
                        </div>
                    </div>

                    @if($column['tasks']->isEmpty())
                    <div class="crm-tasks-dash-empty">
                        <i class="{{ $column['icon'] }}"></i>
                        <span>{{ $column['empty'] }}</span>
                    </div>
                    @else
                    <ul class="crm-tasks-dash-list">
                        @foreach($column['tasks'] as $task)
                        <li class="crm-tasks-dash-item {{ $column['overdue'] ? 'is-overdue' : '' }}">
                            <span class="crm-tasks-dash-time">{{ $task->due_at->format($column['timeFormat']) }}</span>
                            <div class="crm-tasks-dash-main">
                                <div class="crm-tasks-dash-row">
                                    <a href="{{ route('tasks.index') }}" class="crm-tasks-dash-subject">{{ $task->subject }}</a>
                                    <span class="crm-tasks-dash-priority {{ $priorityClass($task) }}">{{ $task->priorityLabel() }}</span>
                                </div>
                                @if($task->lead)
                                <a href="{{ route($leadShowRoute, $task->lead_id) }}" class="crm-tasks-dash-lead">
                                    <i class="fas fa-user"></i> {{ $task->lead->name }}
                                </a>
                                @endif
                                @if($showOwner && $task->assignee)
                                <span class="crm-tasks-dash-meta">
                                    <i class="fas fa-user-check"></i> {{ $task->assignee->name }}
                                </span>
                                @endif
                            </div>
                        </li>
                        @endforeach
                    </ul>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
