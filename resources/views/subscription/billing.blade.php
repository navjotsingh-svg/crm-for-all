@extends('adminlte::page')

@section('title', 'Billing & Plan')

@section('content_header')
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
    <h1>Billing &amp; usage @if($company) — {{ $company->name }} @endif</h1>
    @if(!empty($billingBackUrl))
    <a href="{{ $billingBackUrl }}" class="btn btn-default"><i class="fas fa-arrow-left mr-1"></i> All companies</a>
    @endif
</div>
@stop

@section('content')
@if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif

@if(!empty($staffOverLimit))
<div class="alert alert-warning">{{ $staffOverLimit }}</div>
@endif

<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><strong>Current plan</strong></div>
            <div class="card-body">
                <h4 class="mb-2">{{ $plan?->name ?? 'No plan' }}</h4>
                <p class="mb-1">
                    Status:
                    <span class="badge badge-{{ $company?->hasActiveSubscription() ? 'success' : 'warning' }}">
                        {{ $company?->subscription_status }}
                    </span>
                </p>
                @if($company?->subscription_ends_at && $company->subscription_status === 'active')
                <p class="small text-muted mb-1">Renews / ends: {{ $company->subscription_ends_at->format('M d, Y') }}</p>
                @endif
                @if($company?->trial_ends_at && $company->subscription_status === 'trialing')
                <p class="small text-muted mb-0">Trial ends: {{ $company->trial_ends_at->format('M d, Y') }}</p>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header"><strong>Staff usage</strong></div>
            <div class="card-body">
                @if($usage)
                @php
                    $maxStaff = $usage['effective_max_users'] ?? $usage['limits']['max_users'];
                    $unlimited = ! empty($usage['limits']['max_users_unlimited']);
                @endphp
                <div class="progress mb-2">
                    <div class="progress-bar bg-primary" style="width: {{ $unlimited ? 12 : min(100, ($usage['users'] / max(1, $maxStaff)) * 100) }}%"></div>
                </div>
                <p class="mb-0">
                    <strong>{{ $usage['users'] }}</strong> / {{ $unlimited ? 'Unlimited' : $maxStaff }} seats
                    @if(($usage['active_users'] ?? 0) !== ($usage['users'] ?? 0))
                    · {{ $usage['active_users'] }} active
                    @endif
                    @if(($usage['extra_staff_seats'] ?? 0) > 0)
                    · +{{ $usage['extra_staff_seats'] }} purchased
                    @endif
                </p>
                <p class="text-muted small mt-2 mb-0">Leads and projects are unlimited on all plans.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
                <strong>Choose a staff package</strong>
                <div class="btn-group btn-group-sm" role="group" id="billing-cycle-toggle">
                    <button type="button" class="btn btn-primary active" data-cycle="monthly">Monthly</button>
                    <button type="button" class="btn btn-outline-primary" data-cycle="yearly">Yearly <span class="badge badge-light ml-1">Save</span></button>
                </div>
            </div>
            <div class="card-body">
                @if(empty($razorpayConfigured))
                <div class="alert alert-warning mb-3">
                    Razorpay is not configured. Add <code>RAZORPAY_KEY</code> and <code>RAZORPAY_SECRET</code> to your <code>.env</code> file (use test keys from the Razorpay dashboard).
                </div>
                @endif

                <div class="row" id="plan-cards">
                    @foreach($plans as $availablePlan)
                    <div class="col-md-6 mb-3">
                        <div class="card h-100 plan-card {{ $plan?->id === $availablePlan->id ? 'border-primary' : '' }}"
                             data-plan-id="{{ $availablePlan->id }}"
                             data-monthly="{{ $availablePlan->price_monthly }}"
                             data-yearly="{{ $availablePlan->price_yearly }}">
                            <div class="card-body d-flex flex-column">
                                @if($availablePlan->is_featured)
                                <span class="badge badge-primary align-self-start mb-2">Popular</span>
                                @endif
                                <h5 class="card-title mb-1">{{ $availablePlan->name }}</h5>
                                <p class="text-muted small flex-grow-1">{{ $availablePlan->description }}</p>
                                <p class="mb-1">
                                    <span class="h4 mb-0 plan-price">₹{{ number_format($availablePlan->price_monthly) }}</span>
                                    <span class="text-muted small plan-cycle-label">/ month</span>
                                </p>
                                <p class="small text-muted mb-2">{{ $availablePlan->staffLimitLabel() }}
                                    @if($availablePlan->pricePerUserDisplay())
                                    · ₹{{ number_format($availablePlan->pricePerUserDisplay()) }}/staff
                                    @endif
                                </p>
                                @if(!empty($planWarnings[$availablePlan->id]))
                                <p class="small text-warning mb-2"><i class="fas fa-exclamation-triangle mr-1"></i> Over staff limit for this tier</p>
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
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <p class="text-muted small mb-0">
                    <i class="fas fa-shield-alt mr-1"></i>
                    Secure payment via Razorpay (test mode). Use card <code>4111 1111 1111 1111</code>, any future expiry and CVV.
                </p>
            </div>
        </div>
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
