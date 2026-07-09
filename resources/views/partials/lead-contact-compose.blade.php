@php
    $leadService = app(\App\Services\LeadService::class);
    $whatsappPrimary = $lead->phone ? $leadService->whatsappIntlNumber($lead->phone) : null;
    $whatsappAlt = $lead->alternate_phone ? $leadService->whatsappIntlNumber($lead->alternate_phone) : null;
    $defaultWaGreeting = "Hi {$lead->name},\n\n";
    $defaultEmailSubject = config('crm.labels.email_inquiry_subject', 'Regarding your inquiry') . ($lead->project ? ' — '.$lead->project : '');
    $defaultEmailBody = "Hi {$lead->name},\n\n";
@endphp

<div class="crm-contact-compose" id="leadContactCompose">
    <div class="crm-lead-panel-head">
        <h5 class="crm-lead-section-title mb-0">Message lead</h5>
    </div>

    <ul class="nav nav-pills crm-compose-tabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="tab-whatsapp" data-toggle="tab" href="#compose-whatsapp" role="tab">
                <i class="fab fa-whatsapp mr-1"></i> WhatsApp
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $lead->email ? '' : 'disabled' }}" id="tab-email" data-toggle="tab" href="#compose-email" role="tab" @if(!$lead->email) tabindex="-1" @endif>
                <i class="far fa-envelope mr-1"></i> Email
            </a>
        </li>
    </ul>

    <div class="tab-content">
        <div class="tab-pane fade show active" id="compose-whatsapp" role="tabpanel">
            @if($whatsappPrimary || $whatsappAlt)
            <div class="crm-field-group">
                <label class="crm-field-label" for="waPhoneSelect">Send to</label>
                <select id="waPhoneSelect" class="form-control form-control-sm custom-select">
                    @if($whatsappPrimary)
                    <option value="{{ $whatsappPrimary }}" data-display="{{ $lead->phone }}">Primary — {{ $lead->phone }}</option>
                    @endif
                    @if($whatsappAlt)
                    <option value="{{ $whatsappAlt }}" data-display="{{ $lead->alternate_phone }}">Alternate — {{ $lead->alternate_phone }}</option>
                    @endif
                </select>
            </div>
            <div class="crm-field-group">
                <label class="crm-field-label" for="waMessage">Message</label>
                <textarea id="waMessage" class="form-control form-control-sm crm-compose-textarea" rows="3" placeholder="Type your message…">{{ $defaultWaGreeting }}</textarea>
            </div>
            <div class="crm-compose-templates">
                <span class="crm-compose-templates-label">Quick</span>
                <button type="button" class="btn btn-sm btn-outline-secondary crm-template-btn" data-target="waMessage" data-text="{{ e($defaultWaGreeting) }}">Greeting</button>
                <button type="button" class="btn btn-sm btn-outline-secondary crm-template-btn" data-target="waMessage" data-text="{{ e('Hi '.$lead->name.', thank you for your interest. When would be a good time to connect?') }}">Follow-up</button>
                @if($lead->project)
                <button type="button" class="btn btn-sm btn-outline-secondary crm-template-btn" data-target="waMessage" data-text="{{ e('Hi '.$lead->name.', sharing details about '.$lead->project.'. Please let me know if you have any questions.') }}">Project</button>
                @endif
            </div>
            <button type="button" id="btnOpenWhatsApp" class="btn btn-sm btn-whatsapp-compose">
                <i class="fab fa-whatsapp mr-1"></i> Open in WhatsApp
            </button>
            <p class="crm-compose-hint mb-0">
                <i class="fas fa-mobile-alt mr-1"></i> Opens WhatsApp app on your phone with this message ready to send.
            </p>
            @else
            <p class="text-muted mb-0">Add a valid phone number to message this lead on WhatsApp.</p>
            @endif
        </div>

        <div class="tab-pane fade" id="compose-email" role="tabpanel">
            @if($lead->email)
            <div class="crm-field-group">
                <label class="crm-field-label" for="emailTo">To</label>
                <input type="email" id="emailTo" class="form-control form-control-sm" value="{{ $lead->email }}" readonly>
            </div>
            <div class="crm-field-group">
                <label class="crm-field-label" for="emailSubject">Subject</label>
                <input type="text" id="emailSubject" class="form-control form-control-sm" value="{{ $defaultEmailSubject }}">
            </div>
            <div class="crm-field-group">
                <label class="crm-field-label" for="emailBody">Message</label>
                <textarea id="emailBody" class="form-control form-control-sm crm-compose-textarea" rows="3" placeholder="Type your email…">{{ $defaultEmailBody }}</textarea>
            </div>
            <button type="button" id="btnOpenEmail" class="btn btn-sm btn-email-compose">
                <i class="far fa-envelope mr-1"></i> Open in email app
            </button>
            <p class="crm-compose-hint mb-0">
                <i class="fas fa-info-circle mr-1"></i> Opens your default mail app (Gmail, Outlook, etc.) with this draft.
            </p>
            @else
            <p class="text-muted mb-2">No email on file for this lead.</p>
            <a href="{{ $editRoute ?? '#' }}" class="btn btn-sm btn-outline-primary">Add email on edit page</a>
            @endif
        </div>
    </div>
