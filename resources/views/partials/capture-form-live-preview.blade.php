@php
    $form = $form ?? null;
    $selectedDesign = $selectedDesign ?? config('capture_forms.default_design', 'ocean');
    $previewHeading = $previewHeading ?? config('crm.labels.capture_heading', 'Get in touch');
    $previewSubheading = $previewSubheading ?? 'Share your requirements with our team';
    $designOptions = $designOptions ?? config('capture_forms.designs', []);
    $selectedDesignMeta = $designOptions[$selectedDesign] ?? [];
    $previewUrl = null;

    if ($form) {
        $previewUrl = route('capture-forms.public.show', $form->public_token).'?'.http_build_query(array_filter([
            'preview' => 1,
            'design' => $selectedDesign,
            'heading' => $previewHeading !== config('crm.labels.capture_heading', 'Get in touch') ? $previewHeading : null,
            'subheading' => $previewSubheading,
        ]));
    }
@endphp

<div class="crm-cf-live-preview-wrap">
    <div class="crm-cf-live-preview-head">
        <h6><i class="fas fa-desktop mr-1 text-primary"></i> Live preview</h6>
        <p>Theme: <strong class="js-cf-design-label">{{ $selectedDesignMeta['label'] ?? $selectedDesign }}</strong></p>
    </div>

    @if($previewUrl)
    <div class="crm-cf-device js-cf-device">
        <div class="crm-cf-device-chrome">
            <div class="crm-cf-device-dots"><span></span><span></span><span></span></div>
            <div class="crm-cf-device-url js-cf-device-url">{{ $form->publicUrl() }}</div>
        </div>
        <div class="crm-cf-device-viewport js-cf-device-viewport">
            <iframe
                class="js-cf-live-preview-iframe"
                src="{{ $previewUrl }}"
                data-base-url="{{ route('capture-forms.public.show', $form->public_token) }}"
                title="Capture form preview"
                loading="lazy"
            ></iframe>
        </div>
    </div>
    <p class="crm-cf-live-preview-note">
        <i class="fas fa-info-circle mr-1"></i>
        Updates as you change theme and copy. Save to apply field or logo changes.
    </p>
    @else
    <div class="crm-cf-live-preview-placeholder">
        <div class="crm-cf-live-preview-placeholder-icon">
            <i class="fas fa-magic"></i>
        </div>
        <h6>Preview after save</h6>
        <p>Create the form first — then you will see a pixel-perfect live preview of your public page here.</p>
    </div>
    @endif
</div>
