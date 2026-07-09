<?php

namespace App\Services;

use App\Models\FollowUp;
use App\Models\Lead;
use App\Models\LeadTask;
use App\Models\ReceptionVisit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use OpenAI;

class BellaChatService
{
    public function __construct(
        private ReportService $reports,
        private AiFollowUpSchedulerService $aiFollowUp
    ) {}

    /**
     * @param  list<array{role: string, content: string}>  $history
     * @return array{reply: string, stats: list<array{label: string, value: string, tone?: string}>, links: list<array{label: string, url: string, icon?: string}>}
     */
    public function ask(string $message, ?int $companyId, array $history = []): array
    {
        $snapshot = $this->buildSnapshot($companyId);
        $intent = $this->detectIntent($message);
        $stats = $this->statsForIntent($intent, $snapshot, $message);
        $links = $this->linksForIntent($intent, $snapshot);
        $reply = $this->composeReply($message, $intent, $snapshot, $stats, $history);

        return [
            'reply' => $reply,
            'stats' => $stats,
            'links' => $links,
        ];
    }

    public function buildSnapshot(?int $companyId): array
    {
        $dumpIds = DB::table('dump_leads')->pluck('lead_id');
        $leadBase = Lead::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->whereNotIn('id', $dumpIds);

        $leadReport = $this->reports->leadReport($companyId);
        $activityToday = $this->reports->leadsContactActivityToday($companyId);
        $activityCounts = $this->reports->companyActivityCounts($companyId);
        $staffStats = $this->reports->staffPerformance($companyId, today()->startOfMonth(), today());

        $unassigned = (clone $leadBase)->whereNull('user_id')->count();
        $overdueFollowUps = FollowUp::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->where('complete', false)
            ->whereDate('follow_up_date', '<', today())
            ->count();

        $receptionToday = ReceptionVisit::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->whereDate('checked_in_at', today())
            ->count();

        $openTasks = LeadTask::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->where('status', '!=', 'completed')
            ->count();

        $staffActive = User::query()
            ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
            ->where('role', 'staff')
            ->where('is_active', true)
            ->count();

        $topAgentToday = $staffStats
            ->sortByDesc(fn ($row) => ($row['calls_today'] ?? 0) + ($row['whatsapp_today'] ?? 0))
            ->first();

        $topAgentPeriod = $staffStats
            ->sortByDesc(fn ($row) => ($row['calls_period'] ?? 0) + ($row['whatsapp_period'] ?? 0))
            ->first();

        $statusTop = collect($leadReport['by_status'] ?? [])->take(6)->values();
        $sourceTop = collect($leadReport['by_source'] ?? [])->take(5)->values();

        $aiFollowUp = $this->aiFollowUp->summary(
            $this->aiFollowUp->suggestions($companyId, null, 5)
        );

        return [
            'leads' => [
                'total' => (int) ($leadReport['total'] ?? 0),
                'today' => (int) ($leadReport['today'] ?? 0),
                'this_week' => (int) ($leadReport['this_week'] ?? 0),
                'this_month' => (int) ($leadReport['this_month'] ?? 0),
                'unassigned' => $unassigned,
            ],
            'activity_today' => $activityToday,
            'activity_counts' => $activityCounts,
            'overdue_follow_ups' => $overdueFollowUps,
            'reception_today' => $receptionToday,
            'open_tasks' => $openTasks,
            'staff_active' => $staffActive,
            'status_top' => $statusTop,
            'source_top' => $sourceTop,
            'top_agent_today' => $topAgentToday ? [
                'name' => $topAgentToday['user']->name,
                'calls' => $topAgentToday['calls_today'],
                'whatsapp' => $topAgentToday['whatsapp_today'],
            ] : null,
            'top_agent_month' => $topAgentPeriod ? [
                'name' => $topAgentPeriod['user']->name,
                'calls' => $topAgentPeriod['calls_period'],
                'whatsapp' => $topAgentPeriod['whatsapp_period'],
                'assigned_leads' => $topAgentPeriod['assigned_leads'],
            ] : null,
            'staff_rows' => $staffStats->take(8)->map(fn ($row) => [
                'name' => $row['user']->name,
                'calls_today' => $row['calls_today'],
                'whatsapp_today' => $row['whatsapp_today'],
                'follow_ups_overdue' => $row['follow_ups_overdue'],
                'assigned_leads' => $row['assigned_leads'],
            ])->values()->all(),
            'ai_follow_up' => $aiFollowUp,
        ];
    }

