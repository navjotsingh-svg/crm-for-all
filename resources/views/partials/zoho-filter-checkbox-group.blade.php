@php
    $name = $name ?? '';
    $label = $label ?? '';
    $options = $options ?? [];
    $current = $current ?? request($name);
    $scrollable = $scrollable ?? count($options) > 6;
@endphp
@if(count($options) > 0)
<div class="crm-zoho-filter-field">
    <span class="crm-zoho-filter-field-label">{{ $label }}</span>
    <div class="crm-zoho-filter-checks {{ $scrollable ? 'crm-zoho-filter-checks--scroll' : '' }}">
        @foreach($options as $value => $optionLabel)
        <label class="crm-zoho-filter-check">
            <input type="checkbox"
                class="crm-filter-check"
                data-name="{{ $name }}"
                data-value="{{ $value }}"
                {{ (string) $current === (string) $value ? 'checked' : '' }}>
            <span>{{ $optionLabel }}</span>
        </label>
        @endforeach
    </div>
    <input type="hidden" name="{{ $name }}" value="{{ $current }}">
</div>
@endif
