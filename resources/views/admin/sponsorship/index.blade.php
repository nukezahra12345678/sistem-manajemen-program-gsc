<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-slate-900 leading-tight flex items-center space-x-2">
                    <span class="w-7 h-7 rounded-lg bg-teal-100 text-teal-700 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/>
                        </svg>
                    </span>
                    <span>Mapping Orang Tua Asuh (Sponsorship)</span>
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Hubungkan donatur ke anak asuh (relasi many-to-many), atur komitmen nominal bulanan dan masa pendampingan.
                </p>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('admin.sponsorship.create') }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Mapping Asuh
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

            <!-- 4 KPI Cards -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-2xs">
                    <span class="text-[11px] font-semibold text-emerald-600 uppercase tracking-wider block">Hubungan Asuh Aktif</span>
                    <span class="text-2xl font-black text-emerald-700 mt-1 block">{{ $stats['total_aktif'] }}</span>
                    <span class="text-[11px] text-slate-400 mt-0.5 block">Pasangan aktif berjalan</span>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-2xs">
                    <span class="text-[11px] font-semibold text-teal-600 uppercase tracking-wider block">Total Komitmen /Bulan</span>
                    <span class="text-xl font-black text-teal-700 mt-1 block">Rp {{ number_format($stats['total_komitmen'], 0, ',', '.') }}</span>
                    <span class="text-[11px] text-slate-400 mt-0.5 block">Akumulasi donasi rutin</span>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-2xs">
                    <span class="text-[11px] font-semibold text-indigo-600 uppercase tracking-wider block">Anak Terpetakan</span>
                    <span class="text-2xl font-black text-indigo-700 mt-1 block">{{ $stats['total_anak_terpetakan'] }}</span>
                    <span class="text-[11px] text-slate-400 mt-0.5 block">Sudah memiliki orang tua asuh</span>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-2xs">
                    <span class="text-[11px] font-semibold text-amber-600 uppercase tracking-wider block">Donatur Mengasuh</span>
                    <span class="text-2xl font-black text-amber-700 mt-1 block">{{ $stats['total_donatur_aktif'] }}</span>
                    <span class="text-[11px] text-slate-400 mt-0.5 block">Donatur yang aktif menyokong</span>
                </div>
            </div>

            <!-- Filter & Search Bar -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-4">
                <form method="GET" action="{{ route('admin.sponsorship.index') }}" class="flex flex-col sm:flex-row gap-3 items-center">
                    <div class="flex-1 w-full relative">
                        <input type="text" name="q" value="{{ request('q') }}"
                               placeholder="Cari nama donatur atau anak asuh..."
                               class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5 pl-3 pr-10">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </div>

                    <div class="w-full sm:w-48">
                        <select name="status" onchange="this.form.submit()" class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                            <option value="">Semua Status</option>
                            <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                            <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>

                    @if(request()->hasAny(['q', 'status', 'donatur_id', 'anak_asuh_id']))
                        <a href="{{ route('admin.sponsorship.index') }}" class="px-3 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 border border-slate-300 transition shrink-0">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <!-- Table Card -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-xs text-left">
                        <thead class="bg-slate-50/75 text-slate-600 font-bold uppercase tracking-wider text-[11px]">
                            <tr>
                                <th class="py-3 px-4">Donatur (Orang Tua Asuh)</th>
                                <th class="py-3 px-4">Anak Asuh Binaan</th>
                                <th class="py-3 px-4">Nominal / Bulan</th>
                                <th class="py-3 px-4">Masa Asuh</th>
                                <th class="py-3 px-4 text-center">Status</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse ($sponsorships as $sp)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-8 h-8 rounded-xl bg-teal-50 text-teal-700 font-bold flex items-center justify-center shrink-0 border border-teal-200 text-xs">
                                                {{ strtoupper(substr($sp->donatur->nama, 0, 2)) }}
                                            </div>
                                            <div>
                                                <a href="{{ route('admin.donatur.show', $sp->donatur->id) }}" class="font-bold text-slate-900 hover:text-teal-700 text-xs block">
                                                    {{ $sp->donatur->sapaan_nama }}
                                                </a>
                                                <span class="text-[11px] text-slate-500 font-mono">{{ $sp->donatur->kode }} &bull; WA: {{ $sp->donatur->no_wa }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center space-x-3">
                                            @if ($sp->anakAsuh->foto_url)
                                                <img src="{{ $sp->anakAsuh->foto_url }}" alt="{{ $sp->anakAsuh->nama }}" class="w-8 h-8 rounded-xl object-cover shrink-0 border border-slate-200">
                                            @else
                                                <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-700 font-bold flex items-center justify-center shrink-0 border border-indigo-200 text-xs">
                                                    {{ strtoupper(substr($sp->anakAsuh->nama, 0, 2)) }}
                                                </div>
                                            @endif
                                            <div>
                                                <a href="{{ route('admin.anak-asuh.show', $sp->anakAsuh->id) }}" class="font-bold text-slate-900 hover:text-teal-700 text-xs block">
                                                    {{ $sp->anakAsuh->nama }}
                                                </a>
                                                <span class="text-[11px] text-slate-500 font-mono">{{ $sp->anakAsuh->kode }} &bull; {{ $sp->anakAsuh->tipe_label }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="font-bold text-slate-900 text-xs block">
                                            Rp {{ number_format($sp->nominal_bulanan, 0, ',', '.') }}
                                        </span>
                                        <span class="text-[10px] text-slate-400">per bulan</span>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="text-slate-800 font-medium block">
                                            {{ $sp->tgl_mulai ? $sp->tgl_mulai->translatedFormat('d M Y') : '-' }}
                                        </span>
                                        <span class="text-[11px] text-slate-500 block">
                                            s/d {{ $sp->tgl_selesai ? $sp->tgl_selesai->translatedFormat('d M Y') : 'Sekarang (Aktif)' }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                        @if ($sp->status === 'aktif')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Aktif
                                            </span>
                                        @elseif ($sp->status === 'selesai')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                                Selesai
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center space-x-1.5">
                                            <a href="{{ route('admin.sponsorship.edit', $sp->id) }}"
                                               class="p-1.5 rounded-lg text-slate-600 hover:text-teal-600 hover:bg-slate-100 transition"
                                               title="Ubah Mapping">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-10 text-center text-slate-400">
                                        <p class="font-medium text-slate-600">Belum ada data mapping orang tua asuh yang sesuai</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">Silakan hubungkan donatur ke anak asuh melalui tombol "Tambah Mapping Asuh" di atas.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($sponsorships->hasPages())
                    <div class="px-4 py-3 border-t border-slate-100">
                        {{ $sponsorships->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>