    private function detectIntent(string $message): string
    {
        $m = strtolower($message);

        if (preg_match('/\b(reception|visitor|walk.?in|desk)\b/', $m)) {
            return 'reception';
        }
        if (preg_match('/\b(task|todo)\b/', $m)) {
            return 'tasks';
        }
        if (preg_match('/\b(overdue|late)\b.*\b(follow|fu)\b|\b(follow.?up|followup)\b.*\b(overdue|pending|due)\b/', $m)) {
            return 'follow_ups';
        }
        if (preg_match('/\b(follow.?up|followup|callback)\b/', $m)) {
            return 'follow_ups';
        }
        if (preg_match('/\b(staff|team|agent|performance|performer)\b/', $m)) {
            return 'staff';
        }
        if (preg_match('/\b(call|whatsapp|email|activity|dial)\b/', $m)) {
            return 'activity';
        }
        if (preg_match('/\b(visit|site visit)\b/', $m)) {
            return 'visits';
        }
        if (preg_match('/\b(source|origin|meta|facebook|google)\b/', $m)) {
            return 'sources';
        }
        if (preg_match('/\b(status|pipeline|stage|breakdown)\b/', $m)) {
            return 'status';
        }
        if (preg_match('/\b(unassigned|no owner|without agent)\b/', $m)) {
            return 'unassigned';
        }
        if (preg_match('/\b(report|analytics|dashboard|overview)\b/', $m)) {
            return 'overview';
        }
        if (preg_match('/\b(today|new lead)\b/', $m)) {
            return 'leads_today';
        }
        if (preg_match('/\b(week|weekly)\b/', $m)) {
            return 'leads_week';
        }
        if (preg_match('/\b(month|monthly)\b/', $m)) {
            return 'leads_month';
        }
        if (preg_match('/\b(lead|leads|total|count|how many)\b/', $m)) {
            return 'leads';
        }

        return 'general';
    }

    /**
     * @return list<array{label: string, value: string, tone?: string}>
     */
    private function statsForIntent(string $intent, array $snapshot, string $message): array
    {
        $leads = $snapshot['leads'];
        $activity = $snapshot['activity_today'];
        $counts = $snapshot['activity_counts'];

        return match ($intent) {
            'reception' => [
                ['label' => 'Visitors today', 'value' => number_format($snapshot['reception_today']), 'tone' => 'primary'],
            ],
            'tasks' => [
                ['label' => 'Open tasks', 'value' => number_format($snapshot['open_tasks']), 'tone' => 'primary'],
            ],
            'follow_ups' => [
                ['label' => 'Overdue follow-ups', 'value' => number_format($snapshot['overdue_follow_ups']), 'tone' => 'danger'],
                ['label' => 'Due today', 'value' => number_format($counts['follow_ups'] ?? 0), 'tone' => 'warning'],
            ],
            'staff' => $this->staffStatsCards($snapshot),
            'activity' => [
                ['label' => 'Calls today', 'value' => number_format($activity['calls'] ?? 0), 'tone' => 'primary'],
                ['label' => 'WhatsApp today', 'value' => number_format($activity['whatsapp'] ?? 0), 'tone' => 'success'],
                ['label' => 'Emails today', 'value' => number_format($activity['emails'] ?? 0), 'tone' => 'info'],
            ],
            'visits' => [
                ['label' => 'Meetings today', 'value' => number_format($counts['visits'] ?? 0), 'tone' => 'primary'],
            ],
            'sources' => $this->sourceStatsCards($snapshot),
            'status' => $this->statusStatsCards($snapshot),
            'unassigned' => [
                ['label' => 'Unassigned leads', 'value' => number_format($leads['unassigned']), 'tone' => 'warning'],
                ['label' => 'Total active leads', 'value' => number_format($leads['total']), 'tone' => 'primary'],
            ],
            'leads_today' => [
                ['label' => 'New leads today', 'value' => number_format($leads['today']), 'tone' => 'success'],
                ['label' => 'Total active leads', 'value' => number_format($leads['total']), 'tone' => 'primary'],
            ],
            'leads_week' => [
                ['label' => 'Leads this week', 'value' => number_format($leads['this_week']), 'tone' => 'primary'],
            ],
            'leads_month' => [
                ['label' => 'Leads this month', 'value' => number_format($leads['this_month']), 'tone' => 'primary'],
            ],
            'overview' => $this->overviewStatsCards($snapshot),
            default => $this->overviewStatsCards($snapshot),
        };
    }

