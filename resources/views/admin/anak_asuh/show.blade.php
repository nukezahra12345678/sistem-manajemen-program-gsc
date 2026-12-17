<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.anak-asuh.index') }}" class="p-2 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <div>
                    <div class="flex items-center space-x-2">
                        <h1 class="text-xl font-bold text-slate-900 leading-tight">{{ $anakAsuh->nama }}</h1>
                        <span class="px-2.5 py-0.5 rounded-md text-xs font-mono font-bold bg-slate-100 text-slate-700">
                            {{ $anakAsuh->kode }}
                        </span>
                        @if ($anakAsuh->tipe === 'A')
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                Tipe A (Asrama)
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                Tipe B (Keluarga)
                            </span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Santri/Anak Asuh binaan LAZ GSC &bull; Terdaftar sejak {{ $anakAsuh->tgl_masuk ? $anakAsuh->tgl_masuk->translatedFormat('d F Y') : '-' }}
                    </p>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('admin.care-reports.preview', ['anak_asuh_id' => $anakAsuh->id]) }}"
                   class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold text-teal-800 bg-teal-50 border border-teal-200 hover:bg-teal-100 transition">
                    <svg class="w-4 h-4 mr-1.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Pratinjau PDF Laporan
                </a>
                <a href="{{ route('admin.sponsorship.create', ['anak_asuh_id' => $anakAsuh->id]) }}"
                   class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Hubungkan Donatur
                </a>
                <a href="{{ route('admin.anak-asuh.edit', $anakAsuh->id) }}"
                   class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 shadow-2xs transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                    Ubah Profil
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Flash Message -->
            @if (session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center space-x-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Left Column: Kartu Profil & Akun -->
                <div class="space-y-6">
                    <!-- Photo & Quick Info -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 text-center">
                        <div class="relative w-28 h-28 mx-auto mb-4">
                            @if ($anakAsuh->foto_url)
                                <img src="{{ $anakAsuh->foto_url }}" alt="{{ $anakAsuh->nama }}" class="w-full h-full rounded-2xl object-cover border-2 border-slate-200 shadow-xs">
                            @else
                                <div class="w-full h-full rounded-2xl bg-teal-100 text-teal-700 font-black text-2xl flex items-center justify-center border-2 border-teal-200">
                                    {{ strtoupper(substr($anakAsuh->nama, 0, 2)) }}
                                </div>
                            @endif
                            <span class="absolute -bottom-2 -right-2 px-2 py-0.5 rounded-full text-[10px] font-bold {{ $anakAsuh->status === 'aktif' ? 'bg-emerald-500 text-white' : 'bg-slate-400 text-white' }}">
                                {{ ucfirst($anakAsuh->status) }}
                            </span>
                        </div>

                        <h2 class="text-base font-bold text-slate-900">{{ $anakAsuh->nama }}</h2>
                        <p class="text-xs text-slate-500 font-mono">{{ $anakAsuh->kode }}</p>

                        <div class="mt-4 pt-4 border-t border-slate-100 grid grid-cols-2 gap-2 text-left text-xs">
                            <div>
                                <span class="text-[11px] text-slate-400 block">Jenis Kelamin</span>
                                <span class="font-semibold text-slate-700">{{ $anakAsuh->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                            </div>
                            <div>
                                <span class="text-[11px] text-slate-400 block">Usia</span>
                                <span class="font-semibold text-slate-700">{{ $anakAsuh->usia ? $anakAsuh->usia . ' Tahun' : '-' }}</span>
                            </div>
                            <div>
                                <span class="text-[11px] text-slate-400 block">Persetujuan Foto</span>
                                <span class="font-semibold {{ $anakAsuh->consent_foto ? 'text-emerald-600' : 'text-rose-500' }}">
                                    {{ $anakAsuh->consent_foto ? 'Disetujui Wali' : 'Belum Ada Izin' }}
                                </span>
                            </div>
                            <div>
                                <span class="text-[11px] text-slate-400 block">Tanggal Lahir</span>
                                <span class="font-semibold text-slate-700">{{ $anakAsuh->tgl_lahir ? $anakAsuh->tgl_lahir->translatedFormat('d M Y') : '-' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Akun Login Portal Card -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <span class="text-xs font-bold text-slate-900 uppercase tracking-wide flex items-center">
                                <svg class="w-4 h-4 mr-1.5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                </svg>
                                Akun Login Anak / Wali
                            </span>
                        </div>

                        <div class="mt-3.5 space-y-3 text-xs">
                            @if ($anakAsuh->user)
                                <div>
                                    <span class="text-[11px] text-slate-400 block">Email / Username:</span>
                                    <span class="font-mono font-bold text-slate-800 break-all select-all">{{ $anakAsuh->user->email }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-[11px] text-slate-400">Status Akun:</span>
                                    <span class="font-semibold {{ $anakAsuh->user->is_active ? 'text-emerald-600' : 'text-rose-500' }}">
                                        {{ $anakAsuh->user->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>

                                <div class="pt-2 border-t border-slate-100">
                                    <form action="{{ route('admin.anak-asuh.account', $anakAsuh->id) }}" method="POST"
                                          onsubmit="return confirm('Reset password akun login anak asuh ini menjadi anak12345?');">
                                        @csrf
                                        <input type="hidden" name="password" value="anak12345">
                                        <button type="submit"
                                                class="w-full py-2 px-3 rounded-xl text-xs font-semibold text-teal-700 bg-teal-50 hover:bg-teal-100 transition text-center border border-teal-200">
                                            Reset Password (Default: anak12345)
                                        </button>
                                    </form>
                                </div>
                            @else
                                <div class="text-center py-3">
                                    <p class="text-slate-500 mb-2">Belum memiliki akun login portal pelaporan.</p>
                                    <form action="{{ route('admin.anak-asuh.account', $anakAsuh->id) }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="password" value="anak12345">
                                        <button type="submit"
                                                class="w-full py-2 px-3 rounded-xl text-xs font-bold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition">
                                            Buat Akun Login Sekarang
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Right Column: Informasi Pendidikan, Wali, & Donatur -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Info Pendidikan & Wali -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 space-y-5">
                        <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wide pb-3 border-b border-slate-100">
                            Pendidikan & Informasi Wali / Asrama
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div>
                                <span class="text-[11px] text-slate-400 block">Sekolah / Lembaga Pendidikan</span>
                                <span class="font-semibold text-slate-800 text-sm mt-0.5 block">{{ $anakAsuh->sekolah ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-[11px] text-slate-400 block">Tingkat / Kelas</span>
                                <span class="font-semibold text-slate-800 text-sm mt-0.5 block">{{ $anakAsuh->kelas ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-[11px] text-slate-400 block">Nama Wali / Ustadz Pembina</span>
                                <span class="font-semibold text-slate-800 mt-0.5 block">{{ $anakAsuh->wali_nama ?? '-' }}</span>
                                <span class="text-[11px] text-slate-500">Hubungan: {{ $anakAsuh->wali_hubungan ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-[11px] text-slate-400 block">Kontak WhatsApp Wali</span>
                                @if ($anakAsuh->wali_hp)
                                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $anakAsuh->wali_hp) }}" target="_blank"
                                       class="font-semibold text-teal-600 hover:text-teal-800 mt-0.5 inline-flex items-center">
                                        {{ $anakAsuh->wali_hp }} &rarr;
                                    </a>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </div>
                            <div class="sm:col-span-2">
                                <span class="text-[11px] text-slate-400 block">Alamat Domisili / Lokasi Asrama</span>
                                <p class="text-slate-700 mt-0.5 leading-relaxed">{{ $anakAsuh->alamat ?? '-' }}</p>
                            </div>
                            @if ($anakAsuh->catatan_internal)
                                <div class="sm:col-span-2 p-3.5 rounded-xl bg-amber-50/70 border border-amber-200">
                                    <span class="text-[11px] font-bold text-amber-800 block">Catatan Internal Staf (Rahasia):</span>
                                    <p class="text-amber-900 mt-0.5">{{ $anakAsuh->catatan_internal }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Daftar Orang Tua Asuh (Sponsorships) -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <div>
                                <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wide">
                                    Daftar Orang Tua Asuh (Donatur)
                                </h3>
                                <p class="text-[11px] text-slate-400 mt-0.5">Satu anak asuh dapat memiliki lebih dari 1 donatur yang menyokong.</p>
                            </div>
                            <a href="{{ route('admin.sponsorship.create', ['anak_asuh_id' => $anakAsuh->id]) }}"
                               class="px-3 py-1.5 rounded-xl text-xs font-semibold text-teal-700 bg-teal-50 hover:bg-teal-100 border border-teal-200 transition">
                                + Tambah Donatur
                            </a>
                        </div>

                        <div class="space-y-3">
                            @forelse ($anakAsuh->sponsorships as $sp)
                                <div class="p-4 rounded-xl border {{ $sp->status === 'aktif' ? 'border-teal-200 bg-teal-50/30' : 'border-slate-200 bg-slate-50' }} flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                                    <div>
                                        <div class="flex items-center space-x-2">
                                            <a href="{{ route('admin.donatur.show', $sp->donatur->id) }}" class="font-bold text-slate-900 hover:text-teal-700 text-sm">
                                                {{ $sp->donatur->sapaan_nama }}
                                            </a>
                                            <span class="text-[11px] font-mono text-slate-500">({{ $sp->donatur->kode }})</span>
                                            <span class="px-2 py-0.5 rounded-md text-[10px] font-bold {{ $sp->status === 'aktif' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                                {{ ucfirst($sp->status) }}
                                            </span>
                                        </div>
                                        <div class="text-slate-600 mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px]">
                                            <span>Nominal: <strong class="text-slate-800">Rp {{ number_format($sp->nominal_bulanan, 0, ',', '.') }}</strong> /bulan</span>
                                            <span>&bull;</span>
                                            <span>Periode: {{ $sp->tgl_mulai ? $sp->tgl_mulai->translatedFormat('d M Y') : '-' }} s/d {{ $sp->tgl_selesai ? $sp->tgl_selesai->translatedFormat('d M Y') : 'Sekarang' }}</span>
                                            <span>&bull;</span>
                                            <a href="https://wa.me/{{ $sp->donatur->no_wa }}" target="_blank" class="text-teal-600 hover:underline">
                                                WA: {{ $sp->donatur->no_wa }}
                                            </a>
                                        </div>
                                    </div>
                                    <div class="flex items-center space-x-2 shrink-0 self-end sm:self-auto">
                                        <a href="{{ route('admin.sponsorship.edit', $sp->id) }}"
                                           class="px-2.5 py-1 rounded-lg text-xs font-semibold text-slate-600 bg-white border border-slate-300 hover:bg-slate-50 transition">
                                            Ubah
                                        </a>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-6 text-slate-400 text-xs">
                                    <p>Anak asuh ini belum memiliki donatur / orang tua asuh.</p>
                                    <a href="{{ route('admin.sponsorship.create', ['anak_asuh_id' => $anakAsuh->id]) }}"
                                       class="inline-block mt-2 font-semibold text-teal-600 hover:underline">
                                        Petakan ke donatur sekarang &rarr;
                                    </a>
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>

