@php
    $form = $form ?? null;
    $fieldCatalog = $fieldCatalog ?? config('capture_forms.field_catalog', []);
    $designOptions = $designOptions ?? config('capture_forms.designs', []);
    $sourceOptions = $sourceOptions ?? config('capture_forms.source_options', []);
    $agents = $agents ?? collect();
    $resolvedFields = old('fields')
        ? \App\Models\LeadCaptureForm::normalizeFieldConfig(old('fields'))
        : ($form ? $form->resolvedFields() : \App\Models\LeadCaptureForm::defaultFields());
    $settings = $form?->settings ?? [];
    $selectedDesign = old('design', $form?->designKey() ?? config('capture_forms.default_design', 'ocean'));
    $logoUrl = $form?->logoUrl();
@endphp

<style>
.crm-cf-design-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    gap: 0.75rem;
}
.crm-cf-design-option { position: relative; }
.crm-cf-design-option input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}
.crm-cf-design-card {
    border: 2px solid #e2e8f0;
    border-radius: 14px;
    overflow: hidden;
    cursor: pointer;
    transition: border-color 0.15s, box-shadow 0.15s, transform 0.15s;
    background: #fff;
}
.crm-cf-design-option input:checked + .crm-cf-design-card {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    transform: translateY(-2px);
}
.crm-cf-design-swatch {
    height: 56px;
    display: flex;
}
.crm-cf-design-swatch span { flex: 1; }
.crm-cf-design-meta { padding: 0.55rem 0.65rem 0.65rem; }
.crm-cf-design-meta strong {
    display: block;
    font-size: 0.82rem;
    color: #0f172a;
}
.crm-cf-design-meta small {
    font-size: 0.72rem;
    color: #64748b;
    line-height: 1.3;
}
.crm-cf-field-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}
.crm-cf-field-table th {
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #64748b;
    font-weight: 700;
    padding: 0 0.5rem 0.65rem;
    border-bottom: 1px solid #e2e8f0;
}
.crm-cf-field-table td {
    padding: 0.65rem 0.5rem;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
}
.crm-cf-field-table tr:last-child td { border-bottom: none; }
.crm-cf-field-name { font-weight: 600; font-size: 0.9rem; }
.crm-cf-logo-preview {
    width: 120px;
    height: 120px;
    border-radius: 14px;
    border: 1px dashed #cbd5e1;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: #f8fafc;
    margin-bottom: 0.75rem;
}
.crm-cf-logo-preview img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
}
</style>

