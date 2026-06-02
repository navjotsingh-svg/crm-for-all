@php
    $current = $current ?? '';
    $options = $options ?? [];
    $placeholder = $placeholder ?? '— Select —';
@endphp
<option value="">{{ $placeholder }}</option>
@foreach($options as $opt)
<option value="{{ $opt }}" {{ (string) $current === (string) $opt ? 'selected' : '' }}>{{ $opt }}</option>
@endforeach
@if($current && ! in_array($current, $options, true))
<option value="{{ $current }}" selected>{{ $current }}</option>
@endif
