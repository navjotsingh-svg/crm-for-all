@include('partials.master-page-styles')
@include('partials.leads-page-styles')
@include('partials.lead-detail-styles')

@php
    $isAdmin = $isAdmin ?? (auth()->user()->role === 'admin');
    $indexRoute = $isAdmin ? route('all-leads.index') : route('leads.index');
    $editRoute = $isAdmin ? route('all-leads.edit', $lead->id) : route('leads.edit', $lead->id);
    $initials = collect(explode(' ', $lead->name))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->join('');
    $timelineByDate = $timelineByDate ?? collect();
    $isInDataPool = $isInDataPool ?? ($lead->isInDataPool() ?? false);
    $noteCount = ($lead->leadNotes ?? collect())->count();
    $attachCount = ($lead->attachments ?? collect())->count();
    $backRoute = match (true) {
        $isInDataPool && ($isAdmin ?? false) => route('data.index'),
        $isInDataPool && auth()->user()->canManageAllLeads() => route('view-data.index'),
        $isInDataPool => route('my-data.index'),
        default => $indexRoute,
    };
@endphp

<div class="crm-master-wrap crm-lead-detail-page">
    <div class="crm-panel crm-lead-profile mb-3">
        <div class="crm-lead-profile-head crm-lead-profile-head--compact">
            <div class="crm-lead-profile-id">
                <span class="crm-lead-avatar-lg">{{ $initials }}</span>
                <div>
                    <h1 class="crm-lead-name">{{ $lead->name }}</h1>
                    <p class="crm-lead-meta-line">
                        @if($lead->status)<span>{{ $lead->status }}</span>@endif
                        <span>Score {{ (int) ($lead->lead_score ?? 0) }}</span>
                        <span>{{ $lead->user->name ?? 'Unassigned' }}</span>
                        @if($lead->sync_source === 'meta')
                        <span>Meta</span>
                        @elseif($lead->sync_source === 'google_ads')
                        <span>Google Ads</span>
                        @elseif($lead->sync_source === 'linkedin')
                        <span>LinkedIn</span>
                        @endif
                    </p>
                </div>
            </div>
            <div class="crm-lead-profile-actions">
                <a href="{{ $backRoute }}" class="crm-lead-action-btn ghost"><i class="fas fa-arrow-left"></i> Back</a>
                @if($isInDataPool)
                <span class="crm-lead-meta-note">Data — not a hot lead yet</span>
                @endif
                <button type="button" class="crm-lead-action-btn outline js-lead-edit-drawer"
                    data-lead-id="{{ $lead->id }}" data-lead-name="{{ $lead->name }}">Edit</button>
                @if($lead->phone)
                <a href="tel:{{ $lead->phone }}" class="crm-lead-action-btn icon-only" title="Call"><i class="fas fa-phone"></i></a>
                @unless($isInDataPool)
                <button type="button" class="crm-lead-action-btn icon-only crm-hero-btn-whatsapp" data-compose-tab="#tab-whatsapp" title="WhatsApp"><i class="fab fa-whatsapp"></i></button>
                @endunless
                @endif
                @if($lead->email)
                <button type="button" class="crm-lead-action-btn icon-only crm-hero-btn-email" data-compose-tab="#tab-email" title="Email"><i class="far fa-envelope"></i></button>
                @endif
            </div>
        </div>
    </div>

    <div class="crm-lead-layout">
        <aside class="crm-lead-related" aria-label="Related list">
            <p class="crm-lead-related-title">Related list</p>
            <nav class="crm-lead-related-nav">
                <button type="button" class="crm-lead-related-link is-active" data-lead-tab="overview">
                    <i class="fas fa-th-large"></i> Overview
                </button>
                <button type="button" class="crm-lead-related-link" data-lead-tab="timeline">
                    <i class="fas fa-stream"></i> Timeline
                </button>
                <button type="button" class="crm-lead-related-link" data-lead-tab="overview" data-lead-scroll="#lead-notes-section">
                    <i class="fas fa-sticky-note"></i> Notes
                    @if($noteCount > 0)<span class="crm-lead-related-badge">{{ $noteCount }}</span>@endif
                </button>
                <button type="button" class="crm-lead-related-link" data-lead-tab="overview" data-lead-scroll="#lead-attachments-section">
                    <i class="fas fa-paperclip"></i> Attachments
                    @if($attachCount > 0)<span class="crm-lead-related-badge">{{ $attachCount }}</span>@endif
                </button>
                @if($isInDataPool)
                <button type="button" class="crm-lead-related-link" data-lead-tab="overview" data-lead-scroll="#lead-qualify-section">
                    <i class="fas fa-headset"></i> Qualify
                </button>
                @else
                @if(!empty($showAiMatching))
                <button type="button" class="crm-lead-related-link" data-lead-tab="overview" data-lead-scroll="#ai-property-matching">
                    <i class="fas fa-robot"></i> {{ crm_label('ai_matching') }}
                </button>
                @endif
                <button type="button" class="crm-lead-related-link" data-lead-tab="overview" data-lead-scroll="#lead-activity-section">
                    <i class="fas fa-bolt"></i> Log activity
                </button>
                <button type="button" class="crm-lead-related-link" data-lead-tab="overview" data-lead-scroll="#lead-compose-section">
                    <i class="fas fa-envelope"></i> Message
                </button>
                @endif
            </nav>
        </aside>

        <div class="crm-lead-main">
            <div class="crm-lead-tab-bar" role="tablist">
                <button type="button" class="crm-lead-tab is-active" role="tab" aria-selected="true"
                    data-lead-tab="overview" id="lead-tab-btn-overview">Overview</button>
                <button type="button" class="crm-lead-tab" role="tab" aria-selected="false"
                    data-lead-tab="timeline" id="lead-tab-btn-timeline">Timeline</button>
            </div>

            <div class="crm-lead-tab-panel is-active" id="lead-tab-overview" role="tabpanel" aria-labelledby="lead-tab-btn-overview">
                <div class="crm-panel crm-lead-overview-panel mb-3">
                    @include('partials.lead-overview-fields', [
                        'lead' => $lead,
                        'isInDataPool' => $isInDataPool,
                    ])
                </div>

                @if($isInDataPool)
                <div class="crm-panel crm-data-qualify-panel mb-3 p-4" id="lead-qualify-section">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                        <div>
                            <h5 class="crm-lead-section-title mb-1">Qualify this data</h5>
                            <p class="text-muted small mb-0">Log each call and set status. When interested, manager can convert to a hot lead via Edit.</p>
                        </div>
                        @if(auth()->user()->canConvertLeads())
                        <button type="button" class="btn btn-sm btn-outline-primary js-lead-edit-drawer"
                            data-lead-id="{{ $lead->id }}" data-lead-name="{{ $lead->name }}">
                            <i class="fas fa-exchange-alt mr-1"></i> Convert to lead
                        </button>
                        @endif
                    </div>
                    @include('partials.lead-activities', [
                        'isAdmin' => $isAdmin,
                        'isInDataPool' => $isInDataPool,
                    ])
                </div>
                @else
                @if(!empty($showAiMatching))
                @include('partials.ai-property-matching', [
                    'aiPropertyMatches' => $aiPropertyMatches ?? [],
                    'aiPropertyRequirements' => $aiPropertyRequirements ?? ['has_criteria' => false],
                    'isAdmin' => $isAdmin,
                ])
                @endif
                <div class="row crm-lead-bottom-row mb-3">
                    <div class="col-lg-6 mb-3" id="lead-compose-section">
                        <div class="crm-panel crm-lead-side-panel h-100">
                            @include('partials.lead-contact-compose', [
                                'editRoute' => $editRoute,
                                'whatsappLogUrl' => $isAdmin
                                    ? route('all-leads.whatsapp.log', $lead->id)
                                    : route('leads.whatsapp.log', $lead->id),
                                'emailLogUrl' => $isAdmin
                                    ? route('all-leads.email.log', $lead->id)
                                    : route('leads.email.log', $lead->id),
                            ])
                        </div>
                    </div>
                    <div class="col-lg-6 mb-3" id="lead-activity-section">
                        <div class="crm-panel crm-lead-side-panel crm-lead-side-panel--activity h-100">
                            <div class="crm-lead-panel-head">
                                <h5 class="crm-lead-section-title mb-0">Log activity</h5>
                            </div>
                            @include('partials.lead-activities', [
                                'isAdmin' => $isAdmin,
                                'isInDataPool' => false,
                            ])
                        </div>
                    </div>
                </div>
                @endif

                @include('partials.lead-notes-attachments', ['lead' => $lead, 'isAdmin' => $isAdmin])
            </div>

            <div class="crm-lead-tab-panel" id="lead-tab-timeline" role="tabpanel" aria-labelledby="lead-tab-btn-timeline" hidden>
                @include('partials.lead-history-tree', [
                    'timelineByDate' => $timelineByDate,
                    'isAdmin' => $isAdmin,
                    'isInDataPool' => $isInDataPool,
                    'timelineMode' => true,
                ])
            </div>
        </div>
    </div>
