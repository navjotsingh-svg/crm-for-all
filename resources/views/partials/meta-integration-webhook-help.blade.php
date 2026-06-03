@php
    $verifyToken = $verifyToken ?? config('meta.verify_token');
@endphp

<h5 class="font-weight-bold mb-3">Webhook setup (Meta Developers)</h5>
<ol class="pl-3 text-muted small">
    <li class="mb-2">Create or use your app at <a href="https://developers.facebook.com" target="_blank" rel="noopener">developers.facebook.com</a></li>
    <li class="mb-2">Add <strong>Webhooks</strong> → subscribe to <strong>Page</strong> → field <code>leadgen</code></li>
    <li class="mb-2">Paste <strong>this agency’s</strong> callback URL:</li>
</ol>
<div class="input-group mb-2">
    <input type="text" class="form-control form-control-sm font-weight-bold" readonly value="{{ $webhookUrl }}" id="webhookUrl">
    <div class="input-group-append">
        <button type="button" class="btn btn-sm btn-primary" onclick="navigator.clipboard.writeText(document.getElementById('webhookUrl').value)">Copy</button>
    </div>
</div>
<p class="small text-success mb-3"><i class="fas fa-check-circle mr-1"></i> Each agency gets its own URL — recommended for SaaS.</p>

@if(!empty($sharedWebhookUrl) && $sharedWebhookUrl !== $webhookUrl)
<p class="small text-muted mb-1">Optional shared URL (routes by Page ID if you use one Meta app for all agencies):</p>
<div class="input-group mb-3">
    <input type="text" class="form-control form-control-sm" readonly value="{{ $sharedWebhookUrl }}" id="sharedWebhookUrl">
    <div class="input-group-append">
        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText(document.getElementById('sharedWebhookUrl').value)">Copy</button>
    </div>
</div>
@endif

<p class="small text-muted mb-2">Verify token (paste when Meta asks):</p>
<div class="input-group mb-3">
    <input type="text" class="form-control form-control-sm font-weight-bold" readonly value="{{ $verifyToken }}" id="metaVerifyToken">
    <div class="input-group-append">
        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="navigator.clipboard.writeText(document.getElementById('metaVerifyToken').value)">Copy</button>
    </div>
</div>
<p class="small text-muted mb-0">After saving Page ID and token, subscribe this Facebook Page to your Meta app.</p>
