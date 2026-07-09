@inject('layoutHelper', 'JeroenNoten\LaravelAdminLte\Helpers\LayoutHelper')

<nav class="main-header navbar {{ config('adminlte.classes_topnav_nav', 'navbar-expand') }} {{ config('adminlte.classes_topnav', 'navbar-white navbar-light') }} crm-topnav">

    <ul class="navbar-nav">
        @include('adminlte::partials.navbar.menu-item-left-sidebar-toggler')

        @auth
        <li class="nav-item crm-navbar-welcome d-none d-lg-flex align-items-center">
            <div class="px-2">
                <span class="crm-navbar-greeting">Hello, {{ Auth::user()->name }}</span>
                <span class="crm-navbar-role">
                    @if(Auth::user()->role === 'admin') Agency Admin
                    @elseif(Auth::user()->role === 'staff') Sales Agent
                    @elseif(Auth::user()->role === 'organization') Channel Partner
                    @elseif(Auth::user()->role === 'super_admin') Platform Admin
                    @else {{ ucfirst(Auth::user()->role) }}
                    @endif
                </span>
            </div>
        </li>
        @endauth

        @each('adminlte::partials.navbar.menu-item', $adminlte->menu('navbar-left'), 'item')
        @yield('content_top_nav_left')
    </ul>

    <ul class="navbar-nav ml-auto">
        @yield('content_top_nav_right')

        <li class="nav-item d-none d-md-flex align-items-center">
            <span class="crm-navbar-date">
                <i class="far fa-calendar-alt"></i>{{ now()->format('D, d M Y') }}
            </span>
        </li>

        @auth
        @if(auth()->user()->role === 'admin' && auth()->user()->company_id)
        <li class="nav-item d-flex align-items-center">
            <button type="button" class="crm-bella-nav-btn" id="crmBellaNavBtn" title="Ask Bella" aria-label="Ask Bella AI assistant">
                <i class="fas fa-robot"></i>
            </button>
        </li>
        @endif
        @endauth

        @each('adminlte::partials.navbar.menu-item', $adminlte->menu('navbar-right'), 'item')

        @if(Auth::user())
            @if(config('adminlte.usermenu_enabled'))
                @include('vendor.adminlte.partials.navbar.menu-item-dropdown-user-menu')
            @else
                @include('adminlte::partials.navbar.menu-item-logout-link')
            @endif
        @endif

        @if($layoutHelper->isRightSidebarEnabled())
            @include('adminlte::partials.navbar.menu-item-right-sidebar-toggler')
        @endif
    </ul>

</nav>

@auth
@if(auth()->user()->role === 'admin' && auth()->user()->company_id)
    @include('partials.bella-chat-widget')
@endif
@endauth
