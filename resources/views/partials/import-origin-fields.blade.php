@php
    $leadService = app(\App\Services\LeadService::class);
    $originOptions = $originOptions ?? $leadService->originFilterOptions(auth()->user()?->company_id);
    $selectedOrigin = old('lead_origin', $selectedOrigin ?? 'Excel Import');
    $customOrigin = old('lead_origin_custom', $customOrigin ?? '');
    $fieldId = $fieldId ?? 'importOrigin';
@endphp
<div class="crm-import-origin-fields text-left">
    <div class="crm-form-field mb-0">
        <label for="{{ $fieldId }}">Lead origin</label>
        <select name="lead_origin" id="{{ $fieldId }}" class="form-control custom-select js-import-origin-select">
            @foreach($originOptions as $origin)
            <option value="{{ $origin }}" {{ $selectedOrigin === $origin ? 'selected' : '' }}>{{ $origin }}</option>
            @endforeach
            <option value="__custom__" {{ $selectedOrigin === '__custom__' ? 'selected' : '' }}>Custom (type your own)</option>
        </select>
        <small class="text-muted d-block mt-1">Includes origins already used in your leads.</small>
    </div>
    <div class="crm-form-field mt-2 mb-0 js-import-origin-custom-wrap {{ $selectedOrigin === '__custom__' ? '' : 'd-none' }}">
        <label for="{{ $fieldId }}_custom">Custom origin</label>
        <input type="text"
            name="lead_origin_custom"
            id="{{ $fieldId }}_custom"
            class="form-control"
            value="{{ $customOrigin }}"
            placeholder="e.g. Property portal, Exhibition 2026"
            maxlength="120"
            {{ $selectedOrigin === '__custom__' ? 'required' : '' }}>
    </div>
</div>
<script>
(function () {
    var select = document.getElementById(@json($fieldId));
    if (!select) return;
    var wrap = select.closest('.crm-import-origin-fields');
    if (!wrap) return;
    var customWrap = wrap.querySelector('.js-import-origin-custom-wrap');
    var customInput = wrap.querySelector('input[name="lead_origin_custom"]');
    function syncCustomField() {
        var isCustom = select.value === '__custom__';
        customWrap?.classList.toggle('d-none', !isCustom);
        if (customInput) {
            customInput.required = isCustom;
            if (!isCustom) customInput.value = '';
        }
    }
    select.addEventListener('change', syncCustomField);
    syncCustomField();
})();
</script>
