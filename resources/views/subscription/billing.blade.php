@extends('adminlte::page')

@section('title', 'Billing & Plan')

@section('content_header') @stop

@section('content')
@include('partials.master-page-styles')
@include('partials.billing-page-styles')

@php
    $maxStaff = $usage['effective_max_users'] ?? ($usage['limits']['max_users'] ?? 0);
    $unlimited = ! empty($usage['limits']['max_users_unlimited']);
    $seatPct = $unlimited ? 8 : min(100, (($usage['users'] ?? 0) / max(1, $maxStaff)) * 100);
    $progressClass = $seatPct >= 100 ? 'is-danger' : ($seatPct >= 85 ? 'is-warning' : '');
    $statusClass = $company?->hasActiveSubscription() ? 'is-active' : ($company?->subscription_status === 'trialing' ? 'is-trial' : 'is-other');
    $renewalLabel = $company?->subscription_status === 'trialing'
        ? ($company?->trial_ends_at ? 'Trial ends '.$company->trial_ends_at->format('M d, Y') : 'Trial active')
        : ($company?->subscription_ends_at ? $company->subscription_ends_at->format('M d, Y') : '—');
    $yearlySavings = (int) $plans->max(fn ($p) => ($m = (float) $p->price_monthly) > 0
        ? max(0, round((1 - ((float) $p->price_yearly / ($m * 12))) * 100))
        : 0);
@endphp

