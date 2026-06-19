@php
    $aiFollowUpSuggestions = $aiFollowUpSuggestions ?? [];
    $aiFollowUpSummary = $aiFollowUpSummary ?? ['total' => 0, 'critical' => 0, 'high' => 0];
    $leadShowRoute = $leadShowRoute ?? (auth()->user()->role === 'admin' ? 'all-leads.show' : 'leads.show');
    $leadsIndexRoute = $leadsIndexRoute ?? (auth()->user()->role === 'admin' ? 'all-leads.index' : 'leads.index');
@endphp

<div class="crm-panel crm-panel-elevated crm-ai-followup-panel h-100" id="ai-follow-up-scheduler">
    <div class="crm-panel-header crm-ai-followup-head">
        <div>
            <h5 class="mb-1">
                <span class="crm-ai-badge"><i class="fas fa-robot"></i> AI</span>
                Follow-up Scheduler
            </h5>
            <p class="crm-panel-sub mb-0">Smart reminders based on last contact &amp; conversion timing</p>
        </div>
        @if(($aiFollowUpSummary['total'] ?? 0) > 0)
        <div class="crm-ai-followup-badges">
            @if(($aiFollowUpSummary['critical'] ?? 0) > 0)
            <span class="badge badge-danger">{{ $aiFollowUpSummary['critical'] }} critical</span>
            @endif
            @if(($aiFollowUpSummary['high'] ?? 0) > 0)
            <span class="badge badge-warning text-dark">{{ $aiFollowUpSummary['high'] }} high</span>
            @endif
        </div>
        @endif
    </div>

    <div class="crm-ai-followup-body">
        @forelse($aiFollowUpSuggestions as $item)
        @php
            $lead = $item['lead'];
            $urgency = $item['urgency'] ?? 'medium';
        @endphp
        <article class="crm-ai-followup-card crm-ai-followup-card--{{ $urgency }}">
            <div class="crm-ai-followup-card-top">
                <div>
                    <p class="crm-ai-followup-lead-label">Lead</p>
                    <h6 class="crm-ai-followup-lead-name">
                        <a href="{{ route($leadShowRoute, $lead->id) }}">{{ $lead->name }}</a>
                    </h6>
                </div>
                <div class="text-right">
                    <p class="crm-ai-followup-lead-label mb-0">Last contact</p>
                    <p class="crm-ai-followup-last-contact mb-0">{{ $item['last_contact_label'] }}</p>
                </div>
            </div>

            @if($lead->status || $lead->project)
            <div class="crm-ai-followup-meta">
                @if($lead->status)<span class="badge badge-light border">{{ $lead->status }}</span>@endif
                @if($lead->project)<span class="text-muted small">{{ Str::limit($lead->project, 28) }}</span>@endif
                @if($lead->user)<span class="text-muted small"><i class="fas fa-user mr-1"></i>{{ $lead->user->name }}</span>@endif
            </div>
            @endif

            <div class="crm-ai-followup-insight">
                <div class="crm-ai-followup-insight-label">
                    <i class="fas fa-magic"></i> AI
                </div>
                <div class="crm-ai-followup-insight-text">
                    <strong>{{ $item['headline'] }}</strong>
                    <span>{{ $item['insight'] }}</span>
                </div>
            </div>

            <div class="crm-ai-followup-actions">
                @if($lead->phone)
                <a href="tel:{{ $lead->phone }}" class="btn btn-sm btn-outline-primary" title="Call">
                    <i class="fas fa-phone"></i>
                </a>
                @php $wa = preg_replace('/\D+/', '', $lead->phone); @endphp
                @if(strlen($wa) >= 10)
                <a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-success" title="WhatsApp">
                    <i class="fab fa-whatsapp"></i>
                </a>
                @endif
                @endif
                <a href="{{ route($leadShowRoute, $lead->id) }}" class="btn btn-sm btn-primary ml-auto">
                    Open lead <i class="fas fa-arrow-right ml-1"></i>
                </a>
            </div>
        </article>
        @empty
        <div class="crm-ai-followup-empty">
            <div class="crm-ai-followup-empty-icon"><i class="fas fa-check-circle"></i></div>
            <h6>You're on top of follow-ups</h6>
            <p class="text-muted small mb-0">No leads need an AI reminder right now. Leads without contact for {{ config('ai_follow_up.min_days_without_contact', 5) }}+ days will appear here.</p>
        </div>
        @endforelse
    </div>

    @if(count($aiFollowUpSuggestions) > 0)
    <div class="crm-ai-followup-foot">
        <a href="{{ route($leadsIndexRoute, ['follow_up' => 'overdue']) }}" class="small font-weight-bold">
            View overdue follow-ups <i class="fas fa-chevron-right ml-1"></i>
        </a>
    </div>
    @endif
