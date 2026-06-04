<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\LeadActivityLog;
use App\Models\User;

class LeadActivityLogger
{
    public function log(
        Lead $lead,
        string $eventType,
        string $summary,
        ?array $meta = null,
        ?int $actorUserId = null
    ): LeadActivityLog {
        return LeadActivityLog::create([
            'lead_id' => $lead->id,
            'company_id' => $lead->company_id,
            'user_id' => $actorUserId ?? auth()->id(),
            'event_type' => $eventType,
            'summary' => $summary,
            'meta' => $meta,
        ]);
    }

    public function logCreated(Lead $lead): void
    {
        $assignee = $lead->user_id ? User::find($lead->user_id)?->name : null;
        $summary = $assignee
            ? "Lead created and assigned to {$assignee}"
            : 'Lead created (unassigned)';

        $this->log($lead, 'created', $summary, [
            'source' => $lead->source,
            'status' => $lead->status,
            'assignee_id' => $lead->user_id,
        ]);
    }

    public function logAssignmentChange(Lead $lead, ?int $fromUserId, ?int $toUserId, string $context = 'manual'): void
    {
        if ($fromUserId === $toUserId) {
            return;
        }

        $fromName = $fromUserId ? (User::find($fromUserId)?->name ?? 'Agent #'.$fromUserId) : 'Unassigned';
        $toName = $toUserId ? (User::find($toUserId)?->name ?? 'Agent #'.$toUserId) : 'Unassigned';

        if ($fromUserId === null && $toUserId !== null) {
            $type = 'assigned';
            $summary = "Assigned to {$toName}";
        } elseif ($fromUserId !== null && $toUserId === null) {
            $type = 'unassigned';
            $summary = "Unassigned from {$fromName}";
        } else {
            $type = 'transferred';
            $summary = "Transferred from {$fromName} to {$toName}";
        }

        $this->log($lead, $type, $summary, [
            'from_user_id' => $fromUserId,
            'from_user_name' => $fromName,
            'to_user_id' => $toUserId,
            'to_user_name' => $toName,
            'context' => $context,
        ]);
    }

    public function logStatusChange(Lead $lead, ?string $fromStatus, string $toStatus): void
    {
        if ($fromStatus === $toStatus) {
            return;
        }

        $this->log($lead, 'status_changed', "Status: {$fromStatus} → {$toStatus}", [
            'from_status' => $fromStatus,
            'to_status' => $toStatus,
        ]);
    }

    public function logBulkAssign(array $leadIds, int $toUserId): void
    {
        $toName = User::find($toUserId)?->name ?? 'Agent';
        foreach (Lead::withoutGlobalScopes()->whereIn('id', $leadIds)->get() as $lead) {
            $fromId = $lead->user_id;
            if ((int) $fromId === $toUserId) {
                continue;
            }
            $this->logAssignmentChange($lead, $fromId, $toUserId, 'bulk_assign');
        }
    }
}
