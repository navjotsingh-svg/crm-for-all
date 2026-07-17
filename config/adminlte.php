<?php

$crmSaasName = env('SAAS_NAME', 'Girafe IQ');
$crmSaasLogo = '/' . ltrim(env('SAAS_LOGO_PATH', 'img/realtyiq-logo.png'), '/');

$crmThemeCss = 'css/crm-adminlte.css';
$crmThemeCssFile = public_path($crmThemeCss);
if (is_readable($crmThemeCssFile)) {
    $crmThemeCss .= '?v=' . filemtime($crmThemeCssFile);
}

return [

    /*
    |--------------------------------------------------------------------------
    | Title
    |--------------------------------------------------------------------------
    |
    | Here you can change the default title of your admin panel.
    |
    | For detailed instructions you can look the title section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'title' => $crmSaasName,
    'title_prefix' => '',
    'title_postfix' => '',

    /*
    |--------------------------------------------------------------------------
    | Favicon
    |--------------------------------------------------------------------------
    |
    | Here you can activate the favicon.
    |
    | For detailed instructions you can look the favicon section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'use_ico_only' => false,
    'use_full_favicon' => false,

    /*
    |--------------------------------------------------------------------------
    | Google Fonts
    |--------------------------------------------------------------------------
    |
    | Here you can allow or not the use of external google fonts. Disabling the
    | google fonts may be useful if your admin panel internet access is
    | restricted somehow.
    |
    | For detailed instructions you can look the google fonts section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'google_fonts' => [
        'allowed' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Logo
    |--------------------------------------------------------------------------
    |
    | Here you can change the logo of your admin panel.
    |
    | For detailed instructions you can look the logo section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'logo_img' => $crmSaasLogo,
    'logo_img_class' => 'brand-image crm-brand-img-full',
    'logo_img_xl' => null,
    'logo_img_xl_class' => 'brand-image-xs',
    'logo_img_alt' => $crmSaasName,

    /*
    |--------------------------------------------------------------------------
    | Authentication Logo
    |--------------------------------------------------------------------------
    |
    | Here you can setup an alternative logo to use on your login and register
    | screens. When disabled, the admin panel logo will be used instead.
    |
    | For detailed instructions you can look the auth logo section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'auth_logo' => [
        'enabled' => false,
        'img' => [
            'path' => ltrim($crmSaasLogo, '/'),
            'alt' => $crmSaasName,
            'class' => '',
            'width' => 50,
            'height' => 50,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Preloader Animation
    |--------------------------------------------------------------------------
    |
    | Here you can change the preloader animation configuration. Currently, two
    | modes are supported: 'fullscreen' for a fullscreen preloader animation
    | and 'cwrapper' to attach the preloader animation into the content-wrapper
    | element and avoid overlapping it with the sidebars and the top navbar.
    |
    | For detailed instructions you can look the preloader section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'preloader' => [
        'enabled' => true,
        'mode' => 'fullscreen',
        'img' => [
            'path' => ltrim($crmSaasLogo, '/'),
            'alt' => $crmSaasName,
            'effect' => 'animation__shake',
            'width' => 60,
            'height' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Menu
    |--------------------------------------------------------------------------
    |
    | Here you can activate and change the user menu.
    |
    | For detailed instructions you can look the user menu section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'usermenu_enabled' => true,
    'usermenu_header' => true,
    'usermenu_header_class' => 'crm-user-header',
    'usermenu_image' => false,
    'usermenu_desc' => true,
    'usermenu_profile_url' => false,

    /*
    |--------------------------------------------------------------------------
    | Layout
    |--------------------------------------------------------------------------
    |
    | Here we change the layout of your admin panel.
    |
    | For detailed instructions you can look the layout section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'layout_topnav' => null,
    'layout_boxed' => null,
    'layout_fixed_sidebar' => true,
    'layout_fixed_navbar' => true,
    'layout_fixed_footer' => null,
    'layout_dark_mode' => null,

    /*
    |--------------------------------------------------------------------------
    | Authentication Views Classes
    |--------------------------------------------------------------------------
    |
    | Here you can change the look and behavior of the authentication views.
    |
    | For detailed instructions you can look the auth classes section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'classes_auth_card' => 'card-outline card-primary',
    'classes_auth_header' => '',
    'classes_auth_body' => '',
    'classes_auth_footer' => '',
    'classes_auth_icon' => '',
    'classes_auth_btn' => 'btn-flat btn-primary',

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Classes
    |--------------------------------------------------------------------------
    |
    | Here you can change the look and behavior of the admin panel.
    |
    | For detailed instructions you can look the admin panel classes here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'classes_body' => 'crm-admin-ui',
    'classes_brand' => '',
    'classes_brand_text' => '',
    'classes_content_wrapper' => '',
    'classes_content_header' => '',
    'classes_content' => '',
    'classes_sidebar' => 'sidebar-dark-primary elevation-4 crm-sidebar',
    'classes_sidebar_nav' => 'nav-child-indent',
    'classes_topnav' => 'navbar-white navbar-light border-0 crm-topnav',
    'classes_topnav_nav' => 'navbar-expand',
    'classes_topnav_container' => 'container',

    /*
    |--------------------------------------------------------------------------
    | Sidebar
    |--------------------------------------------------------------------------
    |
    | Here we can modify the sidebar of the admin panel.
    |
    | For detailed instructions you can look the sidebar section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'sidebar_mini' => 'lg',
    'sidebar_collapse' => false,
    'sidebar_collapse_auto_size' => false,
    'sidebar_collapse_remember' => false,
    'sidebar_collapse_remember_no_transition' => true,
    'sidebar_scrollbar_theme' => 'os-theme-light',
    'sidebar_scrollbar_auto_hide' => 'l',
    'sidebar_nav_accordion' => true,
    'sidebar_nav_animation_speed' => 300,

    /*
    |--------------------------------------------------------------------------
    | Control Sidebar (Right Sidebar)
    |--------------------------------------------------------------------------
    |
    | Here we can modify the right sidebar aka control sidebar of the admin panel.
    |
    | For detailed instructions you can look the right sidebar section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'right_sidebar' => false,
    'right_sidebar_icon' => 'fas fa-cogs',
    'right_sidebar_theme' => 'dark',
    'right_sidebar_slide' => true,
    'right_sidebar_push' => true,
    'right_sidebar_scrollbar_theme' => 'os-theme-light',
    'right_sidebar_scrollbar_auto_hide' => 'l',

    /*
    |--------------------------------------------------------------------------
    | URLs
    |--------------------------------------------------------------------------
    |
    | Here we can modify the url settings of the admin panel.
    |
    | For detailed instructions you can look the urls section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'use_route_url' => false,
    'dashboard_url' => 'admin/dashboard',
    'logout_url' => 'logout',
    'login_url' => 'login',
    'register_url' => 'register',
    'password_reset_url' => 'password/reset',
    'password_email_url' => 'password/email',
    'profile_url' => false,
    'disable_darkmode_routes' => false,

    /*
    |--------------------------------------------------------------------------
    | Laravel Asset Bundling
    |--------------------------------------------------------------------------
    |
    | Here we can enable the Laravel Asset Bundling option for the admin panel.
    | Currently, the next modes are supported: 'mix', 'vite' and 'vite_js_only'.
    | When using 'vite_js_only', it's expected that your CSS is imported using
    | JavaScript. Typically, in your application's 'resources/js/app.js' file.
    | If you are not using any of these, leave it as 'false'.
    |
    | For detailed instructions you can look the asset bundling section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Other-Configuration
    |
    */

    'laravel_asset_bundling' => false,
    'laravel_css_path' => 'css/app.css',
    'laravel_js_path' => 'js/app.js',

    /*
    |--------------------------------------------------------------------------
    | Menu Items
    |--------------------------------------------------------------------------
    |
    | Here we can modify the sidebar/top navigation of the admin panel.
    |
    | For detailed instructions you can look here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Menu-Configuration
    |
    */

    'menu' => [
    ['header' => 'CHANNEL PARTNER', 'can' => 'organization'],
    [
        'text' => 'Partner Dashboard',
        'url'  => 'organization/dashboard',
        'icon' => 'fas fa-sitemap',
        'can'  => 'organization',
    ],
    [
        'text' => 'Companies',
        'url'  => 'organization/companies',
        'icon' => 'fas fa-building',
        'can'  => 'organization',
    ],
    [
        'text' => 'Add Company',
        'url'  => 'organization/companies/create',
        'icon' => 'fas fa-plus',
        'can'  => 'organization',
    ],
    [
        'text' => 'Billing',
        'url'  => 'organization/billing',
        'icon' => 'fas fa-credit-card',
        'can'  => 'organization',
    ],
    [
        'text' => 'Meta lead ads',
        'url'  => 'organization/integrations/meta',
        'icon' => 'fab fa-facebook',
        'can'  => 'organization',
    ],
    ['header' => 'PLATFORM', 'can' => 'super_admin'],
    [
        'text' => 'Platform Dashboard',
        'url'  => 'superadmin/dashboard',
        'icon' => 'fas fa-globe',
        'can'  => 'super_admin',
    ],
    [
        'text' => 'Tenants',
        'url'  => 'superadmin/tenants',
        'icon' => 'fas fa-building',
        'can'  => 'super_admin',
    ],
    [
        'text' => 'Staff packages',
        'url'  => 'superadmin/plans',
        'icon' => 'fas fa-tags',
        'can'  => 'super_admin',
    ],
    [
        'text' => 'Billing & revenue',
        'url'  => 'superadmin/billing',
        'icon' => 'fas fa-receipt',
        'can'  => 'super_admin',
    ],
    ['header' => 'CRM', 'can' => 'admin'],
    ['header' => 'CRM', 'can' => 'sales_manager'],
    ['header' => 'CRM', 'can' => 'staff'],
    ['header' => 'RECEPTION', 'can' => 'receptionist'],
    [
        'text' => 'Visitor desk',
        'url'  => 'reception',
        'icon' => 'fas fa-concierge-bell',
        'can'  => 'receptionist',
        'industry_module' => 'reception',
    ],
    [
        'text' => 'Reports',
        'url'  => 'reports',
        'icon' => 'fas fa-chart-bar',
        'can'  => 'admin',
        'industry_module' => 'reports',
    ],
    [
        'text' => 'Billing',
        'url'  => 'admin/billing',
        'icon' => 'fas fa-credit-card',
        'can'  => 'admin',
    ],
    [
        'text' => 'Staff',
        'url'  => 'staff',
        'icon' => 'fas fa-users',
        'can'  => 'admin',
    ],
    [
        'text' => 'Lead distribution',
        'url'  => 'admin/lead-distribution',
        'icon' => 'fas fa-random',
        'can'  => 'admin',
        'industry_module' => 'lead_distribution',
    ],
    [
        'text' => 'Dashboard',
        'url'  => 'admin/dashboard',
        'icon' => 'fas fa-tachometer-alt',
        'can'  => 'admin',
    ],
    [
        'text' => 'Dashboard',
        'url'  => 'staff/dashboard',
        'icon' => 'fas fa-tachometer-alt',
        'can'  => 'staff',
    ],
    [
        'text' => 'Tasks',
        'url'  => 'tasks',
        'icon' => 'fas fa-tasks',
        'can'  => 'staff',
    ],
    [
        'text' => 'Leads',
        'url'  => 'leads',
        'icon' => 'fas fa-user-plus',
        'can'  => 'staff',
    ],
    [
        'text' => 'Data',
        'url'  => 'my-data',
        'icon' => 'fas fa-database',
        'can'  => 'agent',
        'industry_module' => 'data',
    ],
    [
        'text' => 'Tasks',
        'url'  => 'tasks',
        'icon' => 'fas fa-tasks',
        'can'  => 'admin',
    ],
    [
        'text' => 'Leads',
        'url'  => 'all-leads',
        'icon' => 'fas fa-user-plus',
        'can'  => 'admin',
    ],
    [
        'text' => 'Data',
        'url'  => 'admin/data',
        'icon' => 'fas fa-file-import',
        'can'  => 'admin',
        'industry_module' => 'data',
    ],
    [
        'text' => 'Data distribution',
        'url'  => 'admin/data-distribution',
        'icon' => 'fas fa-random',
        'can'  => 'admin',
        'industry_module' => 'data',
    ],
    [
        'text' => 'View data',
        'url'  => 'view-data',
        'icon' => 'fas fa-table',
        'can'  => 'sales_manager',
        'industry_module' => 'data',
    ],
    [
        'text' => 'Integrations',
        'url'  => 'admin/integrations',
        'icon' => 'fas fa-plug',
        'can'  => 'admin',
        'industry_module' => 'integrations',
    ],
    [
        'text' => 'Capture forms',
        'url'  => 'capture-forms',
        'icon' => 'fas fa-clipboard-list',
        'can'  => 'admin',
        'industry_module' => 'capture_forms',
    ],
    [
        'text' => 'Follow Up',
        'url'  => 'all-follow-up',
        'icon' => 'fas fa-calendar-check',
        'can'  => 'admin',
    ],
    [
        'text' => 'Products',
        'url'  => 'projects',
        'icon' => 'fas fa-building',
        'can'  => 'admin',
        'industry_module' => 'products',
    ],
    [
        'text' => 'Status',
        'url'  => 'status',
        'icon' => 'fas fa-info-circle',
        'can'  => 'admin',
    ],
    [
        'text' => 'Reception',
        'url'  => 'reception',
        'icon' => 'fas fa-concierge-bell',
        'can'  => 'admin',
        'industry_module' => 'reception',
    ],
    [
        'text' => 'Catalog links',
        'url'  => 'staff/property-links',
        'icon' => 'fas fa-link',
        'can'  => 'staff',
        'industry_module' => 'catalog_links',
    ],
    [
        'text' => 'My Activity',
        'url'  => 'my-activity',
        'icon' => 'fas fa-tasks',
        'can'  => 'staff',
    ],
    [
        'text' => 'Follow Up',
        'url'  => 'follow-up',
        'icon' => 'fas fa-calendar-check',
        'can'  => 'staff',
    ],

],


    /*
    |--------------------------------------------------------------------------
    | Menu Filters
    |--------------------------------------------------------------------------
    |
    | Here we can modify the menu filters of the admin panel.
    |
    | For detailed instructions you can look the menu filters section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Menu-Configuration
    |
    */

    'filters' => [
        JeroenNoten\LaravelAdminLte\Menu\Filters\GateFilter::class,
        App\Menu\Filters\IndustryModuleFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\HrefFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\SearchFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ActiveFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ClassesFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\LangFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\DataFilter::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Plugins Initialization
    |--------------------------------------------------------------------------
    |
    | Here we can modify the plugins used inside the admin panel.
    |
    | For detailed instructions you can look the plugins section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Plugins-Configuration
    |
    */

    'plugins' => [
        'CrmTheme' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'css',
                    'asset' => true,
                    'location' => $crmThemeCss,
                ],
                [
                    'type' => 'js',
                    'asset' => true,
                    'location' => 'js/crm-task-reminders.js',
                ],
            ],
        ],
        'Datatables' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css',
                ],
            ],
        ],
        'Select2' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.css',
                ],
            ],
        ],
        'Chartjs' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/Chart.js/2.7.0/Chart.bundle.min.js',
                ],
            ],
        ],
        'Sweetalert2' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.jsdelivr.net/npm/sweetalert2@8',
                ],
            ],
        ],
        'Pace' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/themes/blue/pace-theme-center-radar.min.css',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/pace.min.js',
                ],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | IFrame
    |--------------------------------------------------------------------------
    |
    | Here we change the IFrame mode configuration. Note these changes will
    | only apply to the view that extends and enable the IFrame mode.
    |
    | For detailed instructions you can look the iframe mode section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/IFrame-Mode-Configuration
    |
    */

    'iframe' => [
        'default_tab' => [
            'url' => null,
            'title' => null,
        ],
        'buttons' => [
            'close' => true,
            'close_all' => true,
            'close_all_other' => true,
            'scroll_left' => true,
            'scroll_right' => true,
            'fullscreen' => true,
        ],
        'options' => [
            'loading_screen' => 1000,
            'auto_show_new_tab' => true,
            'use_navbar_items' => true,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Livewire
    |--------------------------------------------------------------------------
    |
    | Here we can enable the Livewire support.
    |
    | For detailed instructions you can look the livewire here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Other-Configuration
    |
    */

    'livewire' => false,
];
