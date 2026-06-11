@extends('adminlte::page')
@section('title', 'Tasks')

@section('content')
@include('partials.master-page-styles')
@include('partials.task-styles')

@php
    $openTotal = $board['not_started']->count() + $board['in_progress']->count() + $board['deferred']->count();
    $leadsRoute = $isAdmin ? route('all-leads.index') : route('leads.index');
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
                    <a href="{{ route('tasks.index', ['view' => 'open']) }}"
                       class="crm-tasks-view-tab {{ $view !== 'completed' ? 'is-active' : '' }}">Open</a>
                    <a href="{{ route('tasks.index', ['view' => 'completed']) }}"
                       class="crm-tasks-view-tab {{ $view === 'completed' ? 'is-active' : '' }}">Completed</a>
                </div>
                <a href="{{ $leadsRoute }}" class="btn btn-hero">
                    <i class="fas fa-plus mr-1"></i> Create from leads
                </a>
            </div>
        </div>
    </div>

    @if($view !== 'completed')
    <div class="crm-tasks-stats">
        <div class="crm-tasks-stat">
            <span class="val">{{ $openTotal }}</span>
            <span class="lbl">Open tasks</span>
        </div>
        <div class="crm-tasks-stat tone-not-started">
            <span class="val">{{ $board['not_started']->count() }}</span>
            <span class="lbl">Not started</span>
        </div>
        <div class="crm-tasks-stat tone-progress">
            <span class="val">{{ $board['in_progress']->count() }}</span>
            <span class="lbl">In progress</span>
        </div>
        <div class="crm-tasks-stat tone-deferred">
            <span class="val">{{ $board['deferred']->count() }}</span>
            <span class="lbl">Deferred</span>
        </div>
    </div>
    @endif

    @if($view === 'completed')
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
    'redirectAfter' => route('tasks.index'),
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
