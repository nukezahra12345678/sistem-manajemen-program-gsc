<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-slate-900 leading-tight flex items-center space-x-2">
                    <span class="w-7 h-7 rounded-lg bg-teal-100 text-teal-700 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                        </svg>
                    </span>
                    <span>Data Donatur (Orang Tua Asuh)</span>
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Kelola data donatur penyokong program beasiswa/anak asuh LAZ GSC dan nomor kontak WhatsApp.
                </p>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('admin.donatur.create') }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Donatur Baru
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
                    <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Total Donatur</span>
                    <span class="text-2xl font-black text-slate-900 mt-1 block">{{ $stats['total'] }}</span>
                    <span class="text-[11px] text-slate-400 mt-0.5 block">Semua mitra donatur</span>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-2xs">
                    <span class="text-[11px] font-semibold text-emerald-600 uppercase tracking-wider block">Donatur Aktif</span>
                    <span class="text-2xl font-black text-emerald-700 mt-1 block">{{ $stats['aktif'] }}</span>
                    <span class="text-[11px] text-slate-400 mt-0.5 block">Status kepesertaan aktif</span>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-2xs">
                    <span class="text-[11px] font-semibold text-teal-600 uppercase tracking-wider block">Sedang Mengasuh</span>
                    <span class="text-2xl font-black text-teal-700 mt-1 block">{{ $stats['mengasuh'] }}</span>
                    <span class="text-[11px] text-slate-400 mt-0.5 block">Terpetakan ke anak asuh</span>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-2xs">
                    <span class="text-[11px] font-semibold text-indigo-600 uppercase tracking-wider block">Komitmen Bulanan</span>
                    <span class="text-xl font-black text-indigo-700 mt-1 block">Rp {{ number_format($stats['total_komitmen'], 0, ',', '.') }}</span>
                    <span class="text-[11px] text-slate-400 mt-0.5 block">Total komitmen aktif /bln</span>
                </div>
            </div>

            <!-- Filter & Search Bar -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-4">
                <form method="GET" action="{{ route('admin.donatur.index') }}" class="flex flex-col sm:flex-row gap-3 items-center">
                    <div class="flex-1 w-full relative">
                        <input type="text" name="q" value="{{ request('q') }}"
                               placeholder="Cari nama donatur, kode (DNT-...), nomor WhatsApp, email..."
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
                            <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>

                    @if(request()->hasAny(['q', 'status']))
                        <a href="{{ route('admin.donatur.index') }}" class="px-3 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 border border-slate-300 transition shrink-0">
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
                                <th class="py-3 px-4">Donatur</th>
                                <th class="py-3 px-4">Kontak WhatsApp</th>
                                <th class="py-3 px-4">Email</th>
                                <th class="py-3 px-4 text-center">Anak Diasuh</th>
                                <th class="py-3 px-4 text-center">Status</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse ($donaturList as $d)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-9 h-9 rounded-xl bg-teal-50 text-teal-700 font-bold flex items-center justify-center shrink-0 border border-teal-200 text-xs">
                                                {{ strtoupper(substr($d->nama, 0, 2)) }}
                                            </div>
                                            <div>
                                                <a href="{{ route('admin.donatur.show', $d->id) }}" class="font-bold text-slate-900 hover:text-teal-700 text-xs block">
                                                    {{ $d->sapaan_nama }}
                                                </a>
                                                <span class="text-[11px] text-slate-500 font-mono">{{ $d->kode }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <a href="https://wa.me/{{ $d->no_wa }}" target="_blank"
                                           class="inline-flex items-center text-teal-700 font-semibold hover:underline">
                                            <svg class="w-3.5 h-3.5 mr-1 text-emerald-600" fill="currentColor" viewBox="0 0 24 24">
                                                <path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.771-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.007c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.861.174.086.275.072.376-.044.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.099.824z"/>
                                            </svg>
                                            +{{ $d->no_wa }}
                                        </a>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        <span class="text-slate-600">{{ $d->email ?? '-' }}</span>
                                    </td>
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                        @if ($d->active_sponsorships_count > 0)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-teal-50 text-teal-700 border border-teal-200">
                                                {{ $d->active_sponsorships_count }} Anak Asuh
                                            </span>
                                        @else
                                            <span class="text-[11px] text-slate-400 italic">Belum Ada</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                        @if ($d->status === 'aktif')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center space-x-1.5">
                                            <a href="{{ route('admin.donatur.show', $d->id) }}"
                                               class="p-1.5 rounded-lg text-slate-600 hover:text-teal-600 hover:bg-slate-100 transition"
                                               title="Lihat Detail">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </a>
                                            <a href="{{ route('admin.donatur.edit', $d->id) }}"
                                               class="p-1.5 rounded-lg text-slate-600 hover:text-indigo-600 hover:bg-slate-100 transition"
                                               title="Ubah Data">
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
                                        <p class="font-medium text-slate-600">Belum ada data donatur yang sesuai</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">Silakan tambahkan data baru melalui tombol "Tambah Donatur Baru" di atas.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($donaturList->hasPages())
                    <div class="px-4 py-3 border-t border-slate-100">
                        {{ $donaturList->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>

