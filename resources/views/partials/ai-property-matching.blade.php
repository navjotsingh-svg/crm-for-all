@php
    $aiPropertyMatches = $aiPropertyMatches ?? [];
    $aiPropertyRequirements = $aiPropertyRequirements ?? ['has_criteria' => false];
    $isAdmin = $isAdmin ?? (auth()->user()->role === 'admin');
    $matcher = app(\App\Services\AiPropertyMatchingService::class);
    $budgetDisplay = $aiPropertyRequirements['budget']
        ? ($matcher->formatBudgetShort($aiPropertyRequirements['budget']) ?? $aiPropertyRequirements['budget'])
        : null;
@endphp

<div class="crm-panel crm-panel-elevated crm-ai-property-panel mb-3" id="ai-property-matching">
    <div class="crm-panel-header crm-ai-property-head">
        <div>
            <h5 class="mb-1">
                <span class="crm-ai-badge"><i class="fas fa-robot"></i> AI</span>
                {{ config('crm.labels.ai_matching', 'Product matching') }}
            </h5>
            <p class="crm-panel-sub mb-0">Searches your product catalog and ranks the best fits for this lead</p>
        </div>
        @if(count($aiPropertyMatches) > 0)
        <span class="badge badge-primary">{{ count($aiPropertyMatches) }} matches</span>
        @endif
    </div>

    <div class="crm-ai-property-lead-criteria">
        <p class="crm-ai-property-section-label">Lead</p>
        <div class="crm-ai-property-criteria-grid">
            <div class="crm-ai-property-criterion">
                <span class="label">Budget</span>
                <span class="value">{{ $budgetDisplay ?: '—' }}</span>
            </div>
            <div class="crm-ai-property-criterion">
                <span class="label">Location</span>
                <span class="value">{{ $aiPropertyRequirements['location'] ?: '—' }}</span>
            </div>
            <div class="crm-ai-property-criterion">
                <span class="label">Unit</span>
                <span class="value">{{ $aiPropertyRequirements['unit_type'] ?: '—' }}</span>
            </div>
            @if(!empty($aiPropertyRequirements['keywords']))
            <div class="crm-ai-property-criterion crm-ai-property-criterion--wide">
                <span class="label">Preference</span>
                <span class="value">{{ collect($aiPropertyRequirements['keywords'])->map(fn ($k) => 'Near '.Str::title($k))->implode(' · ') }}</span>
            </div>
            @endif
        </div>
    </div>

    <div class="crm-ai-property-results">
        <div class="crm-ai-property-insight-bar">
            <i class="fas fa-magic"></i>
            <span>
                @if(count($aiPropertyMatches) > 0)
                <strong>AI found {{ count($aiPropertyMatches) }} propert{{ count($aiPropertyMatches) === 1 ? 'y' : 'ies' }}</strong>
                matching this lead's requirements.
                @elseif(!($aiPropertyRequirements['has_criteria'] ?? false))
                Add budget, location, or property type on this lead to enable matching.
                @else
                <strong>No strong matches yet.</strong> Add more projects or update lead details (budget, city, BHK).
                @endif
            </span>
        </div>

        @forelse($aiPropertyMatches as $match)
        @php
            $project = $match['project'];
            $score = (int) ($match['score'] ?? 0);
        @endphp
        <article class="crm-ai-property-card">
            <div class="crm-ai-property-card-main">
                @if($project->heroImageUrl())
                <img src="{{ $project->heroImageUrl() }}" alt="" class="crm-ai-property-thumb">
                @else
                <div class="crm-ai-property-thumb crm-ai-property-thumb--empty"><i class="fas fa-building"></i></div>
                @endif
                <div class="crm-ai-property-card-body">
                    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                        <div>
                            <h6 class="crm-ai-property-name mb-0">{{ $project->name }}</h6>
                            @if($project->builder_name)
                            <p class="crm-ai-property-builder mb-0">{{ $project->builder_name }}</p>
                            @endif
                        </div>
                        <div class="text-right">
                            <span class="crm-ai-property-score" title="{{ $match['match_label'] }}">{{ $score }}%</span>
                            <span class="crm-ai-property-score-label">{{ $match['match_label'] }}</span>
                        </div>
                    </div>
                    <p class="crm-ai-property-location mb-1">
                        <i class="fas fa-map-marker-alt text-muted mr-1"></i>{{ $project->locationDisplay() }}
                    </p>
                    <div class="crm-ai-property-specs">
                        @if($project->unit_types)
                        <span>{{ $project->unitTypesDisplay() }}</span>
                        @endif
                        @if($project->priceRangeDisplay())
                        <span>{{ $project->priceRangeDisplay() }}</span>
                        @endif
                        @if($project->possessionLabel())
                        <span>{{ $project->possessionLabel() }}</span>
                        @endif
                    </div>
                    @if(!empty($match['reasons']))
                    <div class="crm-ai-property-reasons">
                        @foreach($match['reasons'] as $reason)
                        <span class="badge badge-light border">{{ $reason }}</span>
                        @endforeach
                    </div>
                    @endif
                    <p class="crm-ai-property-insight small text-muted mb-0">{{ $match['insight'] }}</p>
                </div>
            </div>
            <div class="crm-ai-property-actions">
                @if($isAdmin)
                <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-building mr-1"></i> View project
                </a>
                @endif
                @if($project->isPubliclyVisible())
                <a href="{{ $project->publicUrl() }}" target="_blank" rel="noopener" class="btn btn-sm {{ $isAdmin ? 'btn-outline-secondary' : 'btn-primary' }}">
                    <i class="fas fa-external-link-alt mr-1"></i> {{ $isAdmin ? 'Share link' : 'View property' }}
                </a>
                @elseif(! $isAdmin)
                <span class="small text-muted">Ask admin for property details</span>
                @endif
            </div>
        </article>
        @empty
        @if($aiPropertyRequirements['has_criteria'] ?? false)
        <div class="crm-ai-property-empty">
            <i class="fas fa-search"></i>
            <p class="mb-0">No projects scored above the match threshold.@if($isAdmin) Try broadening the lead budget or adding projects in <a href="{{ route('projects.index') }}">Projects</a>.@else Ask your manager to add matching inventory.@endif</p>
        </div>
        @endif
        @endforelse
    </div>
