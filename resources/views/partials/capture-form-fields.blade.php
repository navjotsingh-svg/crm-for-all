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
    $previewHeading = old('heading', $settings['heading'] ?? '') ?: config('crm.labels.capture_heading', 'Get in touch');
    $previewSubheading = old('subheading', $settings['subheading'] ?? '') ?: ($form?->description ?? 'Share your requirements with our team');
    $selectedDesignMeta = $designOptions[$selectedDesign] ?? [];
@endphp

<style>
.crm-cf-design-list {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 0.75rem;
}
.crm-cf-design-pick { position: relative; margin: 0; }
.crm-cf-design-pick input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}
.crm-cf-design-pick-card {
    display: flex;
    flex-direction: column;
    height: 100%;
    border: 2px solid #e2e8f0;
    border-radius: 16px;
    overflow: hidden;
    cursor: pointer;
    background: #fff;
    transition: border-color 0.2s, box-shadow 0.2s, transform 0.2s;
}
.crm-cf-design-pick:hover .crm-cf-design-pick-card {
    border-color: #cbd5e1;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.08);
    transform: translateY(-2px);
}
.crm-cf-design-pick input:checked + .crm-cf-design-pick-card {
    border-color: #2563eb;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12), 0 12px 28px rgba(37, 99, 235, 0.12);
}
.crm-cf-design-pick-swatch {
    height: 72px;
    position: relative;
}
.crm-cf-design-pick-swatch::after {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, transparent 40%, rgba(15, 23, 42, 0.35));
}
.crm-cf-design-pick-body {
    padding: 0.85rem 1rem 1rem;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 0.5rem;
}
.crm-cf-design-pick-meta strong {
    display: block;
    font-size: 0.92rem;
    color: #0f172a;
    margin-bottom: 0.15rem;
}
.crm-cf-design-pick-meta small {
    font-size: 0.75rem;
    color: #64748b;
    line-height: 1.35;
}
.crm-cf-design-pick-check {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    border: 2px solid #cbd5e1;
    display: flex;
    align-items: center;
    justify-content: center;
    color: transparent;
    font-size: 0.7rem;
    flex-shrink: 0;
    margin-top: 2px;
    transition: all 0.2s;
}
.crm-cf-design-pick input:checked + .crm-cf-design-pick-card .crm-cf-design-pick-check {
    background: #2563eb;
    border-color: #2563eb;
    color: #fff;
}

