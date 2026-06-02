@php
    $formAction = $formAction ?? '#';
    $settings = $settings ?? [];
    $staff = $staff ?? collect();
    $agencyLabel = $agencyLabel ?? 'this agency';
    $provider = $provider ?? ['name' => 'Integration'];
@endphp

<form method="POST" action="{{ $formAction }}">
    @csrf
    @method('PUT')

    <div class="custom-control custom-switch mb-4">
        <input type="checkbox" class="custom-control-input" id="integration_enabled" name="enabled" value="1"
            {{ old('enabled', $settings['enabled'] ?? false) ? 'checked' : '' }}>
        <label class="custom-control-label font-weight-bold" for="integration_enabled">
            Enable {{ $provider['name'] }} for {{ $agencyLabel }}
        </label>
    </div>

    <div class="form-group">
        <label class="font-weight-bold">Partner / account ID</label>
        <input type="text" name="partner_id" class="form-control"
            value="{{ old('partner_id', $settings['partner_id'] ?? '') }}"
            placeholder="Your {{ $provider['name'] }} seller or partner ID">
    </div>

    <div class="form-group">
        <label class="font-weight-bold">API key</label>
        <input type="password" name="api_key" class="form-control"
            placeholder="{{ !empty($settings['api_key']) ? '•••••••• (leave blank to keep)' : 'API key from portal dashboard' }}">
    </div>

    <div class="form-group">
        <label class="font-weight-bold">API secret</label>
        <input type="password" name="api_secret" class="form-control"
            placeholder="{{ !empty($settings['api_secret']) ? '•••••••• (leave blank to keep)' : 'Optional secret' }}">
    </div>

    <div class="form-group">
        <label class="font-weight-bold">Lead notification email</label>
        <input type="email" name="webhook_email" class="form-control"
            value="{{ old('webhook_email', $settings['webhook_email'] ?? '') }}"
            placeholder="Where {{ $provider['name'] }} sends lead alerts">
        <small class="text-muted">Use the same email you registered on the portal for lead forwarding.</small>
    </div>

    <div class="form-group">
        <label class="font-weight-bold">Default assign to</label>
        <select name="default_assign_user_id" class="form-control custom-select">
            <option value="">— Unassigned —</option>
            @foreach($staff as $user)
            <option value="{{ $user->id }}" @selected(old('default_assign_user_id', $settings['default_assign_user_id'] ?? '') == $user->id)>
                {{ $user->name }} ({{ $user->adminlte_desc() }})
            </option>
            @endforeach
        </select>
    </div>

    <div class="form-group mb-0">
        <label class="font-weight-bold">Internal notes</label>
        <textarea name="notes" class="form-control" rows="3" placeholder="Login URL, account manager, etc.">{{ old('notes', $settings['notes'] ?? '') }}</textarea>
    </div>

    <button type="submit" class="btn btn-primary mt-4"><i class="fas fa-save mr-1"></i> Save settings</button>
</form>
