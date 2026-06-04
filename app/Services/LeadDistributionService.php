<?php

namespace App\Services;

use App\Models\Company;
use App\Models\DumpLead;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Support\Collection;

class LeadDistributionService
{
    public function __construct(
        private LeadDistributionSettingsService $settingsService
    ) {}

    /**
     * @return array{assigned: int, skipped: int, companies: int}
     */
    public function distributeDueCompanies(bool $forceInterval = true): array
    {
        $totals = ['assigned' => 0, 'skipped' => 0, 'companies' => 0];

        Company::query()
            ->where('is_active', true)
            ->whereNotNull('settings')
            ->chunkById(50, function ($companies) use (&$totals, $forceInterval) {
                foreach ($companies as $company) {
                    if (! $this->settingsService->isEnabled($company)) {
                        continue;
                    }
                    if ($forceInterval && ! $this->isDue($company)) {
                        continue;
                    }

                    $result = $this->distributeForCompany($company);
                    if ($result['assigned'] > 0 || $result['attempted'] > 0) {
                        $totals['companies']++;
                    }
                    $totals['assigned'] += $result['assigned'];
                    $totals['skipped'] += $result['skipped'];
                }
            });

        return $totals;
    }

    public function isDue(Company $company): bool
    {
        $last = $this->settingsService->settings($company)['last_run_at'] ?? null;
        if (! $last) {
            return true;
        }

        try {
            $at = \Carbon\Carbon::parse($last);
        } catch (\Throwable) {
            return true;
        }

        return $at->lte(now()->subMinutes(LeadDistributionSettingsService::INTERVAL_MINUTES));
    }

    /**
     * @return array{assigned: int, skipped: int, attempted: int, next_name: ?string}
     */
    public function distributeForCompany(Company $company, ?int $maxLeads = null): array
    {
        $result = ['assigned' => 0, 'skipped' => 0, 'attempted' => 0, 'next_name' => null];

        if (! $this->settingsService->isEnabled($company)) {
            return $result;
        }

        $queue = $this->buildQueue($company);
        if ($queue->isEmpty()) {
            return $result;
        }

        $cursor = $this->settingsService->cursor($company);
        $queueSize = $queue->count();
        $max = $maxLeads ?? (int) config('lead_distribution.max_per_run', 200);

        $leads = $this->unassignedLeadsQuery($company)->limit($max)->get();
        $result['attempted'] = $leads->count();

        $lastUserId = null;
        foreach ($leads as $lead) {
            $assigneeId = $queue[$cursor % $queueSize];
            $valid = User::query()
                ->where('id', $assigneeId)
                ->where('company_id', $company->id)
                ->whereIn('role', ['staff', 'sales_manager'])
                ->where('is_active', true)
                ->exists();

            if (! $valid) {
                $result['skipped']++;
                $cursor++;

                continue;
            }

            $fromUserId = $lead->user_id;
            $lead->update(['user_id' => $assigneeId]);
            app(LeadActivityLogger::class)->logAssignmentChange(
                $lead->fresh(),
                $fromUserId ? (int) $fromUserId : null,
                $assigneeId,
                'auto_distribution'
            );
            DumpLead::where('lead_id', $lead->id)->delete();
            $lastUserId = $assigneeId;
            $cursor++;
            $result['assigned']++;
        }

        $this->settingsService->persistRuntimeState($company, $cursor, $lastUserId);

        $nextId = $queue[$cursor % $queueSize] ?? null;
        if ($nextId) {
            $result['next_name'] = User::find($nextId)?->name;
        }

        return $result;
    }

    /**
     * Expanded weighted round-robin slot list (e.g. weights 3,2,1 → A,A,A,B,B,C).
     *
     * @return Collection<int, int> user ids
     */
    public function buildQueue(Company $company): Collection
    {
        $slots = [];
        foreach ($this->settingsService->members($company) as $member) {
            if (! ($member['included'] ?? true)) {
                continue;
            }
            $userId = (int) ($member['user_id'] ?? 0);
            $weight = max(1, min(10, (int) ($member['weight'] ?? 1)));
            if ($userId <= 0) {
                continue;
            }
            for ($i = 0; $i < $weight; $i++) {
                $slots[] = $userId;
            }
        }

        return collect($slots);
    }

    public function previewNextAssignee(Company $company): ?array
    {
        $queue = $this->buildQueue($company);
        if ($queue->isEmpty()) {
            return null;
        }

        $cursor = $this->settingsService->cursor($company);
        $userId = $queue[$cursor % $queue->count()];
        $user = User::find($userId);

        return $user ? ['id' => $user->id, 'name' => $user->name] : null;
    }

    public function unassignedCount(Company $company): int
    {
        return $this->unassignedLeadsQuery($company)->count();
    }

    private function unassignedLeadsQuery(Company $company)
    {
        $dumpIds = DumpLead::query()->pluck('lead_id');

        return Lead::withoutGlobalScopes()
            ->where('company_id', $company->id)
            ->whereNull('user_id')
            ->when($dumpIds->isNotEmpty(), fn ($q) => $q->whereNotIn('id', $dumpIds))
            ->orderBy('created_at');
    }

    /**
     * Human-readable rotation preview for admin UI.
     *
     * @return list<string>
     */
    public function rotationPreview(Company $company, int $cycles = 1): array
    {
        $queue = $this->buildQueue($company);
        if ($queue->isEmpty()) {
            return [];
        }

        $cursor = $this->settingsService->cursor($company);
        $names = User::query()
            ->whereIn('id', $queue->unique()->values())
            ->pluck('name', 'id');

        $preview = [];
        $size = $queue->count();
        $steps = min($size * $cycles, 24);

        for ($i = 0; $i < $steps; $i++) {
            $uid = $queue[($cursor + $i) % $size];
            $preview[] = $names[$uid] ?? 'Agent #'.$uid;
        }

        return $preview;
    }
}
