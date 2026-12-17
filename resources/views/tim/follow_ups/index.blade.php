<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-slate-900 leading-tight">
                    Tindak Lanjut Pasca Bantuan
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Monitoring evaluasi pemanfaatan bantuan setelah {{ $daysConfig }} hari selesai disalurkan.
                </p>
            </div>
            <div class="flex items-center space-x-2">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                    Konfigurasi Otomatis: {{ $daysConfig }} Hari Pasca Selesai
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Flash Alert -->
            @if (session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center space-x-2 text-xs">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Tabs & Counter Summary -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <a href="{{ route('tim.follow_ups.index', ['tab' => 'perlu']) }}"
                   class="p-4 rounded-xl border transition {{ $tab === 'perlu' ? 'bg-amber-50/50 border-amber-300 ring-2 ring-amber-400/30' : 'bg-white border-slate-200 hover:border-slate-300' }}">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-600">Perlu Tindak Lanjut</span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-bold {{ $countPerlu > 0 ? 'bg-amber-500 text-white' : 'bg-slate-100 text-slate-700' }}">
                            {{ $countPerlu }}
                        </span>
                    </div>
                    <div class="text-2xl font-bold text-slate-900 mt-2">{{ $countPerlu }}</div>
                    <p class="text-[11px] text-amber-700 mt-0.5">Selesai &ge; {{ $daysConfig }} hari, belum dievaluasi</p>
                </a>

                <a href="{{ route('tim.follow_ups.index', ['tab' => 'sudah']) }}"
                   class="p-4 rounded-xl border transition {{ $tab === 'sudah' ? 'bg-emerald-50/50 border-emerald-300 ring-2 ring-emerald-400/30' : 'bg-white border-slate-200 hover:border-slate-300' }}">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-600">Sudah Ditindaklanjuti</span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                            {{ $countSudah }}
                        </span>
                    </div>
                    <div class="text-2xl font-bold text-slate-900 mt-2">{{ $countSudah }}</div>
                    <p class="text-[11px] text-emerald-700 mt-0.5">Telah dievaluasi lapangan</p>
                </a>

                <a href="{{ route('tim.follow_ups.index', ['tab' => 'semua']) }}"
                   class="p-4 rounded-xl border transition {{ $tab === 'semua' ? 'bg-slate-100 border-slate-300 ring-2 ring-slate-400/30' : 'bg-white border-slate-200 hover:border-slate-300' }}">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-semibold text-slate-600">Total Bantuan Selesai</span>
                        <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-slate-200 text-slate-700">
                            {{ $countTotalSelesai }}
                        </span>
                    </div>
                    <div class="text-2xl font-bold text-slate-900 mt-2">{{ $countTotalSelesai }}</div>
                    <p class="text-[11px] text-slate-500 mt-0.5">Semua pengajuan berstatus selesai</p>
                </a>
            </div>

            <!-- Filter Search Bar -->
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs" x-data="autoFilter('#table-container')">
                <form method="GET" action="{{ route('tim.follow_ups.index') }}" @submit.prevent="filter()" class="flex flex-col sm:flex-row items-center gap-3">
                    <input type="hidden" name="tab" value="{{ $tab }}">
                    <div class="flex-1 relative w-full">
                        <input type="text"
                               name="q"
                               value="{{ request('q') }}"
                               @input.debounce.350ms="filter()"
                               placeholder="Ketik nomor registrasi, nama pemohon, atau NIK..."
                               class="w-full text-xs rounded-lg border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 pr-24">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                            <span x-show="loading" x-cloak class="text-[10px] text-emerald-600 font-normal flex items-center mr-1">
                                <svg class="animate-spin mr-1 h-3 w-3 text-emerald-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Cari...
                            </span>
                            <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </div>
                    @if (request()->hasAny(['q']))
                        <div class="flex items-center">
                            <a href="{{ route('tim.follow_ups.index', ['tab' => $tab]) }}"
                               class="px-3 py-2 rounded-lg text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                                Reset
                            </a>
                        </div>
                    @endif
                </form>
            </div>

            <!-- List Table -->
            <div id="table-container" class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Daftar Penerima Bantuan ({{ $applications->total() }})
                    </h2>
                    <span class="text-[11px] text-slate-500">
                        Halaman {{ $applications->currentPage() }} dari {{ $applications->lastPage() }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-700">
                        <thead class="bg-slate-50 text-[11px] font-semibold text-slate-600 uppercase border-b border-slate-200">
                            <tr>
                                <th class="px-4 py-3">No. Registrasi & Tanggal</th>
                                <th class="px-4 py-3">Penerima & Kontak</th>
                                <th class="px-4 py-3">Program & Realisasi</th>
                                <th class="px-4 py-3">Tgl Selesai / Usia Pasca Selesai</th>
                                <th class="px-4 py-3">Status Follow-Up</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($applications as $app)
                                @php
                                    $tglSelesai = $app->implementation?->tanggal_selesai 
                                        ? \Carbon\Carbon::parse($app->implementation->tanggal_selesai)
                                        : $app->updated_at;
                                    $hariPasca = $tglSelesai ? (int) $tglSelesai->diffInDays(now()) : 0;
                                    $hasFollowUp = $app->followUps->isNotEmpty();
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="px-4 py-3.5">
                                        <div class="font-bold text-slate-900">{{ $app->nomor_registrasi }}</div>
                                        <div class="text-[10px] text-slate-400 mt-0.5">
                                            Pengajuan: {{ $app->diajukan_at?->format('d/m/Y') }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="font-semibold text-slate-800">{{ $app->nama_pemohon }}</div>
                                        <div class="text-[11px] text-slate-500">NIK: {{ $app->nik }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $app->no_hp ?? '-' }}</div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-medium bg-slate-100 text-slate-700 border border-slate-200">
                                            {{ $app->program->nama }}
                                        </span>
                                        <div class="text-[11px] font-bold text-slate-800 mt-1">
                                            Rp {{ number_format($app->implementation?->nilai_realisasi ?? $app->nilai_bantuan ?? 0, 0, ',', '.') }}
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="font-medium text-slate-800">
                                            {{ $tglSelesai ? $tglSelesai->format('d/m/Y') : '-' }}
                                        </div>
                                        <div class="text-[11px] mt-0.5 {{ $hariPasca >= $daysConfig ? 'text-amber-700 font-semibold' : 'text-slate-400' }}">
                                            {{ $hariPasca }} hari yang lalu
                                            @if ($hariPasca >= $daysConfig && !$hasFollowUp)
                                                <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[9px] font-bold bg-amber-100 text-amber-800 ml-1">
                                                    Waktunya evaluasi
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        @if ($hasFollowUp)
                                            @php $latestFu = $app->followUps->last(); @endphp
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $latestFu->sesuai_tujuan ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                                {{ $latestFu->sesuai_tujuan ? 'Sesuai Tujuan' : 'Tidak Sesuai Tujuan' }}
                                            </span>
                                            <div class="text-[10px] text-slate-500 mt-0.5">
                                                Evaluasi: {{ $latestFu->tanggal->format('d/m/Y') }}
                                            </div>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600">
                                                Belum Dievaluasi
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                        <a href="{{ route('tim.follow_ups.create', $app) }}"
                                           class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 shadow-2xs transition">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                            {{ $hasFollowUp ? 'Catat Evaluasi Baru' : 'Catat Tindak Lanjut' }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-slate-500">
                                        Tidak ada data penerima bantuan dalam kategori ini.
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
