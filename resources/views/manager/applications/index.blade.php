<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-slate-900 leading-tight">
                    Semua Pengajuan Bantuan (Read-Only)
                </h2>
                <p class="text-xs text-slate-500 mt-1">
                    Pemantauan dan penelusuran seluruh riwayat permohonan bantuan mustahik di LAZ GSC.
                </p>
            </div>
            <div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                    Akses Manajerial &bull; Hanya Pantau
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Search and Filter Box -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5" x-data="autoFilter('#table-container')">
                <form method="GET" action="{{ route('manager.applications.index') }}" @submit.prevent="filter()" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                        <!-- Search Keyword -->
                        <div class="md:col-span-2">
                            <label for="q" class="block text-xs font-bold text-slate-700 mb-1 flex items-center justify-between">
                                <span>Pencarian Cepat</span>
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
                                       placeholder="Cari nama pemohon, NIK, No. Pengajuan, No. HP..."
                                       class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2 pl-3 pr-8">
                                <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Program Filter -->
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

                        <!-- Status Filter -->
                        <div>
                            <label for="status" class="block text-xs font-bold text-slate-700 mb-1">Status Pengajuan</label>
                            <select id="status" name="status" @change="filter()" class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2">
                                <option value="">Semua Status</option>
                                <option value="diajukan" {{ request('status') === 'diajukan' ? 'selected' : '' }}>Diajukan (Baru)</option>
                                <option value="diperiksa" {{ request('status') === 'diperiksa' ? 'selected' : '' }}>Sedang Diperiksa</option>
                                <option value="perlu_perbaikan" {{ request('status') === 'perlu_perbaikan' ? 'selected' : '' }}>Perlu Perbaikan</option>
                                <option value="terverifikasi" {{ request('status') === 'terverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
                                <option value="disurvei" {{ request('status') === 'disurvei' ? 'selected' : '' }}>Dalam Survei</option>
                                <option value="menunggu_keputusan" {{ request('status') === 'menunggu_keputusan' ? 'selected' : '' }}>Menunggu Keputusan</option>
                                <option value="disetujui" {{ request('status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                                <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                <option value="menunggu_jadwal" {{ request('status') === 'menunggu_jadwal' ? 'selected' : '' }}>Menunggu Jadwal</option>
                                <option value="dilaksanakan" {{ request('status') === 'dilaksanakan' ? 'selected' : '' }}>Sedang Dilaksanakan</option>
                                <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="dibatalkan" {{ request('status') === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-2 border-t border-slate-100 items-end">
                        <div>
                            <label for="dari_tanggal" class="block text-xs font-bold text-slate-700 mb-1">Tanggal Mulai</label>
                            <input type="date" id="dari_tanggal" name="dari_tanggal" value="{{ request('dari_tanggal') }}" @change="filter()"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2">
                        </div>
                        <div>
                            <label for="sampai_tanggal" class="block text-xs font-bold text-slate-700 mb-1">Tanggal Selesai</label>
                            <input type="date" id="sampai_tanggal" name="sampai_tanggal" value="{{ request('sampai_tanggal') }}" @change="filter()"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2">
                        </div>
                        <div class="flex items-center justify-between sm:justify-end space-x-2">
                            <label class="inline-flex items-center text-xs font-medium text-slate-700 mr-2 cursor-pointer">
                                <input type="checkbox" name="duplikat" value="1" {{ request('duplikat') === '1' ? 'checked' : '' }} @change="filter()"
                                       class="rounded border-slate-300 text-rose-600 focus:ring-rose-500 mr-1.5">
                                Hanya Duplikat
                            </label>
                            @if (request()->hasAny(['q', 'program_id', 'status', 'dari_tanggal', 'sampai_tanggal', 'duplikat']))
                                <a href="{{ route('manager.applications.index') }}" class="px-3 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition border border-slate-200">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>

            <!-- Applications Table -->
            <div id="table-container" class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase text-[11px] tracking-wider">
                            <tr>
                                <th class="py-3 px-4">No. Pengajuan</th>
                                <th class="py-3 px-4">Pemohon</th>
                                <th class="py-3 px-4">Program</th>
                                <th class="py-3 px-4">Tanggal Pengajuan</th>
                                <th class="py-3 px-4 text-center">Status</th>
                                <th class="py-3 px-4 text-center">Survei</th>
                                <th class="py-3 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @forelse ($applications as $app)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-3.5 px-4 font-mono font-bold text-slate-900">
                                        <a href="{{ route('manager.applications.show', $app->id) }}" class="hover:text-emerald-700 transition">
                                            {{ $app->nomor_pengajuan }}
                                        </a>
                                        @if ($app->ada_indikasi_duplikat)
                                            <span class="inline-flex items-center ml-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800" title="Indikasi Duplikat NIK/KK">
                                                Duplikat!
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="font-bold text-slate-900">{{ $app->nama_pemohon }}</div>
                                        <div class="text-[11px] text-slate-500 font-mono">{{ $app->nik }}</div>
                                    </td>
                                    <td class="py-3.5 px-4 text-slate-800">
                                        {{ $app->program->nama }}
                                    </td>
                                    <td class="py-3.5 px-4 text-slate-600">
                                        {{ $app->diajukan_at ? $app->diajukan_at->translatedFormat('d M Y') : '-' }}
                                    </td>
                                    <td class="py-3.5 px-4 text-center">
                                        @php
                                            $statusBadge = match($app->status) {
                                                'diajukan' => 'bg-slate-100 text-slate-800 border-slate-200',
                                                'diperiksa' => 'bg-blue-50 text-blue-800 border-blue-200',
                                                'perlu_perbaikan' => 'bg-amber-50 text-amber-800 border-amber-200',
                                                'terverifikasi' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
                                                'disurvei' => 'bg-purple-50 text-purple-800 border-purple-200',
                                                'menunggu_keputusan' => 'bg-amber-100 text-amber-900 border-amber-300 font-bold',
                                                'disetujui' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                                'ditolak' => 'bg-rose-50 text-rose-800 border-rose-200',
                                                'menunggu_jadwal' => 'bg-cyan-50 text-cyan-800 border-cyan-200',
                                                'dilaksanakan' => 'bg-teal-50 text-teal-800 border-teal-200',
                                                'selesai' => 'bg-emerald-100 text-emerald-900 border-emerald-300 font-bold',
                                                'dibatalkan' => 'bg-slate-200 text-slate-700 border-slate-300',
                                                default => 'bg-slate-100 text-slate-800 border-slate-200',
                                            };
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold border {{ $statusBadge }}">
                                            {{ str_replace('_', ' ', ucfirst($app->status)) }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-center">
                                        @if ($app->survey)
                                            @if ($app->survey->status === 'selesai')
                                                <span class="text-emerald-700 font-bold text-[11px]">
                                                    Skor: {{ $app->survey->skor_kelayakan }}
                                                </span>
                                            @else
                                                <span class="text-amber-700 font-medium text-[11px]">
                                                    {{ ucfirst($app->survey->status) }}
                                                </span>
                                            @endif
                                        @else
                                            <span class="text-slate-400 text-[11px]">&mdash;</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-center">
                                        <a href="{{ route('manager.applications.show', $app->id) }}"
                                           class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 hover:text-slate-900 transition">
                                            <span>Detail</span>
                                            <svg class="w-3.5 h-3.5 ml-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-12 text-center text-slate-400">
                                        Tidak ditemukan pengajuan bantuan yang sesuai dengan filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($applications->hasPages())
                    <div class="p-4 border-t border-slate-100">
                        {{ $applications->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
