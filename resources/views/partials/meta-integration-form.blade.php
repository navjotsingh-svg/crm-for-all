@php
    $formAction = $formAction ?? route('integrations.meta.update');
    $meta = $meta ?? [];
    $staff = $staff ?? collect();
    $webhookUrl = $webhookUrl ?? url('/webhooks/meta');
    $sharedWebhookUrl = $sharedWebhookUrl ?? null;
    $agencyLabel = $agencyLabel ?? (auth()->user()->company?->name ?? 'this agency');
@endphp

<div class="alert alert-info small mb-4">
    <i class="fas fa-info-circle mr-1"></i>
    <strong>SaaS — your agency webhook:</strong> Use the URL shown on the right in Meta Developers.
    It is unique to <strong>{{ $agencyLabel }}</strong> (<code>/webhooks/meta/{slug}</code>).
    @if($sharedWebhookUrl)
    <br class="mb-1">
    <span class="text-muted">Platform fallback (all agencies, routes by Page ID): <code>{{ $sharedWebhookUrl }}</code></span>
    @endif
</div>

<form method="POST" action="{{ $formAction }}">
    @csrf
    @method('PUT')

    <div class="custom-control custom-switch mb-4">
        <input type="checkbox" class="custom-control-input" id="meta_enabled" name="meta_enabled" value="1"
            {{ old('meta_enabled', $meta['enabled'] ?? false) ? 'checked' : '' }}>
        <label class="custom-control-label font-weight-bold" for="meta_enabled">Enable Meta lead sync for {{ $agencyLabel }}</label>
    </div>

    <div class="form-group">
        <label class="font-weight-bold">Facebook Page ID</label>
        <input type="text" name="meta_page_id" class="form-control"
            value="{{ old('meta_page_id', $meta['page_id'] ?? '') }}"
            placeholder="Required — from Meta Page Settings → About">
        <small class="text-muted">Must match the Page subscribed to this webhook. Used to validate incoming leads.</small>
    </div>

    <div class="form-group">
        <label class="font-weight-bold">Page access token</label>
        <input type="password" name="meta_access_token" class="form-control"
            placeholder="{{ !empty($meta['access_token']) ? '•••••••• (leave blank to keep current)' : 'Long-lived page access token' }}">
        <small class="text-muted">Meta Business Suite → Page → Settings → Advanced messaging, or Graph API Explorer.</small>
    </div>

    <div class="form-group">
        <label class="font-weight-bold">Webhook verify token</label>
        <input type="text" name="meta_verify_token" class="form-control"
            value="{{ old('meta_verify_token', $meta['verify_token'] ?? config('meta.verify_token')) }}">
        <small class="text-muted">Enter this exact value when verifying <strong>your agency webhook URL</strong> in Meta.</small>
    </div>

    <div class="form-group">
        <label class="font-weight-bold">Auto-assign new Meta leads to</label>
        <select name="meta_default_assign_user_id" class="form-control custom-select">
            <option value="">Agency admin (default)</option>
            @foreach($staff as $agent)
            <option value="{{ $agent->id }}" {{ old('meta_default_assign_user_id', $meta['default_assign_user_id'] ?? '') == $agent->id ? 'selected' : '' }}>{{ $agent->name }}</option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save settings</button>
</form>
