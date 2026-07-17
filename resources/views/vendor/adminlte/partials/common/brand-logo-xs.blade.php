@inject('layoutHelper', 'JeroenNoten\LaravelAdminLte\Helpers\LayoutHelper')

@php
    $dashboard_url = match (auth()->user()?->role) {
        'super_admin' => route('superadmin.dashboard'),
        'organization' => route('organization.dashboard'),
        'staff', 'sales_manager' => route('company-dashboard'),
        'admin' => route('dashboard'),
        default => url('/'),
    };

    $logoRel = ltrim(config('saas.logo_path', 'img/realtyiq-logo.png'), '/');
    $logoFile = public_path($logoRel);
    $logoVersion = is_readable($logoFile) ? (string) filemtime($logoFile) : (string) env('APP_ASSET_VERSION', '1');
    $brandLogoUrl = config('saas.logo_url') ?: asset($logoRel) . '?v=' . $logoVersion;
@endphp

@once
<style>
    /* Inline fallback so sidebar logo stays readable when server caches old CSS */
    .main-sidebar.crm-sidebar .crm-brand-link--realtyiq {
        padding: 0.55rem 0.65rem !important;
        justify-content: center !important;
        min-height: auto;
        overflow: hidden;
    }
    .main-sidebar.crm-sidebar .crm-brand-logo-wrap {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        max-height: 52px;
        padding: 0.3rem 0.4rem;
        background: #ffffff !important;
        border: 1px solid rgba(226, 232, 240, 0.95);
        border-radius: 10px;
        box-shadow: 0 4px 18px rgba(0, 0, 0, 0.2);
        overflow: hidden;
    }
    .main-sidebar.crm-sidebar .crm-brand-img-full {
        display: block !important;
        width: 100% !important;
        max-width: 100% !important;
        height: auto !important;
        max-height: 44px !important;
        padding: 0 !important;
        margin: 0 !important;
        background: transparent !important;
        border-radius: 0 !important;
        box-shadow: none !important;
        object-fit: contain !important;
        object-position: center center;
        opacity: 1 !important;
        float: none !important;
    }
    .sidebar-mini.sidebar-collapse .main-sidebar.crm-sidebar .crm-brand-logo-wrap {
        padding: 0.35rem;
        border-radius: 10px;
    }
    .sidebar-mini.sidebar-collapse .main-sidebar.crm-sidebar .crm-brand-img-full {
        width: 36px !important;
        max-width: 36px !important;
        max-height: 36px !important;
        object-fit: cover;
        object-position: center top;
    }
</style>
@endonce

<a href="{{ $dashboard_url }}"
    @if($layoutHelper->isLayoutTopnavEnabled())
        class="navbar-brand {{ config('adminlte.classes_brand') }} crm-brand-link"
    @else
        class="brand-link {{ config('adminlte.classes_brand') }} crm-brand-link crm-brand-link--realtyiq"
    @endif>

    <span class="crm-brand-logo-wrap">
        <img src="{{ $brandLogoUrl }}"
             alt="{{ config('adminlte.logo_img_alt', config('saas.name', 'Girafe IQ')) }}"
             class="crm-brand-img-full"
             width="260"
             height="76">
    </span>

</a>
