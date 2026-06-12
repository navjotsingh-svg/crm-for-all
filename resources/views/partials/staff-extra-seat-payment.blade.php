@php
    $seatsNeeded = max(1, (int) ($seatsNeeded ?? 1));
@endphp
<div class="alert alert-warning border-0 shadow-sm mb-3" id="staff-seat-paywall">
    <div class="d-flex flex-wrap align-items-start gap-3">
        <div class="flex-grow-1">
            <h5 class="alert-heading mb-1"><i class="fas fa-chair mr-1"></i> Staff seat required</h5>
            <p class="mb-2 small">
                Your plan includes <strong>{{ $usage['limits']['max_users_unlimited'] ?? false ? 'unlimited' : $usage['limits']['max_users'] }}</strong> staff seat{{ ($usage['limits']['max_users'] ?? 0) == 1 ? '' : 's' }}
                @if(($usage['extra_staff_seats'] ?? 0) > 0)
                + <strong>{{ $usage['extra_staff_seats'] }}</strong> purchased
                @endif
                · <strong>{{ $usage['users'] }}</strong> already used.
                @if(!empty($usage['over_limit']))
                <span class="text-danger font-weight-bold">You are over your limit — purchase a seat or remove a staff member.</span>
                @endif
            </p>
            <p class="mb-0 small text-muted">
                Inactive staff still use a seat. Pay <strong>{{ inr($seatPrice) }}</strong> per additional seat to add another team member.
            </p>
        </div>
        @if(!empty($razorpayConfigured))
        <button type="button" class="btn btn-warning font-weight-bold" id="btn-buy-extra-seat" data-seats="{{ $seatsNeeded }}">
            <i class="fas fa-credit-card mr-1"></i> Pay {{ inr($seatPrice * $seatsNeeded) }} for {{ $seatsNeeded }} seat{{ $seatsNeeded > 1 ? 's' : '' }}
        </button>
        @else
        <span class="text-muted small">Configure Razorpay to purchase seats online.</span>
        @endif
    </div>
</div>

@push('js')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
(function () {
    const btn = document.getElementById('btn-buy-extra-seat');
    if (!btn) return;

    const orderUrl = @json(route('staff.extra-seat.order'));
    const verifyUrl = @json(route('staff.extra-seat.verify'));
    const csrf = @json(csrf_token());

    btn.addEventListener('click', function () {
        const seats = parseInt(btn.dataset.seats || '1', 10);
        btn.disabled = true;

        fetch(orderUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
            body: JSON.stringify({ seats: seats }),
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
                description: data.description,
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
})();
</script>
@endpush
