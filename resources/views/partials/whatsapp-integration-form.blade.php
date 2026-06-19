@php
    $formAction = $formAction ?? route('integrations.whatsapp.update');
    $whatsapp = $whatsapp ?? [];
    $staff = $staff ?? collect();
    $webhookUrl = $webhookUrl ?? url('/webhooks/whatsapp');
    $sharedWebhookUrl = $sharedWebhookUrl ?? null;
    $agencyLabel = $agencyLabel ?? (auth()->user()->company?->name ?? 'this agency');
@endphp

<div class="alert alert-info small mb-4">
    <i class="fas fa-info-circle mr-1"></i>
    <strong>SaaS — your agency webhook:</strong> Use the URL shown on the right in Meta Developers → WhatsApp → Configuration.
    It is unique to <strong>{{ $agencyLabel }}</strong> (<code>/webhooks/whatsapp/{slug}</code>).
    @if($sharedWebhookUrl)
    <br class="mb-1">
    <span class="text-muted">Platform fallback (routes by phone number ID): <code>{{ $sharedWebhookUrl }}</code></span>
    @endif
</div>

<form method="POST" action="{{ $formAction }}">
    @csrf
    @method('PUT')

    <div class="custom-control custom-switch mb-4">
        <input type="checkbox" class="custom-control-input" id="whatsapp_enabled" name="whatsapp_enabled" value="1"
            {{ old('whatsapp_enabled', $whatsapp['enabled'] ?? false) ? 'checked' : '' }}>
        <label class="custom-control-label font-weight-bold" for="whatsapp_enabled">Enable WhatsApp lead sync for {{ $agencyLabel }}</label>
    </div>

    <div class="form-group">
        <label class="font-weight-bold">WhatsApp Phone number ID</label>
        <input type="text" name="whatsapp_phone_number_id" class="form-control"
            value="{{ old('whatsapp_phone_number_id', $whatsapp['phone_number_id'] ?? '') }}"
            placeholder="From Meta Developers → WhatsApp → API Setup">
        <small class="text-muted">Used to match incoming webhook messages to this agency.</small>
    </div>

    <div class="form-group">
        <label class="font-weight-bold">WhatsApp Business Account ID (WABA)</label>
        <input type="text" name="whatsapp_waba_id" class="form-control"
            value="{{ old('whatsapp_waba_id', $whatsapp['waba_id'] ?? '') }}"
            placeholder="Optional — for reference">
    </div>

    <div class="form-group">
        <label class="font-weight-bold">Display phone number</label>
        <input type="text" name="whatsapp_display_phone_number" class="form-control"
            value="{{ old('whatsapp_display_phone_number', $whatsapp['display_phone_number'] ?? '') }}"
            placeholder="e.g. +91 98765 43210">
    </div>

    <div class="form-group">
        <label class="font-weight-bold">Access token</label>
        <input type="password" name="whatsapp_access_token" class="form-control"
            placeholder="{{ !empty($whatsapp['access_token']) ? '•••••••• (leave blank to keep current)' : 'System user or long-lived token' }}">
        <small class="text-muted">Meta Developers → WhatsApp → API Setup, or connect with Facebook above.</small>
    </div>

    <div class="form-group">
        <label class="font-weight-bold">Auto-assign new WhatsApp leads to</label>
        <select name="whatsapp_default_assign_user_id" class="form-control custom-select">
            <option value="">Agency admin (default)</option>
            @foreach($staff as $agent)
            <option value="{{ $agent->id }}" {{ old('whatsapp_default_assign_user_id', $whatsapp['default_assign_user_id'] ?? '') == $agent->id ? 'selected' : '' }}>{{ $agent->name }}</option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save settings</button>
</form>
