<?php

namespace App\Services;

use App\Models\Lead;
use App\Models\ReceptionVisit;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class ReceptionCheckInService
{
    public function __construct(
        private LeadService $leadService
    ) {}

    /**
     * @return array{visit: ReceptionVisit, matched_lead: ?Lead}
     */
    public function checkIn(array $data, User $receptionist): array
    {
        $companyId = $receptionist->company_id;
        abort_unless($companyId, 403);

        $phone = $this->leadService->normalizePhone($data['phone'] ?? '');
        if (strlen($phone) < 10) {
            throw new \InvalidArgumentException('Enter a valid phone number.');
        }

        $lead = $this->findLeadByPhone($phone, $companyId);

        $visit = ReceptionVisit::create([
            'company_id' => $companyId,
            'lead_id' => $lead?->id,
            'receptionist_id' => $receptionist->id,
            'assigned_user_id' => null,
            'visitor_name' => trim($data['visitor_name']),
            'phone' => $phone,
            'purpose' => $data['purpose'] ?? config('reception.default_purpose', 'enquiry'),
            'project' => $data['project'] ?? null,
            'notes' => $data['notes'] ?? null,
            'status' => config('reception.default_status', 'waiting'),
            'token_no' => $this->nextTokenNo($companyId),
            'checked_in_at' => now(),
        ]);

        return [
            'visit' => $visit->fresh(['lead', 'assignedUser', 'receptionist']),
            'matched_lead' => $lead,
        ];
    }

    public function convertToLead(ReceptionVisit $visit, User $admin, ?int $assignedUserId = null): array
    {
        $companyId = $admin->company_id;
        abort_unless($companyId && (int) $visit->company_id === (int) $companyId, 403);

        if ($assignedUserId) {
            $this->ensureAssignableAgent($assignedUserId, $companyId);
        }

        $lead = $visit->lead ?: $this->findLeadByPhone($visit->phone, $companyId);
        $createdLead = false;

        if (! $lead) {
            if (! $this->leadService->canAddLead($admin)) {
                throw new \InvalidArgumentException('Lead limit reached for your plan.');
            }

            $lead = $this->leadService->create([
                'name' => $visit->visitor_name,
                'phone' => $visit->phone,
                'project' => $visit->project,
                'notes' => $visit->notes,
                'source' => config('reception.walk_in_source', 'Walk-in'),
                'lead_origin' => config('reception.walk_in_origin', 'Walk-in'),
                'status' => config('meta.default_status', 'New'),
                'user_id' => $assignedUserId,
            ], 'walk_in');
            $createdLead = true;
        } elseif ($assignedUserId && $lead->user_id !== $assignedUserId) {
            $lead->update(['user_id' => $assignedUserId]);
            $lead = $lead->fresh();
        }

        $visit->update([
            'lead_id' => $lead->id,
            'assigned_user_id' => $assignedUserId ?: $lead->user_id,
            'status' => ($assignedUserId ?: $lead->user_id) ? 'assigned' : $visit->status,
        ]);

        return [
            'visit' => $visit->fresh(['lead', 'assignedUser', 'receptionist']),
            'lead' => $lead,
            'created_lead' => $createdLead,
        ];
    }

    public function updateVisit(ReceptionVisit $visit, array $data, ?int $companyId): ReceptionVisit
    {
        abort_unless($companyId && (int) $visit->company_id === (int) $companyId, 403);

        $phone = $this->leadService->normalizePhone($data['phone'] ?? '');
        if (strlen($phone) < 10) {
            throw new \InvalidArgumentException('Enter a valid phone number.');
        }

        $matchedLead = $this->findLeadByPhone($phone, $companyId);
        if ($matchedLead && $visit->lead_id && (int) $matchedLead->id !== (int) $visit->lead_id) {
            throw new \InvalidArgumentException('Another lead already exists with this phone number.');
        }

        $payload = [
            'visitor_name' => trim((string) ($data['visitor_name'] ?? $visit->visitor_name)),
            'phone' => $phone,
            'purpose' => $data['purpose'] ?? $visit->purpose,
            'project' => $data['project'] ?? null,
            'notes' => $data['notes'] ?? null,
        ];

        if (! empty($data['status']) && array_key_exists($data['status'], config('reception.statuses', []))) {
            $payload['status'] = $data['status'];
        }

        if (! $visit->lead_id && $matchedLead) {
            $payload['lead_id'] = $matchedLead->id;
        }

        $visit->update($payload);

        return $visit->fresh(['lead', 'assignedUser', 'receptionist']);
    }

    public function updateStatus(ReceptionVisit $visit, string $status): ReceptionVisit
    {
        $allowed = array_keys(config('reception.statuses', []));
        if (! in_array($status, $allowed, true)) {
            throw new \InvalidArgumentException('Invalid status.');
        }

        $payload = ['status' => $status];

        if ($status === 'in_meeting' && ! $visit->handed_over_at) {
            $payload['handed_over_at'] = now();
        }

        if (in_array($status, ['completed', 'cancelled'], true)) {
            $payload['completed_at'] = now();
        }

        $visit->update($payload);

        return $visit->fresh(['lead', 'assignedUser', 'receptionist']);
    }

    public function lookupPhone(string $phone, ?int $companyId): ?array
    {
        $normalized = $this->leadService->normalizePhone($phone);
        if (strlen($normalized) < 10) {
            return null;
        }

        $lead = $this->findLeadByPhone($normalized, $companyId);
        if (! $lead) {
            return null;
        }

        return [
            'id' => $lead->id,
            'name' => $lead->name,
            'phone' => $lead->phone,
            'project' => $lead->project,
            'agent' => $lead->user?->name,
            'status' => $lead->status,
        ];
    }

    /** @return \Illuminate\Database\Eloquent\Collection<int, User> */
    public function assignableAgents(?int $companyId)
    {
        return User::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->where('role', 'staff')
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('staff_level')
                    ->orWhereIn('staff_level', ['agent', 'senior']);
            })
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    private function findLeadByPhone(string $phone, ?int $companyId): ?Lead
    {
        return Lead::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->where('phone', $phone)
            ->first();
    }

    private function ensureAssignableAgent(int $userId, int $companyId): void
    {
        $exists = User::query()
            ->where('id', $userId)
            ->where('company_id', $companyId)
            ->where('role', 'staff')
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('staff_level')
                    ->orWhereIn('staff_level', ['agent', 'senior']);
            })
            ->exists();

        if (! $exists) {
            throw new \InvalidArgumentException('Select a valid sales agent.');
        }
    }

    private function nextTokenNo(int $companyId): string
    {
        $count = ReceptionVisit::query()
            ->where('company_id', $companyId)
            ->whereDate('checked_in_at', today())
            ->count();

        return str_pad((string) ($count + 1), 3, '0', STR_PAD_LEFT);
    }
}