</div>

<style>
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
.crm-ai-property-panel .crm-ai-property-head {
    align-items: flex-start;
    gap: 0.75rem;
}
.crm-ai-property-lead-criteria {
    padding: 0 1.25rem 1rem;
    border-bottom: 1px solid #f1f5f9;
}
.crm-ai-property-section-label {
    font-size: 0.65rem;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #94a3b8;
    font-weight: 800;
    margin: 0 0 0.5rem;
}
.crm-ai-property-criteria-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 0.65rem 1rem;
}
.crm-ai-property-criterion--wide { grid-column: 1 / -1; }
.crm-ai-property-criterion .label {
    display: block;
    font-size: 0.68rem;
    color: #94a3b8;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}
.crm-ai-property-criterion .value {
    font-size: 0.92rem;
    font-weight: 700;
    color: #0f172a;
}
.crm-ai-property-results { padding: 1rem 1.25rem 1.15rem; }
.crm-ai-property-insight-bar {
    display: flex;
    gap: 0.6rem;
    align-items: flex-start;
    background: linear-gradient(90deg, #eef2ff 0%, #f8fafc 100%);
    border: 1px solid #e0e7ff;
    border-radius: 12px;
    padding: 0.75rem 0.9rem;
    margin-bottom: 1rem;
    font-size: 0.84rem;
    color: #475569;
    line-height: 1.45;
}
.crm-ai-property-insight-bar i { color: #6366f1; margin-top: 0.15rem; }
.crm-ai-property-card {
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 1rem;
    background: #fff;
    margin-bottom: 0.85rem;
}
.crm-ai-property-card:last-child { margin-bottom: 0; }
.crm-ai-property-card-main {
    display: flex;
    gap: 0.85rem;
}
.crm-ai-property-thumb {
    width: 72px;
    height: 72px;
    border-radius: 12px;
    object-fit: cover;
    flex-shrink: 0;
}
.crm-ai-property-thumb--empty {
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f1f5f9;
    color: #94a3b8;
    font-size: 1.25rem;
}
.crm-ai-property-card-body { flex: 1; min-width: 0; }
.crm-ai-property-name { font-weight: 800; color: #0f172a; }
.crm-ai-property-builder { font-size: 0.78rem; color: #64748b; }
.crm-ai-property-score {
    display: block;
    font-size: 1.1rem;
    font-weight: 800;
    color: #6366f1;
    line-height: 1.1;
}
.crm-ai-property-score-label {
    font-size: 0.68rem;
    color: #64748b;
    font-weight: 600;
}
.crm-ai-property-location { font-size: 0.82rem; color: #475569; }
.crm-ai-property-specs {
    display: flex;
    flex-wrap: wrap;
    gap: 0.35rem 0.75rem;
    font-size: 0.78rem;
    color: #334155;
    margin-bottom: 0.5rem;
}
.crm-ai-property-reasons {
    display: flex;
    flex-wrap: wrap;
    gap: 0.35rem;
    margin-bottom: 0.45rem;
}
.crm-ai-property-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
    margin-top: 0.75rem;
    padding-top: 0.75rem;
    border-top: 1px solid #f1f5f9;
}
.crm-ai-property-empty {
    text-align: center;
    padding: 1.5rem 0.5rem;
    color: #64748b;
    font-size: 0.88rem;
}
.crm-ai-property-empty i {
    font-size: 1.5rem;
    color: #cbd5e1;
    margin-bottom: 0.5rem;
}
@media (max-width: 575.98px) {
    .crm-ai-property-criteria-grid { grid-template-columns: 1fr 1fr; }
    .crm-ai-property-card-main { flex-direction: column; }
    .crm-ai-property-thumb { width: 100%; height: 120px; }
}
</style>