    /**
     * @return list<array{label: string, value: string, tone?: string}>
     */
    private function overviewStatsCards(array $snapshot): array
    {
        $leads = $snapshot['leads'];
        $activity = $snapshot['activity_today'];

        return [
            ['label' => 'Total leads', 'value' => number_format($leads['total']), 'tone' => 'primary'],
            ['label' => 'New today', 'value' => number_format($leads['today']), 'tone' => 'success'],
            ['label' => 'Unassigned', 'value' => number_format($leads['unassigned']), 'tone' => 'warning'],
            ['label' => 'Activity today', 'value' => number_format($activity['total'] ?? 0), 'tone' => 'info'],
        ];
    }

    /**
     * @return list<array{label: string, value: string, tone?: string}>
     */
    private function staffStatsCards(array $snapshot): array
    {
        $cards = [
            ['label' => 'Active agents', 'value' => number_format($snapshot['staff_active']), 'tone' => 'primary'],
        ];

        if ($top = $snapshot['top_agent_today']) {
            $cards[] = [
                'label' => 'Top agent today',
                'value' => $top['name'].' ('.($top['calls'] + $top['whatsapp']).' actions)',
                'tone' => 'success',
            ];
        }

        if ($month = $snapshot['top_agent_month']) {
            $cards[] = [
                'label' => 'Top agent this month',
                'value' => $month['name'],
                'tone' => 'info',
            ];
        }

        return $cards;
    }

    /**
     * @return list<array{label: string, value: string, tone?: string}>
     */
    private function statusStatsCards(array $snapshot): array
    {
        return collect($snapshot['status_top'] ?? [])
            ->take(5)
            ->map(fn ($row) => [
                'label' => $row->status ?: 'Unknown',
                'value' => number_format($row->total),
                'tone' => 'primary',
            ])
            ->all();
    }

    /**
     * @return list<array{label: string, value: string, tone?: string}>
     */
    private function sourceStatsCards(array $snapshot): array
    {
        return collect($snapshot['source_top'] ?? [])
            ->take(5)
            ->map(fn ($row) => [
                'label' => $row->source ?: 'Unknown',
                'value' => number_format($row->total),
                'tone' => 'primary',
            ])
            ->all();
    }

