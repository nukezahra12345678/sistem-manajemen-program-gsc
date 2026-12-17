@extends('layouts.public')

@section('title', 'Lacak Status & Riwayat Pengajuan Bantuan')
@section('meta_description', 'Pantau perkembangan verifikasi berkas, jadwal survei lapangan, dan status persetujuan permohonan bantuan Anda di LAZ GSC Cilacap.')

@section('content')
<div class="py-8 lg:py-12 bg-[#f8fbfb]">
    <div class="max-w-xl mx-auto px-4 sm:px-6">
        <!-- Top Navigation / Breadcrumb -->
        <div class="mb-6">
            <nav class="flex items-center space-x-2 text-xs sm:text-sm text-slate-500 font-medium">
                <a href="{{ route('home') }}" class="hover:text-teal-700 transition flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Beranda</span>
                </a>
                <span class="text-slate-300">/</span>
                <span class="text-teal-800 font-semibold">Lacak Pengajuan</span>
            </nav>
        </div>

        <div class="text-center mb-8 space-y-3">
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Lacak Status & Riwayat Permohonan
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                Cek perkembangan bantuan Anda dengan mudah dan transparan. Cukup pilih salah satu: masukkan <strong>NIK KTP</strong> atau <strong>Nomor WhatsApp</strong> yang Anda daftarkan saat mengajukan permohonan.
            </p>
        </div>

        <!-- Alert messages -->
        @if (session('error'))
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm flex items-start space-x-3 shadow-sm">
                <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if (session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm flex items-start space-x-3 shadow-sm">
                <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @php
            $initialMode = old('search_by', (old('no_hp') && !old('nik')) ? 'no_hp' : 'nik');
        @endphp

        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 sm:p-8"
             x-data="{ mode: '{{ $initialMode }}' }">
            <!-- Helpful Guidance Banner -->
            <div class="mb-6 p-3.5 rounded-2xl bg-teal-50/70 border border-teal-200/80 text-teal-900 text-xs flex items-start space-x-2.5">
                <svg class="w-4 h-4 text-teal-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span><strong>Pilih salah satu saja</strong> (tidak perlu mengisi keduanya): gunakan <strong>NIK KTP (16 digit)</strong> atau <strong>Nomor Handphone / WhatsApp</strong> untuk melihat seluruh riwayat permohonan bantuan Anda.</span>
            </div>

            <!-- Pilihan Metode Pencarian -->
            <div class="mb-5">
                <p class="text-xs font-semibold text-slate-600 mb-2">Pilih cara pengecekan:</p>
                <div class="grid grid-cols-2 gap-2 p-1 rounded-2xl bg-slate-100 border border-slate-200/80">
                    <button type="button"
                            @click="mode = 'nik'"
                            :class="mode === 'nik'
                                ? 'bg-white text-teal-800 shadow-sm border border-teal-200 font-bold'
                                : 'text-slate-600 hover:text-slate-900 font-medium border border-transparent'"
                            class="flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl text-xs sm:text-sm transition">
                        <svg class="w-4 h-4 shrink-0" :class="mode === 'nik' ? 'text-teal-600' : 'text-slate-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"/>
                        </svg>
                        <span>NIK KTP</span>
                    </button>
                    <button type="button"
                            @click="mode = 'no_hp'"
                            :class="mode === 'no_hp'
                                ? 'bg-white text-teal-800 shadow-sm border border-teal-200 font-bold'
                                : 'text-slate-600 hover:text-slate-900 font-medium border border-transparent'"
                            class="flex items-center justify-center gap-2 py-2.5 px-3 rounded-xl text-xs sm:text-sm transition">
                        <svg class="w-4 h-4 shrink-0" :class="mode === 'no_hp' ? 'text-teal-600' : 'text-slate-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <span>No. HP / WhatsApp</span>
                    </button>
                </div>
            </div>

            <form action="{{ route('public.tracking.search') }}" method="POST" class="space-y-5">
                @csrf
                <input type="hidden" name="search_by" :value="mode">

                <!-- NIK Input -->
                <div x-show="mode === 'nik'" x-transition.opacity.duration.150ms>
                    <label for="nik" class="block text-sm font-semibold text-slate-700 mb-1">
                        NIK Pemohon (16 Digit KTP) <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                           id="nik"
                           name="nik"
                           value="{{ old('nik') }}"
                           :required="mode === 'nik'"
                           :disabled="mode !== 'nik'"
                           inputmode="numeric"
                           pattern="[0-9]*"
                           maxlength="16"
                           autocomplete="off"
                           oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                           placeholder="Contoh: 330101xxxxxxxxxx"
                           class="w-full rounded-xl border-slate-300 focus:border-teal-600 focus:ring-teal-600 text-sm py-2.5 px-3.5 tracking-wider font-mono">
                    <p class="text-[11px] text-slate-500 mt-1">Masukkan 16 digit Nomor Induk Kependudukan sesuai e-KTP pemohon bantuan.</p>
                    @error('nik') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Nomor HP / WhatsApp Input -->
                <div x-show="mode === 'no_hp'" x-cloak x-transition.opacity.duration.150ms>
                    <label for="no_hp" class="block text-sm font-semibold text-slate-700 mb-1">
                        Nomor Handphone / WhatsApp <span class="text-rose-500">*</span>
                    </label>
                    <input type="text"
                           id="no_hp"
                           name="no_hp"
                           value="{{ old('no_hp') }}"
                           :required="mode === 'no_hp'"
                           :disabled="mode !== 'no_hp'"
                           inputmode="numeric"
                           pattern="[0-9]*"
                           maxlength="15"
                           oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                           placeholder="Contoh: 081234567890"
                           class="w-full rounded-xl border-slate-300 focus:border-teal-600 focus:ring-teal-600 text-sm py-2.5 px-3.5">
                    <p class="text-[11px] text-slate-500 mt-1">Masukkan Nomor WhatsApp aktif yang Anda daftarkan saat mengisi formulir permohonan.</p>
                    @error('no_hp') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full inline-flex items-center justify-center px-5 py-3.5 rounded-xl text-sm font-bold text-white bg-teal-600 hover:bg-teal-700 shadow-md transition">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <span>Lihat Riwayat Pengajuan Saya</span>
                    </button>
                </div>
            </form>
        </div>

        <!-- WhatsApp Help Footer -->
        <div class="mt-8 text-center">
            <p class="text-xs text-slate-500 flex flex-wrap items-center justify-center gap-1.5">
                <span>Kendala mengecek status atau butuh bantuan staf kami?</span>
                <a href="https://wa.me/6287728710193?text={{ urlencode('Halo Mba Rista / Tim Layanan LAZ GSC, saya ingin menanyakan permohonan bantuan saya. Mohon dibantu.') }}"
                   target="_blank"
                   class="font-semibold text-emerald-700 hover:text-emerald-800 underline inline-flex items-center gap-1 group">
                    <svg class="w-4 h-4 text-emerald-600 group-hover:scale-110 transition-transform fill-current" viewBox="0 0 24 24">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.007c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86.174.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.086s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824zm-3.423-14.416c-6.627 0-12 5.373-12 12 0 2.152.569 4.17 1.564 5.917l-1.664 6.079 6.232-1.635c1.678.916 3.597 1.439 5.868 1.439 6.627 0 12-5.373 12-12 0-6.627-5.373-12-12-12z"/>
                    </svg>
                    <span>Hubungi Layanan Pemohon WA</span>
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