</div>

@if(session('prompt_follow_up') && ! $isInDataPool)
<div class="crm-followup-prompt-backdrop" id="crmFollowupPrompt" role="dialog" aria-modal="true" aria-labelledby="crmFollowupPromptTitle">
    <div class="crm-followup-prompt">
        <div class="crm-followup-prompt-icon"><i class="fas fa-calendar-check"></i></div>
        <h5 id="crmFollowupPromptTitle">Schedule a follow-up?</h5>
        <p class="mb-0">Your call was saved. Do you want to add a follow-up for this lead?</p>
        <div class="crm-followup-prompt-actions">
            <button type="button" class="btn btn-light border" data-dismiss-followup-prompt>No, thanks</button>
            <button type="button" class="btn btn-primary" data-followup-prompt-yes>Yes, add follow-up</button>
        </div>
    </div>
</div>
@endif

@once
<script>
document.addEventListener('DOMContentLoaded', function () {
    var page = document.querySelector('.crm-lead-detail-page');
    if (!page) return;

    var tabButtons = page.querySelectorAll('[data-lead-tab]');
    var tabBarButtons = page.querySelectorAll('.crm-lead-tab-bar .crm-lead-tab');
    var panels = {
        overview: page.querySelector('#lead-tab-overview'),
        timeline: page.querySelector('#lead-tab-timeline'),
    };

    function setActiveTab(name, scrollTarget) {
        if (!panels[name]) return;

        tabBarButtons.forEach(function (btn) {
            var active = btn.getAttribute('data-lead-tab') === name;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-selected', active ? 'true' : 'false');
        });

        page.querySelectorAll('.crm-lead-related-link[data-lead-tab]').forEach(function (link) {
            var isTabLink = !link.hasAttribute('data-lead-scroll');
            if (isTabLink) {
                link.classList.toggle('is-active', link.getAttribute('data-lead-tab') === name);
            }
        });

        Object.keys(panels).forEach(function (key) {
            var panel = panels[key];
            var show = key === name;
            panel.classList.toggle('is-active', show);
            panel.hidden = !show;
        });

        if (scrollTarget) {
            requestAnimationFrame(function () {
                var el = typeof scrollTarget === 'string' ? page.querySelector(scrollTarget) : scrollTarget;
                if (el) {
                    el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        }
    }

    page.addEventListener('click', function (e) {
        var trigger = e.target.closest('[data-lead-tab]');
        if (!trigger || !page.contains(trigger)) return;

        var tab = trigger.getAttribute('data-lead-tab');
        var scroll = trigger.getAttribute('data-lead-scroll');
        setActiveTab(tab, scroll || null);

        if (scroll) {
            history.replaceState(null, '', scroll);
        } else if (tab === 'timeline') {
            history.replaceState(null, '', '#timeline');
        } else {
            history.replaceState(null, '', '#overview');
        }
    });

    function applyHash() {
        var hash = (window.location.hash || '').toLowerCase();
        if (hash === '#timeline') {
            setActiveTab('timeline');
            return;
        }
        if (hash === '#lead-documents' || hash === '#lead-notes-section' || hash === '#lead-attachments-section'
            || hash === '#lead-activity-section' || hash === '#lead-compose-section' || hash === '#lead-qualify-section'
            || hash === '#lead-followup-section' || hash === '#ai-property-matching') {
            setActiveTab('overview', hash);
            if (hash === '#lead-followup-section') {
                openFollowUpForm(false);
            }
            return;
        }
        if (hash === '#overview' || hash === '') {
            setActiveTab('overview');
            return;
        }
        setActiveTab('overview');
    }

    function openFollowUpForm(scroll) {
        if (scroll !== false) {
            setActiveTab('overview', '#lead-followup-section');
        }
        var block = page.querySelector('#lead-followup-section');
        if (block && block.tagName === 'DETAILS') {
            block.open = true;
        }
        var dateInput = page.querySelector('#lead-followup-form input[name="follow_up_date"]');
        if (dateInput && !dateInput.value) {
            var tomorrow = new Date();
            tomorrow.setDate(tomorrow.getDate() + 1);
            dateInput.value = tomorrow.toISOString().slice(0, 10);
        }
        if (dateInput) {
            setTimeout(function () { dateInput.focus(); }, 300);
        }
    }

    applyHash();
    window.addEventListener('hashchange', applyHash);

    page.querySelectorAll('.crm-hero-btn-whatsapp, .crm-hero-btn-email').forEach(function (btn) {
        btn.addEventListener('click', function () {
            setActiveTab('overview', '#lead-compose-section');
        });
    });

    var followupPrompt = document.getElementById('crmFollowupPrompt');
    if (followupPrompt) {
        followupPrompt.querySelector('[data-followup-prompt-yes]')?.addEventListener('click', function () {
            followupPrompt.remove();
            openFollowUpForm(true);
            history.replaceState(null, '', '#lead-followup-section');
        });
        followupPrompt.querySelector('[data-dismiss-followup-prompt]')?.addEventListener('click', function () {
            followupPrompt.remove();
        });
        followupPrompt.addEventListener('click', function (e) {
            if (e.target === followupPrompt) {
                followupPrompt.remove();
            }
        });
    }
});
</script>
@endonce

@include('partials.lead-edit-drawer', ['isAdmin' => $isAdmin])
