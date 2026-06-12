@extends('adminlte::page')

@section('title', 'Platform Dashboard')

@section('content')
@php
    $inactiveTenants = max(0, ($stats['tenants'] ?? 0) - ($stats['active_tenants'] ?? 0));
    $subscriptionTotal = max(1, $subscriptionBreakdown->sum('total'));
    $subscriptionTone = fn (string $status) => match ($status) {
        'active' => 'tone-active',
        'trialing' => 'tone-trial',
        'past_due' => 'tone-warning',
        'cancelled' => 'tone-muted',
        default => 'tone-default',
    };
    $subscriptionLabel = fn (string $status) => match ($status) {
        'active' => 'Active',
        'trialing' => 'Trial',
        'past_due' => 'Past due',
        'cancelled' => 'Cancelled',
        default => ucfirst(str_replace('_', ' ', $status)),
    };
@endphp
<div class="crm-dash crm-superadmin-dash">

    <div class="crm-dash-hero crm-sa-hero">
        <div class="hero-inner d-flex flex-wrap justify-content-between align-items-start gap-3">
            <div>
                <span class="crm-hero-badge"><i class="fas fa-shield-alt mr-1"></i> Platform control</span>
                <h2>Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 17 ? 'afternoon' : 'evening') }}, {{ auth()->user()->name }}</h2>
                <p class="mb-0">SaaS health at a glance — tenants, users, and leads across the entire network.</p>
                <div class="crm-hero-kpis mt-3">
                    <span><strong>{{ number_format($stats['tenants']) }}</strong> agencies</span>
                    <span><strong>{{ number_format($stats['active_tenants']) }}</strong> active</span>
                    <span><strong>{{ number_format($stats['leads']) }}</strong> platform leads</span>
                    @if(($stats['tenants_this_month'] ?? 0) > 0)
                    <span><i class="fas fa-arrow-up mr-1"></i><strong>{{ $stats['tenants_this_month'] }}</strong> new this month</span>
                    @endif
                </div>
                <div class="mt-3 d-flex flex-wrap crm-hero-actions">
                    <a href="{{ route('superadmin.tenants.index') }}" class="crm-quick-btn"><i class="fas fa-building"></i> All tenants</a>
                    <a href="{{ route('superadmin.plans.index') }}" class="crm-quick-btn"><i class="fas fa-layer-group"></i> Plans</a>
                    <a href="{{ route('superadmin.billing.index') }}" class="crm-quick-btn"><i class="fas fa-receipt"></i> Billing</a>
                </div>
            </div>
            <div class="crm-dash-date text-right">
                <i class="fas fa-calendar-alt mr-1"></i>
                {{ now()->format('l') }}<br>
                <strong>{{ now()->format('d M Y') }}</strong>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('superadmin.tenants.index') }}" class="crm-stat-card crm-gradient-indigo d-block h-100">
                <span class="stat-glow"></span>
                <div>
                    <div class="stat-label">Total tenants</div>
                    <p class="stat-value">{{ number_format($stats['tenants']) }}</p>
                    <div class="stat-sub">{{ $stats['tenants_this_month'] }} onboarded this month</div>
                </div>
                <i class="fas fa-building stat-icon"></i>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <a href="{{ route('superadmin.tenants.index') }}" class="crm-stat-card crm-gradient-emerald d-block h-100">
                <span class="stat-glow"></span>
                <div>
                    <div class="stat-label">Active tenants</div>
                    <p class="stat-value">{{ number_format($stats['active_tenants']) }}</p>
                    <div class="stat-sub">{{ $inactiveTenants }} inactive</div>
                </div>
                <i class="fas fa-check-circle stat-icon"></i>
            </a>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="crm-stat-card crm-gradient-amber h-100">
                <span class="stat-glow"></span>
                <div>
                    <div class="stat-label">Platform users</div>
                    <p class="stat-value">{{ number_format($stats['users']) }}</p>
                    <div class="stat-sub">{{ $stats['admins'] }} admins · {{ $stats['staff'] }} agents</div>
                </div>
                <i class="fas fa-users stat-icon"></i>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="crm-stat-card crm-gradient-rose h-100">
                <span class="stat-glow"></span>
                <div>
                    <div class="stat-label">Total leads</div>
                    <p class="stat-value">{{ number_format($stats['leads']) }}</p>
                    <div class="stat-sub">All agencies combined</div>
                </div>
                <i class="fas fa-address-book stat-icon"></i>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="crm-stat-card crm-gradient-violet h-100">
                <span class="stat-glow"></span>
                <div>
                    <div class="stat-label">Billing plans</div>
                    <p class="stat-value">{{ number_format($stats['plans']) }}</p>
                    <div class="stat-sub"><a href="{{ route('superadmin.plans.index') }}" class="text-white" style="opacity:0.9;text-decoration:underline;">Manage plans</a></div>
                </div>
                <i class="fas fa-layer-group stat-icon"></i>
            </div>
        </div>
        <div class="col-md-4">
            <div class="crm-stat-card crm-gradient-slate h-100">
                <span class="stat-glow"></span>
                <div>
                    <div class="stat-label">Channel partners</div>
                    <p class="stat-value">{{ number_format($stats['organizations']) }}</p>
                    <div class="stat-sub">Organizations on platform</div>
                </div>
                <i class="fas fa-handshake stat-icon"></i>
            </div>
        </div>
        <div class="col-md-4">
            <div class="crm-sa-highlight h-100">
                <div class="crm-sa-highlight-icon"><i class="fas fa-chart-line"></i></div>
                <div>
                    <div class="crm-sa-highlight-label">Activation rate</div>
                    <p class="crm-sa-highlight-value mb-0">
                        @if(($stats['tenants'] ?? 0) > 0)
                            {{ round(($stats['active_tenants'] / $stats['tenants']) * 100) }}%
                        @else
                            —
                        @endif
                    </p>
                    <p class="crm-sa-highlight-sub mb-0">Tenants marked active</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-xl-8 mb-3 mb-xl-0">
            <div class="crm-panel crm-panel-elevated h-100">
                <div class="crm-panel-header">
                    <div>
                        <h5><i class="fas fa-clock text-primary mr-2"></i>Recent tenants</h5>
                        <p class="crm-panel-sub mb-0">Latest agencies onboarded to the platform</p>
                    </div>
                    <a href="{{ route('superadmin.tenants.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">View all</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 crm-sa-table">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Agency</th>
                                <th>Plan</th>
                                <th>Users</th>
                                <th>Leads</th>
                                <th>Status</th>
                                <th>Joined</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($recentTenants as $tenant)
                        <tr>
                            <td class="ps-4">
                                <span class="fw-semibold text-dark">{{ $tenant->name }}</span>
                                @if($tenant->email)
                                <br><small class="text-muted">{{ $tenant->email }}</small>
                                @endif
                            </td>
                            <td>
                                <span class="badge badge-light border text-dark">{{ $tenant->plan?->name ?? '—' }}</span>
                            </td>
                            <td><span class="crm-sa-metric-pill"><i class="fas fa-users"></i> {{ $tenant->users_count }}</span></td>
                            <td><span class="crm-sa-metric-pill crm-sa-metric-leads"><i class="fas fa-address-book"></i> {{ number_format($tenant->leads_count) }}</span></td>
                            <td>
                                @if($tenant->subscription_status === 'active')
                                <span class="badge badge-success">Active</span>
                                @elseif($tenant->subscription_status === 'trialing')
                                <span class="badge badge-warning">Trial</span>
                                @elseif($tenant->subscription_status === 'past_due')
                                <span class="badge badge-danger">Past due</span>
                                @else
                                <span class="badge badge-secondary">{{ ucfirst($tenant->subscription_status ?? '—') }}</span>
                                @endif
                                @if(!$tenant->is_active)
                                <span class="badge badge-light border text-muted ml-1">Off</span>
                                @endif
                            </td>
                            <td class="text-muted small text-nowrap">{{ $tenant->created_at?->format('M d, Y') }}</td>
                            <td class="text-end pe-4 text-nowrap">
                                <a href="{{ route('superadmin.tenants.show', $tenant) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">View</a>
                                <a href="{{ route('superadmin.tenants.edit', $tenant) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Edit</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="crm-empty-state">
                                    <i class="fas fa-building d-block"></i>
                                    <p class="mb-2">No tenants yet</p>
                                    <span class="text-muted small">Agencies will appear here when they sign up.</span>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="crm-panel crm-panel-elevated mb-3">
                <div class="crm-panel-header">
                    <div>
                        <h5><i class="fas fa-signal text-success mr-2"></i>Subscriptions</h5>
                        <p class="crm-panel-sub mb-0">By billing status</p>
                    </div>
                </div>
                <div class="p-3 px-4">
                    @forelse($subscriptionBreakdown as $row)
                    @php
                        $pct = round(($row->total / $subscriptionTotal) * 100);
                        $tone = $subscriptionTone($row->subscription_status ?? '');
                    @endphp
                    <div class="crm-sa-bar-row">
                        <div class="crm-sa-bar-meta">
                            <span class="crm-sa-bar-label">
                                <span class="crm-sa-bar-dot {{ $tone }}"></span>
                                {{ $subscriptionLabel($row->subscription_status ?? 'unknown') }}
                            </span>
                            <span class="crm-sa-bar-count">{{ number_format($row->total) }}</span>
                        </div>
                        <div class="crm-sa-bar-track">
                            <span class="crm-sa-bar-fill {{ $tone }}" style="width: {{ max($row->total > 0 ? 6 : 0, $pct) }}%"></span>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted small text-center py-3 mb-0">No subscription data yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="crm-panel crm-panel-elevated">
                <div class="crm-panel-header">
                    <div>
                        <h5><i class="fas fa-tags text-info mr-2"></i>Plans in use</h5>
                        <p class="crm-panel-sub mb-0">Tenants per plan</p>
                    </div>
                    <a href="{{ route('superadmin.plans.index') }}" class="btn btn-sm btn-outline-info rounded-pill">Plans</a>
                </div>
                <div class="p-3">
                    <ul class="crm-sa-plan-list mb-0">
                        @forelse($plansByUsage as $plan)
                        <li class="crm-sa-plan-item">
                            <span class="crm-sa-plan-name">{{ $plan->name }}</span>
                            <span class="crm-sa-plan-count">{{ $plan->companies_count }} {{ Str::plural('tenant', $plan->companies_count) }}</span>
                        </li>
                        @empty
                        <li class="text-muted small text-center py-3">No plans configured.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