.crm-cf-live-preview-wrap {
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    overflow: hidden;
    background: linear-gradient(165deg, #f8fafc, #f1f5f9);
    box-shadow: 0 12px 40px rgba(15, 23, 42, 0.08);
}
.crm-cf-live-preview-head {
    padding: 1rem 1.1rem 0.85rem;
    background: #fff;
    border-bottom: 1px solid #e2e8f0;
}
.crm-cf-live-preview-head h6 {
    margin: 0 0 0.2rem;
    font-size: 0.88rem;
    font-weight: 800;
    color: #0f172a;
}
.crm-cf-live-preview-head p {
    margin: 0;
    font-size: 0.78rem;
    color: #64748b;
}
.crm-cf-device {
    margin: 1rem;
    border-radius: 14px;
    overflow: hidden;
    background: #1e293b;
    box-shadow: 0 16px 40px rgba(15, 23, 42, 0.2);
    border: 1px solid #334155;
}
.crm-cf-device-chrome {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding: 0.7rem 1rem;
    background: linear-gradient(180deg, #334155, #1e293b);
    border-bottom: 1px solid #475569;
}
.crm-cf-device-dots { display: flex; gap: 7px; flex-shrink: 0; }
.crm-cf-device-dots span {
    width: 11px;
    height: 11px;
    border-radius: 50%;
    box-shadow: inset 0 -1px 2px rgba(0,0,0,0.2);
}
.crm-cf-device-dots span:nth-child(1) { background: #f87171; }
.crm-cf-device-dots span:nth-child(2) { background: #fbbf24; }
.crm-cf-device-dots span:nth-child(3) { background: #4ade80; }
.crm-cf-device-url {
    flex: 1;
    min-width: 0;
    background: rgba(15, 23, 42, 0.55);
    border-radius: 8px;
    padding: 0.4rem 0.75rem;
    font-size: 0.7rem;
    color: #94a3b8;
    border: 1px solid #475569;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
}
.crm-cf-device-viewport {
    position: relative;
    width: 100%;
    height: 420px;
    overflow: hidden;
    background: #0f172a;
}
.crm-cf-device-viewport iframe {
    position: absolute;
    top: 0;
    left: 0;
    width: 1100px;
    height: 720px;
    border: 0;
    transform-origin: 0 0;
}
.crm-cf-live-preview-note {
    margin: 0;
    padding: 0.75rem 1.1rem 1rem;
    font-size: 0.72rem;
    color: #64748b;
    background: #fff;
    border-top: 1px solid #e2e8f0;
}
.crm-cf-live-preview-placeholder {
    padding: 2.5rem 1.5rem;
    text-align: center;
}
.crm-cf-live-preview-placeholder-icon {
    width: 64px;
    height: 64px;
    margin: 0 auto 1rem;
    border-radius: 18px;
    background: linear-gradient(135deg, #dbeafe, #e0e7ff);
    color: #2563eb;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}
.crm-cf-live-preview-placeholder h6 {
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 0.35rem;
}
.crm-cf-live-preview-placeholder p {
    margin: 0;
    font-size: 0.82rem;
    color: #64748b;
    max-width: 260px;
    margin-left: auto;
    margin-right: auto;
    line-height: 1.5;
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
                    value="{{ old('name', $form?->name ?? '') }}" placeholder="e.g. Kharar landing page" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label>Description</label>
                <textarea name="description" rows="2" class="form-control" placeholder="Shown on the public form hero">{{ old('description', $form?->description ?? '') }}</textarea>
            </div>
            <div class="row">
                <div class="col-md-6 form-group">
                    <label>Lead source</label>
                    <select name="lead_source" class="form-control custom-select">
                        @foreach($sourceOptions as $source)
                        <option value="{{ $source }}" @selected(old('lead_source', $form?->lead_source ?? 'Website') === $source)>{{ $source }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 form-group">
                    <label>Origin label</label>
                    <input type="text" name="lead_origin" class="form-control"
                        value="{{ old('lead_origin', $form?->lead_origin ?? '') }}"
                        placeholder="Form: Kharar landing page">
                    <small class="text-muted">Used to filter leads by this form in Leads.</small>
                </div>
            </div>
        </div>

        <div class="crm-panel p-4 mb-3">
            <h5 class="font-weight-bold mb-1">Design theme</h5>
            <p class="text-muted small mb-3">Pick a look for your public form — preview updates instantly on the right.</p>

            <div class="crm-cf-design-list">
                @foreach($designOptions as $key => $design)
                <label class="crm-cf-design-pick">
                    <input type="radio" name="design" value="{{ $key }}" class="js-cf-design-radio"
                        data-design-label="{{ $design['label'] ?? $key }}"
                        {{ $selectedDesign === $key ? 'checked' : '' }}>
                    <div class="crm-cf-design-pick-card">
                        <div class="crm-cf-design-pick-swatch" style="background: {{ $design['hero'] ?? '#2563eb' }}"></div>
                        <div class="crm-cf-design-pick-body">
                            <div class="crm-cf-design-pick-meta">
                                <strong>{{ $design['label'] ?? $key }}</strong>
                                <small>{{ $design['description'] ?? '' }}</small>
                            </div>
                            <span class="crm-cf-design-pick-check"><i class="fas fa-check"></i></span>
                        </div>
                    </div>
                </label>
                @endforeach
            </div>
            @error('design')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
        </div>

        <div class="crm-panel p-4 mb-3 d-lg-none">
            @include('partials.capture-form-live-preview', [
                'form' => $form,
                'selectedDesign' => $selectedDesign,
                'previewHeading' => $previewHeading,
                'previewSubheading' => $previewSubheading,
                'designOptions' => $designOptions,
            ])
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
                <input type="text" name="heading" class="form-control js-cf-preview-heading-input"
                    value="{{ old('heading', $settings['heading'] ?? '') }}" placeholder="{{ config('crm.labels.capture_heading', 'Get in touch') }}">
            </div>
            <div class="form-group">
                <label>Subheading</label>
                <input type="text" name="subheading" class="form-control js-cf-preview-subheading-input"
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
        <div class="d-none d-lg-block mb-3">
            @include('partials.capture-form-live-preview', [
                'form' => $form,
                'selectedDesign' => $selectedDesign,
                'previewHeading' => $previewHeading,
                'previewSubheading' => $previewSubheading,
                'designOptions' => $designOptions,
            ])
        </div>

        <div class="crm-panel p-4 mb-3">
            <h5 class="font-weight-bold mb-3">Settings</h5>
            <div class="custom-control custom-switch mb-3">
                <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1"
                    {{ old('is_active', $form?->is_active ?? true) ? 'checked' : '' }}>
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

function scaleCfPreviewIframes() {
    document.querySelectorAll('.js-cf-device-viewport').forEach(function (viewport) {
        var iframe = viewport.querySelector('.js-cf-live-preview-iframe');
        if (!iframe) return;
        var frameWidth = 1100;
        var frameHeight = 720;
        var scale = viewport.clientWidth / frameWidth;
        iframe.style.transform = 'scale(' + scale + ')';
        viewport.style.height = Math.round(frameHeight * scale) + 'px';
    });
}

function buildCfPreviewUrl(baseUrl) {
    var design = document.querySelector('.js-cf-design-radio:checked')?.value || 'ocean';
    var heading = document.querySelector('.js-cf-preview-heading-input')?.value?.trim() || '';
    var sub = document.querySelector('.js-cf-preview-subheading-input')?.value?.trim() || '';
    var desc = document.querySelector('textarea[name="description"]')?.value?.trim() || '';
    var params = new URLSearchParams({ preview: '1', design: design });
    if (heading) params.set('heading', heading);
    if (sub) params.set('subheading', sub);
    else if (desc) params.set('subheading', desc);
    return baseUrl + '?' + params.toString();
}

var cfPreviewTimer;
function reloadCfLivePreview() {
    clearTimeout(cfPreviewTimer);
    cfPreviewTimer = setTimeout(function () {
        document.querySelectorAll('.js-cf-live-preview-iframe').forEach(function (iframe) {
            var baseUrl = iframe.getAttribute('data-base-url');
            if (!baseUrl) return;
            iframe.src = buildCfPreviewUrl(baseUrl);
        });
        setTimeout(scaleCfPreviewIframes, 100);
    }, 350);
}

document.querySelectorAll('.js-cf-design-radio').forEach(function (radio) {
    radio.addEventListener('change', function () {
        var label = radio.getAttribute('data-design-label') || radio.value;
        document.querySelectorAll('.js-cf-design-label').forEach(function (el) {
            el.textContent = label;
        });
        reloadCfLivePreview();
    });
});

document.querySelector('.js-cf-preview-heading-input')?.addEventListener('input', reloadCfLivePreview);
document.querySelector('.js-cf-preview-subheading-input')?.addEventListener('input', reloadCfLivePreview);
document.querySelector('textarea[name="description"]')?.addEventListener('input', reloadCfLivePreview);

window.addEventListener('resize', scaleCfPreviewIframes);
document.addEventListener('DOMContentLoaded', scaleCfPreviewIframes);
scaleCfPreviewIframes();
</script>
@endonce
