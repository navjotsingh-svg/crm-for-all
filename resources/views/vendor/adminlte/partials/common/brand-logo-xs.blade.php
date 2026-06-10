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
    $brandLogoUrl = config('saas.logo_url') ?: asset(config('saas.logo_path', 'img/realtyiq-logo.png'));
@endphp

<a href="{{ $dashboard_url }}"
    @if($layoutHelper->isLayoutTopnavEnabled())
        class="navbar-brand {{ config('adminlte.classes_brand') }} crm-brand-link"
    @else
        class="brand-link {{ config('adminlte.classes_brand') }} crm-brand-link crm-brand-link--realtyiq"
    @endif>

    <span class="crm-brand-logo-wrap">
        <img src="{{ $hasLogo ? asset(config('adminlte.logo_img')) : $brandLogoUrl }}"
             alt="{{ config('adminlte.logo_img_alt', config('saas.name', 'RealtyIQ')) }}"
             class="crm-brand-img-full">
    </span>

</a>
