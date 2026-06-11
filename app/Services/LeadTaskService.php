<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\LeadTask;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LeadTaskService
{
    /**
     * @return Collection<int, User>
     */
    public function assignableUsers(User $actor): Collection
    {
        if (! $actor->canManageAllLeads()) {
            return collect([$actor]);
        }

        return User::query()
            ->where('company_id', $actor->company_id)
            ->where('is_active', true)
            ->whereIn('role', ['admin', 'staff', 'sales_manager'])
            ->orderBy('name')
            ->get();
    }

    /**
     * @param  list<int>  $leadIds
     * @return list<LeadTask>
     */
    public function createForLeads(User $actor, array $leadIds, array $data): array
    {
        $leadIds = array_values(array_unique(array_filter(array_map('intval', $leadIds))));

        if ($leadIds === []) {
            throw ValidationException::withMessages([
                'lead_ids' => 'Select at least one lead.',
            ]);
        }

        $leads = $this->accessibleLeadsQuery($actor)->whereIn('id', $leadIds)->get();

        if ($leads->count() !== count($leadIds)) {
            throw ValidationException::withMessages([
                'lead_ids' => 'One or more selected leads are not accessible.',
            ]);
        }

        $assignee = $this->resolveAssignee($actor, (int) $data['user_id']);
        $dueAt = Carbon::parse($data['due_date'].' '.$data['due_time']);
        $reminderEnabled = (bool) ($data['reminder_enabled'] ?? false);
        $reminderMinutes = (int) ($data['reminder_minutes_before'] ?? config('lead_tasks.default_reminder_minutes', 10));
        $reminderAt = $reminderEnabled
            ? $dueAt->copy()->subMinutes($reminderMinutes)
            : null;

        $batchId = (string) Str::uuid();
        $created = [];

        DB::transaction(function () use (
            $actor, $leads, $assignee, $data, $dueAt, $reminderEnabled, $reminderMinutes, $reminderAt, $batchId, &$created
        ) {
            foreach ($leads as $lead) {
                $created[] = LeadTask::create([
                    'batch_id' => $batchId,
                    'company_id' => $actor->company_id,
                    'lead_id' => $lead->id,
                    'user_id' => $assignee->id,
                    'created_by' => $actor->id,
                    'subject' => $data['subject'],
                    'description' => $data['description'] ?? null,
                    'status' => $data['status'] ?? 'not_started',
                    'priority' => $data['priority'] ?? 'normal',
                    'due_at' => $dueAt,
                    'reminder_enabled' => $reminderEnabled,
                    'reminder_minutes_before' => $reminderMinutes,
                    'reminder_at' => $reminderAt,
                ]);
            }
        });

        return $created;
    }

    public function authorizeTask(User $actor, LeadTask $task): void
    {
        if ((int) $task->company_id !== (int) $actor->company_id) {
            abort(403, 'Unauthorized');
        }

        if ($actor->canManageAllLeads()) {
            return;
        }

        if ((int) $task->user_id !== (int) $actor->id) {
            abort(403, 'Unauthorized');
        }
    }

    /**
     * @return Collection<int, LeadTask>
     */
    public function pendingReminders(User $user): Collection
    {
        return LeadTask::query()
            ->with(['lead:id,name,phone'])
            ->where('user_id', $user->id)
            ->where('reminder_enabled', true)
            ->whereNull('reminder_notified_at')
            ->whereIn('status', ['not_started', 'in_progress', 'deferred'])
            ->whereNotNull('reminder_at')
            ->where('reminder_at', '<=', now())
            ->where('due_at', '>', now())
            ->orderBy('due_at')
            ->limit(10)
            ->get();
    }

    /**
     * @return array{
     *     counts: array{open: int, due_today: int, overdue: int},
     *     today: \Illuminate\Support\Collection<int, LeadTask>,
     *     overdue: \Illuminate\Support\Collection<int, LeadTask>,
     *     upcoming: \Illuminate\Support\Collection<int, LeadTask>
     * }
     */
    public function dashboardSummary(User $actor): array
    {
        $openStatuses = ['not_started', 'in_progress', 'deferred'];
        $now = now();

        $base = LeadTask::query()
            ->with(['lead:id,name,phone', 'assignee:id,name'])
            ->when($actor->company_id, fn ($q) => $q->where('company_id', $actor->company_id))
            ->whereIn('status', $openStatuses);

        if (! $actor->canManageAllLeads()) {
            $base->where('user_id', $actor->id);
        }

        $openCount = (clone $base)->count();
        $dueTodayCount = (clone $base)->whereDate('due_at', $now->toDateString())->count();
        $overdueCount = (clone $base)->where('due_at', '<', $now)->count();

        $today = (clone $base)
            ->whereDate('due_at', $now->toDateString())
            ->orderBy('due_at')
            ->limit(8)
            ->get();

        $overdue = (clone $base)
            ->where('due_at', '<', $now)
            ->orderBy('due_at')
            ->limit(6)
            ->get();

        $upcoming = (clone $base)
            ->where('due_at', '>', $now->copy()->endOfDay())
            ->orderBy('due_at')
            ->limit(6)
            ->get();

        return [
            'counts' => [
                'open' => $openCount,
                'due_today' => $dueTodayCount,
                'overdue' => $overdueCount,
            ],
            'today' => $today,
            'overdue' => $overdue,
            'upcoming' => $upcoming,
        ];
    }

    public function markReminderNotified(LeadTask $task): void
    {
        if (! $task->reminder_notified_at) {
            $task->update(['reminder_notified_at' => now()]);
        }
    }

    public function complete(LeadTask $task): void
    {
        $task->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);
    }

    public function updateStatus(LeadTask $task, string $status): void
    {
        if (! array_key_exists($status, config('lead_tasks.statuses', []))) {
            throw ValidationException::withMessages(['status' => 'Invalid status.']);
        }

        $payload = ['status' => $status];
        if ($status === 'completed') {
            $payload['completed_at'] = now();
        } elseif ($task->status === 'completed') {
            $payload['completed_at'] = null;
        }

        $task->update($payload);
    }

    private function resolveAssignee(User $actor, int $userId): User
    {
        if (! $actor->canManageAllLeads()) {
            return $actor;
        }

        $assignee = User::query()
            ->where('id', $userId)
            ->where('company_id', $actor->company_id)
            ->where('is_active', true)
            ->whereIn('role', ['admin', 'staff', 'sales_manager'])
            ->first();

        if (! $assignee) {
            throw ValidationException::withMessages([
                'user_id' => 'Select a valid task owner.',
            ]);
        }

        return $assignee;
    }

    private function accessibleLeadsQuery(User $actor)
    {
        $dumpIds = \App\Models\DumpLead::pluck('lead_id');

        $query = Lead::query()
            ->when($actor->company_id, fn ($q) => $q->where('company_id', $actor->company_id))
            ->whereNotIn('id', $dumpIds);

        if (! $actor->canManageAllLeads()) {
            $query->where('user_id', $actor->id);
        }

        return $query;
    }
}
