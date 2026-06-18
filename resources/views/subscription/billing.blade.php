@extends('adminlte::page')

@section('title', 'Billing & Plan')

@section('content_header')@stop

@section('content')
@include('partials.master-page-styles')

<style>
.crm-tenant-billing { padding-bottom: 2rem; }

.crm-tenant-billing-hero {
    background: linear-gradient(135deg, #1e3a5f 0%, #2d5a87 55%, #3d7ab5 100%);
    border-radius: 20px;
    padding: 1.75rem 2rem;
    color: #fff;
    margin-bottom: 1.5rem;
    position: relative;
    overflow: hidden;
    box-shadow: 0 16px 48px rgba(30, 58, 95, 0.22);
}
.crm-tenant-billing-hero::before {
    content: '';
    position: absolute;
    width: 260px;
    height: 260px;
    background: radial-gradient(circle, rgba(255,255,255,0.12) 0%, transparent 70%);
    top: -80px;
    right: -40px;
    border-radius: 50%;
}
.crm-tenant-billing-hero .hero-inner {
    position: relative;
    z-index: 1;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: flex-start;
    gap: 1.25rem;
}
.crm-tenant-billing-hero h1 {
    font-size: 1.6rem;
    font-weight: 800;
    margin: 0 0 0.4rem;
    color: #fff;
    letter-spacing: -0.02em;
}
.crm-tenant-billing-hero .hero-sub {
    margin: 0;
    opacity: 0.88;
    font-size: 0.92rem;
    max-width: 480px;
    line-height: 1.5;
}
.crm-tenant-billing-hero .btn-back {
    background: rgba(255,255,255,0.95);
    color: #1e3a5f !important;
    border: none;
    border-radius: 12px;
    padding: 0.55rem 1.15rem;
    font-weight: 600;
    font-size: 0.875rem;
    box-shadow: 0 4px 14px rgba(0,0,0,0.1);
}

.crm-tenant-billing-layout {
    display: grid;
    grid-template-columns: minmax(0, 340px) minmax(0, 1fr);
    gap: 1.5rem;
    align-items: start;
}
@media (max-width: 991px) {
    .crm-tenant-billing-layout {
        grid-template-columns: 1fr;
    }
}

.crm-tenant-billing-sidebar {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

.crm-tenant-billing-panel {
    background: #fff;
    border-radius: 18px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
    overflow: hidden;
}
.crm-tenant-billing-panel-head {
    padding: 1.1rem 1.35rem 0.85rem;
    border-bottom: 1px solid #f1f5f9;
    background: #fafbfc;
}
.crm-tenant-billing-panel-head strong {
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #64748b;
    font-weight: 700;
}
.crm-tenant-billing-panel-body {
    padding: 1.35rem 1.35rem 1.5rem;
}
.crm-tenant-billing-panel-body .plan-name {
    font-size: 1.5rem;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 0.85rem;
    line-height: 1.2;
}
.crm-tenant-billing-status {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.35rem 0.75rem;
    border-radius: 50px;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: capitalize;
}
.crm-tenant-billing-status.is-active { background: #dcfce7; color: #166534; }
.crm-tenant-billing-status.is-trial { background: #fef3c7; color: #92400e; }
.crm-tenant-billing-status.is-other { background: #f1f5f9; color: #475569; }
.crm-tenant-billing-meta {
    margin: 0.75rem 0 0;
    font-size: 0.84rem;
    color: #64748b;
    line-height: 1.5;
}
.crm-tenant-billing-progress {
    height: 10px;
    background: #f1f5f9;
    border-radius: 50px;
    overflow: hidden;
    margin-bottom: 0.85rem;
}
.crm-tenant-billing-progress-bar {
    height: 100%;
    border-radius: 50px;
    background: linear-gradient(90deg, #3b82f6, #60a5fa);
}
.crm-tenant-billing-seats {
    font-size: 1.1rem;
    font-weight: 700;
    color: #1e293b;
    margin: 0 0 0.35rem;
}
.crm-tenant-billing-seats-note {
    font-size: 0.8rem;
    color: #94a3b8;
    margin: 0;
    line-height: 1.5;
}

.crm-tenant-billing-packages {
    background: #fff;
    border-radius: 18px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.05);
    overflow: hidden;
}
.crm-tenant-billing-packages-head {
    padding: 1.35rem 1.5rem;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 1rem;
    background: #fafbfc;
}
.crm-tenant-billing-packages-head h2 {
    margin: 0;
    font-size: 1.15rem;
    font-weight: 800;
    color: #0f172a;
    letter-spacing: -0.01em;
}
.crm-tenant-billing-packages-head .sub {
    margin: 0.2rem 0 0;
    font-size: 0.82rem;
    color: #64748b;
}
.crm-tenant-billing-cycle-toggle .btn {
    border-radius: 10px !important;
    font-weight: 600;
    font-size: 0.82rem;
    padding: 0.45rem 0.9rem;
}
.crm-tenant-billing-packages-body {
    padding: 1.5rem;
}

.crm-tenant-plan-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 1.25rem;
    margin-bottom: 1.5rem;
}
@media (max-width: 767px) {
    .crm-tenant-plan-grid { grid-template-columns: 1fr; }
}

.crm-tenant-plan-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 1.35rem 1.35rem 1.25rem;
    display: flex;
    flex-direction: column;
    min-height: 100%;
    transition: border-color 0.2s, box-shadow 0.2s, transform 0.2s;
}
.crm-tenant-plan-card:hover {
    border-color: #cbd5e1;
    box-shadow: 0 8px 28px rgba(15, 23, 42, 0.08);
    transform: translateY(-2px);
}
.crm-tenant-plan-card.is-current {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
}
.crm-tenant-plan-card .plan-badge {
    display: inline-block;
    background: #dbeafe;
    color: #1d4ed8;
    font-size: 0.68rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    padding: 0.28rem 0.6rem;
    border-radius: 50px;
    margin-bottom: 0.75rem;
}
.crm-tenant-plan-card .plan-title {
    font-size: 1.2rem;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 0.5rem;
}
.crm-tenant-plan-card .plan-desc {
    font-size: 0.84rem;
    color: #64748b;
    line-height: 1.55;
    margin: 0 0 1.15rem;
    flex-grow: 1;
}
.crm-tenant-plan-card .plan-price-row {
    margin: 0 0 0.5rem;
}
.crm-tenant-plan-card .plan-price {
    font-size: 1.65rem;
    font-weight: 800;
    color: #0f172a;
    letter-spacing: -0.02em;
}
.crm-tenant-plan-card .plan-cycle {
    font-size: 0.85rem;
    color: #94a3b8;
    font-weight: 500;
}
.crm-tenant-plan-card .plan-meta {
    font-size: 0.8rem;
    color: #64748b;
    margin: 0 0 1.15rem;
}
.crm-tenant-plan-card .plan-warning {
    font-size: 0.78rem;
    color: #b45309;
    margin: -0.5rem 0 1rem;
}
.crm-tenant-plan-card .btn-buy-plan {
    border-radius: 12px;
    font-weight: 600;
    padding: 0.6rem 1rem;
    margin-top: auto;
}

.crm-tenant-billing-footnote {
    font-size: 0.8rem;
    color: #94a3b8;
    margin: 0;
    padding-top: 0.25rem;
    line-height: 1.55;
}
</style>

<div class="crm-tenant-billing">
    @if(session('success'))<div class="alert alert-success mb-3">{{ session('success') }}</div>@endif
    @if(session('error'))<div class="alert alert-danger mb-3">{{ session('error') }}</div>@endif
    @if(!empty($staffOverLimit))<div class="alert alert-warning mb-3">{{ $staffOverLimit }}</div>@endif

    <div class="crm-tenant-billing-hero">
        <div class="hero-inner">
            <div>
                <h1>Billing &amp; usage @if($company) — {{ $company->name }} @endif</h1>
                <p class="hero-sub">Manage your staff package, seat usage, and subscription payments securely via Razorpay.</p>
            </div>
            @if(!empty($billingBackUrl))
            <a href="{{ $billingBackUrl }}" class="btn btn-back">
                <i class="fas fa-arrow-left mr-1"></i> All companies
            </a>
            @endif
        </div>
    </div>

    <div class="crm-tenant-billing-layout">
        <aside class="crm-tenant-billing-sidebar">
            <div class="crm-tenant-billing-panel">
                <div class="crm-tenant-billing-panel-head"><strong>Current plan</strong></div>
                <div class="crm-tenant-billing-panel-body">
                    <p class="plan-name">{{ $plan?->name ?? 'No plan' }}</p>
                    <span class="crm-tenant-billing-status {{ $company?->hasActiveSubscription() ? 'is-active' : ($company?->subscription_status === 'trialing' ? 'is-trial' : 'is-other') }}">
                        @if($company?->hasActiveSubscription())<i class="fas fa-check-circle"></i>@endif
                        {{ $company?->subscription_status }}
                    </span>
                    @if($company?->subscription_ends_at && $company->subscription_status === 'active')
                    <p class="crm-tenant-billing-meta">Renews / ends {{ $company->subscription_ends_at->format('M d, Y') }}</p>
                    @endif
                    @if($company?->trial_ends_at && $company->subscription_status === 'trialing')
                    <p class="crm-tenant-billing-meta">Trial ends {{ $company->trial_ends_at->format('M d, Y') }}</p>
                    @endif
                </div>
            </div>

            <div class="crm-tenant-billing-panel">
                <div class="crm-tenant-billing-panel-head"><strong>Staff usage</strong></div>
                <div class="crm-tenant-billing-panel-body">
                    @if($usage)
                    @php
                        $maxStaff = $usage['effective_max_users'] ?? $usage['limits']['max_users'];
                        $unlimited = ! empty($usage['limits']['max_users_unlimited']);
                        $pct = $unlimited ? 12 : min(100, ($usage['users'] / max(1, $maxStaff)) * 100);
                    @endphp
                    <div class="crm-tenant-billing-progress">
                        <div class="crm-tenant-billing-progress-bar" style="width: {{ $pct }}%;"></div>
                    </div>
                    <p class="crm-tenant-billing-seats">
                        {{ $usage['users'] }} / {{ $unlimited ? 'Unlimited' : $maxStaff }} seats
                    </p>
                    @if(($usage['active_users'] ?? 0) !== ($usage['users'] ?? 0) || ($usage['extra_staff_seats'] ?? 0) > 0)
                    <p class="crm-tenant-billing-seats-note mb-2">
                        @if(($usage['active_users'] ?? 0) !== ($usage['users'] ?? 0))
                        {{ $usage['active_users'] }} active
                        @endif
                        @if(($usage['extra_staff_seats'] ?? 0) > 0)
                        @if(($usage['active_users'] ?? 0) !== ($usage['users'] ?? 0)) · @endif
                        +{{ $usage['extra_staff_seats'] }} purchased
                        @endif
                    </p>
                    @endif
                    <p class="crm-tenant-billing-seats-note">Leads and projects are unlimited on all plans.</p>
                    @endif
                </div>
            </div>
        </aside>

        <section class="crm-tenant-billing-packages">
            <div class="crm-tenant-billing-packages-head">
                <div>
                    <h2>Choose a staff package</h2>
                    <p class="sub">Pick the tier that fits your team size</p>
                </div>
                <div class="btn-group btn-group-sm crm-tenant-billing-cycle-toggle" role="group" id="billing-cycle-toggle">
                    <button type="button" class="btn btn-primary active" data-cycle="monthly">Monthly</button>
                    <button type="button" class="btn btn-outline-primary" data-cycle="yearly">Yearly <span class="badge badge-light ml-1">Save</span></button>
                </div>
            </div>
            <div class="crm-tenant-billing-packages-body">
                @if(empty($razorpayConfigured))
                <div class="alert alert-warning mb-4">
                    Razorpay is not configured. Add <code>RAZORPAY_KEY</code> and <code>RAZORPAY_SECRET</code> to your <code>.env</code> file.
                </div>
                @endif

                <div class="crm-tenant-plan-grid" id="plan-cards">
                    @foreach($plans as $availablePlan)
                    <article class="crm-tenant-plan-card plan-card {{ $plan?->id === $availablePlan->id ? 'is-current' : '' }}"
                             data-plan-id="{{ $availablePlan->id }}"
                             data-monthly="{{ $availablePlan->price_monthly }}"
                             data-yearly="{{ $availablePlan->price_yearly }}">
                        @if($availablePlan->is_featured)
                        <span class="plan-badge">Popular</span>
                        @endif
                        <h3 class="plan-title">{{ $availablePlan->name }}</h3>
                        <p class="plan-desc">{{ $availablePlan->description }}</p>
                        <div class="plan-price-row">
                            <span class="plan-price">₹{{ number_format($availablePlan->price_monthly) }}</span>
                            <span class="plan-cycle plan-cycle-label">/ month</span>
                        </div>
                        <p class="plan-meta">
                            {{ $availablePlan->staffLimitLabel() }}
                            @if($availablePlan->pricePerUserDisplay())
                            · ₹{{ number_format($availablePlan->pricePerUserDisplay()) }}/staff
                            @endif
                        </p>
                        @if(!empty($planWarnings[$availablePlan->id]))
                        <p class="plan-warning"><i class="fas fa-exclamation-triangle mr-1"></i> Over staff limit for this tier</p>
                        @endif
                        <button type="button"
                                class="btn btn-{{ $plan?->id === $availablePlan->id ? 'outline-primary' : 'primary' }} btn-block btn-buy-plan"
                                data-plan-id="{{ $availablePlan->id }}"
                                data-plan-name="{{ $availablePlan->name }}"
                                @if(empty($razorpayConfigured)) disabled @endif>
                            <i class="fas fa-lock mr-1"></i>
                            @if($plan?->id === $availablePlan->id)
                                Renew / change billing
                            @else
                                Buy {{ $availablePlan->name }}
                            @endif
                        </button>
                    </article>
                    @endforeach
                </div>

                <p class="crm-tenant-billing-footnote">
                    <i class="fas fa-shield-alt mr-1"></i>
                    Secure payment via Razorpay. Test card: <code>4111 1111 1111 1111</code>, any future expiry and CVV.
                </p>
            </div>
        </section>
    </div>
</div>
@stop

@push('js')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
(function () {
    const orderUrl = @json($orderUrl);
    const verifyUrl = @json($verifyUrl);
    const companyId = @json($company?->id);
    const csrf = @json(csrf_token());
    let billingCycle = 'monthly';

    const cycleButtons = document.querySelectorAll('#billing-cycle-toggle [data-cycle]');
    cycleButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            billingCycle = btn.dataset.cycle;
            cycleButtons.forEach(function (b) {
                b.classList.toggle('btn-primary', b === btn);
                b.classList.toggle('btn-outline-primary', b !== btn);
                b.classList.toggle('active', b === btn);
            });
            document.querySelectorAll('.plan-card').forEach(function (card) {
                const amount = billingCycle === 'yearly' ? card.dataset.yearly : card.dataset.monthly;
                const priceEl = card.querySelector('.plan-price');
                const labelEl = card.querySelector('.plan-cycle-label');
                if (priceEl) {
                    priceEl.textContent = '₹' + Number(amount).toLocaleString('en-IN');
                }
                if (labelEl) {
                    labelEl.textContent = billingCycle === 'yearly' ? '/ year' : '/ month';
                }
            });
        });
    });

    document.querySelectorAll('.btn-buy-plan').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const planId = btn.dataset.planId;
            const planName = btn.dataset.planName;
            btn.disabled = true;

            fetch(orderUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({
                    plan_id: parseInt(planId, 10),
                    billing_cycle: billingCycle,
                    company_id: companyId,
                }),
            })
            .then(function (res) { return res.json().then(function (data) { return { ok: res.ok, data: data }; }); })
            .then(function (result) {
                if (!result.ok) {
                    const msg = result.data.message || (result.data.errors && Object.values(result.data.errors).flat().join(' ')) || 'Could not start checkout.';
                    alert(msg);
                    btn.disabled = false;
                    return;
                }
                const data = result.data;
                const options = {
                    key: data.key,
                    amount: data.amount,
                    currency: data.currency,
                    name: @json(config('razorpay.company_name')),
                    description: planName + ' (' + billingCycle + ')',
                    order_id: data.order_id,
                    prefill: {
                        name: @json(auth()->user()->name),
                        email: @json(auth()->user()->email),
                    },
                    theme: { color: '#c9a227' },
                    handler: function (response) {
                        fetch(verifyUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrf,
                            },
                            body: JSON.stringify({
                                razorpay_order_id: response.razorpay_order_id,
                                razorpay_payment_id: response.razorpay_payment_id,
                                razorpay_signature: response.razorpay_signature,
                                company_id: companyId,
                            }),
                        })
                        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
                        .then(function (verifyResult) {
                            if (verifyResult.ok && verifyResult.data.redirect) {
                                window.location.href = verifyResult.data.redirect;
                            } else {
                                alert(verifyResult.data.message || 'Payment verification failed.');
                                btn.disabled = false;
                            }
                        })
                        .catch(function () {
                            alert('Payment verification failed.');
                            btn.disabled = false;
                        });
                    },
                    modal: {
                        ondismiss: function () {
                            btn.disabled = false;
                        },
                    },
                };
                new Razorpay(options).open();
            })
            .catch(function () {
                alert('Could not connect to payment server.');
                btn.disabled = false;
            });
        });
    });
})();
</script>
@endpush
