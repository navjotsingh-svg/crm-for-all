@extends('adminlte::page')

@section('title', 'Billing & Revenue')

@section('content_header') @stop

@section('content')
@include('partials.master-page-styles')

@php
    $statusTone = fn (string $s) => match ($s) {
        'paid' => 'crm-bill-paid',
        'pending' => 'crm-bill-pending',
        'failed' => 'crm-bill-failed',
        default => 'crm-bill-default',
    };
    $statusLabel = fn (string $s) => match ($s) {
        'paid' => 'Paid',
        'pending' => 'Pending',
        'failed' => 'Failed',
        default => ucfirst($s),
    };
    $cycleLabel = fn (?string $c) => $c === 'yearly' ? 'Yearly' : 'Monthly';
@endphp

<style>
.crm-billing-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 40%, #334155 100%);
    border-radius: 20px;
    padding: 1.75rem 2rem;
    color: #fff;
    margin-bottom: 1.25rem;
    position: relative;
    overflow: hidden;
    box-shadow: 0 20px 50px rgba(15, 23, 42, 0.35);
}
.crm-billing-hero::before {
    content: '';
    position: absolute;
    width: 320px;
    height: 320px;
    background: radial-gradient(circle, rgba(201, 162, 39, 0.22) 0%, transparent 68%);
    top: -120px;
    right: -40px;
    border-radius: 50%;
}
.crm-billing-hero::after {
    content: '';
    position: absolute;
    width: 180px;
    height: 180px;
    background: radial-gradient(circle, rgba(59, 130, 246, 0.15) 0%, transparent 70%);
    bottom: -60px;
    left: 10%;
    border-radius: 50%;
}
.crm-billing-hero .hero-inner { position: relative; z-index: 1; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-start; gap: 1rem; }
.crm-billing-hero h1 { font-size: 1.55rem; font-weight: 800; margin: 0 0 0.35rem; color: #fff; }
.crm-billing-hero .hero-sub { opacity: 0.82; font-size: 0.92rem; margin: 0; max-width: 520px; }
.crm-billing-hero .hero-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    background: rgba(201, 162, 39, 0.2);
    border: 1px solid rgba(201, 162, 39, 0.45);
    color: #f5d77a;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    padding: 0.3rem 0.75rem;
    border-radius: 50px;
    margin-bottom: 0.65rem;
}
.crm-billing-kpi-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 0.85rem; margin-bottom: 1.25rem; }
@media (max-width: 1199px) { .crm-billing-kpi-row { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 575px) { .crm-billing-kpi-row { grid-template-columns: 1fr; } }
.crm-billing-kpi {
    background: #fff;
    border-radius: 16px;
    padding: 1.1rem 1.2rem;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 18px rgba(15, 23, 42, 0.05);
    position: relative;
    overflow: hidden;
}
.crm-billing-kpi::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: var(--kpi-accent, #3b82f6);
}
.crm-billing-kpi.kpi-gold { --kpi-accent: #c9a227; }
.crm-billing-kpi.kpi-emerald { --kpi-accent: #10b981; }
.crm-billing-kpi.kpi-blue { --kpi-accent: #3b82f6; }
.crm-billing-kpi.kpi-violet { --kpi-accent: #8b5cf6; }
.crm-billing-kpi .kpi-label { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; font-weight: 700; margin-bottom: 0.35rem; }
.crm-billing-kpi .kpi-value { font-size: 1.65rem; font-weight: 800; color: #0f172a; line-height: 1.15; }
.crm-billing-kpi .kpi-sub { font-size: 0.78rem; color: #94a3b8; margin-top: 0.35rem; }
.crm-billing-kpi .kpi-icon {
    position: absolute;
    right: 1rem;
    top: 50%;
    transform: translateY(-50%);
    font-size: 2rem;
    opacity: 0.08;
    color: #0f172a;
}
.crm-bill-status {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.32rem 0.7rem;
    border-radius: 50px;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.03em;
}
.crm-bill-paid { background: #dcfce7; color: #166534; }
.crm-bill-pending { background: #fef3c7; color: #92400e; }
.crm-bill-failed { background: #fee2e2; color: #991b1b; }
.crm-bill-default { background: #f1f5f9; color: #475569; }
.crm-bill-amount { font-weight: 800; color: #0f172a; font-size: 0.95rem; }
.crm-bill-ref {
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 0.72rem;
    color: #64748b;
    background: #f8fafc;
    padding: 0.2rem 0.45rem;
    border-radius: 6px;
    border: 1px solid #e2e8f0;
}
.crm-bill-cycle {
    font-size: 0.72rem;
    font-weight: 600;
    color: #475569;
    background: #f1f5f9;
    padding: 0.25rem 0.55rem;
    border-radius: 6px;
}
.crm-bill-plan-bar { margin-bottom: 0.85rem; }
.crm-bill-plan-bar:last-child { margin-bottom: 0; }
.crm-bill-plan-meta { display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.35rem; font-size: 0.82rem; }
.crm-bill-plan-meta strong { color: #1e293b; }
.crm-bill-plan-meta span { color: #64748b; font-weight: 600; }
.crm-bill-plan-track { height: 8px; background: #f1f5f9; border-radius: 50px; overflow: hidden; }
.crm-bill-plan-fill { height: 100%; border-radius: 50px; background: linear-gradient(90deg, #c9a227, #e8c547); }
.crm-bill-side-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 2px 16px rgba(15, 23, 42, 0.05);
    margin-bottom: 1rem;
    overflow: hidden;
}
.crm-bill-side-head {
    padding: 1rem 1.2rem;
    border-bottom: 1px solid #f1f5f9;
    background: #fafbfc;
}
.crm-bill-side-head h5 { margin: 0; font-size: 0.95rem; font-weight: 700; color: #1e293b; }
.crm-bill-side-head p { margin: 0.15rem 0 0; font-size: 0.78rem; color: #64748b; }
.crm-bill-side-body { padding: 1rem 1.2rem; }
.crm-bill-mini-stats { display: grid; grid-template-columns: repeat(3, 1fr); gap: 0.5rem; }
.crm-bill-mini-stat {
    text-align: center;
    padding: 0.65rem 0.4rem;
    background: #f8fafc;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
}
.crm-bill-mini-stat .n { font-size: 1.25rem; font-weight: 800; line-height: 1.2; }
.crm-bill-mini-stat .l { font-size: 0.65rem; text-transform: uppercase; letter-spacing: 0.04em; color: #64748b; font-weight: 600; margin-top: 0.15rem; }
.crm-bill-company { font-weight: 600; color: #1e293b; }
.crm-bill-company-sub { font-size: 0.78rem; color: #94a3b8; }
.crm-bill-empty { text-align: center; padding: 3rem 1.5rem; color: #94a3b8; }
.crm-bill-empty i { font-size: 2.5rem; opacity: 0.35; margin-bottom: 0.75rem; display: block; }

.crm-billing-layout .crm-billing-main,
.crm-billing-layout .crm-billing-aside {
    min-width: 0;
}
.crm-billing-layout .crm-billing-aside {
    margin-top: 0;
}
@media (min-width: 1200px) {
    .crm-billing-layout .crm-billing-aside {
        position: sticky;
        top: 1rem;
        align-self: flex-start;
    }
}
.crm-billing-filters .crm-billing-filter-grid {
    display: grid;
    grid-template-columns: repeat(6, minmax(0, 1fr));
    gap: 0.75rem;
    align-items: end;
}
.crm-billing-filters .crm-billing-filter-actions {
    display: flex;
    gap: 0.5rem;
}
.crm-billing-filters .crm-billing-filter-actions .btn {
    flex: 1 1 auto;
    min-width: 42px;
}
@media (max-width: 1199px) {
    .crm-billing-filters .crm-billing-filter-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
}
@media (max-width: 767px) {
    .crm-billing-filters .crm-billing-filter-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}
@media (max-width: 479px) {
    .crm-billing-filters .crm-billing-filter-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="crm-master-wrap">
    <div class="crm-billing-hero">
        <div class="hero-inner">
            <div>
                <span class="hero-badge"><i class="fas fa-bolt"></i> Razorpay revenue</span>
                <h1><i class="fas fa-receipt mr-2" style="opacity:0.9;"></i>Billing &amp; revenue</h1>
                <p class="hero-sub">Platform-wide payment history, subscription revenue, and plan performance across all agencies.</p>
            </div>
            <div class="d-flex flex-wrap gap-2 align-items-center">
                <a href="{{ route('superadmin.plans.index') }}" class="btn btn-hero btn-hero-outline" style="background:transparent;border:1px solid rgba(255,255,255,0.35);color:#fff!important;">
                    <i class="fas fa-tags mr-1"></i> Staff packages
                </a>
                <a href="{{ route('superadmin.tenants.index') }}" class="btn btn-hero" style="background:rgba(255,255,255,0.95);color:#0f172a!important;">
                    <i class="fas fa-building mr-1"></i> Tenants
                </a>
            </div>
        </div>
    </div>

    <div class="crm-billing-kpi-row">
        <div class="crm-billing-kpi kpi-gold">
            <i class="fas fa-rupee-sign kpi-icon"></i>
            <div class="kpi-label">Total revenue</div>
            <div class="kpi-value">{{ inr($stats['total_revenue']) }}</div>
            <div class="kpi-sub">{{ number_format($stats['paid_count']) }} successful payments</div>
        </div>
        <div class="crm-billing-kpi kpi-emerald">
            <i class="fas fa-calendar-check kpi-icon"></i>
            <div class="kpi-label">This month</div>
            <div class="kpi-value">{{ inr($stats['revenue_month']) }}</div>
            <div class="kpi-sub">{{ now()->format('F Y') }}</div>
        </div>
        <div class="crm-billing-kpi kpi-blue">
            <i class="fas fa-chart-line kpi-icon"></i>
            <div class="kpi-label">This year</div>
            <div class="kpi-value">{{ inr($stats['revenue_year']) }}</div>
            <div class="kpi-sub">Avg {{ inr($stats['avg_transaction']) }} / payment</div>
        </div>
        <div class="crm-billing-kpi kpi-violet">
            <i class="fas fa-hourglass-half kpi-icon"></i>
            <div class="kpi-label">In flight</div>
            <div class="kpi-value">{{ number_format($stats['pending_count'] + $stats['failed_count']) }}</div>
            <div class="kpi-sub">{{ $stats['pending_count'] }} pending · {{ $stats['failed_count'] }} failed</div>
        </div>
    </div>

    <form method="GET" action="{{ route('superadmin.billing.index') }}" class="crm-master-filter crm-billing-filters">
        <div class="crm-billing-filter-grid">
            <div>
                <label class="filter-label">Search agency</label>
                <input type="text" name="q" class="form-control" value="{{ $filters['q'] }}" placeholder="Company name or email">
            </div>
            <div>
                <label class="filter-label">Status</label>
                <select name="status" class="custom-select form-control">
                    <option value="">All statuses</option>
                    <option value="paid" @selected($filters['status'] === 'paid')>Paid</option>
                    <option value="pending" @selected($filters['status'] === 'pending')>Pending</option>
                    <option value="failed" @selected($filters['status'] === 'failed')>Failed</option>
                </select>
            </div>
            <div>
                <label class="filter-label">Plan</label>
                <select name="plan_id" class="custom-select form-control">
                    <option value="">All plans</option>
                    @foreach($plans as $plan)
                    <option value="{{ $plan->id }}" @selected($filters['plan_id'] == $plan->id)>{{ $plan->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="filter-label">From</label>
                <input type="date" name="from" class="form-control" value="{{ $filters['from'] }}">
            </div>
            <div>
                <label class="filter-label">To</label>
                <input type="date" name="to" class="form-control" value="{{ $filters['to'] }}">
            </div>
            <div class="crm-billing-filter-actions">
                <button type="submit" class="btn btn-primary btn-filter"><i class="fas fa-filter mr-1"></i> Filter</button>
                <a href="{{ route('superadmin.billing.index') }}" class="btn btn-outline-secondary btn-filter" title="Clear filters"><i class="fas fa-times"></i></a>
            </div>
        </div>
    </form>

    <div class="row crm-billing-layout">
        <div class="col-xl-8 crm-billing-main">
            <div class="crm-master-table-wrap">
                <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2" style="background:#fafbfc;">
                    <div>
                        <strong style="font-size:0.95rem;color:#1e293b;">Payment history</strong>
                        @if($filters['status'] || $filters['plan_id'] || $filters['q'] || $filters['from'] || $filters['to'])
                        <span class="text-muted small ml-2">· filtered</span>
                        @if($stats['filtered_total'] > 0)
                        <span class="text-success small ml-1">({{ inr($stats['filtered_total']) }} paid)</span>
                        @endif
                        @endif
                    </div>
                    <span class="text-muted small">{{ $payments->total() }} {{ Str::plural('record', $payments->total()) }}</span>
                </div>
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Agency</th>
                                <th>Type</th>
                                <th>Plan</th>
                                <th>Amount</th>
                                <th>Cycle</th>
                                <th>Status</th>
                                <th>Reference</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payments as $payment)
                            <tr>
                                <td class="text-nowrap">
                                    <div style="font-weight:600;color:#334155;">{{ ($payment->paid_at ?? $payment->created_at)?->format('M d, Y') }}</div>
                                    <div class="text-muted" style="font-size:0.75rem;">{{ ($payment->paid_at ?? $payment->created_at)?->format('h:i A') }}</div>
                                </td>
                                <td>
                                    @if($payment->company)
                                    <div class="crm-bill-company">{{ $payment->company->name }}</div>
                                    @if($payment->user)
                                    <div class="crm-bill-company-sub">by {{ $payment->user->name }}</div>
                                    @endif
                                    @else
                                    <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if(($payment->payment_type ?? 'plan_subscription') === 'extra_seat')
                                    <span class="crm-bill-cycle">Extra seat{{ ($payment->seats_purchased ?? 1) > 1 ? 's ×'.$payment->seats_purchased : '' }}</span>
                                    @else
                                    <span class="crm-bill-cycle">Plan</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $payment->plan?->name ?? '—' }}</strong>
                                    @if($payment->plan)
                                    <div class="text-muted" style="font-size:0.75rem;">{{ $payment->plan->staffLimitLabel() }}</div>
                                    @endif
                                </td>
                                <td><span class="crm-bill-amount">{{ inr($payment->amount) }}</span></td>
                                <td><span class="crm-bill-cycle">{{ $cycleLabel($payment->billing_cycle) }}</span></td>
                                <td>
                                    <span class="crm-bill-status {{ $statusTone($payment->status) }}">
                                        @if($payment->status === 'paid')<i class="fas fa-check-circle"></i>@endif
                                        @if($payment->status === 'pending')<i class="fas fa-clock"></i>@endif
                                        @if($payment->status === 'failed')<i class="fas fa-times-circle"></i>@endif
                                        {{ $statusLabel($payment->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if($payment->razorpay_payment_id)
                                    <span class="crm-bill-ref" title="{{ $payment->razorpay_payment_id }}">{{ Str::limit($payment->razorpay_payment_id, 18) }}</span>
                                    @else
                                    <span class="crm-bill-ref text-muted" title="{{ $payment->razorpay_order_id }}">order {{ Str::limit($payment->razorpay_order_id, 14) }}</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8">
                                    <div class="crm-bill-empty">
                                        <i class="fas fa-receipt"></i>
                                        <p class="mb-1 font-weight-bold" style="color:#64748b;">No payments yet</p>
                                        <span class="small">Transactions appear here when agencies purchase staff packages via Razorpay.</span>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($payments->hasPages())
                <div class="table-footer">
                    <span class="text-muted small">Showing {{ $payments->firstItem() }}–{{ $payments->lastItem() }} of {{ $payments->total() }}</span>
                    {{ $payments->links('pagination::bootstrap-4') }}
                </div>
                @endif
            </div>
        </div>

        <div class="col-xl-4 crm-billing-aside mt-4 mt-xl-0">
            <div class="crm-bill-side-card">
                <div class="crm-bill-side-head">
                    <h5><i class="fas fa-chart-pie mr-1 text-warning"></i> Revenue by plan</h5>
                    <p>Share of paid subscription revenue</p>
                </div>
                <div class="crm-bill-side-body">
                    @forelse($revenueByPlan as $row)
                    @php $pct = round(((float) $row->revenue / $maxPlanRevenue) * 100); @endphp
                    <div class="crm-bill-plan-bar">
                        <div class="crm-bill-plan-meta">
                            <strong>{{ $row->plan?->name ?? 'Unknown' }}</strong>
                            <span>{{ inr($row->revenue) }} · {{ $row->payments }}×</span>
                        </div>
                        <div class="crm-bill-plan-track">
                            <div class="crm-bill-plan-fill" style="width: {{ max($row->revenue > 0 ? 8 : 0, $pct) }}%;"></div>
                        </div>
                    </div>
                    @empty
                    <p class="text-muted small text-center mb-0 py-2">No paid revenue recorded yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="crm-bill-side-card">
                <div class="crm-bill-side-head">
                    <h5><i class="fas fa-signal mr-1 text-primary"></i> Payment health</h5>
                    <p>All-time transaction breakdown</p>
                </div>
                <div class="crm-bill-side-body">
                    <div class="crm-bill-mini-stats">
                        <div class="crm-bill-mini-stat">
                            <div class="n text-success">{{ number_format($stats['paid_count']) }}</div>
                            <div class="l">Paid</div>
                        </div>
                        <div class="crm-bill-mini-stat">
                            <div class="n text-warning">{{ number_format($stats['pending_count']) }}</div>
                            <div class="l">Pending</div>
                        </div>
                        <div class="crm-bill-mini-stat">
                            <div class="n text-danger">{{ number_format($stats['failed_count']) }}</div>
                            <div class="l">Failed</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="crm-bill-side-card">
                <div class="crm-bill-side-head">
                    <h5><i class="fas fa-info-circle mr-1 text-muted"></i> Quick tips</h5>
                    <p>For platform operators</p>
                </div>
                <div class="crm-bill-side-body">
                    <ul class="mb-0 pl-3 text-muted" style="font-size:0.82rem;line-height:1.6;">
                        <li>Paid rows confirm Razorpay signature verification succeeded.</li>
                        <li>Pending orders expire if checkout is abandoned.</li>
                        <li>Staff limits apply immediately after a paid plan is assigned.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@stop