    /**
     * @return list<array{label: string, url: string, icon?: string}>
     */
    private function linksForIntent(string $intent, array $snapshot): array
    {
        $today = today()->toDateString();

        $catalog = [
            ['label' => 'All leads', 'url' => route('all-leads.index'), 'icon' => 'fas fa-users'],
            ['label' => 'Leads updated today', 'url' => route('all-leads.index', ['date_from' => $today, 'date_to' => $today]), 'icon' => 'fas fa-sun'],
            ['label' => 'Unassigned leads', 'url' => route('all-leads.index', ['unassigned' => '1']), 'icon' => 'fas fa-user-clock'],
            ['label' => 'Reports overview', 'url' => route('reports.index'), 'icon' => 'fas fa-chart-bar'],
            ['label' => 'Staff performance', 'url' => route('reports.staff'), 'icon' => 'fas fa-user-tie'],
            ['label' => 'Activity today', 'url' => route('reports.activity-today'), 'icon' => 'fas fa-bolt'],
            ['label' => 'Follow-ups', 'url' => route('all-follow-up'), 'icon' => 'fas fa-calendar-check'],
            ['label' => 'Overdue follow-ups', 'url' => route('all-leads.index', ['follow_up' => 'overdue']), 'icon' => 'fas fa-exclamation-circle'],
            ['label' => 'Reception desk', 'url' => route('reception.index'), 'icon' => 'fas fa-concierge-bell'],
            ['label' => 'Tasks', 'url' => route('tasks.index'), 'icon' => 'fas fa-tasks'],
            ['label' => 'Dashboard', 'url' => route('dashboard'), 'icon' => 'fas fa-tachometer-alt'],
            ['label' => 'Lead analytics', 'url' => route('reports.leads'), 'icon' => 'fas fa-chart-pie'],
        ];

        return match ($intent) {
            'reception' => $this->pickLinks($catalog, ['Reception desk', 'Dashboard']),
            'tasks' => $this->pickLinks($catalog, ['Tasks', 'Dashboard']),
            'follow_ups' => $this->pickLinks($catalog, ['Follow-ups', 'Overdue follow-ups', 'All leads']),
            'staff' => $this->pickLinks($catalog, ['Staff performance', 'Activity today', 'Reports overview']),
            'activity' => $this->pickLinks($catalog, ['Activity today', 'Reports overview', 'Staff performance']),
            'visits' => $this->pickLinks($catalog, ['Reports overview', 'Activity today']),
            'sources' => $this->pickLinks($catalog, ['Lead analytics', 'All leads']),
            'status' => $this->pickLinks($catalog, ['All leads', 'Lead analytics', 'Reports overview']),
            'unassigned' => $this->pickLinks($catalog, ['Unassigned leads', 'All leads']),
            'leads_today' => $this->pickLinks($catalog, ['Leads updated today', 'All leads', 'Dashboard']),
            'leads_week', 'leads_month', 'leads' => $this->pickLinks($catalog, ['All leads', 'Lead analytics', 'Reports overview']),
            default => $this->pickLinks($catalog, ['Dashboard', 'All leads', 'Reports overview']),
        };
    }

    /**
     * @param  list<array{label: string, url: string, icon?: string}>  $catalog
     * @param  list<string>  $labels
     * @return list<array{label: string, url: string, icon?: string}>
     */
    private function pickLinks(array $catalog, array $labels): array
    {
        $picked = [];
        foreach ($labels as $label) {
            foreach ($catalog as $link) {
                if ($link['label'] === $label) {
                    $picked[] = $link;
                    break;
                }
            }
        }

        return $picked;
    }

    /**
     * @param  list<array{label: string, value: string, tone?: string}>  $stats
     * @param  list<array{role: string, content: string}>  $history
     */
    private function composeReply(string $message, string $intent, array $snapshot, array $stats, array $history): string
    {
        $template = $this->templateReply($intent, $snapshot, $stats);
        $apiKey = config('services.openai.key');

        if (! $apiKey) {
            return $template;
        }

        try {
            $client = OpenAI::client($apiKey);
            $contextJson = json_encode($snapshot, JSON_PRETTY_PRINT);
            $statsJson = json_encode($stats, JSON_PRETTY_PRINT);

            $messages = [
                [
                    'role' => 'system',
                    'content' => 'You are '.config('bella.name', 'Bella').', a friendly CRM assistant for a sales team admin. '
                        .'Answer using ONLY the numbers in CRM_CONTEXT and STATS. Never invent figures. '
                        .'Be concise (2-4 sentences). Mention actionable next steps when relevant. '
                        .'Do not use markdown links — plain text only.',
                ],
                [
                    'role' => 'user',
                    'content' => "CRM_CONTEXT:\n{$contextJson}\n\nSTATS:\n{$statsJson}\n\nDraft answer:\n{$template}\n\nUser question: {$message}\n\nRewrite the draft naturally while keeping exact numbers.",
                ],
            ];

            $response = $client->chat()->create([
                'model' => config('bella.model'),
                'messages' => $messages,
                'temperature' => 0.35,
                'max_tokens' => 400,
            ]);

            $content = trim($response->choices[0]->message->content ?? '');

            return $content !== '' ? $content : $template;
        } catch (\Throwable) {
            return $template;
        }
    }

