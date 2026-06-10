<nav x-data="{ open: false }" class="bg-white/80 backdrop-blur-md shadow-sm border-b border-gray-200 sticky top-0 z-50">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            {{-- LEFT --}}
            <div class="flex items-center gap-6">

                {{-- Logo --}}
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                    <img src="{{ asset(config('saas.logo_path', 'img/realtyiq-logo.png')) }}" alt="{{ config('saas.name') }}" class="h-10 w-auto">
                    <span class="font-semibold text-gray-700 hidden sm:block">Dashboard</span>
                </a>

                {{-- Nav Links --}}
                <div class="hidden sm:flex items-center gap-6">
                    <a href="{{ route('dashboard') }}" 
                       class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-home me-1"></i> Dashboard
                    </a>
                </div>

            </div>

            {{-- RIGHT --}}
            <div class="hidden sm:flex items-center gap-4">

                {{-- User Dropdown --}}
                <div class="relative">
                    <button @click="open = !open"
                        class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-gray-100 transition">

                        <div class="w-9 h-9 rounded-full bg-gradient-to-r from-blue-500 to-indigo-500 text-white flex items-center justify-center fw-bold">
                            {{ strtoupper(substr(Auth::user()->name,0,1)) }}
                        </div>

                        <span class="text-sm font-medium text-gray-700">
                            {{ Auth::user()->name }}
                        </span>

                        <i class="fas fa-chevron-down text-xs text-gray-500"></i>
                    </button>

                    {{-- Dropdown --}}
                    <div x-show="open" @click.outside="open = false"
                         x-transition
                         class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-2">

                        <a href="{{ route('profile.edit') }}" class="dropdown-item">
                            <i class="fas fa-user me-2"></i> Profile
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item w-full text-left">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                            </button>
                        </form>

                    </div>
                </div>

            </div>

            {{-- MOBILE MENU BUTTON --}}
            <div class="sm:hidden">
                <button @click="open = !open"
                    class="p-2 rounded-md hover:bg-gray-100 transition">
                    <i class="fas fa-bars text-gray-600"></i>
                </button>
            </div>

        </div>
    </div>

    {{-- MOBILE MENU --}}
    <div x-show="open" x-transition class="sm:hidden bg-white border-t border-gray-200">

        <a href="{{ route('dashboard') }}" class="mobile-link">
            <i class="fas fa-home me-2"></i> Dashboard
        </a>

        <a href="{{ route('profile.edit') }}" class="mobile-link">
            <i class="fas fa-user me-2"></i> Profile
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="mobile-link w-full text-left">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </button>
        </form>

    </div>

</nav>

{{-- STYLES --}}
<style>

.nav-link {
    font-weight: 500;
    color: #6b7280;
    transition: 0.2s;
    position: relative;
}

.nav-link:hover {
    color: #111827;
}

.nav-link.active {
    color: #2563eb;
}

.nav-link.active::after {
    content: "";
    position: absolute;
    bottom: -6px;
    left: 0;
    width: 100%;
    height: 2px;
    background: #2563eb;
    border-radius: 10px;
}

/* Dropdown */
.dropdown-item {
    display: block;
    padding: 10px 16px;
    font-size: 14px;
    color: #374151;
    transition: 0.2s;
}

.dropdown-item:hover {
    background: #f3f4f6;
    color: #111827;
}

/* Mobile */
.mobile-link {
    display: block;
    padding: 12px 16px;
    border-bottom: 1px solid #f1f1f1;
    color: #374151;
    transition: 0.2s;
}

.mobile-link:hover {
    background: #f9fafb;
}

</style>