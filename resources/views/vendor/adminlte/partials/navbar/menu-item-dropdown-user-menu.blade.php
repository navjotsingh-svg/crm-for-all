@php
    $logout_url = View::getSection('logout_url') ?? config('adminlte.logout_url', 'logout');
    $profile_url = View::getSection('profile_url') ?? config('adminlte.profile_url', 'logout');

    if (config('adminlte.usermenu_profile_url', false) && method_exists(Auth::user(), 'adminlte_profile_url')) {
        $profile_url = Auth::user()->adminlte_profile_url();
    }

    if (config('adminlte.use_route_url', false)) {
        $profile_url = $profile_url ? route($profile_url) : '';
        $logout_url = $logout_url ? route($logout_url) : '';
    } else {
        $profile_url = $profile_url ? url($profile_url) : '';
        $logout_url = $logout_url ? url($logout_url) : '';
    }

    $nameParts = explode(' ', Auth::user()->name);
    $initials = '';
    foreach (array_slice($nameParts, 0, 2) as $part) {
        $initials .= strtoupper(substr($part, 0, 1));
    }
@endphp

<li class="nav-item dropdown user-menu">

    <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">
        @if(config('adminlte.usermenu_image') && method_exists(Auth::user(), 'adminlte_image') && Auth::user()->adminlte_image())
            <img src="{{ Auth::user()->adminlte_image() }}" class="user-image img-circle elevation-2" alt="{{ Auth::user()->name }}">
        @else
            <span class="crm-user-avatar">{{ $initials }}</span>
        @endif
        <span class="d-none d-md-inline ml-1">{{ Auth::user()->name }}</span>
    </a>

    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">

        @if(!View::hasSection('usermenu_header') && config('adminlte.usermenu_header'))
            <li class="user-header crm-user-header @if(!config('adminlte.usermenu_image')) h-auto @endif">
                @if(config('adminlte.usermenu_image') && method_exists(Auth::user(), 'adminlte_image') && Auth::user()->adminlte_image())
                    <img src="{{ Auth::user()->adminlte_image() }}" class="img-circle elevation-2" alt="{{ Auth::user()->name }}">
                @else
                    <span class="crm-user-avatar d-inline-flex mb-2" style="width:56px;height:56px;font-size:1.25rem;">{{ $initials }}</span>
                @endif
                <p class="@if(!config('adminlte.usermenu_image')) mt-0 @endif mb-0">
                    {{ Auth::user()->name }}
                    @if(config('adminlte.usermenu_desc'))
                        <small>{{ Auth::user()->adminlte_desc() }}</small>
                    @endif
                </p>
            </li>
        @else
            @yield('usermenu_header')
        @endif

        @each('adminlte::partials.navbar.dropdown-item', $adminlte->menu('navbar-user'), 'item')

        @hasSection('usermenu_body')
            <li class="user-body">@yield('usermenu_body')</li>
        @endif

        <li class="user-footer">
            @if($profile_url)
                <a href="{{ $profile_url }}" class="btn btn-default btn-flat d-inline-block">
                    <i class="fas fa-user mr-1"></i> Profile
                </a>
            @endif
            <a class="btn btn-default btn-flat float-right @if(!$profile_url) btn-block @endif text-danger"
               href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt mr-1"></i> Log out
            </a>
            <form id="logout-form" action="{{ $logout_url }}" method="POST" style="display: none;">
                @if(config('adminlte.logout_method'))
                    {{ method_field(config('adminlte.logout_method')) }}
                @endif
                @csrf
            </form>
        </li>

    </ul>

</li>