    /**
     * @param  list<array{label: string, value: string, tone?: string}>  $stats
     */
    private function templateReply(string $intent, array $snapshot, array $stats): string
    {
        $leads = $snapshot['leads'];
        $activity = $snapshot['activity_today'];

        return match ($intent) {
            'reception' => "There are {$snapshot['reception_today']} reception visitor entries logged today. Open Reception to review, assign agents, or convert walk-ins into leads.",
            'tasks' => "Your team currently has {$snapshot['open_tasks']} open tasks. Open Tasks to review priorities and owners.",
            'follow_ups' => "There are {$snapshot['overdue_follow_ups']} overdue follow-ups company-wide, with {$snapshot['activity_counts']['follow_ups']} due today. Prioritize overdue items to protect pipeline momentum.",
            'staff' => $this->staffTemplate($snapshot),
            'activity' => "Today's contact activity: {$activity['calls']} calls, {$activity['whatsapp']} WhatsApp messages, and {$activity['emails']} emails logged on leads ({$activity['total']} total actions).",
            'visits' => "There are {$snapshot['activity_counts']['visits']} meetings scheduled or logged for today.",
            'sources' => $this->sourcesTemplate($snapshot),
            'status' => $this->statusTemplate($snapshot),
            'unassigned' => "You have {$leads['unassigned']} unassigned leads out of {$leads['total']} active leads. Assign them from the leads list to keep response times low.",
            'leads_today' => "{$leads['today']} new leads were added today. Your active pipeline has {$leads['total']} leads in total.",
            'leads_week' => "{$leads['this_week']} leads were added this week ({$leads['total']} active in total).",
            'leads_month' => "{$leads['this_month']} leads were added this month ({$leads['total']} active in total).",
            'leads' => "You have {$leads['total']} active leads: {$leads['today']} new today, {$leads['this_week']} this week, and {$leads['unassigned']} still unassigned.",
            default => "Here's your CRM snapshot: {$leads['total']} active leads ({$leads['today']} new today), {$leads['unassigned']} unassigned, {$snapshot['overdue_follow_ups']} overdue follow-ups, and {$activity['total']} lead contact actions logged today.",
        };
    }

    private function staffTemplate(array $snapshot): string
    {
        $lines = ["You have {$snapshot['staff_active']} active sales agents."];

        if ($top = $snapshot['top_agent_today']) {
            $actions = $top['calls'] + $top['whatsapp'];
            $lines[] = "Top performer today is {$top['name']} with {$actions} logged actions.";
        }

        if ($month = $snapshot['top_agent_month']) {
            $lines[] = "This month, {$month['name']} leads with {$month['calls']} calls and {$month['whatsapp']} WhatsApp messages.";
        }

        $overdue = collect($snapshot['staff_rows'] ?? [])->sum('follow_ups_overdue');
        if ($overdue > 0) {
            $lines[] = "Agents collectively have {$overdue} overdue follow-ups.";
        }

        return implode(' ', $lines);
    }

    private function statusTemplate(array $snapshot): string
    {
        $rows = collect($snapshot['status_top'] ?? []);
        if ($rows->isEmpty()) {
            return 'No status breakdown is available yet. Add or update lead statuses to see pipeline distribution.';
        }

        $parts = $rows->take(4)->map(fn ($r) => ($r->status ?: 'Unknown').': '.$r->total)->implode(', ');

        return "Lead status breakdown (top groups): {$parts}.";
    }

    private function sourcesTemplate(array $snapshot): string
    {
        $rows = collect($snapshot['source_top'] ?? []);
        if ($rows->isEmpty()) {
            return 'No lead source data is available yet.';
        }

        $parts = $rows->take(4)->map(fn ($r) => ($r->source ?: 'Unknown').': '.$r->total)->implode(', ');

        return "Top lead sources: {$parts}.";
    }
}
