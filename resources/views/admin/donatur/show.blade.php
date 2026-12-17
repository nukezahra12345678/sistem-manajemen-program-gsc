<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.donatur.index') }}" class="p-2 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <div>
                    <div class="flex items-center space-x-2">
                        <h1 class="text-xl font-bold text-slate-900 leading-tight">{{ $donatur->sapaan_nama }}</h1>
                        <span class="px-2.5 py-0.5 rounded-md text-xs font-mono font-bold bg-slate-100 text-slate-700">
                            {{ $donatur->kode }}
                        </span>
                        <span class="px-2 py-0.5 rounded-md text-[10px] font-bold {{ $donatur->status === 'aktif' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                            {{ ucfirst($donatur->status) }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Mitra Orang Tua Asuh &bull; Terdaftar sejak {{ $donatur->created_at->translatedFormat('d F Y') }}
                    </p>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <a href="https://wa.me/{{ $donatur->no_wa }}" target="_blank"
                   class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm transition">
                    <svg class="w-4 h-4 mr-1.5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.771-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.007c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.861.174.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824z"/>
                    </svg>
                    Kirim Pesan WhatsApp
                </a>
                <a href="{{ route('admin.donatur.edit', $donatur->id) }}"
                   class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 shadow-2xs transition">
                    Ubah Data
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

                <!-- Left Column: Kartu Info Donatur -->
                <div class="space-y-6">
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 space-y-4">
                        <div class="flex items-center space-x-3 pb-3 border-b border-slate-100">
                            <div class="w-12 h-12 rounded-2xl bg-teal-100 text-teal-700 font-black text-lg flex items-center justify-center">
                                {{ strtoupper(substr($donatur->nama, 0, 2)) }}
                            </div>
                            <div>
                                <h2 class="text-sm font-bold text-slate-900">{{ $donatur->sapaan_nama }}</h2>
                                <p class="text-xs text-slate-500 font-mono">{{ $donatur->kode }}</p>
                            </div>
                        </div>

                        <div class="space-y-3 text-xs">
                            <div>
                                <span class="text-[11px] text-slate-400 block">Nomor WhatsApp Aktif:</span>
                                <a href="https://wa.me/{{ $donatur->no_wa }}" target="_blank"
                                   class="font-semibold text-teal-700 hover:underline inline-flex items-center mt-0.5">
                                    +{{ $donatur->no_wa }} &rarr;
                                </a>
                            </div>

                            <div>
                                <span class="text-[11px] text-slate-400 block">Alamat Email:</span>
                                <span class="font-medium text-slate-800">{{ $donatur->email ?? '-' }}</span>
                            </div>

                            <div>
                                <span class="text-[11px] text-slate-400 block">Sapaan di Laporan PDF:</span>
                                <span class="font-semibold text-slate-800">"Kepada Yth. {{ $donatur->sapaan }} {{ $donatur->nama }}"</span>
                            </div>

                            <div>
                                <span class="text-[11px] text-slate-400 block">Alamat / Domisili:</span>
                                <p class="text-slate-700 mt-0.5">{{ $donatur->alamat ?? '-' }}</p>
                            </div>

                            @if ($donatur->catatan)
                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-200">
                                    <span class="text-[11px] font-bold text-slate-700 block">Catatan:</span>
                                    <p class="text-slate-600 mt-0.5">{{ $donatur->catatan }}</p>
                                </div>
                            @endif
                        </div>

                        <div class="pt-4 border-t border-slate-100">
                            <span class="text-[11px] text-slate-400 block uppercase font-bold tracking-wider">Total Komitmen Saat Ini</span>
                            <span class="text-xl font-black text-teal-700 mt-1 block">Rp {{ number_format($totalKomitmen, 0, ',', '.') }} /bulan</span>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Daftar Anak Asuh yang Diasuh -->
                <div class="lg:col-span-2 space-y-6">
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                            <div>
                                <h3 class="text-xs font-bold text-slate-900 uppercase tracking-wide">
                                    Anak Asuh yang Didampingi
                                </h3>
                                <p class="text-[11px] text-slate-400 mt-0.5">Satu donatur dapat mengasuh lebih dari 1 anak binaan.</p>
                            </div>
                            <a href="{{ route('admin.sponsorship.create', ['donatur_id' => $donatur->id]) }}"
                               class="px-3 py-1.5 rounded-xl text-xs font-semibold text-teal-700 bg-teal-50 hover:bg-teal-100 border border-teal-200 transition">
                                + Petakan Anak Asuh Baru
                            </a>
                        </div>

                        <div class="space-y-3">
                            @forelse ($donatur->sponsorships as $sp)
                                <div class="p-4 rounded-xl border {{ $sp->status === 'aktif' ? 'border-teal-200 bg-teal-50/30' : 'border-slate-200 bg-slate-50' }} flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                                    <div class="flex items-center space-x-3">
                                        @if ($sp->anakAsuh->foto_url)
                                            <img src="{{ $sp->anakAsuh->foto_url }}" alt="{{ $sp->anakAsuh->nama }}" class="w-11 h-11 rounded-xl object-cover shrink-0 border border-slate-200">
                                        @else
                                            <div class="w-11 h-11 rounded-xl bg-teal-100 text-teal-700 font-bold flex items-center justify-center shrink-0">
                                                {{ strtoupper(substr($sp->anakAsuh->nama, 0, 2)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <div class="flex items-center space-x-2">
                                                <a href="{{ route('admin.anak-asuh.show', $sp->anakAsuh->id) }}" class="font-bold text-slate-900 hover:text-teal-700 text-sm">
                                                    {{ $sp->anakAsuh->nama }}
                                                </a>
                                                <span class="text-[11px] font-mono text-slate-500">({{ $sp->anakAsuh->kode }})</span>
                                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold {{ $sp->status === 'aktif' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                                    {{ ucfirst($sp->status) }}
                                                </span>
                                            </div>
                                            <div class="text-slate-600 mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-[11px]">
                                                <span>{{ $sp->anakAsuh->tipe_label }}</span>
                                                <span>&bull;</span>
                                                <span>Nominal: <strong class="text-slate-800">Rp {{ number_format($sp->nominal_bulanan, 0, ',', '.') }}</strong> /bln</span>
                                                <span>&bull;</span>
                                                <span>Periode: {{ $sp->tgl_mulai ? $sp->tgl_mulai->translatedFormat('d M Y') : '-' }} s/d {{ $sp->tgl_selesai ? $sp->tgl_selesai->translatedFormat('d M Y') : 'Sekarang' }}</span>
                                            </div>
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
                                    <p>Donatur ini belum dipetakan ke anak asuh manapun.</p>
                                    <a href="{{ route('admin.sponsorship.create', ['donatur_id' => $donatur->id]) }}"
                                       class="inline-block mt-2 font-semibold text-teal-600 hover:underline">
                                        Petakan anak asuh sekarang &rarr;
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