</div>
@stop

@section('css')
@include('partials.dashboard-styles')
@include('partials.admin-dashboard-styles')
<style>
.crm-superadmin-dash .crm-sa-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 40%, #334155 100%);
    box-shadow: 0 20px 60px rgba(15, 23, 42, 0.45);
}

.crm-superadmin-dash .crm-stat-card .stat-sub {
    font-size: 0.72rem;
    opacity: 0.88;
    margin-top: 0.35rem;
    font-weight: 500;
}

.crm-sa-highlight {
    background: #fff;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 24px rgba(15, 23, 42, 0.06);
    padding: 1.35rem 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    min-height: 120px;
}

.crm-sa-highlight-icon {
    width: 56px;
    height: 56px;
    border-radius: 16px;
    background: linear-gradient(145deg, #0ea5e9, #2563eb);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    flex-shrink: 0;
}

.crm-sa-highlight-label {
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #64748b;
    font-weight: 600;
}

.crm-sa-highlight-value {
    font-size: 2rem;
    font-weight: 800;
    color: #1e293b;
    line-height: 1.1;
}

.crm-sa-highlight-sub {
    font-size: 0.8rem;
    color: #94a3b8;
    margin-top: 0.2rem;
}

.crm-sa-table thead th {
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #64748b;
    font-weight: 700;
    border-bottom: 1px solid #e2e8f0;
}

.crm-sa-table tbody td {
    padding-top: 0.85rem;
    padding-bottom: 0.85rem;
    border-color: #f1f5f9;
    vertical-align: middle;
}

.crm-sa-metric-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    font-size: 0.8rem;
    font-weight: 600;
    color: #475569;
    background: #f1f5f9;
    padding: 0.25rem 0.55rem;
    border-radius: 8px;
}