</div>

@once
@push('css')
<style>
.crm-compose-templates-label {
    font-size: 0.68rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #94a3b8;
    margin-right: 0.35rem;
}
.crm-compose-hint {
    font-size: 0.75rem;
    color: #94a3b8;
    margin-top: 0.65rem;
    line-height: 1.4;
}
.crm-hero-btn-whatsapp {
    background: #25d366 !important;
    color: #fff !important;
}
.crm-hero-btn-whatsapp:hover {
    background: #1ebe57 !important;
    color: #fff !important;
}
.crm-hero-btn-email {
    background: rgba(14, 165, 233, 0.95) !important;
    color: #fff !important;
}
</style>
@endpush
@push('js')
<script>
(function () {
    document.querySelectorAll('.crm-template-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var el = document.getElementById(btn.getAttribute('data-target'));
            if (el) {
                el.value = btn.getAttribute('data-text');
                el.focus();
            }
        });
    });

    document.getElementById('btnOpenWhatsApp')?.addEventListener('click', function () {
        var select = document.getElementById('waPhoneSelect');
        var phone = select ? select.value : '';
        var text = encodeURIComponent(document.getElementById('waMessage')?.value || '');
        if (!phone) {
            return;
        }
        var logUrl = @json($whatsappLogUrl ?? null);
        if (logUrl) {
            var token = document.querySelector('meta[name="csrf-token"]');
            fetch(logUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token ? token.getAttribute('content') : '',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            }).catch(function () {});
        }
        window.open('https://wa.me/' + phone + (text ? '?text=' + text : ''), '_blank');
    });

    document.getElementById('btnOpenEmail')?.addEventListener('click', function () {
        var to = document.getElementById('emailTo')?.value || '';
        var subject = encodeURIComponent(document.getElementById('emailSubject')?.value || '');
        var body = encodeURIComponent(document.getElementById('emailBody')?.value || '');
        if (!to) {
            return;
        }
        var emailLogUrl = @json($emailLogUrl ?? null);
        if (emailLogUrl) {
            var token = document.querySelector('meta[name="csrf-token"]');
            fetch(emailLogUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token ? token.getAttribute('content') : '',
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            }).catch(function () {});
        }
        var url = 'mailto:' + encodeURIComponent(to) + '?subject=' + subject + '&body=' + body;
        window.location.href = url;
    });

    document.querySelectorAll('[data-compose-tab]').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            var tabId = btn.getAttribute('data-compose-tab');
            var tab = document.querySelector(tabId);
            if (tab) {
                e.preventDefault();
                document.getElementById('leadContactCompose')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                if (typeof $ !== 'undefined' && $(tab).tab) {
                    $(tab).tab('show');
                } else {
                    tab.click();
                }
            }
        });
    });
})();
</script>
@endpush
@endonce
