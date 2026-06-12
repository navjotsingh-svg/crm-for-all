@php
    $plan = $plan ?? null;
    $tierPresets = $tierPresets ?? config('plan_tiers.defaults', []);
@endphp

@if(count($tierPresets) > 0)
<div class="form-group">
    <label class="field-label">Quick preset (staff package)</label>
    <select id="planTierPreset" class="form-control custom-select">
        <option value="">— Choose a preset —</option>
        @foreach($tierPresets as $preset)
        <option value="{{ $preset['slug'] }}"
            data-preset="{{ json_encode($preset) }}">
            {{ $preset['name'] }} — {{ inr($preset['price_monthly']) }}/mo
        </option>
        @endforeach
    </select>
    <small class="text-muted">Fills staff count and default prices; you can still edit before saving.</small>
</div>
<hr class="my-3">
@endif

<div class="row">
    <div class="col-md-6 form-group">
        <label class="field-label">Plan name</label>
        <input name="name" id="planName" class="form-control @error('name') is-invalid @enderror"
            value="{{ old('name', $plan?->name) }}" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-3 form-group">
        <label class="field-label">Sort order</label>
        <input name="sort_order" type="number" min="0" class="form-control"
            value="{{ old('sort_order', $plan?->sort_order ?? 0) }}">
    </div>
    <div class="col-md-3 form-group">
        <label class="field-label d-block">Staff package</label>
        <div class="custom-control custom-checkbox mt-2">
            <input type="checkbox" name="unlimited_users" value="1" class="custom-control-input" id="planUnlimitedUsers"
                @checked(old('unlimited_users', $plan?->unlimited_users))>
            <label class="custom-control-label" for="planUnlimitedUsers">Unlimited staff</label>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12 form-group">
        <label class="field-label">Description</label>
        <input name="description" id="planDescription" class="form-control"
            value="{{ old('description', $plan?->description) }}">
    </div>
</div>

<div class="row">
    <div class="col-md-4 form-group" id="planMaxUsersWrap">
        <label class="field-label">Staff seats included</label>
        <input name="max_users" id="planMaxUsers" type="number" min="1" max="9999" class="form-control"
            value="{{ old('max_users', $plan?->max_users ?? 5) }}">
        <small class="text-muted">Active staff agents allowed (admin not counted).</small>
    </div>
    <div class="col-md-4 form-group">
        <label class="field-label">Monthly package price (INR)</label>
        <div class="input-group crm-input-group-inr">
            <div class="input-group-prepend"><span class="input-group-text">{{ config('currency.symbol', '₹') }}</span></div>
            <input name="price_monthly" id="planPriceMonthly" type="number" step="1" min="0"
                class="form-control @error('price_monthly') is-invalid @enderror"
                value="{{ old('price_monthly', (int) ($plan?->price_monthly ?? 0)) }}" required>
        </div>
        @error('price_monthly')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
    <div class="col-md-4 form-group">
        <label class="field-label">Yearly package price (INR)</label>
        <div class="input-group crm-input-group-inr">
            <div class="input-group-prepend"><span class="input-group-text">{{ config('currency.symbol', '₹') }}</span></div>
            <input name="price_yearly" id="planPriceYearly" type="number" step="1" min="0"
                class="form-control @error('price_yearly') is-invalid @enderror"
                value="{{ old('price_yearly', (int) ($plan?->price_yearly ?? 0)) }}" required>
        </div>
        @error('price_yearly')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 form-group" id="planPerUserWrap">
        <label class="field-label">Price per staff / month (optional)</label>
        <div class="input-group crm-input-group-inr">
            <div class="input-group-prepend"><span class="input-group-text">{{ config('currency.symbol', '₹') }}</span></div>
            <input name="price_per_user" id="planPricePerUser" type="number" step="1" min="0" class="form-control"
                value="{{ old('price_per_user', $plan?->price_per_user ? (int) $plan->price_per_user : '') }}">
        </div>
        <small class="text-muted">Shown on pricing page; package price is what tenants pay. Leads and projects are unlimited on all plans.</small>
    </div>
</div>

<div class="custom-control custom-checkbox mb-2">
    <input type="checkbox" name="is_active" value="1" class="custom-control-input" id="planActive"
        @checked(old('is_active', $plan?->is_active ?? true))>
    <label class="custom-control-label" for="planActive">Plan is active (available for signups)</label>
</div>
<div class="custom-control custom-checkbox mb-4">
    <input type="checkbox" name="is_featured" value="1" class="custom-control-input" id="planFeatured"
        @checked(old('is_featured', $plan?->is_featured))>
    <label class="custom-control-label" for="planFeatured">Featured on pricing page</label>
</div>

@push('js')
<script>
(function () {
    var unlimited = document.getElementById('planUnlimitedUsers');
    var maxWrap = document.getElementById('planMaxUsersWrap');
    var perUserWrap = document.getElementById('planPerUserWrap');
    var maxInput = document.getElementById('planMaxUsers');
    var preset = document.getElementById('planTierPreset');

    function toggleUnlimited() {
        var on = unlimited && unlimited.checked;
        if (maxWrap) maxWrap.style.display = on ? 'none' : '';
        if (perUserWrap) perUserWrap.style.display = on ? 'none' : '';
        if (maxInput) maxInput.required = !on;
    }

    if (unlimited) {
        unlimited.addEventListener('change', toggleUnlimited);
        toggleUnlimited();
    }

    if (preset) {
        preset.addEventListener('change', function () {
            var opt = preset.options[preset.selectedIndex];
            if (!opt || !opt.dataset.preset) return;
            var data = JSON.parse(opt.dataset.preset);
            var set = function (id, val) {
                var el = document.getElementById(id);
                if (el) el.value = val ?? '';
            };
            set('planName', data.name);
            set('planDescription', data.description);
            set('planPriceMonthly', data.price_monthly);
            set('planPriceYearly', data.price_yearly);
            set('planPricePerUser', data.price_per_user || '');
            set('planMaxUsers', data.max_users);
            if (unlimited) {
                unlimited.checked = !!data.unlimited_users;
                toggleUnlimited();
            }
        });
    }
})();
</script>
@endpush
