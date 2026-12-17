<x-dynamic-component :component="'anak.layout'">
    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-6 text-center space-y-4">
        <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mx-auto">
            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>
        <h2 class="text-lg font-bold text-slate-800">Akun Belum Ditautkan</h2>
        <p class="text-xs text-slate-600 leading-relaxed max-w-sm mx-auto">
            Halo <strong>{{ $user->name }}</strong>, akun login Anda saat ini belum terhubung dengan data profil santri/anak asuh.
            Silakan hubungi staf/pengurus LAZ Gerak Sedekah Cilacap untuk mengaitkan akun Anda ke data anak asuh binaan.
        </p>
        <div class="pt-2">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                    Keluar dari Sistem
                </button>
            </form>
        </div>
    </div>
</x-dynamic-component>

