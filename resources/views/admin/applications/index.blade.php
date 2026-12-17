<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-bold text-xl text-slate-900 leading-tight">
                    Pemeriksaan & Pengelolaan Pengajuan
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Daftar seluruh berkas permohonan bantuan mustahik yang masuk ke GSC.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Filter Bar -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5" x-data="autoFilter('#table-container')">
                <form id="filter-form" action="{{ route('admin.applications.index') }}" method="GET" @submit.prevent="filter()" class="space-y-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                        <!-- Search input -->
                        <div class="lg:col-span-2">
                            <label for="search" class="block text-xs font-semibold text-slate-600 mb-1 flex items-center justify-between">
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
                                <input type="text" id="search" name="search" value="{{ request('search') }}"
                                       @input.debounce.350ms="filter()"
                                       placeholder="Ketik nomor pengajuan, nama, NIK, atau HP..."
                                       class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2 pl-3 pr-8">
                                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Program filter -->
                        <div>
                            <label for="program_id" class="block text-xs font-semibold text-slate-600 mb-1">Program</label>
                            <select id="program_id" name="program_id" @change="filter()" class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2 px-3">
                                <option value="">-- Semua Program --</option>
                                @foreach ($programs as $prog)
                                    <option value="{{ $prog->id }}" {{ request('program_id') == $prog->id ? 'selected' : '' }}>
                                        {{ $prog->nama }} ({{ $prog->kode }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Status filter -->
                        <div>
                            <label for="status" class="block text-xs font-semibold text-slate-600 mb-1">Status</label>
                            <select id="status" name="status" @change="filter()" class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2 px-3">
                                <option value="">-- Semua Status --</option>
                                <option value="diajukan" {{ request('status') == 'diajukan' ? 'selected' : '' }}>Diajukan</option>
                                <option value="diperiksa" {{ request('status') == 'diperiksa' ? 'selected' : '' }}>Diperiksa</option>
                                <option value="perlu_perbaikan" {{ request('status') == 'perlu_perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                                <option value="terverifikasi" {{ request('status') == 'terverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
                                <option value="disurvei" {{ request('status') == 'disurvei' ? 'selected' : '' }}>Disurvei</option>
                                <option value="menunggu_keputusan" {{ request('status') == 'menunggu_keputusan' ? 'selected' : '' }}>Menunggu Keputusan</option>
                                <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                        <label class="inline-flex items-center text-xs text-amber-800 font-medium cursor-pointer">
                            <input type="checkbox" name="duplikat" value="1" {{ request('duplikat') ? 'checked' : '' }} @change="filter()" class="rounded border-slate-300 text-amber-600 focus:ring-amber-500 mr-2">
                            Hanya tampilkan pengajuan dengan indikasi duplikat data
                        </label>

                        @if (request()->hasAny(['search', 'program_id', 'status', 'duplikat']))
                            <a href="{{ route('admin.applications.index') }}" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                                <svg class="w-3.5 h-3.5 mr-1 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                Reset Filter
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Table of Applications -->
            <div id="table-container" class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden transition-opacity duration-150">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 text-slate-700 uppercase font-bold text-[11px] border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-4">Nomor Pengajuan</th>
                                <th class="py-3 px-4">Pemohon</th>
                                <th class="py-3 px-4">Program</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4">Pemeriksa</th>
                                <th class="py-3 px-4">Waktu Diajukan</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($applications as $app)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-3.5 px-4">
                                        <a href="{{ route('admin.applications.show', $app->id) }}" class="font-mono font-bold text-slate-900 hover:text-emerald-700 block text-sm">
                                            {{ $app->nomor_pengajuan }}
                                        </a>
                                        @if ($app->ada_indikasi_duplikat)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-amber-50 text-amber-800 border border-amber-300/80 mt-1" title="{{ $app->keterangan_duplikat }}">
                                                <svg class="w-3 h-3 mr-1 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                                </svg>
                                                Indikasi Duplikat
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="font-bold text-slate-900 block">{{ $app->nama_pemohon }}</span>
                                        <span class="text-slate-500 font-mono text-[11px]">NIK: {{ $app->nik }}</span>
                                        <span class="text-slate-500 block text-[11px]">HP: {{ $app->no_hp }}</span>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="font-semibold text-slate-800">{{ $app->program->nama }}</span>
                                        <span class="block text-[10px] text-slate-400">Kode: {{ $app->program->kode }}</span>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        @php
                                            $badgeClasses = match($app->status) {
                                                'diajukan' => 'bg-blue-100 text-blue-800 border-blue-200',
                                                'diperiksa' => 'bg-amber-100 text-amber-800 border-amber-200',
                                                'perlu_perbaikan' => 'bg-rose-100 text-rose-800 border-rose-300',
                                                'terverifikasi' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                                                'disurvei' => 'bg-purple-100 text-purple-800 border-purple-200',
                                                'menunggu_keputusan' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                                                'disetujui' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                                                'ditolak' => 'bg-rose-100 text-rose-800 border-rose-300',
                                                'menunggu_jadwal', 'dilaksanakan', 'selesai' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                                default => 'bg-slate-100 text-slate-700 border-slate-200',
                                            };
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold uppercase border {{ $badgeClasses }}">
                                            {{ str_replace('_', ' ', $app->status) }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-slate-600">
                                        {{ $app->inspector?->name ?? '-' }}
                                    </td>
                                    <td class="py-3.5 px-4 text-slate-500 whitespace-nowrap">
                                        {{ $app->diajukan_at->translatedFormat('d M Y') }}<br>
                                        <span class="text-[10px]">{{ $app->diajukan_at->translatedFormat('H:i') }} WIB</span>
                                    </td>
                                    <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                        <a href="{{ route('admin.applications.show', $app->id) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm transition">
                                            Periksa
                                            <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-slate-400">
                                        Tidak ditemukan data pengajuan yang sesuai dengan kriteria filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($applications->hasPages())
                    <div class="p-4 border-t border-slate-200">
                        {{ $applications->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
