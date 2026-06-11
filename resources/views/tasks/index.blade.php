@extends('adminlte::page')
@section('title', 'Tasks')

@section('content')
@include('partials.master-page-styles')
@include('partials.task-styles')

@php
    $openTotal = $board['not_started']->count() + $board['in_progress']->count() + $board['deferred']->count();
    $leadsRoute = $isAdmin ? route('all-leads.index') : route('leads.index');
    $layout = $layout ?? 'cards';
    $taskRouteParams = fn (array $extra = []) => array_filter(array_merge(
        request()->only(['view', 'user_id']),
        ['layout' => $layout],
        $extra
    ));
@endphp

<div class="crm-master-wrap crm-tasks-page">
    @if(session('success'))
    <div class="alert crm-alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
    @endif

    <div class="crm-master-hero crm-tasks-hero">
        <div class="hero-inner">
            <div>
                <h1><i class="fas fa-tasks mr-2"></i>Tasks</h1>
                <p class="hero-sub">Follow-ups and to-dos linked to your leads</p>
            </div>
            <div class="crm-tasks-hero-actions">
                <div class="crm-tasks-view-tabs" role="tablist">
                    <a href="{{ route('tasks.index', $taskRouteParams(['view' => 'open'])) }}"
                       class="crm-tasks-view-tab {{ $view !== 'completed' ? 'is-active' : '' }}">Open</a>
                    <a href="{{ route('tasks.index', $taskRouteParams(['view' => 'completed'])) }}"
                       class="crm-tasks-view-tab {{ $view === 'completed' ? 'is-active' : '' }}">Completed</a>
                </div>
                <div class="crm-tasks-layout-toggle" role="group" aria-label="Layout">
                    <a href="{{ route('tasks.index', $taskRouteParams(['layout' => 'list'])) }}"
                       class="crm-tasks-layout-btn {{ $layout === 'list' ? 'is-active' : '' }}"
                       title="List view"><i class="fas fa-list"></i></a>
                    <a href="{{ route('tasks.index', $taskRouteParams(['layout' => 'cards'])) }}"
                       class="crm-tasks-layout-btn {{ $layout === 'cards' ? 'is-active' : '' }}"
                       title="Card view"><i class="fas fa-th-large"></i></a>
                </div>
                <a href="{{ $leadsRoute }}" class="btn btn-hero">
                    <i class="fas fa-plus mr-1"></i> Create from leads
                </a>
            </div>
        </div>
    </div>

    @if($view !== 'completed')
    @php
        $dueToday = $openTasks->filter(fn ($t) => $t->due_at->isToday())->count();
        $overdue = $openTasks->filter(fn ($t) => $t->due_at->isPast() && ! $t->due_at->isToday())->count();
        $taskKpis = [
            ['tone' => 'total', 'icon' => 'fas fa-inbox', 'val' => $openTotal, 'label' => 'Open tasks', 'hint' => $dueToday > 0 ? "{$dueToday} due today" : 'All active tasks'],
            ['tone' => 'not-started', 'icon' => 'far fa-circle', 'val' => $board['not_started']->count(), 'label' => 'Not started', 'hint' => 'Waiting to begin'],
            ['tone' => 'progress', 'icon' => 'fas fa-spinner', 'val' => $board['in_progress']->count(), 'label' => 'In progress', 'hint' => 'Currently working'],
            ['tone' => 'deferred', 'icon' => 'fas fa-pause-circle', 'val' => $board['deferred']->count(), 'label' => 'Deferred', 'hint' => $overdue > 0 ? "{$overdue} overdue" : 'Paused for later'],
        ];
    @endphp
    <div class="crm-tasks-kpi">
        @foreach($taskKpis as $kpi)
        <article class="crm-tasks-kpi-card crm-tasks-kpi-card--{{ $kpi['tone'] }}">
            <div class="crm-tasks-kpi-icon"><i class="{{ $kpi['icon'] }}"></i></div>
            <div class="crm-tasks-kpi-body">
                <span class="crm-tasks-kpi-val">{{ number_format($kpi['val']) }}</span>
                <span class="crm-tasks-kpi-label">{{ $kpi['label'] }}</span>
                <span class="crm-tasks-kpi-hint">{{ $kpi['hint'] }}</span>
            </div>
        </article>
        @endforeach
    </div>
    @endif

    @if($view === 'completed')
        @if($layout === 'list')
        @include('partials.task-list-table', [
            'tasks' => $completedTasks,
            'leadShowRoute' => $leadShowRoute,
            'emptyMessage' => 'No completed tasks yet.',
        ])
        @else
        <div class="crm-panel crm-panel-elevated">
            <div class="crm-panel-header">
                <h5><i class="fas fa-check-circle text-success mr-2"></i>Completed tasks</h5>
                <span class="badge badge-light">{{ $completedTasks->count() }}</span>
            </div>
            <div class="crm-tasks-completed-list">
                @forelse($completedTasks as $task)
                @include('partials.task-card', ['task' => $task, 'leadShowRoute' => $leadShowRoute, 'compact' => true])
                @empty
                <div class="crm-empty-state">
                    <i class="fas fa-clipboard-check d-block"></i>
                    <p class="mb-0">No completed tasks yet.</p>
                </div>
                @endforelse
            </div>
        </div>
        @endif
    @elseif($layout === 'list')
    @include('partials.task-list-table', [
        'tasks' => $openTasks,
        'leadShowRoute' => $leadShowRoute,
        'emptyMessage' => 'No open tasks yet. Create tasks from your leads list.',
    ])
    @else
    <div class="crm-task-board">
        @foreach([
            'not_started' => ['label' => 'Not Started', 'icon' => 'far fa-circle', 'tone' => 'not-started'],
            'in_progress' => ['label' => 'In Progress', 'icon' => 'fas fa-spinner', 'tone' => 'progress'],
            'deferred' => ['label' => 'Deferred', 'icon' => 'fas fa-pause-circle', 'tone' => 'deferred'],
        ] as $statusKey => $meta)
        <div class="crm-task-column crm-task-column--{{ $meta['tone'] }}">
            <div class="crm-task-column-head">
                <div class="crm-task-column-title">
                    <i class="{{ $meta['icon'] }}"></i>
                    <h3>{{ $meta['label'] }}</h3>
                </div>
                <span class="crm-task-column-count">{{ $board[$statusKey]->count() }}</span>
            </div>
            <div class="crm-task-column-body">
                @forelse($board[$statusKey] as $task)
                @include('partials.task-card', ['task' => $task, 'leadShowRoute' => $leadShowRoute])
                @empty
                <div class="crm-task-empty">
                    <i class="far fa-calendar"></i>
                    <span>No tasks here</span>
                </div>
                @endforelse
            </div>
        </div>
        @endforeach
    </div>
    @endif
</div>

@include('partials.task-create-modal', [
    'taskAssignableUsers' => $assignableUsers,
    'defaultOwnerId' => auth()->id(),
    'canAssignOthers' => auth()->user()->canManageAllLeads(),
    'storeRoute' => route('tasks.store'),
    'redirectAfter' => route('tasks.index', $taskRouteParams()),
])
@stop

@section('js')
<script>
(function () {
    var token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    document.querySelectorAll('.js-task-status').forEach(function (sel) {
        sel.addEventListener('change', function () {
            var taskId = sel.getAttribute('data-task-id');
            fetch('/tasks/' + taskId, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ status: sel.value })
            }).then(function (r) {
                if (!r.ok) throw new Error();
                window.location.reload();
            }).catch(function () {
                alert('Could not update task.');
            });
        });
    });

    document.querySelectorAll('.js-task-complete').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var taskId = btn.getAttribute('data-task-id');
            fetch('/tasks/' + taskId + '/complete', {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).then(function (r) {
                if (!r.ok) throw new Error();
                window.location.reload();
            });
        });
    });
})();
</script>
@stop
