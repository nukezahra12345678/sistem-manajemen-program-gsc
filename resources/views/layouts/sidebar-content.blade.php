<div class="flex-1 flex flex-col min-h-0 bg-gsc-sidebar text-white">
    <!-- Brand / Logo Header -->
    <div class="flex items-center h-20 px-4 border-b border-white/15 shrink-0 bg-white/5">
        <a href="{{ route('dashboard') }}" class="w-full flex items-center group">
            <img src="{{ asset('images/logo-gsc-full-white.png') }}" alt="LAZ Gerak Sedekah Cilacap" class="h-11 w-auto max-w-full object-contain drop-shadow-xs group-hover:scale-[1.02] transition-transform duration-200">
        </a>
    </div>

    <!-- Navigation Menu Items -->
    <div data-sidebar-scroll class="flex-1 px-3.5 py-5 space-y-6 overflow-y-auto [&::-webkit-scrollbar]:w-1.5 [&::-webkit-scrollbar-track]:bg-transparent [&::-webkit-scrollbar-thumb]:bg-teal-400/50 [&::-webkit-scrollbar-thumb]:rounded-full hover:[&::-webkit-scrollbar-thumb]:bg-teal-300">
        <!-- Main Section -->
        <div>
            <span class="px-3 text-xs font-bold tracking-wider text-teal-100 uppercase block mb-2">
                Menu Utama
            </span>
            <div class="space-y-1.5">
                <!-- Dashboard -->
                <a href="{{ route('dashboard') }}"
                   class="group flex items-center px-3.5 py-2.5 text-sm font-semibold rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-white text-teal-800 font-bold shadow-md shadow-teal-950/20' : 'text-white/95 hover:text-white hover:bg-white/15' }}">
                    <svg class="w-5 h-5 mr-3 shrink-0 {{ request()->routeIs('dashboard') ? 'text-teal-600' : 'text-teal-100 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Dashboard</span>
                </a>
            </div>
        </div>

        @if (Auth::user()->isAdmin())
            <!-- Operasional Program Section (Administrator) -->
            <div>
                <span class="px-3 text-xs font-bold tracking-wider text-teal-100 uppercase block mb-2">
                    Operasional Program
                </span>
                <div class="space-y-1.5">
                    <a href="{{ route('admin.applications.index') }}"
                       class="group flex items-center justify-between px-3.5 py-2.5 text-sm font-semibold rounded-xl transition {{ request()->routeIs('admin.applications.*') ? 'bg-white text-teal-800 font-bold shadow-md shadow-teal-950/20' : 'text-white/95 hover:text-white hover:bg-white/15' }}">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3 shrink-0 {{ request()->routeIs('admin.applications.*') ? 'text-teal-600' : 'text-teal-100 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            <span>Pemeriksaan Berkas</span>
                        </div>
                        @php
                            $newApplicationsCount = \App\Models\Application::where('status', 'diajukan')->count();
                        @endphp
                        @if($newApplicationsCount > 0)
                            <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full text-[11px] font-extrabold bg-[#f0df0a] text-slate-900 shadow-xs">
                                {{ $newApplicationsCount }}
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('admin.programs.index') }}"
                       class="group flex items-center px-3.5 py-2.5 text-sm font-semibold rounded-xl transition {{ request()->routeIs('admin.programs.*') ? 'bg-white text-teal-800 font-bold shadow-md shadow-teal-950/20' : 'text-white/95 hover:text-white hover:bg-white/15' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0 {{ request()->routeIs('admin.programs.*') ? 'text-teal-600' : 'text-teal-100 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                        <span>Kelola Program</span>
                    </a>

                    <a href="{{ route('admin.suggestions.index') }}"
                       class="group flex items-center justify-between px-3.5 py-2.5 text-sm font-semibold rounded-xl transition {{ request()->routeIs('admin.suggestions.*') ? 'bg-white text-teal-800 font-bold shadow-md shadow-teal-950/20' : 'text-white/95 hover:text-white hover:bg-white/15' }}">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3 shrink-0 {{ request()->routeIs('admin.suggestions.*') ? 'text-teal-600' : 'text-teal-100 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                            </svg>
                            <span>Saran Program</span>
                        </div>
                        @php
                            $newSuggestionsCount = \App\Models\ProgramSuggestion::where('status', 'baru')->count();
                        @endphp
                        @if($newSuggestionsCount > 0)
                            <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full text-[11px] font-extrabold bg-[#f0df0a] text-slate-900 shadow-xs">
                                {{ $newSuggestionsCount }}
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('tim.surveys.index') }}"
                       class="group flex items-center px-3.5 py-2.5 text-sm font-semibold rounded-xl transition {{ request()->routeIs('tim.surveys.*') ? 'bg-white text-teal-800 font-bold shadow-md shadow-teal-950/20' : 'text-white/95 hover:text-white hover:bg-white/15' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0 {{ request()->routeIs('tim.surveys.*') ? 'text-teal-600' : 'text-teal-100 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                        <span>Tugas Survei</span>
                    </a>

                    <a href="{{ route('tim.implementations.index') }}"
                       class="group flex items-center px-3.5 py-2.5 text-sm font-semibold rounded-xl transition {{ request()->routeIs('tim.implementations.*') ? 'bg-white text-teal-800 font-bold shadow-md shadow-teal-950/20' : 'text-white/95 hover:text-white hover:bg-white/15' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0 {{ request()->routeIs('tim.implementations.*') ? 'text-teal-600' : 'text-teal-100 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Tugas Pelaksanaan</span>
                    </a>

                    <a href="{{ route('tim.follow_ups.index') }}"
                       class="group flex items-center px-3.5 py-2.5 text-sm font-semibold rounded-xl transition {{ request()->routeIs('tim.follow_ups.*') ? 'bg-white text-teal-800 font-bold shadow-md shadow-teal-950/20' : 'text-white/95 hover:text-white hover:bg-white/15' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0 {{ request()->routeIs('tim.follow_ups.*') ? 'text-teal-600' : 'text-teal-100 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                        <span>Tindak Lanjut Bantuan</span>
                    </a>
                </div>
            </div>

            <!-- Monitoring Anak Asuh (Care Report) Section -->
            <div>
                <span class="px-3 text-xs font-bold tracking-wider text-teal-100 uppercase block mb-2">
                    Anak Asuh (Care Report)
                </span>
                <div class="space-y-1.5">
                    <a href="{{ route('admin.care-reports.reviews.index') }}"
                       class="group flex items-center px-3.5 py-2.5 text-sm font-semibold rounded-xl transition {{ request()->routeIs('admin.care-reports.reviews.*') ? 'bg-white text-teal-800 font-bold shadow-md shadow-teal-950/20' : 'text-white/95 hover:text-white hover:bg-white/15' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0 {{ request()->routeIs('admin.care-reports.reviews.*') ? 'text-teal-600' : 'text-teal-100 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2H9a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                        <span>Verifikasi Laporan (QC)</span>
                    </a>

                    <a href="{{ route('admin.report-periods.index') }}"
                       class="group flex items-center px-3.5 py-2.5 text-sm font-semibold rounded-xl transition {{ request()->routeIs('admin.report-periods.*') ? 'bg-white text-teal-800 font-bold shadow-md shadow-teal-950/20' : 'text-white/95 hover:text-white hover:bg-white/15' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0 {{ request()->routeIs('admin.report-periods.*') ? 'text-teal-600' : 'text-teal-100 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>Periode Pelaporan</span>
                    </a>

                    <a href="{{ route('admin.anak-asuh.index') }}"
                       class="group flex items-center px-3.5 py-2.5 text-sm font-semibold rounded-xl transition {{ request()->routeIs('admin.anak-asuh.*') ? 'bg-white text-teal-800 font-bold shadow-md shadow-teal-950/20' : 'text-white/95 hover:text-white hover:bg-white/15' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0 {{ request()->routeIs('admin.anak-asuh.*') ? 'text-teal-600' : 'text-teal-100 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span>Data Anak Asuh</span>
                    </a>

                    <a href="{{ route('admin.donatur.index') }}"
                       class="group flex items-center px-3.5 py-2.5 text-sm font-semibold rounded-xl transition {{ request()->routeIs('admin.donatur.*') ? 'bg-white text-teal-800 font-bold shadow-md shadow-teal-950/20' : 'text-white/95 hover:text-white hover:bg-white/15' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0 {{ request()->routeIs('admin.donatur.*') ? 'text-teal-600' : 'text-teal-100 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                        <span>Data Donatur</span>
                    </a>

                    <a href="{{ route('admin.sponsorship.index') }}"
                       class="group flex items-center px-3.5 py-2.5 text-sm font-semibold rounded-xl transition {{ request()->routeIs('admin.sponsorship.*') ? 'bg-white text-teal-800 font-bold shadow-md shadow-teal-950/20' : 'text-white/95 hover:text-white hover:bg-white/15' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0 {{ request()->routeIs('admin.sponsorship.*') ? 'text-teal-600' : 'text-teal-100 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                        <span>Mapping Orang Tua Asuh</span>
                    </a>

                    <a href="{{ route('admin.care-reports.preview') }}"
                       class="group flex items-center px-3.5 py-2.5 text-sm font-semibold rounded-xl transition {{ request()->routeIs('admin.care-reports.*') ? 'bg-white text-teal-800 font-bold shadow-md shadow-teal-950/20' : 'text-white/95 hover:text-white hover:bg-white/15' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0 {{ request()->routeIs('admin.care-reports.*') ? 'text-teal-600' : 'text-teal-100 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Pratinjau PDF Laporan</span>
                    </a>
                </div>
            </div>

            <!-- Pengaturan & Sistem Section (Administrator) -->
            <div>
                <span class="px-3 text-xs font-bold tracking-wider text-teal-100 uppercase block mb-2">
                    Pengaturan Sistem
                </span>
                <div class="space-y-1.5">
                    <a href="{{ route('admin.users.index') }}"
                       class="group flex items-center px-3.5 py-2.5 text-sm font-semibold rounded-xl transition {{ request()->routeIs('admin.users.*') ? 'bg-white text-teal-800 font-bold shadow-md shadow-teal-950/20' : 'text-white/95 hover:text-white hover:bg-white/15' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0 {{ request()->routeIs('admin.users.*') ? 'text-teal-600' : 'text-teal-100 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                        <span>Kelola Staf</span>
                    </a>

                    <a href="{{ route('admin.activity_logs.index') }}"
                       class="group flex items-center px-3.5 py-2.5 text-sm font-semibold rounded-xl transition {{ request()->routeIs('admin.activity_logs.*') ? 'bg-white text-teal-800 font-bold shadow-md shadow-teal-950/20' : 'text-white/95 hover:text-white hover:bg-white/15' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0 {{ request()->routeIs('admin.activity_logs.*') ? 'text-teal-600' : 'text-teal-100 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Log Aktivitas Sistem</span>
                    </a>
                </div>
            </div>
        @endif

        @if (Auth::user()->isManajer())
            <!-- Persetujuan & Kebijakan Section (Manajer) -->
            <div>
                <span class="px-3 text-xs font-bold tracking-wider text-teal-100 uppercase block mb-2">
                    Persetujuan & Kebijakan
                </span>
                <div class="space-y-1.5">
                    <a href="{{ route('manager.alerts.index') }}"
                       class="group flex items-center justify-between px-3.5 py-2.5 text-sm font-semibold rounded-xl transition {{ request()->routeIs('manager.alerts.*') ? 'bg-[#e32227] text-white font-bold shadow-md shadow-rose-950/30' : 'text-white/95 hover:text-white hover:bg-white/15' }}">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-3 shrink-0 {{ request()->routeIs('manager.alerts.*') ? 'text-white' : 'text-rose-200' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <span>Panel Peringatan</span>
                        </div>
                        @php
                            $activeAlertsCount = app(\App\Services\MonitoringAlertService::class)->getActiveAlertsCount();
                        @endphp
                        @if ($activeAlertsCount > 0)
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-extrabold bg-white text-[#e32227] animate-pulse">
                                {{ $activeAlertsCount }}
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('manager.approvals.index') }}"
                       class="group flex items-center px-3.5 py-2.5 text-sm font-semibold rounded-xl transition {{ request()->routeIs('manager.approvals.*') ? 'bg-white text-teal-800 font-bold shadow-md shadow-teal-950/20' : 'text-white/95 hover:text-white hover:bg-white/15' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0 {{ request()->routeIs('manager.approvals.*') ? 'text-teal-600' : 'text-teal-100 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        <span>Antrean Persetujuan</span>
                    </a>

                    <a href="{{ route('manager.applications.index') }}"
                       class="group flex items-center px-3.5 py-2.5 text-sm font-semibold rounded-xl transition {{ request()->routeIs('manager.applications.*') ? 'bg-white text-teal-800 font-bold shadow-md shadow-teal-950/20' : 'text-white/95 hover:text-white hover:bg-white/15' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0 {{ request()->routeIs('manager.applications.*') ? 'text-teal-600' : 'text-teal-100 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                        <span>Semua Pengajuan</span>
                    </a>

                    <a href="{{ route('manager.implementations.index') }}"
                       class="group flex items-center px-3.5 py-2.5 text-sm font-semibold rounded-xl transition {{ request()->routeIs('manager.implementations.*') ? 'bg-white text-teal-800 font-bold shadow-md shadow-teal-950/20' : 'text-white/95 hover:text-white hover:bg-white/15' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0 {{ request()->routeIs('manager.implementations.*') ? 'text-teal-600' : 'text-teal-100 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        <span>Pemantauan Pelaksanaan</span>
                    </a>

                    <a href="{{ route('manager.follow_ups.index') }}"
                       class="group flex items-center px-3.5 py-2.5 text-sm font-semibold rounded-xl transition {{ request()->routeIs('manager.follow_ups.*') ? 'bg-white text-teal-800 font-bold shadow-md shadow-teal-950/20' : 'text-white/95 hover:text-white hover:bg-white/15' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0 {{ request()->routeIs('manager.follow_ups.*') ? 'text-teal-600' : 'text-teal-100 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                        <span>Evaluasi Tindak Lanjut</span>
                    </a>

                    <a href="{{ route('manager.reports.index') }}"
                       class="group flex items-center px-3.5 py-2.5 text-sm font-semibold rounded-xl transition {{ request()->routeIs('manager.reports.*') ? 'bg-white text-teal-800 font-bold shadow-md shadow-teal-950/20' : 'text-white/95 hover:text-white hover:bg-white/15' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0 {{ request()->routeIs('manager.reports.*') ? 'text-teal-600' : 'text-teal-100 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>Laporan & Rekapitulasi</span>
                    </a>

                    <a href="{{ route('manager.activity_logs.index') }}"
                       class="group flex items-center px-3.5 py-2.5 text-sm font-semibold rounded-xl transition {{ request()->routeIs('manager.activity_logs.*') ? 'bg-white text-teal-800 font-bold shadow-md shadow-teal-950/20' : 'text-white/95 hover:text-white hover:bg-white/15' }}">
                        <svg class="w-5 h-5 mr-3 shrink-0 {{ request()->routeIs('manager.activity_logs.*') ? 'text-teal-600' : 'text-teal-100 group-hover:text-white' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Log Aktivitas</span>
                    </a>
                </div>
            </div>
        @endif
    </div>

    <!-- Bottom User Profile & Actions -->
    <div class="p-3.5 border-t border-white/15 bg-primary-700/40 space-y-2.5">
        <div class="px-3 py-1.5 flex items-center justify-between">
            <div class="min-w-0 pr-2">
                <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</p>
                @php
                    $roleLabel = match(Auth::user()->role) {
                        'admin' => 'Administrator',
                        'manajer' => 'Manajer',
                        default => Auth::user()->role,
                    };
                @endphp
                <p class="text-xs text-teal-100 font-semibold truncate mt-0.5">{{ $roleLabel }}</p>
            </div>
            <a href="{{ route('profile.edit') }}" title="Pengaturan Akun" class="text-teal-100 hover:text-white p-1.5 rounded-lg hover:bg-white/10 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-2 gap-1.5 pt-1.5 border-t border-teal-500/20 text-xs">
            <a href="{{ route('home') }}" target="_blank"
               class="flex items-center justify-center py-2 px-2.5 text-white/90 hover:text-white hover:bg-white/10 rounded-lg font-semibold transition">
                <svg class="w-4 h-4 mr-1.5 text-teal-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
                <span>Situs Web</span>
            </a>

            <form method="POST" action="{{ route('logout') }}" class="w-full" data-sidebar-logout>
                @csrf
                <button type="submit"
                        class="w-full flex items-center justify-center py-2 px-2.5 text-rose-100 hover:text-white hover:bg-[#e32227]/30 rounded-lg font-semibold transition">
                    <svg class="w-4 h-4 mr-1.5 text-rose-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </div>
</div>
