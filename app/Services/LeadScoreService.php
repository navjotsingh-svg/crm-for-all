<?php

namespace App\Services;

use App\Models\Lead;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class LeadScoreService
{
    public function scoreLabel(int $score): string
    {
        return match (true) {
            $score >= 75 => 'Hot',
            $score >= 50 => 'Warm',
            $score >= 25 => 'Developing',
            default => 'Cold',
        };
    }

    public function scoreTone(int $score): string
    {
        return match (true) {
            $score >= 75 => 'hot',
            $score >= 50 => 'warm',
            $score >= 25 => 'developing',
            default => 'cold',
        };
    }

    public function calculate(Lead $lead): int
    {
        $points = config('lead_scoring.status_points.'.$lead->status, 10);

        $calls = $lead->relationLoaded('calls') ? $lead->calls->count() : $lead->calls()->count();
        $points += min(15, $calls * 3);

        $completedVisits = $lead->relationLoaded('visits')
            ? $lead->visits->where('status', 'completed')->count()
            : $lead->visits()->where('status', 'completed')->count();
        $points += min(20, $completedVisits * 8);

        $doneFollowUps = $lead->relationLoaded('followUps')
            ? $lead->followUps->where('complete', true)->count()
            : $lead->followUps()->where('complete', true)->count();
        $points += min(10, $doneFollowUps * 2);

        if ($lead->updated_at && $lead->updated_at->gte(now()->subDays(7))) {
            $points += 5;
        }

        $won = config('lead_scoring.won_statuses', []);
        if (in_array($lead->status, $won, true)) {
            $points += 10;
        }

        return (int) min(100, max(0, $points));
    }

    public function refresh(Lead $lead): Lead
    {
        $score = $this->calculate($lead);
        $lead->update([
            'lead_score' => $score,
            'lead_scored_at' => now(),
        ]);

        return $lead->fresh();
    }

    public function isWonStatus(?string $status): bool
    {
        return $status && in_array($status, config('lead_scoring.won_statuses', []), true);
    }

    public function platformQualityGrade(float $conversionPct): string
    {
        $grades = config('lead_scoring.quality_grades', []);
        if ($conversionPct >= ($grades['A'] ?? 15)) {
            return 'A';
        }
        if ($conversionPct >= ($grades['B'] ?? 8)) {
            return 'B';
        }
        if ($conversionPct >= ($grades['C'] ?? 3)) {
            return 'C';
        }

        return 'D';
    }

    /**
     * @return Collection<int, object>
     */
    public function platformQualityReport(?int $companyId, ?Carbon $from = null, ?Carbon $to = null): Collection
    {
        $from = $from ?? now()->subMonths(3)->startOfDay();
        $to = $to ?? now()->endOfDay();
        $wonStatuses = config('lead_scoring.won_statuses', []);
        $dumpIds = DB::table('dump_leads')->pluck('lead_id');

        $query = Lead::withoutGlobalScopes()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->whereBetween('created_at', [$from, $to])
            ->when($dumpIds->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $dumpIds));

        $leads = $query->get(['source', 'status', 'lead_score']);

        return $leads
            ->groupBy(fn (Lead $l) => $l->source ?: 'Unknown')
            ->map(function (Collection $group, string $platform) use ($wonStatuses) {
                $total = $group->count();
                $wonCount = $group->filter(fn (Lead $l) => in_array($l->status, $wonStatuses, true))->count();
                $conversion = $total > 0 ? round(($wonCount / $total) * 100, 1) : 0.0;

                return (object) [
                    'platform' => $platform,
                    'total' => $total,
                    'won' => $wonCount,
                    'conversion_pct' => $conversion,
                    'avg_score' => round((float) $group->avg('lead_score'), 1),
                    'grade' => $this->platformQualityGrade($conversion),
                ];
            })
            ->sortByDesc('total')
            ->values();
    }
}
