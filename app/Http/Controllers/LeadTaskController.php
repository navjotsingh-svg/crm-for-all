<?php

namespace App\Http\Controllers;

use App\Models\LeadTask;
use App\Services\LeadTaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LeadTaskController extends Controller
{
    public function index(Request $request, LeadTaskService $tasks): View
    {
        $user = $request->user();
        $view = $request->get('view', 'open');
        $layout = $request->get('layout', 'cards');
        if (! in_array($layout, ['cards', 'list'], true)) {
            $layout = 'cards';
        }

        $query = LeadTask::query()
            ->with(['lead:id,name,phone', 'assignee:id,name'])
            ->orderBy('due_at');

        if ($user->canManageAllLeads()) {
            if ($request->filled('user_id')) {
                $query->where('user_id', (int) $request->user_id);
            }
        } else {
            $query->where('user_id', $user->id);
        }

        $board = [
            'not_started' => collect(),
            'in_progress' => collect(),
            'deferred' => collect(),
        ];
        $openTasks = collect();
        $completedTasks = collect();

        if ($view === 'completed') {
            $completedTasks = (clone $query)->where('status', 'completed')->latest('completed_at')->limit(100)->get();
        } else {
            $openQuery = (clone $query)->whereIn('status', ['not_started', 'in_progress', 'deferred']);
            $openTasks = (clone $openQuery)->orderBy('due_at')->get();
            $board = [
                'not_started' => $openTasks->where('status', 'not_started')->values(),
                'in_progress' => $openTasks->where('status', 'in_progress')->values(),
                'deferred' => $openTasks->where('status', 'deferred')->values(),
            ];
        }

        $assignableUsers = $tasks->assignableUsers($user);
        $isAdmin = $user->role === 'admin';
        $leadShowRoute = $isAdmin ? 'all-leads.show' : 'leads.show';

        return view('tasks.index', compact(
            'board',
            'openTasks',
            'completedTasks',
            'view',
            'layout',
            'assignableUsers',
            'isAdmin',
            'leadShowRoute'
        ));
    }

    public function store(Request $request, LeadTaskService $tasks): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        $assignableIds = $tasks->assignableUsers($user)->pluck('id')->all();

        $validated = $request->validate([
            'lead_ids' => ['required', 'array', 'min:1'],
            'lead_ids.*' => ['integer'],
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['nullable', 'string', 'in:'.implode(',', array_keys(config('lead_tasks.statuses')))],
            'priority' => ['required', 'string', 'in:'.implode(',', array_keys(config('lead_tasks.priorities')))],
            'due_date' => ['required', 'date'],
            'due_time' => ['required', 'date_format:H:i'],
            'user_id' => ['required', 'integer', Rule::in($assignableIds ?: [$user->id])],
            'reminder_enabled' => ['nullable', 'boolean'],
            'reminder_minutes_before' => ['nullable', 'integer', 'in:'.implode(',', array_keys(config('lead_tasks.reminder_options')))],
        ]);

        $validated['reminder_enabled'] = $request->boolean('reminder_enabled');
        $created = $tasks->createForLeads($user, $validated['lead_ids'], $validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => count($created).' task(s) created.',
                'count' => count($created),
            ]);
        }

        return redirect()
            ->route('tasks.index')
            ->with('success', count($created).' task(s) created successfully.');
    }

    public function update(Request $request, LeadTask $task, LeadTaskService $tasks): JsonResponse
    {
        $tasks->authorizeTask($request->user(), $task);

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:'.implode(',', array_keys(config('lead_tasks.statuses')))],
        ]);

        $tasks->updateStatus($task, $validated['status']);

        return response()->json(['message' => 'Task updated.']);
    }

    public function complete(Request $request, LeadTask $task, LeadTaskService $tasks): JsonResponse|RedirectResponse
    {
        $tasks->authorizeTask($request->user(), $task);
        $tasks->complete($task);

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Task completed.']);
        }

        return back()->with('success', 'Task marked as completed.');
    }

    public function pendingReminders(Request $request, LeadTaskService $tasks): JsonResponse
    {
        $items = $tasks->pendingReminders($request->user())->map(function (LeadTask $task) use ($request) {
            $isAdmin = $request->user()->role === 'admin';

            return [
                'id' => $task->id,
                'subject' => $task->subject,
                'due_at' => $task->due_at->format('M d, Y g:i A'),
                'due_at_iso' => $task->due_at->toIso8601String(),
                'priority' => $task->priorityLabel(),
                'lead_name' => $task->lead?->name,
                'lead_phone' => $task->lead?->phone,
                'lead_url' => $task->lead
                    ? route($isAdmin ? 'all-leads.show' : 'leads.show', $task->lead_id)
                    : null,
                'tasks_url' => route('tasks.index'),
            ];
        });

        return response()->json(['reminders' => $items]);
    }

    public function acknowledgeReminder(Request $request, LeadTask $task, LeadTaskService $tasks): JsonResponse
    {
        $tasks->authorizeTask($request->user(), $task);
        $tasks->markReminderNotified($task);

        return response()->json(['message' => 'OK']);
    }
}
