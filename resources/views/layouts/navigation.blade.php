<nav x-data="{ open: false }" class="bg-white border-b border-gray-200 sticky top-0 z-30 shadow-sm">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                        <span class="w-9 h-9 rounded-lg bg-emerald-600 text-white font-bold flex items-center justify-center text-base shadow">GSC</span>
                        <span class="font-bold text-slate-800 text-sm hidden md:inline">Panel Internal</span>
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-6 sm:-my-px sm:ms-8 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    @if (Auth::user()->isAdmin() || Auth::user()->isSuperAdmin())
                        <x-nav-link :href="route('admin.applications.index')" :active="request()->routeIs('admin.applications.*')">
                            {{ __('Pemeriksaan Berkas') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.programs.index')" :active="request()->routeIs('admin.programs.*')">
                            {{ __('Kelola Program') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.suggestions.index')" :active="request()->routeIs('admin.suggestions.*')">
                            {{ __('Saran Program') }}
                        </x-nav-link>
                    @endif

                    @if (Auth::user()->isManajer() || Auth::user()->isSuperAdmin())
                        <x-nav-link :href="route('manager.approvals.index')" :active="request()->routeIs('manager.approvals.*')">
                            {{ __('Persetujuan Bantuan') }}
                        </x-nav-link>
                    @endif

                    @if (Auth::user()->isTimProgram() || Auth::user()->isSuperAdmin())
                        <x-nav-link :href="route('tim.surveys.index')" :active="request()->routeIs('tim.surveys.*')">
                            {{ __('Tugas Survei') }}
                        </x-nav-link>
                        <x-nav-link :href="route('tim.implementations.index')" :active="request()->routeIs('tim.implementations.*')">
                            {{ __('Tugas Pelaksanaan') }}
                        </x-nav-link>
                    @endif

                    @if (Auth::user()->isSuperAdmin())
                        <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                            {{ __('Kelola Staf') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Right Side: Role Badge, Public Site link & Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 space-x-3">
                <a href="{{ route('home') }}" target="_blank" class="text-xs font-medium text-slate-500 hover:text-emerald-600 flex items-center">
                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    Situs Publik
                </a>

                @php
                    $roleLabel = match(Auth::user()->role) {
                        'admin' => 'Administrator',
                        'manajer' => 'Manajer',
                        default => Auth::user()->role,
                    };
                @endphp
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200">
                    {{ $roleLabel }}
                </span>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-semibold rounded-lg text-slate-700 bg-slate-50 hover:bg-slate-100 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profil Akun') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Keluar (Log Out)') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            @if (Auth::user()->isAdmin() || Auth::user()->isSuperAdmin())
                <x-responsive-nav-link :href="route('admin.applications.index')" :active="request()->routeIs('admin.applications.*')">
                    {{ __('Pemeriksaan Berkas') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.programs.index')" :active="request()->routeIs('admin.programs.*')">
                    {{ __('Kelola Program') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.suggestions.index')" :active="request()->routeIs('admin.suggestions.*')">
                    {{ __('Saran Program') }}
                </x-responsive-nav-link>
            @endif

            @if (Auth::user()->isManajer() || Auth::user()->isSuperAdmin())
                <x-responsive-nav-link :href="route('manager.approvals.index')" :active="request()->routeIs('manager.approvals.*')">
                    {{ __('Persetujuan Bantuan') }}
                </x-responsive-nav-link>
            @endif

            @if (Auth::user()->isTimProgram() || Auth::user()->isSuperAdmin())
                <x-responsive-nav-link :href="route('tim.surveys.index')" :active="request()->routeIs('tim.surveys.*')">
                    {{ __('Tugas Survei') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('tim.implementations.index')" :active="request()->routeIs('tim.implementations.*')">
                    {{ __('Tugas Pelaksanaan') }}
                </x-responsive-nav-link>
            @endif

            @if (Auth::user()->isSuperAdmin())
                <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                    {{ __('Kelola Staf') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }} ({{ $roleLabel }})</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profil Akun') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Keluar') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
