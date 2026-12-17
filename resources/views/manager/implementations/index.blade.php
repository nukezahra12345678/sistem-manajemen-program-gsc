<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-slate-900 leading-tight">
                    Pemantauan Pelaksanaan Bantuan
                </h2>
                <p class="text-xs text-slate-500 mt-1">
                    Monitoring operasional penyaluran bantuan di lapangan, realisasi dana, dan bukti dokumentasi mustahik.
                </p>
            </div>
            <div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    Total Realisasi: Rp {{ number_format($stats['total_realisasi'], 0, ',', '.') }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- KPI Cards -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5">
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Total Bantuan</span>
                    <span class="text-2xl font-black text-slate-900 mt-1 block">{{ $stats['total'] }}</span>
                    <span class="text-[11px] text-slate-500 mt-0.5 block">Disetujui manajer</span>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5">
                    <span class="text-[11px] font-bold text-amber-600 uppercase tracking-wider block">Menunggu Jadwal</span>
                    <span class="text-2xl font-black text-amber-700 mt-1 block">{{ $stats['menunggu_jadwal'] }}</span>
                    <span class="text-[11px] text-slate-500 mt-0.5 block">Belum ada tim/tanggal</span>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5">
                    <span class="text-[11px] font-bold text-blue-600 uppercase tracking-wider block">Sedang Aksi</span>
                    <span class="text-2xl font-black text-blue-700 mt-1 block">{{ $stats['dilaksanakan'] }}</span>
                    <span class="text-[11px] text-slate-500 mt-0.5 block">Penyaluran berjalan</span>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5">
                    <span class="text-[11px] font-bold text-emerald-600 uppercase tracking-wider block">Selesai Ditunaikan</span>
                    <span class="text-2xl font-black text-emerald-700 mt-1 block">{{ $stats['selesai'] }}</span>
                    <span class="text-[11px] text-slate-500 mt-0.5 block">Lengkap bukti &amp; tanda terima</span>
                </div>
            </div>

            <!-- Filter Card -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5" x-data="autoFilter('#table-container')">
                <form method="GET" action="{{ route('manager.implementations.index') }}" @submit.prevent="filter()">
                    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
                        <div>
                            <label for="q" class="block text-xs font-bold text-slate-700 mb-1 flex items-center justify-between">
                                <span>Cari Pemohon / Nomor</span>
                                <span x-show="loading" x-cloak class="text-[10px] text-emerald-600 font-normal flex items-center">
                                    <svg class="animate-spin -ml-1 mr-1 h-3 w-3 text-emerald-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Memfilter...
                                </span>
                            </label>
                            <div class="relative">
                                <input type="text" id="q" name="q" value="{{ request('q') }}"
                                       @input.debounce.350ms="filter()"
                                       placeholder="Ketik kata kunci..."
                                       class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2 pl-3 pr-8">
                                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div>
                            <label for="status" class="block text-xs font-bold text-slate-700 mb-1">Status Pelaksanaan</label>
                            <select id="status" name="status" @change="filter()" class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2">
                                <option value="">Semua Status</option>
                                <option value="menunggu_jadwal" {{ request('status') === 'menunggu_jadwal' ? 'selected' : '' }}>Menunggu Jadwal</option>
                                <option value="dilaksanakan" {{ request('status') === 'dilaksanakan' ? 'selected' : '' }}>Sedang Dilaksanakan</option>
                                <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="dibatalkan" {{ request('status') === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </div>
                        <div>
                            <label for="program_id" class="block text-xs font-bold text-slate-700 mb-1">Program</label>
                            <select id="program_id" name="program_id" @change="filter()" class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2">
                                <option value="">Semua Program</option>
                                @foreach ($programs as $prog)
                                    <option value="{{ $prog->id }}" {{ request('program_id') == $prog->id ? 'selected' : '' }}>
                                        {{ $prog->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex items-end space-x-2">
                            <div class="flex-1">
                                <label for="petugas_id" class="block text-xs font-bold text-slate-700 mb-1">Petugas Tim</label>
                                <select id="petugas_id" name="petugas_id" @change="filter()" class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2">
                                    <option value="">Semua Petugas</option>
                                    @foreach ($officers as $off)
                                        <option value="{{ $off->id }}" {{ request('petugas_id') == $off->id ? 'selected' : '' }}>
                                            {{ $off->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @if (request()->hasAny(['q', 'status', 'program_id', 'petugas_id']))
                                <a href="{{ route('manager.implementations.index') }}" title="Reset Filter" class="px-3 py-2 rounded-xl text-xs font-semibold text-slate-600 border border-slate-300 hover:bg-slate-50 transition">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>

            <!-- Implementations Table -->
            <div id="table-container" class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase text-[11px] tracking-wider">
                            <tr>
                                <th class="py-3 px-4">Pengajuan</th>
                                <th class="py-3 px-4">Program</th>
                                <th class="py-3 px-4">Petugas Lapangan</th>
                                <th class="py-3 px-4">Jadwal / Selesai</th>
                                <th class="py-3 px-4 text-center">Status</th>
                                <th class="py-3 px-4 text-right">Nilai Rencana</th>
                                <th class="py-3 px-4 text-right">Nilai Realisasi</th>
                                <th class="py-3 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @forelse ($implementations as $imp)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-3.5 px-4 font-bold text-slate-900">
                                        <a href="{{ route('manager.implementations.show', $imp->id) }}" class="hover:text-emerald-700 transition font-mono">
                                            {{ $imp->application->nomor_pengajuan }}
                                        </a>
                                        <div class="text-[11px] font-normal text-slate-600">{{ $imp->application->nama_pemohon }}</div>
                                    </td>
                                    <td class="py-3.5 px-4 text-slate-800">
                                        {{ $imp->application->program->nama }}
                                    </td>
                                    <td class="py-3.5 px-4 text-slate-700">
                                        {{ $imp->officer ? $imp->officer->name : '-' }}
                                    </td>
                                    <td class="py-3.5 px-4 text-slate-600">
                                        @if ($imp->tanggal_selesai)
                                            <span class="text-emerald-700 font-semibold">{{ date('d/m/Y', strtotime($imp->tanggal_selesai)) }}</span>
                                        @elseif ($imp->jadwal_pelaksanaan)
                                            <span>{{ date('d/m/Y', strtotime($imp->jadwal_pelaksanaan)) }}</span>
                                        @else
                                            <span class="text-slate-400">&mdash;</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-center">
                                        @php
                                            $impBadge = match($imp->status) {
                                                'menunggu_jadwal' => 'bg-amber-50 text-amber-800 border-amber-200',
                                                'dilaksanakan' => 'bg-blue-50 text-blue-800 border-blue-200 font-bold',
                                                'selesai' => 'bg-emerald-50 text-emerald-800 border-emerald-200 font-bold',
                                                'dibatalkan' => 'bg-rose-50 text-rose-800 border-rose-200',
                                                default => 'bg-slate-100 text-slate-800 border-slate-200',
                                            };
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $impBadge }}">
                                            {{ str_replace('_', ' ', ucfirst($imp->status)) }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-right font-bold text-slate-800">
                                        Rp {{ number_format($imp->nilai_rencana ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-4 text-right font-bold {{ $imp->status === 'selesai' ? 'text-emerald-700' : 'text-slate-400' }}">
                                        Rp {{ number_format($imp->nilai_realisasi ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td class="py-3.5 px-4 text-center">
                                        <a href="{{ route('manager.implementations.show', $imp->id) }}"
                                           class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 hover:text-slate-900 transition">
                                            Pantau
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-12 text-center text-slate-400">
                                        Belum ada data pelaksanaan bantuan yang sesuai dengan filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($implementations->hasPages())
                    <div class="p-4 border-t border-slate-100">
                        {{ $implementations->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
