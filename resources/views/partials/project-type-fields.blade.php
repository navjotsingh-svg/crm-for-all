{{-- Project type, location, commercial subtype (shared create/edit) --}}
<div class="mb-4">
    <label class="form-label fw-semibold">Project location</label>
    <input type="text" name="location" class="form-control @error('location') is-invalid @enderror"
        value="{{ old('location', $project->location ?? '') }}"
        placeholder="e.g. Sector 62, Noida / MG Road, Bangalore">
    @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>

<div class="mb-4">
    <label class="form-label fw-semibold">{{ config('crm.labels.property_type', 'Category') }} <span class="text-danger">*</span></label>
    <div class="d-flex flex-wrap gap-3">
        @foreach($projectTypes as $value => $label)
        <div class="form-check">
            <input class="form-check-input project-type-radio" type="radio" name="project_type"
                id="type_{{ $value }}" value="{{ $value }}"
                {{ old('project_type', $project->project_type ?? 'residential') === $value ? 'checked' : '' }}>
            <label class="form-check-label" for="type_{{ $value }}">{{ $label }}</label>
        </div>
        @endforeach
    </div>
    @error('project_type')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
</div>

<div class="mb-4" id="commercialSubtypeWrap" style="display: none;">
    <label class="form-label fw-semibold">Commercial category <span class="text-danger">*</span></label>
    <select name="commercial_subtype" id="commercial_subtype"
        class="form-control @error('commercial_subtype') is-invalid @enderror">
        <option value="">— Select type —</option>
        @foreach($commercialSubtypes as $value => $label)
        <option value="{{ $value }}" {{ old('commercial_subtype', $project->commercial_subtype ?? '') === $value ? 'selected' : '' }}>
            {{ $label }}
        </option>
        @endforeach
    </select>
    @error('commercial_subtype')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    <small class="text-muted">Retail shop, office, showroom, warehouse, and more.</small>
</div>

<div class="mb-4">
    <label class="form-label fw-semibold">Description (optional)</label>
    <textarea name="description" class="form-control" rows="3"
        placeholder="Units, towers, RERA ID, highlights…">{{ old('description', $project->description ?? '') }}</textarea>
    @error('description')<div class="text-danger small">{{ $message }}</div>@enderror
</div>

@push('js')
<script>
(function () {
    const wrap = document.getElementById('commercialSubtypeWrap');
    const select = document.getElementById('commercial_subtype');
    const radios = document.querySelectorAll('.project-type-radio');

    function toggleCommercial() {
        const isCommercial = document.querySelector('.project-type-radio:checked')?.value === 'commercial';
        wrap.style.display = isCommercial ? 'block' : 'none';
        if (select) select.required = isCommercial;
        if (!isCommercial && select) select.value = '';
    }

    radios.forEach(r => r.addEventListener('change', toggleCommercial));
    toggleCommercial();
})();
</script>
@endpush
