<x-guest-layout>
    <div x-data="{
        email: '{{ old('email', '') }}',
        password: '',
        showPassword: false,
        fillAccount(e, p) {
            this.email = e;
            this.password = p;
        }
    }">
        <!-- Brand & Heading -->
        <div class="text-center mb-6">
            <a href="{{ route('home') }}" class="inline-flex flex-col items-center group">
                <img src="{{ asset('images/logo-gsc-full.webp') }}" alt="LAZ Gerak Sedekah Cilacap" class="h-14 w-auto object-contain mb-2 group-hover:scale-[1.02] transition-transform duration-200">
                <p class="text-xs font-semibold text-primary-600">Sistem Informasi Penyaluran Bantuan</p>
            </a>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Email Address -->
            <div>
                <label for="email" class="block text-[11px] font-bold uppercase tracking-[0.05em] text-slate-700 mb-1">
                    Alamat Email
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                        </svg>
                    </div>
                    <input id="email"
                           type="email"
                           name="email"
                           x-model="email"
                           required
                           autofocus
                           autocomplete="username"
                           placeholder="nama@email.com"
                           class="block w-full pl-9 pr-3 py-2 text-xs sm:text-sm rounded border border-slate-300 focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 shadow-xs transition placeholder:text-slate-400" />
                </div>
                <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="block text-[11px] font-bold uppercase tracking-[0.05em] text-slate-700 mb-1">
                    Kata Sandi
                </label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <input id="password"
                           :type="showPassword ? 'text' : 'password'"
                           name="password"
                           x-model="password"
                           required
                           autocomplete="current-password"
                           placeholder="••••••••"
                           class="block w-full pl-9 pr-10 py-2 text-xs sm:text-sm rounded border border-slate-300 focus:border-primary-600 focus:ring-2 focus:ring-primary-600/20 shadow-xs transition placeholder:text-slate-400" />
                    <button type="button"
                            @click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400 hover:text-slate-600 focus:outline-hidden"
                            title="Tampilkan / sembunyikan kata sandi">
                        <svg x-show="!showPassword" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg x-show="showPassword" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18" />
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
            </div>

            <!-- Remember Me & Forgot Password -->
            <div class="flex items-center justify-between pt-1">
                <label for="remember_me" class="inline-flex items-center cursor-pointer">
                    <input id="remember_me"
                           type="checkbox"
                           class="w-4 h-4 rounded border-slate-300 text-emerald-600 shadow-xs focus:ring-emerald-500"
                           name="remember">
                    <span class="ms-2 text-xs text-slate-600 font-medium">{{ __('Ingat saya') }}</span>
                </label>

                @if (Route::has('password.request'))
                    <a class="text-xs font-medium text-emerald-700 hover:text-emerald-800 hover:underline" href="{{ route('password.request') }}">
                        {{ __('Lupa kata sandi?') }}
                    </a>
                @endif
            </div>

            <!-- Submit Button -->
            <div class="pt-1">
                <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded text-xs font-bold uppercase tracking-[0.05em] text-white bg-primary-600 hover:bg-primary-700 shadow-xs transition active:scale-[0.99]">
                    <span>Masuk ke Panel</span>
                </button>
            </div>
        </form>

        @if (app()->isLocal())
            <!-- Quick Access Helper (Autofill role demo - local only) -->
            <div class="mt-6 pt-5 border-t border-slate-100">
                <div class="flex items-center justify-between mb-2.5">
                    <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider">Akses Uji Coba:</span>
                    <span class="text-[10px] text-slate-400">Pilih role untuk autofill</span>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <button type="button" @click="fillAccount('admin@gsc.test', 'password')"
                            class="flex items-center justify-between px-3 py-2 text-xs rounded-xl border border-slate-200 hover:border-emerald-500 hover:bg-emerald-50/50 text-slate-700 transition text-left group">
                        <div>
                            <p class="font-bold text-slate-800 group-hover:text-emerald-700 text-xs">Administrator</p>
                            <p class="text-[10px] text-slate-400">Operasional & Lapangan</p>
                        </div>
                        <span class="text-xs text-emerald-600 font-bold opacity-0 group-hover:opacity-100 transition">&rarr;</span>
                    </button>

                    <button type="button" @click="fillAccount('manajer@gsc.test', 'password')"
                            class="flex items-center justify-between px-3 py-2 text-xs rounded-xl border border-slate-200 hover:border-emerald-500 hover:bg-emerald-50/50 text-slate-700 transition text-left group">
                        <div>
                            <p class="font-bold text-slate-800 group-hover:text-emerald-700 text-xs">Manajer</p>
                            <p class="text-[10px] text-slate-400">Persetujuan & Laporan</p>
                        </div>
                        <span class="text-xs text-emerald-600 font-bold opacity-0 group-hover:opacity-100 transition">&rarr;</span>
                    </button>
                </div>
            </div>
        @endif

        <!-- Back to Public Site -->
        <div class="mt-6 text-center">
            <a href="{{ route('home') }}" class="inline-flex items-center text-xs font-medium text-slate-500 hover:text-emerald-700 transition">
                <svg class="w-3.5 h-3.5 mr-1.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali ke Beranda Utama
            </a>
        </div>
    </div>
</x-guest-layout>

