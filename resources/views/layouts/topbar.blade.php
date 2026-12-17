<!-- Topbar (Khusus Mobile: hanya tampil di layar kecil untuk tombol hamburger sidebar; di layar desktop disembunyikan/dihapus) -->
<header class="md:hidden sticky top-0 z-20 flex items-center justify-between h-14 px-4 bg-white border-b border-slate-200 shrink-0">
    <!-- Left: Mobile Hamburger Button & Title -->
    <div class="flex items-center space-x-2.5">
        <button type="button" @click="sidebarOpen = true"
                class="inline-flex items-center justify-center p-2 rounded-lg text-slate-600 hover:text-slate-900 hover:bg-slate-100 focus:outline-hidden">
            <span class="sr-only">Buka Sidebar</span>
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <span class="text-xs font-semibold text-slate-800">
            LAZ Gerak Sedekah Cilacap
        </span>
    </div>

    <!-- Right: Mobile Quick Role Badge -->
    @php
        $roleName = match(Auth::user()->role) {
            'admin' => 'Administrator',
            'manajer' => 'Manajer',
            default => Auth::user()->role,
        };
    @endphp
    <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 border border-emerald-200 px-2.5 py-0.5 rounded-full">
        {{ $roleName }}
    </span>
</header>

