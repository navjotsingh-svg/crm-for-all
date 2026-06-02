@inject('layoutHelper', 'JeroenNoten\LaravelAdminLte\Helpers\LayoutHelper')

@php
    $dashboard_url = match (auth()->user()?->role) {
        'super_admin' => route('superadmin.dashboard'),
        'organization' => route('organization.dashboard'),
        'staff' => route('company-dashboard'),
        'admin' => route('dashboard'),
        default => url('/'),
    };
    $logoPath = ltrim(config('adminlte.logo_img', ''), '/');
    $hasLogo = $logoPath && file_exists(public_path($logoPath));
@endphp

<a href="{{ $dashboard_url }}"
    @if($layoutHelper->isLayoutTopnavEnabled())
        class="navbar-brand {{ config('adminlte.classes_brand') }} crm-brand-link"
    @else
        class="brand-link {{ config('adminlte.classes_brand') }} crm-brand-link"
    @endif>

    @if($hasLogo)
        <img src="{{ asset(config('adminlte.logo_img')) }}"
             alt="{{ config('adminlte.logo_img_alt', 'Logo') }}"
             class="{{ config('adminlte.logo_img_class', 'brand-image') }} crm-brand-img">
    @else
        <span class="crm-brand-icon"><i class="fas fa-building"></i></span>
    @endif

    <span class="crm-brand-text-wrap">
        <span class="crm-brand-name">{{ config('saas.name', 'RealEstate CRM') }}</span>
        <span class="crm-brand-tagline">Sales platform</span>
    </span>

</a>