.crm-sa-metric-pill.crm-sa-metric-leads {
    background: #eff6ff;
    color: #1d4ed8;
}

.crm-sa-bar-row {
    margin-bottom: 0.85rem;
}

.crm-sa-bar-row:last-child {
    margin-bottom: 0;
}

.crm-sa-bar-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 0.35rem;
    font-size: 0.85rem;
}

.crm-sa-bar-label {
    display: inline-flex;
    align-items: center;
    gap: 0.45rem;
    font-weight: 600;
    color: #334155;
}

.crm-sa-bar-count {
    font-weight: 700;
    color: #1e293b;
}

.crm-sa-bar-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    flex-shrink: 0;
}

.crm-sa-bar-dot.tone-active { background: #22c55e; }
.crm-sa-bar-dot.tone-trial { background: #f59e0b; }
.crm-sa-bar-dot.tone-warning { background: #ef4444; }
.crm-sa-bar-dot.tone-muted { background: #94a3b8; }
.crm-sa-bar-dot.tone-default { background: #64748b; }

.crm-sa-bar-track {
    height: 8px;
    background: #f1f5f9;
    border-radius: 50px;
    overflow: hidden;
}

.crm-sa-bar-fill {
    display: block;
    height: 100%;
    border-radius: 50px;
    transition: width 0.4s ease;
}

.crm-sa-bar-fill.tone-active { background: linear-gradient(90deg, #22c55e, #4ade80); }
.crm-sa-bar-fill.tone-trial { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
.crm-sa-bar-fill.tone-warning { background: linear-gradient(90deg, #ef4444, #f87171); }
.crm-sa-bar-fill.tone-muted { background: linear-gradient(90deg, #94a3b8, #cbd5e1); }
.crm-sa-bar-fill.tone-default { background: linear-gradient(90deg, #64748b, #94a3b8); }

.crm-sa-plan-list {
    list-style: none;
    padding: 0;
    margin: 0;
}

.crm-sa-plan-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 0.75rem;
    padding: 0.65rem 0;
    border-bottom: 1px solid #f1f5f9;
}

.crm-sa-plan-item:last-child {
    border-bottom: none;
}

.crm-sa-plan-name {
    font-weight: 600;
    color: #1e293b;
    font-size: 0.9rem;
}

.crm-sa-plan-count {
    font-size: 0.8rem;
    font-weight: 600;
    color: #64748b;
    background: #f8fafc;
    padding: 0.2rem 0.55rem;
    border-radius: 8px;
}
</style>
@stop
