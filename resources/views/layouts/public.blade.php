<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Portal Layanan Bantuan') - Lembaga Amil Zakat GSC Cilacap</title>
    <meta name="description" content="@yield('meta_description', 'Portal Pengajuan dan Pelayanan Bantuan Umat LAZ Gerak Sedekah Cilacap. Transparan, terarah, dan amanah melayani masyarakat.')">

    <!-- Fonts: Plus Jakarta Sans (Resmi Design System) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />

    <!-- Scripts and Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script>
        window.autoFilter = function(targetSelector = '#table-container') {
            return {
                loading: false,
                filter() {
                    const form = this.$el.tagName === 'FORM' ? this.$el : this.$el.closest('form');
                    if (!form) return;

                    this.loading = true;
                    const targetEl = document.querySelector(targetSelector);
                    if (targetEl) {
                        targetEl.style.opacity = '0.55';
                        targetEl.style.transition = 'opacity 0.15s ease';
                    }

                    const formData = new FormData(form);
                    const cleanParams = new URLSearchParams();
                    for (const [key, value] of formData.entries()) {
                        if (value !== '' && value !== null) {
                            cleanParams.append(key, value);
                        }
                    }

                    const baseUrl = form.getAttribute('action') || window.location.pathname;
                    const queryString = cleanParams.toString();
                    const targetUrl = queryString ? `${baseUrl}?${queryString}` : baseUrl;

                    fetch(targetUrl, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(res => res.text())
                    .then(html => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');
                        const newTarget = doc.querySelector(targetSelector);
                        if (newTarget && targetEl) {
                            targetEl.innerHTML = newTarget.innerHTML;
                        }
                        window.history.replaceState({}, '', targetUrl);
                    })
                    .catch(() => {
                        form.submit();
                    })
                    .finally(() => {
                        this.loading = false;
                        if (targetEl) {
                            targetEl.style.opacity = '1';
                        }
                    });
                }
            };
        };
    </script>

    <style>
        body, button, input, select, textarea {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
    </style>
</head>
<body class="font-sans antialiased bg-white text-slate-800 min-h-screen flex flex-col selection:bg-primary-600 selection:text-white"
    x-data="{
        mobileMenuOpen: false,
        scrolled: {{ request()->routeIs('home') ? 'false' : 'true' }},
        isHome: {{ request()->routeIs('home') ? 'true' : 'false' }},
        _aosScrollToken: 0,
        activeSection: '{{ request()->routeIs('home') ? 'beranda' : (request()->routeIs('public.programs.*') ? 'program' : (request()->routeIs('public.tracking.*') ? 'lacak-berkas' : '')) }}',
        get isTransparentHeader() {
            return this.isHome && !this.scrolled && !this.mobileMenuOpen;
        },
        scrollToSection(id) {
            this.activeSection = id;
            const el = document.getElementById(id);
            if (!el) return;

            const token = ++this._aosScrollToken;
            const navOffset = 80;
            const elementPosition = el.getBoundingClientRect().top + window.scrollY;
            const offsetPosition = id === 'beranda' ? 0 : Math.max(0, elementPosition - navOffset);

            // Update URL hash without triggering abrupt native jump
            if (window.location.hash !== '#' + id) {
                window.history.replaceState(null, '', '#' + id);
            }

            const alreadyNear = Math.abs(window.scrollY - offsetPosition) <= 15;
            if (alreadyNear) {
                return;
            }

            // Custom eased smooth scroll (seperti react-scroll) agar selalu mulus dan terkontrol
            const startY = window.scrollY;
            const distance = offsetPosition - startY;
            const duration = Math.min(1050, Math.max(550, Math.abs(distance) * 0.45));
            const startTime = performance.now();
            let cancelled = false;

            const easeInOutCubic = (t) =>
                t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;

            const cancelOnUserInput = () => {
                cancelled = true;
                cleanupListeners();
            };

            const cleanupListeners = () => {
                window.removeEventListener('wheel', cancelOnUserInput);
                window.removeEventListener('touchstart', cancelOnUserInput);
            };

            window.addEventListener('wheel', cancelOnUserInput, { passive: true, once: true });
            window.addEventListener('touchstart', cancelOnUserInput, { passive: true, once: true });

            const step = (now) => {
                if (cancelled || token !== this._aosScrollToken) {
                    cleanupListeners();
                    return;
                }

                const elapsed = now - startTime;
                const progress = Math.min(1, elapsed / duration);
                const eased = easeInOutCubic(progress);
                const currentY = startY + distance * eased;

                window.scrollTo({
                    top: currentY,
                    behavior: 'instant'
                });

                if (progress < 1) {
                    requestAnimationFrame(step);
                } else {
                    cleanupListeners();
                    if (window.AOS) {
                        window.AOS.refresh();
                    }
                }
            };

            requestAnimationFrame(step);
        },
        init() {
            @if (request()->routeIs('home'))
            const sectionIds = ['beranda', 'tentang', 'program', 'cara-pengajuan', 'lacak-berkas'];
            
            const handleScroll = () => {
                this.scrolled = window.scrollY > 40;
                const scrollPos = window.scrollY + 160;
                const docHeight = document.documentElement.scrollHeight;
                const winHeight = window.innerHeight;

                // Jika scroll sudah mencapai dasar halaman
                if (window.scrollY + winHeight >= docHeight - 60) {
                    this.activeSection = 'cara-pengajuan';
                    return;
                }

                // Cek dari section bawah ke atas
                for (let i = sectionIds.length - 1; i >= 0; i--) {
                    const el = document.getElementById(sectionIds[i]);
                    if (el) {
                        const top = el.getBoundingClientRect().top + window.scrollY;
                        if (scrollPos >= top) {
                            this.activeSection = sectionIds[i];
                            return;
                        }
                    }
                }
                this.activeSection = 'beranda';
            };

            window.addEventListener('scroll', handleScroll, { passive: true });
            
            // Periksa hash saat halaman dibuka
            if (window.location.hash) {
                const targetId = window.location.hash.substring(1);
                if (sectionIds.includes(targetId)) {
                    this.activeSection = targetId;
                    setTimeout(() => this.scrollToSection(targetId), 120);
                }
            } else {
                handleScroll();
            }
            @endif
        }
    }">

    <!-- Main Navigation Header -->
    <header
        :class="isTransparentHeader
            ? 'bg-transparent border-b-0 shadow-none'
            : 'bg-white/95 backdrop-blur-md border-b border-slate-200 shadow-[0_2px_12px_rgba(15,23,42,0.04)]'"
        class="{{ request()->routeIs('home') ? 'fixed top-0 inset-x-0' : 'sticky top-0' }} z-50 transition-all duration-300 rounded-none">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
            <div class="flex justify-between items-center h-16">
                <!-- Brand / Logo GSC -->
                <a href="{{ route('home') }}" class="flex items-center group py-1 shrink-0">
                    <img :src="isTransparentHeader ? '{{ asset('images/logo-gsc-full-white.png') }}' : '{{ asset('images/logo-gsc-full.webp') }}'"
                         src="{{ request()->routeIs('home') ? asset('images/logo-gsc-full-white.png') : asset('images/logo-gsc-full.webp') }}"
                         alt="LAZ Gerak Sedekah Cilacap"
                         class="h-10 sm:h-11 w-auto object-contain drop-shadow-xs group-hover:scale-[1.02] transition-transform duration-200">
                </a>

                <!-- Desktop Navigation Menu (Scrollspy Active Indicators) -->
                <nav class="hidden lg:flex items-center space-x-3 xl:space-x-5">
                    <a href="{{ request()->routeIs('home') ? '#beranda' : route('home') . '#beranda' }}"
                       @if (request()->routeIs('home')) @click.prevent="scrollToSection('beranda')" @endif
                       :class="isTransparentHeader
                            ? (activeSection === 'beranda' ? 'text-primary-300 font-bold border-b-2 border-primary-300' : 'text-white/90 hover:text-white font-medium border-b-2 border-transparent')
                            : (activeSection === 'beranda' ? 'text-primary-600 font-bold border-b-2 border-primary-600' : 'text-slate-700 hover:text-primary-600 font-medium border-b-2 border-transparent')"
                       class="whitespace-nowrap px-2 py-1.5 text-[13px] transition-colors duration-200">
                        Beranda
                    </a>
                    <a href="{{ request()->routeIs('home') ? '#tentang' : route('home') . '#tentang' }}"
                       @if (request()->routeIs('home')) @click.prevent="scrollToSection('tentang')" @endif
                       :class="isTransparentHeader
                            ? (activeSection === 'tentang' ? 'text-primary-300 font-bold border-b-2 border-primary-300' : 'text-white/90 hover:text-white font-medium border-b-2 border-transparent')
                            : (activeSection === 'tentang' ? 'text-primary-600 font-bold border-b-2 border-primary-600' : 'text-slate-700 hover:text-primary-600 font-medium border-b-2 border-transparent')"
                       class="whitespace-nowrap px-2 py-1.5 text-[13px] transition-colors duration-200">
                        Tentang GSC
                    </a>
                    <a href="{{ request()->routeIs('home') ? '#program' : route('home') . '#program' }}"
                       @if (request()->routeIs('home')) @click.prevent="scrollToSection('program')" @endif
                       :class="isTransparentHeader
                            ? (activeSection === 'program' ? 'text-primary-300 font-bold border-b-2 border-primary-300' : 'text-white/90 hover:text-white font-medium border-b-2 border-transparent')
                            : (activeSection === 'program' ? 'text-primary-600 font-bold border-b-2 border-primary-600' : 'text-slate-700 hover:text-primary-600 font-medium border-b-2 border-transparent')"
                       class="whitespace-nowrap px-2 py-1.5 text-[13px] transition-colors duration-200">
                        Program Bantuan
                    </a>
                    <a href="{{ request()->routeIs('home') ? '#cara-pengajuan' : route('home') . '#cara-pengajuan' }}"
                       @if (request()->routeIs('home')) @click.prevent="scrollToSection('cara-pengajuan')" @endif
                       :class="isTransparentHeader
                            ? (activeSection === 'cara-pengajuan' ? 'text-primary-300 font-bold border-b-2 border-primary-300' : 'text-white/90 hover:text-white font-medium border-b-2 border-transparent')
                            : (activeSection === 'cara-pengajuan' ? 'text-primary-600 font-bold border-b-2 border-primary-600' : 'text-slate-700 hover:text-primary-600 font-medium border-b-2 border-transparent')"
                       class="whitespace-nowrap px-2 py-1.5 text-[13px] transition-colors duration-200">
                        Alur Layanan
                    </a>
                </nav>

                <!-- Action Buttons: Cek Status CTA & Login Staf -->
                <div class="hidden sm:flex items-center space-x-3 shrink-0">
                    <a href="{{ route('public.tracking.index') }}"
                       :class="isTransparentHeader
                            ? 'text-white bg-white/10 hover:bg-white/20 border-white/70 backdrop-blur-xs'
                            : '{{ request()->routeIs('public.tracking.*') ? 'text-white bg-primary-600 border-primary-600' : 'text-primary-600 bg-white hover:bg-primary-50 border-primary-600' }}'"
                       class="whitespace-nowrap inline-flex items-center px-4 py-2 rounded text-xs font-bold uppercase tracking-[0.05em] border-[1.5px] transition-all duration-200">
                        <span>Cek Status</span>
                    </a>

                    @auth
                        <a href="{{ route('dashboard') }}" class="whitespace-nowrap inline-flex items-center px-4 py-2 rounded text-xs font-bold uppercase tracking-[0.05em] text-white bg-primary-600 hover:bg-primary-700 shadow-xs transition">
                            Panel Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="whitespace-nowrap inline-flex items-center px-4 py-2 rounded text-xs font-bold uppercase tracking-[0.05em] text-white bg-primary-600 hover:bg-primary-700 shadow-xs transition">
                            Login Staf
                        </a>
                    @endauth
                </div>

                <!-- Mobile Hamburger Button -->
                <div class="flex lg:hidden items-center space-x-2">
                    <a href="{{ route('public.tracking.index') }}"
                       :class="isTransparentHeader
                            ? 'text-white bg-white/15 border-white/40'
                            : 'text-teal-700 bg-teal-50 border-teal-200 {{ request()->routeIs('public.tracking.*') ? 'ring-2 ring-teal-400 font-bold' : '' }}'"
                       class="px-2.5 py-1.5 rounded-lg text-xs font-semibold border transition-colors duration-200">
                        Cek Status
                    </a>
                    <button @click="mobileMenuOpen = !mobileMenuOpen" type="button"
                            :class="isTransparentHeader ? 'text-white hover:bg-white/15' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100'"
                            class="p-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-teal-500 transition-colors duration-200" aria-label="Toggle navigation">
                        <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                        <svg x-show="mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Drawer -->
        <div x-show="mobileMenuOpen" x-transition.origin.top class="lg:hidden border-t border-slate-200 bg-white px-4 pt-3 pb-6 space-y-1 shadow-lg" style="display: none;">
            <a href="{{ request()->routeIs('home') ? '#beranda' : route('home') . '#beranda' }}"
               @if (request()->routeIs('home')) @click.prevent="mobileMenuOpen = false; scrollToSection('beranda')" @else @click="mobileMenuOpen = false" @endif
               :class="activeSection === 'beranda' ? 'text-teal-700 font-bold' : 'text-slate-600 hover:text-teal-700 font-medium'"
               class="block px-3 py-2 text-sm transition-colors">
                Beranda
            </a>
            <a href="{{ request()->routeIs('home') ? '#tentang' : route('home') . '#tentang' }}"
               @if (request()->routeIs('home')) @click.prevent="mobileMenuOpen = false; scrollToSection('tentang')" @else @click="mobileMenuOpen = false" @endif
               :class="activeSection === 'tentang' ? 'text-teal-700 font-bold' : 'text-slate-600 hover:text-teal-700 font-medium'"
               class="block px-3 py-2 text-sm transition-colors">
                Tentang GSC
            </a>
            <a href="{{ request()->routeIs('home') ? '#program' : route('home') . '#program' }}"
               @if (request()->routeIs('home')) @click.prevent="mobileMenuOpen = false; scrollToSection('program')" @else @click="mobileMenuOpen = false" @endif
               :class="activeSection === 'program' ? 'text-teal-700 font-bold' : 'text-slate-600 hover:text-teal-700 font-medium'"
               class="block px-3 py-2 text-sm transition-colors">
                Program Bantuan
            </a>
            <a href="{{ request()->routeIs('home') ? '#cara-pengajuan' : route('home') . '#cara-pengajuan' }}"
               @if (request()->routeIs('home')) @click.prevent="mobileMenuOpen = false; scrollToSection('cara-pengajuan')" @else @click="mobileMenuOpen = false" @endif
               :class="activeSection === 'cara-pengajuan' ? 'text-teal-700 font-bold' : 'text-slate-600 hover:text-teal-700 font-medium'"
               class="block px-3 py-2 text-sm transition-colors">
                Alur Layanan
            </a>
            <a href="{{ route('public.tracking.index') }}"
               @click="mobileMenuOpen = false"
               :class="request()->routeIs('public.tracking.*') ? 'text-teal-700 font-bold' : 'text-slate-600 hover:text-teal-700 font-medium'"
               class="block px-3 py-2 text-sm transition-colors">
                Cek Status Pengajuan
            </a>
            <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                @auth
                    <a href="{{ route('dashboard') }}" class="w-full text-center py-2.5 rounded-xl text-xs font-bold text-white bg-teal-600 hover:bg-teal-700 shadow-sm">
                        Masuk Dashboard Staf
                    </a>
                @else
                    <a href="{{ route('login') }}" class="w-full text-center py-2.5 rounded-lg text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200">
                        Login Staf Lembaga
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Global Flash Notification Messages -->
    @if (session('success') || session('error') || $errors->any())
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full {{ request()->routeIs('home') ? 'pt-24 pb-2 relative z-40' : 'mt-4' }}">
            @if (session('success'))
                <div class="p-4 rounded-2xl bg-teal-50 border border-teal-200/90 text-teal-900 flex items-start space-x-3 shadow-sm">
                    <div class="w-7 h-7 rounded-full bg-teal-600 text-white flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div class="text-sm font-medium leading-relaxed">{{ session('success') }}</div>
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-900 flex items-start space-x-3 shadow-sm">
                    <div class="w-7 h-7 rounded-full bg-rose-600 text-white flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </div>
                    <div class="text-sm font-medium leading-relaxed">{{ session('error') }}</div>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 shadow-sm">
                    <div class="font-bold text-sm mb-1 flex items-center">
                        <svg class="w-4 h-4 text-amber-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        Mohon periksa kembali isian formulir:
                    </div>
                    <ul class="list-disc list-inside text-xs space-y-0.5 text-amber-800 ml-5">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <!-- Main Content Slot -->
    <main class="flex-1 overflow-x-clip">
        @yield('content')
    </main>

    <!-- Professional Footer -->
    <!-- Professional Footer (Resmi Design System: Dominan #077A97) -->
    <footer class="bg-gsc-footer text-white/90 mt-auto border-t border-white/15 text-sm rounded-none">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 pt-14 pb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 mb-12">
                <!-- Col 1: Brand Identity & Social Media -->
                <div class="lg:col-span-5 space-y-5">
                    <div class="inline-flex items-center shrink-0">
                        <img src="{{ asset('images/logo-gsc-full-white.png') }}" alt="LAZ Gerak Sedekah Cilacap" class="h-12 w-auto object-contain">
                    </div>
                    <p class="text-xs text-teal-100/85 leading-relaxed max-w-sm">
                        Lembaga sosial mandiri penghimpun dan penyalur sedekah, infak, serta zakat masyarakat yang berkomitmen membantu kaum dhuafa, yatim, santri, dan layanan kemanusiaan di Cilacap secara profesional dan transparan.
                    </p>
                    <div class="flex items-center space-x-2.5 pt-1">
                        <a href="https://www.instagram.com/geraksedekahcilacap" target="_blank" rel="noopener" aria-label="Instagram LAZ GSC"
                           class="w-9 h-9 rounded-lg bg-white/10 hover:bg-white/20 border border-white/15 flex items-center justify-center text-white/90 hover:text-white transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <rect x="2" y="2" width="20" height="20" rx="5" ry="5" stroke-width="1.8"></rect>
                                <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z" stroke-width="1.8"></path>
                                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5" stroke-width="2" stroke-linecap="round"></line>
                            </svg>
                        </a>
                        <a href="https://www.youtube.com" target="_blank" rel="noopener" aria-label="YouTube LAZ GSC"
                           class="w-9 h-9 rounded-lg bg-white/10 hover:bg-white/20 border border-white/15 flex items-center justify-center text-white/90 hover:text-white transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                            </svg>
                        </a>
                        <a href="https://wa.me/6285701223333" target="_blank" rel="noopener" aria-label="WhatsApp LAZ GSC"
                           class="w-9 h-9 rounded-lg bg-white/10 hover:bg-white/20 border border-white/15 flex items-center justify-center text-white/90 hover:text-white transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.007c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.174.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.086s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824zm-3.423-14.416c-6.627 0-12 5.373-12 12 0 2.152.569 4.17 1.564 5.917l-1.664 6.079 6.232-1.635c1.678.916 3.597 1.439 5.868 1.439 6.627 0 12-5.373 12-12 0-6.627-5.373-12-12-12z"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Col 2: Layanan -->
                <div class="lg:col-span-3">
                    <h3 class="text-xs font-extrabold text-white uppercase tracking-wider mb-4">Layanan</h3>
                    <ul class="space-y-2.5 text-xs text-teal-100/85">
                        <li>
                            <a href="{{ route('home') }}" class="inline-flex items-center hover:text-white transition">
                                <span class="text-teal-300 mr-2 font-bold">&rsaquo;</span>Beranda
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('public.programs.index') }}" class="inline-flex items-center hover:text-white transition">
                                <span class="text-teal-300 mr-2 font-bold">&rsaquo;</span>Katalog Program
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('public.about') }}" class="inline-flex items-center hover:text-white transition">
                                <span class="text-teal-300 mr-2 font-bold">&rsaquo;</span>Tentang LAZ GSC
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('public.how-to-apply') }}" class="inline-flex items-center hover:text-white transition">
                                <span class="text-teal-300 mr-2 font-bold">&rsaquo;</span>Alur Pengajuan
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('public.tracking.index') }}" class="inline-flex items-center hover:text-white transition">
                                <span class="text-teal-300 mr-2 font-bold">&rsaquo;</span>Cek Status Bantuan
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('home') }}#kotak-saran" class="inline-flex items-center hover:text-white transition">
                                <span class="text-teal-300 mr-2 font-bold">&rsaquo;</span>Kotak Saran Program
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Col 3: Hubungi Kami -->
                <div class="lg:col-span-4">
                    <h3 class="text-xs font-extrabold text-white uppercase tracking-wider mb-4">Hubungi Kami</h3>
                    <div class="space-y-3.5 text-xs">
                        <div class="flex items-start space-x-3">
                            <span class="w-8 h-8 rounded-lg bg-white/10 border border-white/15 flex items-center justify-center shrink-0 text-teal-200 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </span>
                            <div>
                                <span class="block text-[10px] font-bold tracking-wider uppercase text-teal-300">Sekretariat GSC</span>
                                <p class="text-teal-50/90 leading-relaxed mt-0.5">
                                    Jl. Sulawesi, Perum Puri Tanjung Intan No. B2, Gunungsimping, Cilacap Tengah 53224
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start space-x-3">
                            <span class="w-8 h-8 rounded-lg bg-white/10 border border-white/15 flex items-center justify-center shrink-0 text-teal-200 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </span>
                            <div>
                                <span class="block text-[10px] font-bold tracking-wider uppercase text-teal-300">WhatsApp Admin</span>
                                <a href="https://wa.me/6285701223333" target="_blank" rel="noopener" class="font-bold text-white hover:text-teal-200 transition mt-0.5 inline-block">
                                    +62 857-0122-3333
                                </a>
                            </div>
                        </div>

                        <div class="flex items-start space-x-3">
                            <span class="w-8 h-8 rounded-lg bg-white/10 border border-white/15 flex items-center justify-center shrink-0 text-teal-200 mt-0.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </span>
                            <div>
                                <span class="block text-[10px] font-bold tracking-wider uppercase text-teal-300">Email Resmi</span>
                                <a href="mailto:geraksedekahcilacap@gmail.com" class="text-teal-50/95 hover:text-white transition mt-0.5 inline-block break-all">
                                    geraksedekahcilacap@gmail.com
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-white/15 mt-4 pt-3 space-y-1.5 text-[11px]">
                        <div class="flex items-center justify-between">
                            <span class="text-teal-100/75">Pengajuan Online</span>
                            <span class="font-bold text-teal-300">24 Jam Nonstop</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-teal-100/75">Layanan &amp; Verifikasi</span>
                            <span class="font-bold text-white">08.00 – 16.00 WIB</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright Bar -->
            <div class="border-t border-white/15 pt-6 flex flex-col sm:flex-row justify-between items-center text-xs text-teal-100/75 gap-3">
                <p>&copy; {{ date('Y') }} <strong class="text-white font-semibold">Gerak Sedekah Cilacap</strong> — Portal Layanan &amp; Penyaluran Bantuan. Seluruh hak cipta dilindungi.</p>
                <p class="text-teal-100/80">Bersama berbagi, menebar kebaikan di setiap langkah.</p>
            </div>
        </div>
    </footer>

    <!-- Modal Popup Pratinjau Dokumen -->
    @include('partials.file-preview-modal')
</body>
</html>
