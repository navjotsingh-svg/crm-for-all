@php
    $isAdmin = $isAdmin ?? (auth()->user()->role === 'admin');
    $callRoute = $isAdmin ? route('all-leads.calls.store', $lead->id) : route('leads.calls.store', $lead->id);
    $statusUpdateUrl = $isAdmin
        ? route('all-leads.update-status', $lead->id)
        : route('leads.update-status', $lead->id);
    $statusOptions = collect(app(\App\Services\LeadService::class)->dataStatuses());
    $currentStatus = $lead->status ?? config('data_statuses.default', 'New');
    $statusMeta = [
        'New' => ['icon' => 'fas fa-seedling', 'tone' => 'new', 'hint' => 'Not called yet'],
        'Not connected' => ['icon' => 'fas fa-phone-slash', 'tone' => 'muted', 'hint' => 'No answer / busy'],
        'Interested' => ['icon' => 'fas fa-star', 'tone' => 'interested', 'hint' => 'Ready to convert'],
        'Not interested' => ['icon' => 'fas fa-times-circle', 'tone' => 'dead', 'hint' => 'Not a fit'],
    ];
@endphp

@if(session('success'))
<div class="alert alert-success alert-sm py-2 mb-3 border-0" style="border-radius:12px;">{{ session('success') }}</div>
@endif

<div class="crm-data-qualify-grid">
    <div class="crm-data-qualify-card">
        <div class="crm-data-qualify-card-head">
            <span class="crm-data-qualify-icon tone-status"><i class="fas fa-flag"></i></span>
            <div>
                <h6 class="mb-0">Call outcome</h6>
                <p class="mb-0">Tap status after each call attempt</p>
            </div>
        </div>
        <div class="crm-data-status-pills" id="dataStatusPills" data-update-url="{{ $statusUpdateUrl }}">
            @foreach($statusOptions as $status)
            @php
                $meta = $statusMeta[$status] ?? ['icon' => 'fas fa-circle', 'tone' => 'default', 'hint' => ''];
                $isActive = $currentStatus === $status;
            @endphp
            <button type="button"
                class="crm-data-status-pill tone-{{ $meta['tone'] }}{{ $isActive ? ' is-active' : '' }}"
                data-status="{{ $status }}"
                title="{{ $meta['hint'] }}"
                aria-pressed="{{ $isActive ? 'true' : 'false' }}">
                <i class="{{ $meta['icon'] }}"></i>
                <span>{{ $status }}</span>
            </button>
            @endforeach
        </div>
        <p class="crm-data-status-feedback text-muted small mb-0 mt-2" id="dataStatusFeedback" aria-live="polite"></p>
    </div>

    <div class="crm-data-qualify-card">
        <div class="crm-data-qualify-card-head">
            <span class="crm-data-qualify-icon tone-call"><i class="fas fa-phone"></i></span>
            <div>
                <h6 class="mb-0">Log call</h6>
                <p class="mb-0">Record attempt details — shows in timeline below</p>
            </div>
        </div>
        <form method="POST" action="{{ $callRoute }}" class="crm-data-call-form">
            @csrf
            <div class="crm-data-call-row">
                <div class="crm-data-call-field">
                    <label class="crm-data-field-label">Type</label>
                    <select name="call_type" class="form-control" required>
                        <option value="outbound">Outbound</option>
                        <option value="inbound">Inbound</option>
                    </select>
                </div>
                <div class="crm-data-call-field">
                    <label class="crm-data-field-label">Duration (min)</label>
                    <input type="number" name="duration_minutes" class="form-control" placeholder="0" min="0">
                </div>
            </div>
            <div class="crm-data-call-field mb-2">
                <label class="crm-data-field-label">Outcome</label>
                <select name="outcome" class="form-control">
                    <option value="">Select outcome…</option>
                    <option value="connected">Connected</option>
                    <option value="no_answer">No answer</option>
                    <option value="busy">Busy</option>
                    <option value="voicemail">Voicemail</option>
                    <option value="callback">Callback requested</option>
                </select>
            </div>
            <div class="crm-data-call-field mb-3">
                <label class="crm-data-field-label">Notes</label>
                <textarea name="notes" class="form-control" rows="2" placeholder="What did the client say?"></textarea>
            </div>
            <button type="submit" class="btn btn-primary crm-data-call-submit">
                <i class="fas fa-check mr-1"></i> Save call
            </button>
        </form>
    </div>
</div>

<script>
(function () {
    var wrap = document.getElementById('dataStatusPills');
    if (!wrap) return;

    var url = wrap.getAttribute('data-update-url');
    var token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    var feedback = document.getElementById('dataStatusFeedback');
    var pills = wrap.querySelectorAll('.crm-data-status-pill');
    var activeStatus = wrap.querySelector('.crm-data-status-pill.is-active')?.getAttribute('data-status') || '';

    pills.forEach(function (pill) {
        pill.addEventListener('click', function () {
            var status = pill.getAttribute('data-status');
            if (!url || !token || status === activeStatus) return;

            pills.forEach(function (p) {
                p.disabled = true;
                p.classList.remove('is-active');
                p.setAttribute('aria-pressed', 'false');
            });
            pill.classList.add('is-updating');

            var body = new FormData();
            body.append('status', status);
            body.append('_token', token);

            fetch(url, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: body
            })
            .then(function (r) {
                if (!r.ok) throw new Error('Request failed');
                return r.json();
            })
            .then(function () {
                activeStatus = status;
                pills.forEach(function (p) {
                    p.disabled = false;
                    p.classList.remove('is-updating');
                    if (p.getAttribute('data-status') === status) {
                        p.classList.add('is-active');
                        p.setAttribute('aria-pressed', 'true');
                    }
                });
                if (feedback) {
                    feedback.textContent = 'Status updated to ' + status + '.';
                    feedback.classList.add('text-success');
                    setTimeout(function () {
                        feedback.textContent = '';
                        feedback.classList.remove('text-success');
                    }, 2500);
                }
            })
            .catch(function () {
                pills.forEach(function (p) {
                    p.disabled = false;
                    p.classList.remove('is-updating');
                    if (p.getAttribute('data-status') === activeStatus) {
                        p.classList.add('is-active');
                        p.setAttribute('aria-pressed', 'true');
                    }
                });
                if (feedback) {
                    feedback.textContent = 'Could not update status. Try again.';
                    feedback.classList.add('text-danger');
                }
            });
        });
    });
})();
</script>
