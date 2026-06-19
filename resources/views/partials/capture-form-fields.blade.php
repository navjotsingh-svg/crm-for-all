@php
    $form = $form ?? null;
    $fieldCatalog = $fieldCatalog ?? config('capture_forms.field_catalog', []);
    $sourceOptions = $sourceOptions ?? config('capture_forms.source_options', []);
    $agents = $agents ?? collect();
    $selectedFields = old('fields', $form?->fields ?? \App\Models\LeadCaptureForm::defaultFields());
    $settings = $form?->settings ?? [];
@endphp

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
                <textarea name="description" rows="2" class="form-control" placeholder="Shown above the public form">{{ old('description', $form->description ?? '') }}</textarea>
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
            <h5 class="font-weight-bold mb-3">Public form fields</h5>
            <p class="text-muted small mb-3">Name and phone are always required.</p>
            <div class="row">
                @foreach($fieldCatalog as $key => $meta)
                <div class="col-md-6 mb-2">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox" class="custom-control-input" id="field_{{ $key }}"
                            name="fields[{{ $key }}]" value="1"
                            {{ !empty($selectedFields[$key]) ? 'checked' : '' }}>
                        <label class="custom-control-label" for="field_{{ $key }}">{{ $meta['label'] ?? $key }}</label>
                    </div>
                </div>
                @endforeach
            </div>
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
</script>
@endonce