<div class="crm-master-wrap crm-billing-page">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 mb-3" style="border-radius:12px;">
        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 mb-3" style="border-radius:12px;">
        <i class="fas fa-exclamation-circle mr-1"></i> {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert">&times;</button>
    </div>
    @endif
    @if(!empty($staffOverLimit))
    <div class="alert alert-warning border-0 mb-3" style="border-radius:12px;">{{ $staffOverLimit }}</div>
    @endif

    <div class="crm-master-hero mb-3">
        <div class="hero-inner">
            <div>
                <h1><i class="fas fa-credit-card mr-2"></i>Billing &amp; plan</h1>
                <p class="hero-sub mb-0">
                    @if($company)
                    Manage subscription and staff seats for <strong>{{ $company->name }}</strong>. Secure payments via Razorpay.
                    @else
                    Manage your staff package and subscription.
                    @endif
                </p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                @if(!empty($billingBackUrl))
                <a href="{{ $billingBackUrl }}" class="btn btn-hero btn-hero-outline"><i class="fas fa-arrow-left mr-1"></i> All companies</a>
                @endif
                <a href="{{ route('staff.index') }}" class="btn btn-hero"><i class="fas fa-users mr-1"></i> Manage staff</a>
            </div>
        </div>
    </div>

    <div class="crm-billing-kpi-row">
        <div class="crm-billing-kpi kpi-plan">
            <span class="crm-billing-kpi-icon"><i class="fas fa-layer-group"></i></span>
            <div>
                <p class="kpi-label">Current plan</p>
                <p class="kpi-value">{{ $plan?->name ?? 'No plan' }}</p>
                <p class="kpi-sub">{{ $plan?->staffLimitLabel() ?? 'Choose a package below' }}</p>
            </div>
        </div>
        <div class="crm-billing-kpi kpi-seats">
            <span class="crm-billing-kpi-icon"><i class="fas fa-chair"></i></span>
            <div>
                <p class="kpi-label">Staff seats</p>
                <p class="kpi-value">{{ $usage['users'] ?? 0 }} / {{ $unlimited ? '∞' : $maxStaff }}</p>
                <p class="kpi-sub">
                    @if($unlimited)
                    Unlimited staff on this plan
                    @elseif(($seatsRemaining ?? 0) > 0)
                    {{ $seatsRemaining }} seat{{ $seatsRemaining === 1 ? '' : 's' }} available
                    @else
                    At seat limit
                    @endif
                </p>
            </div>
        </div>
        <div class="crm-billing-kpi kpi-renewal">
            <span class="crm-billing-kpi-icon"><i class="fas fa-calendar-alt"></i></span>
            <div>
                <p class="kpi-label">{{ $company?->subscription_status === 'trialing' ? 'Trial' : 'Renewal' }}</p>
                <p class="kpi-value">{{ $renewalLabel }}</p>
                <p class="kpi-sub">Leads &amp; projects unlimited</p>
            </div>
        </div>
        <div class="crm-billing-kpi kpi-status">
            <span class="crm-billing-kpi-icon"><i class="fas fa-shield-alt"></i></span>
            <div>
                <p class="kpi-label">Status</p>
                <p class="kpi-value text-capitalize">{{ $company?->subscription_status ?? '—' }}</p>
                <p class="kpi-sub">
                    <span class="crm-billing-status-pill {{ $statusClass }}">
                        @if($company?->hasActiveSubscription()) <i class="fas fa-check-circle"></i> @endif
                        {{ $company?->hasActiveSubscription() ? 'Active' : ucfirst($company?->subscription_status ?? 'inactive') }}
                    </span>
                </p>
            </div>
        </div>
    </div>

    <div class="crm-billing-layout">
        <aside>
            <div class="crm-billing-panel">
                <div class="crm-billing-panel-head">Seat usage</div>
                <div class="crm-billing-panel-body">
                    <div class="crm-billing-progress">
                        <div class="crm-billing-progress-bar {{ $progressClass }}" style="width: {{ $seatPct }}%;"></div>
                    </div>
                    <p class="mb-2 font-weight-bold text-dark" style="font-size:1.05rem;">
                        {{ $usage['users'] ?? 0 }} of {{ $unlimited ? 'unlimited' : $maxStaff }} seats used
                    </p>
                    @if(($usage['active_users'] ?? 0) !== ($usage['users'] ?? 0) || ($usage['extra_staff_seats'] ?? 0) > 0)
                    <p class="text-muted small mb-2">
                        @if(($usage['active_users'] ?? 0) !== ($usage['users'] ?? 0))
                        {{ $usage['active_users'] }} active
                        @endif
                        @if(($usage['extra_staff_seats'] ?? 0) > 0)
                        @if(($usage['active_users'] ?? 0) !== ($usage['users'] ?? 0)) · @endif
                        +{{ $usage['extra_staff_seats'] }} purchased extra
                        @endif
                    </p>
                    @endif
                    <p class="text-muted small mb-0">Inactive staff still count toward your seat limit.</p>
                </div>
            </div>

            @if(($seatPrice ?? 0) > 0 && ! $unlimited)
            <div class="crm-billing-panel">
                <div class="crm-billing-panel-head">Need more seats?</div>
                <div class="crm-billing-panel-body">
                    <div class="crm-billing-extra-seat">
                        <h6><i class="fas fa-plus-circle mr-1"></i> Add extra staff seat</h6>
                        <p>{{ inr($seatPrice) }} per seat / month — add team members without changing plan.</p>
                        @if(!empty($razorpayConfigured))
                        <button type="button" class="btn btn-warning btn-sm font-weight-bold btn-block" id="btn-buy-extra-seat" data-seats="1">
                            <i class="fas fa-credit-card mr-1"></i> Buy 1 seat — {{ inr($seatPrice) }}
                        </button>
                        @else
                        <span class="small text-muted">Configure Razorpay to purchase online.</span>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <div class="crm-billing-panel">
                <div class="crm-billing-panel-head">What's included</div>
                <div class="crm-billing-panel-body">
                    <ul class="list-unstyled mb-0 small text-muted">
                        <li class="mb-2"><i class="fas fa-check text-success mr-2"></i>Unlimited leads &amp; data pool</li>
                        <li class="mb-2"><i class="fas fa-check text-success mr-2"></i>Unlimited projects</li>
                        <li class="mb-2"><i class="fas fa-check text-success mr-2"></i>Meta, Google &amp; WhatsApp integrations</li>
                        <li class="mb-0"><i class="fas fa-check text-success mr-2"></i>Follow-ups, calls &amp; activity tracking</li>
                    </ul>
                </div>
            </div>
        </aside>

        <section class="crm-billing-packages">
            <div class="crm-billing-packages-head">
                <div>
                    <h2>Choose your staff package</h2>
                    <p class="sub">Upgrade or renew anytime — prorated by billing cycle</p>
                </div>
                <div class="crm-billing-cycle-switch" id="billing-cycle-toggle" role="group">
                    <button type="button" class="is-active" data-cycle="monthly">Monthly</button>
                    <button type="button" data-cycle="yearly">
                        Yearly
                        @if($yearlySavings > 0)
                        <span class="save-tag">Save {{ $yearlySavings }}%</span>
                        @endif
                    </button>
                </div>
            </div>

            <div class="crm-billing-packages-body">
                @if(empty($razorpayConfigured))
                <div class="alert alert-warning border-0 mb-4" style="border-radius:12px;">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    Razorpay is not configured. Add <code>RAZORPAY_KEY</code> and <code>RAZORPAY_SECRET</code> to your <code>.env</code> file.
                </div>
                @endif

                <div class="crm-billing-plan-grid" id="plan-cards">
                    @foreach($plans as $availablePlan)
                    @php
                        $isCurrent = $plan?->id === $availablePlan->id;
                        $monthly = (float) $availablePlan->price_monthly;
                        $yearly = (float) $availablePlan->price_yearly;
                        $yearlyPerMonth = $yearly > 0 ? round($yearly / 12) : 0;
                        $cardClass = trim(($availablePlan->is_featured ? 'is-featured' : '').' '.($isCurrent ? 'is-current' : ''));
                    @endphp
                    <article class="crm-billing-plan-card plan-card {{ $cardClass }}"
                             data-plan-id="{{ $availablePlan->id }}"
                             data-monthly="{{ $monthly }}"
                             data-yearly="{{ $yearly }}"
                             data-yearly-per-month="{{ $yearlyPerMonth }}">
                        @if($availablePlan->is_featured)
                        <span class="plan-ribbon">Popular</span>
                        @endif
                        @if($isCurrent)
                        <span class="plan-ribbon" style="right:auto;left:14px;background:#dbeafe;color:#1d4ed8;">Current</span>
                        @endif
                        <h3 class="plan-title">{{ $availablePlan->name }}</h3>
                        <p class="plan-desc">{{ $availablePlan->description }}</p>
                        <div class="mb-1">
                            <span class="plan-price">{{ inr($monthly) }}</span>
                            <span class="plan-cycle plan-cycle-label">/ month</span>
                        </div>
                        <p class="plan-equiv plan-equiv-label">
                            @if($yearlyPerMonth > 0 && $yearlyPerMonth < $monthly)
                            or {{ inr($yearly) }}/year ({{ inr($yearlyPerMonth) }}/mo)
                            @else
                            &nbsp;
                            @endif
                        </p>
                        <ul class="plan-features">
                            <li><i class="fas fa-check"></i><span><strong>{{ $availablePlan->staffLimitLabel() }}</strong></span></li>
                            @if($ppu = $availablePlan->pricePerUserDisplay())
                            <li><i class="fas fa-check"></i><span>{{ inr($ppu) }} per staff / month</span></li>
                            @endif
                            <li><i class="fas fa-check"></i><span>Unlimited leads &amp; projects</span></li>
                            @foreach($availablePlan->features ?? [] as $feature)
                            <li><i class="fas fa-check"></i><span>{{ $feature }}</span></li>
                            @endforeach
                        </ul>
                        @if(!empty($planWarnings[$availablePlan->id]))
                        <p class="plan-warning"><i class="fas fa-exclamation-triangle mr-1"></i> Over staff limit for this tier</p>
                        @endif
                        <button type="button"
                                class="btn btn-{{ $isCurrent ? 'outline-primary' : 'primary' }} btn-block btn-buy-plan"
                                data-plan-id="{{ $availablePlan->id }}"
                                data-plan-name="{{ $availablePlan->name }}"
                                @if(empty($razorpayConfigured)) disabled @endif>
                            <i class="fas fa-lock mr-1"></i>
                            {{ $isCurrent ? 'Renew / change cycle' : 'Get '.$availablePlan->name }}
                        </button>
                    </article>
                    @endforeach
                </div>

                <div class="crm-billing-trust">
                    <span><i class="fas fa-shield-alt"></i> Secure Razorpay checkout</span>
                    <span><i class="fas fa-bolt"></i> Instant plan activation</span>
                    <span><i class="fas fa-receipt"></i> GST invoice on request</span>
                    <span><i class="fas fa-credit-card"></i> Test: <code>4111 1111 1111 1111</code></span>
                </div>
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
                b.classList.toggle('is-active', b === btn);
            });
            document.querySelectorAll('.plan-card').forEach(function (card) {
                const monthly = parseFloat(card.dataset.monthly || '0');
                const yearly = parseFloat(card.dataset.yearly || '0');
                const yearlyPerMonth = parseFloat(card.dataset.yearlyPerMonth || '0');
                const amount = billingCycle === 'yearly' ? yearly : monthly;
                const priceEl = card.querySelector('.plan-price');
                const labelEl = card.querySelector('.plan-cycle-label');
                const equivEl = card.querySelector('.plan-equiv-label');
                if (priceEl) {
                    priceEl.textContent = '₹' + Math.round(amount).toLocaleString('en-IN');
                }
                if (labelEl) {
                    labelEl.textContent = billingCycle === 'yearly' ? '/ year' : '/ month';
                }
                if (equivEl && yearlyPerMonth > 0 && yearlyPerMonth < monthly) {
                    equivEl.textContent = billingCycle === 'yearly'
                        ? '≈ ₹' + Math.round(yearlyPerMonth).toLocaleString('en-IN') + ' per month billed yearly'
                        : 'or ₹' + Math.round(yearly).toLocaleString('en-IN') + '/year (₹' + Math.round(yearlyPerMonth).toLocaleString('en-IN') + '/mo)';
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
                    modal: { ondismiss: function () { btn.disabled = false; } },
                };
                new Razorpay(options).open();
            })
            .catch(function () {
                alert('Could not connect to payment server.');
                btn.disabled = false;
            });
        });
    });

    const extraSeatBtn = document.getElementById('btn-buy-extra-seat');
    if (extraSeatBtn) {
        const extraOrderUrl = @json(route('staff.extra-seat.order'));
        const extraVerifyUrl = @json(route('staff.extra-seat.verify'));

        extraSeatBtn.addEventListener('click', function () {
            extraSeatBtn.disabled = true;
            fetch(extraOrderUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({ seats: 1 }),
            })
            .then(function (res) { return res.json().then(function (data) { return { ok: res.ok, data: data }; }); })
            .then(function (result) {
                if (!result.ok) {
                    alert(result.data.message || 'Could not start checkout.');
                    extraSeatBtn.disabled = false;
                    return;
                }
                const data = result.data;
                new Razorpay({
                    key: data.key,
                    amount: data.amount,
                    currency: data.currency,
                    name: @json(config('razorpay.company_name')),
                    description: data.description,
                    order_id: data.order_id,
                    prefill: { name: @json(auth()->user()->name), email: @json(auth()->user()->email) },
                    theme: { color: '#c9a227' },
                    handler: function (response) {
                        fetch(extraVerifyUrl, {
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
                            }),
                        })
                        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
                        .then(function (verifyResult) {
                            if (verifyResult.ok && verifyResult.data.redirect) {
                                window.location.href = verifyResult.data.redirect;
                            } else {
                                alert(verifyResult.data.message || 'Payment verification failed.');
                                extraSeatBtn.disabled = false;
                            }
                        });
                    },
                    modal: { ondismiss: function () { extraSeatBtn.disabled = false; } },
                }).open();
            })
            .catch(function () {
                alert('Could not connect to payment server.');
                extraSeatBtn.disabled = false;
            });
        });
    }
})();
</script>
@endpush