<div class="row">
    <div class="col-lg-8">
        <div class="crm-panel p-4 mb-3">
            <h5 class="font-weight-bold mb-3">Form details</h5>
            <div class="form-group">
                <label>Form name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $form->name ?? '') }}" placeholder="e.g. Kharar landing page" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="2" class="form-control" placeholder="Shown on the public form hero">{{ old('description', $form->description ?? '') }}</textarea>
            </div>
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Lead source</label>
                    <select name="lead_source" class="form-control custom-select">
                        @foreach($sourceOptions as $source)
                        <option value="{{ $source }}" @selected(old('lead_source', $form->lead_source ?? 'Website') === $source)>{{ $source }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 form-group">
                    <label>Origin label</label>
                    <input type="text" name="lead_origin" class="form-control"
                        value="{{ old('lead_origin', $form->lead_origin ?? '') }}"
                        placeholder="Form: Kharar landing page">
                    <small class="text-muted">Used to filter leads by this form in Leads.</small>
                </div>
            </div>
        </div>

        <div class="crm-panel p-4 mb-3">
            <h5 class="font-weight-bold mb-1">Design sample</h5>
            <p class="text-muted small mb-3">Pick a color theme for the public form page.</p>
            <div class="crm-cf-design-grid">
                @foreach($designOptions as $key => $design)
                <label class="crm-cf-design-option">
                    <input type="radio" name="design" value="{{ $key }}" {{ $selectedDesign === $key ? 'checked' : '' }}>
                    <div class="crm-cf-design-card">
                        <div class="crm-cf-design-swatch" style="background: {{ $design['hero'] ?? '#2563eb' }}">
                            @foreach($design['swatch'] ?? ['#2563eb'] as $color)
                            <span style="background: {{ $color }}"></span>
                            @endforeach
                        </div>
                        <div class="crm-cf-design-meta">
                            <strong>{{ $design['label'] ?? $key }}</strong>
                            <small>{{ $design['description'] ?? '' }}</small>
                        </div>
                    </div>
                </label>
                @endforeach
            </div>
            @error('design')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
        </div>

        <div class="crm-panel p-4 mb-3">
            <h5 class="font-weight-bold mb-3">Logo &amp; branding</h5>
            @if($logoUrl)
            <div class="crm-cf-logo-preview">
                <img src="{{ $logoUrl }}" alt="Form logo">
            </div>
            <div class="custom-control custom-checkbox mb-3">
                <input type="checkbox" class="custom-control-input" id="remove_logo" name="remove_logo" value="1">
                <label class="custom-control-label" for="remove_logo">Remove current logo</label>
            </div>
            @endif
            <div class="form-group mb-0">
                <label>{{ $logoUrl ? 'Replace logo' : 'Upload logo' }}</label>
                <input type="file" name="logo" class="form-control-file @error('logo') is-invalid @enderror" accept="image/png,image/jpeg,image/webp,image/svg+xml">
                <small class="text-muted d-block mt-1">PNG, JPG, WebP or SVG. Max 2 MB. Shown on the public form instead of initials.</small>
                @error('logo')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="crm-panel p-4 mb-3">
            <h5 class="font-weight-bold mb-1">Form fields</h5>
            <p class="text-muted small mb-3">Choose which fields to show and whether each is required. Name and phone are always shown and required.</p>
            <table class="crm-cf-field-table">
                <thead>
                    <tr>
                        <th>Field</th>
                        <th class="text-center" style="width:90px">Show</th>
                        <th class="text-center" style="width:90px">Required</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="bg-light">
                        <td class="crm-cf-field-name">Full name</td>
                        <td class="text-center"><i class="fas fa-check text-success" title="Always shown"></i></td>
                        <td class="text-center"><i class="fas fa-check text-success" title="Always required"></i></td>
                    </tr>
                    <tr class="bg-light">
                        <td class="crm-cf-field-name">Phone</td>
                        <td class="text-center"><i class="fas fa-check text-success" title="Always shown"></i></td>
                        <td class="text-center"><i class="fas fa-check text-success" title="Always required"></i></td>
                    </tr>
                    @foreach($fieldCatalog as $key => $meta)
                    @php
                        $enabled = !empty($resolvedFields[$key]['enabled']);
                        $required = !empty($resolvedFields[$key]['required']);
                    @endphp
                    <tr>
                        <td class="crm-cf-field-name">{{ $meta['label'] ?? $key }}</td>
                        <td class="text-center">
                            <div class="custom-control custom-checkbox d-inline-block">
                                <input type="checkbox" class="custom-control-input js-cf-field-enabled"
                                    id="field_enabled_{{ $key }}" name="fields[{{ $key }}][enabled]" value="1"
                                    data-field="{{ $key }}" {{ $enabled ? 'checked' : '' }}>
                                <label class="custom-control-label" for="field_enabled_{{ $key }}"></label>
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="custom-control custom-checkbox d-inline-block">
                                <input type="checkbox" class="custom-control-input js-cf-field-required"
                                    id="field_required_{{ $key }}" name="fields[{{ $key }}][required]" value="1"
                                    data-field="{{ $key }}" {{ $required ? 'checked' : '' }} {{ $enabled ? '' : 'disabled' }}>
                                <label class="custom-control-label" for="field_required_{{ $key }}"></label>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="crm-panel p-4 mb-3">
            <h5 class="font-weight-bold mb-3">Public page copy</h5>
            <div class="form-group">
                <label>Heading</label>
                <input type="text" name="heading" class="form-control"
                    value="{{ old('heading', $settings['heading'] ?? '') }}" placeholder="Get property details">
            </div>
            <div class="form-group">
                <label>Subheading</label>
                <input type="text" name="subheading" class="form-control"
                    value="{{ old('subheading', $settings['subheading'] ?? '') }}" placeholder="Share your requirements — we will call you back">
            </div>
            <div class="form-group">
                <label>Success message</label>
                <input type="text" name="success_message" class="form-control"
                    value="{{ old('success_message', $settings['success_message'] ?? '') }}"
                    placeholder="Thank you! Our team will contact you shortly.">
            </div>
            <div class="form-group mb-0">
                <label>Redirect URL after submit (optional)</label>
                <input type="url" name="redirect_url" class="form-control"
                    value="{{ old('redirect_url', $settings['redirect_url'] ?? '') }}" placeholder="https://yoursite.com/thank-you">
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="crm-panel p-4 mb-3">
            <h5 class="font-weight-bold mb-3">Settings</h5>
            <div class="custom-control custom-switch mb-3">
                <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1"
                    {{ old('is_active', $form->is_active ?? true) ? 'checked' : '' }}>
                <label class="custom-control-label" for="is_active">Form is live</label>
            </div>
            <div class="form-group mb-0">
                <label>Assign new leads to</label>
                <select name="assign_user_id" class="form-control custom-select">
                    <option value="">Unassigned</option>
                    @foreach($agents as $agent)
                    <option value="{{ $agent->id }}" @selected(old('assign_user_id', $settings['assign_user_id'] ?? '') == $agent->id)>{{ $agent->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        @if($form)
        <div class="crm-panel p-4 mb-3">
            <h5 class="font-weight-bold mb-2"><i class="fas fa-link text-primary mr-1"></i> Public form link</h5>
            <p class="text-muted small">Share this URL on ads, WhatsApp, or your website.</p>
            <div class="input-group input-group-sm mb-2">
                <input type="text" class="form-control js-capture-form-url" readonly value="{{ $form->publicUrl() }}">
                <div class="input-group-append">
                    <button type="button" class="btn btn-outline-primary js-copy-capture-url" title="Copy"><i class="fas fa-copy"></i></button>
                    <a href="{{ $form->publicUrl() }}" target="_blank" rel="noopener" class="btn btn-outline-secondary" title="Open"><i class="fas fa-external-link-alt"></i></a>
                </div>
            </div>
            <a href="{{ route('all-leads.index', ['capture_form' => $form->id]) }}" class="btn btn-sm btn-light border btn-block">
                <i class="fas fa-users mr-1"></i> View {{ number_format($form->submissions_count) }} submissions
            </a>
        </div>
        @endif
    </div>
</div>

@once
<script>
document.addEventListener('click', function (e) {
    var btn = e.target.closest('.js-copy-capture-url');
    if (!btn) return;
    var input = btn.closest('.input-group')?.querySelector('.js-capture-form-url');
    if (!input) return;
    input.select();
    navigator.clipboard?.writeText(input.value);
    btn.innerHTML = '<i class="fas fa-check"></i>';
    setTimeout(function () { btn.innerHTML = '<i class="fas fa-copy"></i>'; }, 1500);
});

document.querySelectorAll('.js-cf-field-enabled').forEach(function (enabled) {
    enabled.addEventListener('change', function () {
        var key = this.dataset.field;
        var required = document.getElementById('field_required_' + key);
        if (!required) return;
        required.disabled = !this.checked;
        if (!this.checked) required.checked = false;
    });
});
</script>
@endonce
