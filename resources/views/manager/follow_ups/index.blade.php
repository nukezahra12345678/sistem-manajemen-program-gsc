<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-slate-900 leading-tight">
                    Evaluasi & Tindak Lanjut Pasca Bantuan
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Monitoring efektivitas pemanfaatan bantuan dan kesesuaian peruntukan oleh penerima manfaat.
                </p>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('manager.alerts.index') }}"
                   class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition">
                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    Panel Peringatan
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Ringkasan Metrik Manajer (4 Cards) -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- 1. Total Dievaluasi -->
                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
                    <div class="flex items-center justify-between text-xs text-slate-500 font-semibold mb-2">
                        <span>Total Dievaluasi</span>
                        <div class="w-6 h-6 rounded bg-blue-50 text-blue-600 flex items-center justify-center">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-slate-900">{{ $totalEvaluasi }}</div>
                    <p class="text-[11px] text-slate-500 mt-0.5">Laporan observasi masuk</p>
                </div>

                <!-- 2. Sesuai Tujuan -->
                <div class="bg-white p-5 rounded-xl border border-emerald-200 shadow-xs bg-emerald-50/20">
                    <div class="flex items-center justify-between text-xs text-emerald-800 font-semibold mb-2">
                        <span>Sesuai Tujuan</span>
                        <div class="w-6 h-6 rounded bg-emerald-100 text-emerald-700 flex items-center justify-center">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                    </div>
                    <div class="flex items-baseline space-x-2">
                        <div class="text-2xl font-bold text-emerald-800">{{ $totalSesuai }}</div>
                        <span class="text-xs font-bold text-emerald-600">({{ $persenSesuai }}%)</span>
                    </div>
                    <p class="text-[11px] text-emerald-700 mt-0.5">Tepat sasaran & bermanfaat</p>
                </div>

                <!-- 3. Tidak Sesuai Tujuan -->
                <div class="bg-white p-5 rounded-xl border border-rose-200 shadow-xs bg-rose-50/20">
                    <div class="flex items-center justify-between text-xs text-rose-800 font-semibold mb-2">
                        <span>Tidak Sesuai Tujuan</span>
                        <div class="w-6 h-6 rounded bg-rose-100 text-rose-700 flex items-center justify-center">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </div>
                    </div>
                    <div class="flex items-baseline space-x-2">
                        <div class="text-2xl font-bold text-rose-800">{{ $totalTidakSesuai }}</div>
                        <span class="text-xs font-bold text-rose-600">({{ $persenTidakSesuai }}%)</span>
                    </div>
                    <p class="text-[11px] text-rose-700 mt-0.5">Indikasi deviasi/penyimpangan</p>
                </div>

                <!-- 4. Antrean Perlu Evaluasi -->
                <div class="bg-white p-5 rounded-xl border border-amber-200 shadow-xs bg-amber-50/20">
                    <div class="flex items-center justify-between text-xs text-amber-800 font-semibold mb-2">
                        <span>Perlu Evaluasi ( &gt; {{ $daysConfig }} Hari)</span>
                        <div class="w-6 h-6 rounded bg-amber-100 text-amber-700 flex items-center justify-center">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="text-2xl font-bold text-amber-900">{{ $totalPerluTindakLanjut }}</div>
                    <p class="text-[11px] text-amber-700 mt-0.5">Dari {{ $totalSelesaiSemua }} bantuan selesai</p>
                </div>
            </div>

            <!-- Filter Bar -->
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs" x-data="autoFilter('#table-container')">
                <form method="GET" action="{{ route('manager.follow_ups.index') }}" @submit.prevent="filter()" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end">
                    <!-- Filter Program -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1 flex items-center justify-between">
                            <span>Filter Program</span>
                            <span x-show="loading" x-cloak class="text-[10px] text-emerald-600 font-normal flex items-center">
                                <svg class="animate-spin -ml-1 mr-1 h-3 w-3 text-emerald-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Memfilter...
                            </span>
                        </label>
                        <select name="program_id" @change="filter()" class="w-full text-xs rounded-lg border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="">Semua Program</option>
                            @foreach ($programs as $prog)
                                <option value="{{ $prog->id }}" {{ request('program_id') == $prog->id ? 'selected' : '' }}>
                                    {{ $prog->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Filter Kesesuaian -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Status Kesesuaian</label>
                        <select name="sesuai_tujuan" @change="filter()" class="w-full text-xs rounded-lg border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                            <option value="">Semua Status Kesesuaian</option>
                            <option value="1" {{ request('sesuai_tujuan') === '1' ? 'selected' : '' }}>Sesuai Tujuan Program</option>
                            <option value="0" {{ request('sesuai_tujuan') === '0' ? 'selected' : '' }}>Tidak Sesuai Tujuan Program</option>
                        </select>
                    </div>

                    <!-- Tanggal Dari -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Dari Tanggal</label>
                        <input type="date" name="dari_tanggal" value="{{ request('dari_tanggal') }}" @change="filter()"
                               class="w-full text-xs rounded-lg border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                    </div>

                    <!-- Reset Filter -->
                    <div class="flex items-center">
                        @if (request()->hasAny(['program_id', 'sesuai_tujuan', 'dari_tanggal']))
                            <a href="{{ route('manager.follow_ups.index') }}"
                               class="py-2 px-3 rounded-lg text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                                Reset Filter
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Tabel Hasil Evaluasi -->
            <div id="table-container" class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Daftar Laporan Tindak Lanjut Penerima ({{ $followUps->total() }})
                    </h2>
                    <span class="text-[11px] text-slate-500">
                        Halaman {{ $followUps->currentPage() }} dari {{ $followUps->lastPage() }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-700">
                        <thead class="bg-slate-50 text-[11px] font-semibold text-slate-600 uppercase border-b border-slate-200">
                            <tr>
                                <th class="px-4 py-3">Penerima & Program</th>
                                <th class="px-4 py-3">Tanggal Evaluasi</th>
                                <th class="px-4 py-3">Status Kesesuaian</th>
                                <th class="px-4 py-3">Hasil Observasi</th>
                                <th class="px-4 py-3">Catatan / Arahan</th>
                                <th class="px-4 py-3">Petugas</th>
                                <th class="px-4 py-3 text-right">Detail</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($followUps as $fu)
                                @php $app = $fu->application; @endphp
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="px-4 py-3.5">
                                        <div class="font-bold text-slate-900">{{ $app->nama_pemohon }}</div>
                                        <div class="text-[11px] text-slate-500 font-mono">{{ $app->nomor_registrasi }}</div>
                                        <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-medium bg-slate-100 text-slate-700 mt-1">
                                            {{ $app->program->nama }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <div class="font-semibold text-slate-800">{{ $fu->tanggal->format('d/m/Y') }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $fu->tanggal->diffForHumans() }}</div>
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        @if ($fu->sesuai_tujuan)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                </svg>
                                                Sesuai Tujuan
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                                </svg>
                                                Tidak Sesuai
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 max-w-xs">
                                        <p class="text-xs text-slate-800 line-clamp-3" title="{{ $fu->hasil }}">
                                            {{ $fu->hasil }}
                                        </p>
                                    </td>
                                    <td class="px-4 py-3.5 max-w-xs">
                                        @if ($fu->catatan)
                                            <p class="text-[11px] text-slate-600 italic line-clamp-2" title="{{ $fu->catatan }}">
                                                {{ $fu->catatan }}
                                            </p>
                                        @else
                                            <span class="text-slate-400 text-[11px]">-</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <div class="font-medium text-slate-800">{{ $fu->officer->name ?? 'Tim Program' }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $fu->officer->email ?? '' }}</div>
                                    </td>
                                    <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                        <a href="{{ route('manager.applications.show', $app) }}"
                                           class="inline-flex items-center px-2.5 py-1 rounded text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">
                                            Lihat Pengajuan &rarr;
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-slate-500">
                                        Belum ada data evaluasi tindak lanjut yang sesuai filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($followUps->hasPages())
                    <div class="p-4 border-t border-slate-100">
                        {{ $followUps->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
