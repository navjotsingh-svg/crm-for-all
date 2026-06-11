@php
    $tasks = $tasks ?? collect();
    $emptyMessage = $emptyMessage ?? 'No tasks found.';
@endphp
<div class="crm-task-list-wrap">
    <div class="crm-task-list-toolbar">
        <span class="crm-task-list-count"><strong>{{ $tasks->count() }}</strong> task{{ $tasks->count() === 1 ? '' : 's' }}</span>
    </div>
    <div class="table-responsive">
        <table class="table crm-task-list-table mb-0">
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Lead</th>
                    <th>Due</th>
                    <th>Priority</th>
                    <th>Status</th>
                    <th>Owner</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $task)
                @include('partials.task-list-row', ['task' => $task, 'leadShowRoute' => $leadShowRoute])
                @empty
                <tr>
                    <td colspan="7" class="crm-task-list-empty">
                        <i class="far fa-calendar"></i>
                        <span>{{ $emptyMessage }}</span>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
