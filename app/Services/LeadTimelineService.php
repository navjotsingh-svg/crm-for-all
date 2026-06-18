<?php

namespace App\Services;

use App\Models\Lead;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class LeadTimelineService
{
    /**
     * @return Collection<string, list<array<string, mixed>>>
     */
    public function groupedByDate(Lead $lead): Collection
    {
        return $this->buildEvents($lead)
            ->sortByDesc(fn (array $e) => $e['at']->timestamp)
            ->groupBy(fn (array $e) => $e['at']->format('Y-m-d'))
            ->map(fn (Collection $group) => $group->values()->all());
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function buildEvents(Lead $lead): Collection
    {
        $events = collect();

        $loggedCreated = false;
        foreach ($lead->activityLogs ?? [] as $log) {
            if ($log->event_type === 'created') {
                $loggedCreated = true;
            }
            $contextLabel = match ($log->meta['context'] ?? null) {
                'bulk_assign' => 'Bulk assignment',
                'auto_distribution' => 'Auto distribution',
                default => null,
            };

            $events->push([
                'type' => match ($log->event_type) {
                    'transferred', 'assigned', 'unassigned' => 'transfer',
                    'status_changed' => 'status',
                    'created' => 'created',
                    default => 'activity',
                },
                'at' => $log->created_at,
                'title' => $log->summary,
                'subtitle' => $contextLabel,
                'user' => $log->user?->name,
                'meta' => isset($log->meta['from_status'])
                    ? ($log->meta['from_status'].' → '.$log->meta['to_status'])
                    : null,
                'id' => $log->id,
            ]);
        }

        if (! $loggedCreated) {
            $events->push([
                'type' => 'created',
                'at' => $lead->created_at,
                'title' => 'Lead created',
                'subtitle' => $lead->source ? 'Source: '.$lead->source : null,
                'user' => $lead->user?->name,
                'meta' => null,
                'id' => null,
            ]);
        }

        if ($lead->last_synced_at && $lead->sync_source) {
            $events->push([
                'type' => 'sync',
                'at' => $lead->last_synced_at,
                'title' => 'Synced from '.ucfirst($lead->sync_source),
                'subtitle' => $lead->meta_campaign_name,
                'user' => null,
                'meta' => null,
                'id' => null,
            ]);
        }

        foreach ($lead->calls as $call) {
            $type = match ($call->call_type) {
                'whatsapp' => 'whatsapp',
                'email' => 'email',
                default => 'call',
            };
            $title = match ($call->call_type) {
                'whatsapp' => 'WhatsApp contact',
                'email' => 'Email sent',
                default => ucfirst($call->call_type).' call',
            };
            $events->push([
                'type' => $type,
                'at' => $call->called_at,
                'title' => $title,
                'subtitle' => collect([
                    $call->outcome ? ucwords(str_replace('_', ' ', $call->outcome)) : null,
                    $call->duration_minutes ? $call->duration_minutes.' min' : null,
                ])->filter()->join(' · ') ?: null,
                'user' => $call->user?->name,
                'meta' => $call->notes,
                'id' => $call->id,
            ]);
        }

        foreach ($lead->followUps as $follow) {
            $at = $follow->created_at
                ?? Carbon::parse($follow->follow_up_date)->startOfDay();

            $events->push([
                'type' => 'followup',
                'at' => $at,
                'title' => $follow->complete ? 'Follow-up completed' : 'Follow-up scheduled',
                'subtitle' => $follow->follow_up_date?->format('M d, Y'),
                'user' => $follow->user?->name,
                'meta' => $follow->remark,
                'id' => $follow->id,
                'complete' => (bool) $follow->complete,
            ]);
        }

        foreach ($lead->visits as $visit) {
            if ($visit->completed_at) {
                $at = $visit->completed_at;
            } else {
                $dateStr = $visit->visit_date->format('Y-m-d');
                $at = $visit->visit_time
                    ? Carbon::parse($dateStr.' '.$visit->visit_time)
                    : Carbon::parse($dateStr)->startOfDay();
            }

            $events->push([
                'type' => 'visit',
                'at' => $at instanceof Carbon ? $at : Carbon::parse($at),
                'title' => 'Site visit — '.ucfirst($visit->status),
                'subtitle' => collect([$visit->location, $visit->visit_date?->format('M d, Y')])->filter()->join(' · '),
                'user' => $visit->user?->name,
                'meta' => $visit->notes,
                'id' => $visit->id,
            ]);
        }

        foreach ($lead->leadNotes ?? [] as $note) {
            $events->push([
                'type' => 'note',
                'at' => $note->created_at,
                'title' => 'Note added',
                'subtitle' => null,
                'user' => $note->author?->name,
                'meta' => $note->body,
                'id' => $note->id,
            ]);
        }

        foreach ($lead->attachments ?? [] as $attachment) {
            $events->push([
                'type' => 'attachment',
                'at' => $attachment->created_at,
                'title' => 'File attached',
                'subtitle' => $attachment->original_name,
                'user' => $attachment->uploader?->name,
                'meta' => $attachment->humanSize(),
                'id' => $attachment->id,
            ]);
        }

        return $events;
    }
}
