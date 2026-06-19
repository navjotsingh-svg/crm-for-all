<?php

namespace App\Services;

use App\Models\DumpLead;
use App\Models\Lead;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class AiFollowUpSchedulerService
{
    /**
     * @return list<array{
     *     lead: Lead,
     *     days_since_contact: int,
     *     last_contact_at: Carbon,
     *     last_contact_label: string,
     *     headline: string,
     *     insight: string,
     *     urgency: string,
     *     priority: int
     * }>
     */
    public function suggestions(?int $companyId = null, ?int $userId = null, ?int $limit = null): array
    {
        $limit = $limit ?? (int) config('ai_follow_up.max_suggestions', 8);
        $minDays = (int) config('ai_follow_up.min_days_without_contact', 5);
        $exclude = config('ai_follow_up.exclude_statuses', []);
        $dumpIds = DumpLead::pluck('lead_id');

        $candidates = Lead::query()
            ->with(['user:id,name'])
            ->withMax('calls', 'called_at')
            ->withMax(['visits as last_completed_visit_at' => function ($q) {
                $q->where('status', 'completed');
            }], 'visit_date')
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->whereNotIn('leads.id', $dumpIds)
            ->when($exclude !== [], fn ($q) => $q->whereNotIn('status', $exclude))
            ->whereDoesntHave('followUps', function ($q) {
                $q->where('complete', false)
                    ->whereDate('follow_up_date', '>=', today());
            })
            ->orderBy('updated_at')
            ->limit(120)
            ->get();

        $suggestions = [];

        foreach ($candidates as $lead) {
            $lastContact = $this->resolveLastContactAt($lead);
            $days = (int) $lastContact->diffInDays(now());

            if ($days < $minDays) {
                continue;
            }

            $copy = $this->buildCopy($days);
            $suggestions[] = [
                'lead' => $lead,
                'days_since_contact' => $days,
                'last_contact_at' => $lastContact,
                'last_contact_label' => $this->formatLastContactLabel($days),
                'headline' => $copy['headline'],
                'insight' => $copy['insight'],
                'urgency' => $copy['urgency'],
                'priority' => $copy['priority'],
            ];
        }

        usort($suggestions, fn ($a, $b) => $b['priority'] <=> $a['priority'] ?: $b['days_since_contact'] <=> $a['days_since_contact']);

        return array_slice($suggestions, 0, $limit);
    }

    public function summary(Collection|array $suggestions): array
    {
        $items = $suggestions instanceof Collection ? $suggestions : collect($suggestions);

        return [
            'total' => $items->count(),
            'critical' => $items->where('urgency', 'critical')->count(),
            'high' => $items->where('urgency', 'high')->count(),
        ];
    }

    private function resolveLastContactAt(Lead $lead): Carbon
    {
        $dates = collect([
            $lead->calls_max_called_at ? Carbon::parse($lead->calls_max_called_at) : null,
            $lead->last_completed_visit_at ? Carbon::parse($lead->last_completed_visit_at)->startOfDay() : null,
            $lead->created_at,
        ])->filter();

        return $dates->max() ?? $lead->created_at ?? now();
    }

    private function formatLastContactLabel(int $days): string
    {
        if ($days === 0) {
            return 'Today';
        }
        if ($days === 1) {
            return '1 day ago';
        }

        return $days.' days ago';
    }

    /**
     * @return array{headline: string, insight: string, urgency: string, priority: int}
     */
    private function buildCopy(int $days): array
    {
        $dropDays = (int) config('ai_follow_up.conversion_drop_days', 10);
        $criticalDays = (int) config('ai_follow_up.critical_days', 14);

        if ($days >= $criticalDays) {
            return [
                'headline' => 'Re-engage urgently.',
                'insight' => "No contact for {$days} days — this lead is going cold. Call or WhatsApp now.",
                'urgency' => 'critical',
                'priority' => 100 + $days,
            ];
        }

        if ($days >= $dropDays) {
            return [
                'headline' => 'Follow up today.',
                'insight' => "Chance of conversion drops after {$dropDays} days.",
                'urgency' => 'high',
                'priority' => 80 + $days,
            ];
        }

        if ($days >= $dropDays - 3) {
            return [
                'headline' => 'Follow up today.',
                'insight' => "Chance of conversion drops after {$dropDays} days.",
                'urgency' => 'medium',
                'priority' => 60 + $days,
            ];
        }

        return [
            'headline' => 'Schedule a follow-up.',
            'insight' => 'Stay top of mind — leads respond best within the first week.',
            'urgency' => 'medium',
            'priority' => 40 + $days,
        ];
    }
}
