@php
    $formAction = $formAction ?? route('integrations.google.update');
    $googleAds = $googleAds ?? [];
    $staff = $staff ?? collect();
    $agencyLabel = $agencyLabel ?? (auth()->user()->company?->name ?? 'this agency');
@endphp

<form method="POST" action="{{ $formAction }}">
    @csrf
    @method('PUT')

    <div class="custom-control custom-switch mb-4">
        <input type="checkbox" class="custom-control-input" id="google_ads_enabled" name="google_ads_enabled" value="1"
            {{ old('google_ads_enabled', $googleAds['enabled'] ?? false) ? 'checked' : '' }}>
        <label class="custom-control-label font-weight-bold" for="google_ads_enabled">Enable Google Ads lead sync for {{ $agencyLabel }}</label>
    </div>

    <div class="form-group">
        <label class="font-weight-bold">Google Ads customer ID</label>
        <input type="text" name="google_ads_customer_id" class="form-control"
            value="{{ old('google_ads_customer_id', $googleAds['customer_id'] ?? '') }}"
            placeholder="e.g. 1234567890 (no dashes)">
        <small class="text-muted">Found in Google Ads → Settings → Account settings. Set automatically after OAuth if you have one account.</small>
    </div>

    <div class="form-group">
        <label class="font-weight-bold">Manager (MCC) customer ID <span class="text-muted font-weight-normal">(optional)</span></label>
        <input type="text" name="google_ads_login_customer_id" class="form-control"
            value="{{ old('google_ads_login_customer_id', $googleAds['login_customer_id'] ?? config('google_ads.login_customer_id')) }}"
            placeholder="Only if accessing a client account through a manager">
    </div>

    @if(!empty($googleAds['refresh_token']))
    <p class="small text-success mb-3"><i class="fas fa-check-circle mr-1"></i> Refresh token saved. Use <strong>Connect with Google</strong> again to replace it.</p>
    @endif

    <div class="form-group">
        <label class="font-weight-bold">Auto-assign new Google Ads leads to</label>
        <select name="google_ads_default_assign_user_id" class="form-control custom-select">
            <option value="">Agency admin (default)</option>
            @foreach($staff as $agent)
            <option value="{{ $agent->id }}" {{ old('google_ads_default_assign_user_id', $googleAds['default_assign_user_id'] ?? '') == $agent->id ? 'selected' : '' }}>{{ $agent->name }}</option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Save settings</button>
</form>