</div>

<style>
.crm-ai-followup-panel .crm-ai-followup-head {
    align-items: flex-start;
    gap: 0.75rem;
}
.crm-ai-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    background: linear-gradient(135deg, #6366f1, #8b5cf6);
    color: #fff;
    font-size: 0.65rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    padding: 0.2rem 0.5rem;
    border-radius: 50px;
    vertical-align: middle;
    margin-right: 0.35rem;
}
.crm-ai-followup-badges { display: flex; flex-wrap: wrap; gap: 0.35rem; }
.crm-ai-followup-body {
    padding: 1rem 1.25rem 0.5rem;
    display: flex;
    flex-direction: column;
    gap: 0.85rem;
    max-height: 520px;
    overflow-y: auto;
}
.crm-ai-followup-card {
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 1rem 1.1rem;
    background: #fff;
    transition: box-shadow 0.2s, border-color 0.2s;
}
.crm-ai-followup-card:hover {
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
}
.crm-ai-followup-card--critical { border-left: 4px solid #ef4444; background: linear-gradient(90deg, #fef2f2 0%, #fff 12%); }
.crm-ai-followup-card--high { border-left: 4px solid #f59e0b; background: linear-gradient(90deg, #fffbeb 0%, #fff 12%); }
.crm-ai-followup-card--medium { border-left: 4px solid #6366f1; }
.crm-ai-followup-card-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 1rem;
    margin-bottom: 0.65rem;
}
.crm-ai-followup-lead-label {
    font-size: 0.65rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #94a3b8;
    font-weight: 700;
    margin: 0 0 0.15rem;
}
.crm-ai-followup-lead-name {
    font-size: 1rem;
    font-weight: 800;
    margin: 0;
}
.crm-ai-followup-lead-name a { color: #0f172a; }
.crm-ai-followup-lead-name a:hover { color: #2563eb; text-decoration: none; }
.crm-ai-followup-last-contact {
    font-size: 0.92rem;
    font-weight: 700;
    color: #334155;
}
.crm-ai-followup-meta {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 0.5rem;
    margin-bottom: 0.75rem;
}
.crm-ai-followup-insight {
    display: flex;
    gap: 0.65rem;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 0.75rem 0.85rem;
    margin-bottom: 0.75rem;
}
.crm-ai-followup-insight-label {
    flex-shrink: 0;
    font-size: 0.68rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #6366f1;
    line-height: 1.2;
}
.crm-ai-followup-insight-text {
    font-size: 0.84rem;
    color: #475569;
    line-height: 1.5;
}
.crm-ai-followup-insight-text strong {
    display: block;
    color: #0f172a;
    font-weight: 700;
    margin-bottom: 0.15rem;
}
.crm-ai-followup-actions {
    display: flex;
    align-items: center;
    gap: 0.4rem;
}
.crm-ai-followup-empty {
    text-align: center;
    padding: 2rem 1rem;
}
.crm-ai-followup-empty-icon {
    width: 52px;
    height: 52px;
    margin: 0 auto 0.75rem;
    border-radius: 50%;
    background: #dcfce7;
    color: #16a34a;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
}
.crm-ai-followup-foot {
    padding: 0.85rem 1.25rem 1.1rem;
    border-top: 1px solid #f1f5f9;
}
</style>
