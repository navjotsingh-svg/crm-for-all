@php
    $formAction = $formAction ?? route('integrations.linkedin.update');
    $linkedin = $linkedin ?? [];
    $staff = $staff ?? collect();
    $agencyLabel = $agencyLabel ?? (auth()->user()->company?->name ?? 'this agency');
@endphp

<form method="POST" action="{{ $formAction }}">
    @csrf
    @method('PUT')

    <div class="custom-control custom-switch mb-4">
        <input type="checkbox" class="custom-control-input" id="linkedin_enabled" name="linkedin_enabled" value="1"
            {{ old('linkedin_enabled', $linkedin['enabled'] ?? false) ? 'checked' : '' }}>
        <label class="custom-control-label font-weight-bold" for="linkedin_enabled">Enable LinkedIn lead sync for {{ $agencyLabel }}</label>
    </div>

    <div class="form-group">
        <label class="font-weight-bold">Sponsored ad account ID</label>
        <input type="text" name="linkedin_sponsored_account_id" class="form-control"
            value="{{ old('linkedin_sponsored_account_id', $linkedin['sponsored_account_id'] ?? '') }}"
            placeholder="Numeric ID from Campaign Manager">
        <small class="text-muted">Set automatically after OAuth. Find under Account settings in Campaign Manager.</small>
    </div>

    @if(!empty($linkedin['refresh_token']) || !empty($linkedin['access_token']))
    <p class="small text-success mb-3"><i class="fas fa-check-circle mr-1"></i> LinkedIn token saved. Use <strong>Connect with LinkedIn</strong> again to replace it.</p>
    @endif

    <div class="form-group">
        <label class="font-weight-bold">Auto-assign new LinkedIn leads to</label>
        <select name="linkedin_default_assign_user_id" class="form-control custom-select">
            <option value="">Agency admin (default)</option>
            @foreach($staff as $agent)
            <option value="{{ $agent->id }}" {{ old('linkedin_default_assign_user_id', $linkedin['default_assign_user_id'] ?? '') == $agent->id ? 'selected' : '' }}>{{ $agent->name }}</option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save settings</button>
</form>
