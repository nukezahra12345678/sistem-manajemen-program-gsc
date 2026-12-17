<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-slate-900 leading-tight flex items-center space-x-2">
                    <span class="w-7 h-7 rounded-lg bg-teal-100 text-teal-700 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </span>
                    <span>Periode Pelaporan Anak Asuh</span>
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Kelola kalender periode pelaporan rutin bulanan, slot formulir anak asuh, dan pemantauan status pengisian.
                </p>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('admin.report-periods.create') }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Buka Periode Baru
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Flash Messages -->
            @if (session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center space-x-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-center space-x-2">
                    <svg class="w-4 h-4 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- KPI Metric Cards -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-2xs">
                    <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Periode Aktif Saat Ini</span>
                    <span class="text-lg font-bold text-teal-700 mt-1 block truncate">{{ $stats['active_period_name'] }}</span>
                    <span class="text-[11px] text-slate-400 mt-0.5 block">Siklus pengisian berjalan</span>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-2xs">
                    <span class="text-[11px] font-semibold text-emerald-600 uppercase tracking-wider block">Santri Aktif Dibina</span>
                    <span class="text-2xl font-black text-slate-900 mt-1 block">{{ $stats['active_children_count'] }}</span>
                    <span class="text-[11px] text-slate-400 mt-0.5 block">Wajib mengirim laporan</span>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-2xs">
                    <span class="text-[11px] font-semibold text-blue-600 uppercase tracking-wider block">Total Laporan Terdata</span>
                    <span class="text-2xl font-black text-slate-900 mt-1 block">{{ $stats['total_laporans'] }}</span>
                    <span class="text-[11px] text-slate-400 mt-0.5 block">Sepanjang waktu</span>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-2xs">
                    <span class="text-[11px] font-semibold text-amber-600 uppercase tracking-wider block">Menunggu Review Admin</span>
                    <span class="text-2xl font-black text-amber-600 mt-1 block">{{ $stats['menunggu_review'] }}</span>
                    <span class="text-[11px] text-slate-400 mt-0.5 block">Perlu verifikasi & persetujuan</span>
                </div>
            </div>

            <!-- Spotlight Card Periode Aktif -->
            @if ($activePeriod)
                <div class="bg-gradient-to-r from-teal-700 to-emerald-800 rounded-2xl p-5 text-white shadow-md flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <div class="flex items-center space-x-2">
                            <span class="px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-white/20 text-white rounded-full">
                                Periode Aktif Buka
                            </span>
                            <span class="text-xs text-teal-100">Bulan {{ $activePeriod->bulan }} / {{ $activePeriod->tahun }}</span>
                        </div>
                        <h2 class="text-xl font-bold">{{ $activePeriod->nama }}</h2>
                        <p class="text-xs text-teal-100">
                            Jendela Pengisian: <strong class="text-white">{{ $activePeriod->tgl_buka->isoFormat('D MMMM Y') }}</strong> s/d <strong class="text-white">{{ $activePeriod->tgl_tutup->isoFormat('D MMMM Y') }}</strong>
                            @if ($activePeriod->catatan)
                                &bull; <span class="italic text-teal-200">{{ $activePeriod->catatan }}</span>
                            @endif
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <form action="{{ route('admin.report-periods.slots', $activePeriod) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-white/15 hover:bg-white/25 text-white text-xs font-semibold backdrop-blur-sm transition inline-flex items-center">
                                <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                Sync Slot Anak Baru
                            </button>
                        </form>

                        <form action="{{ route('admin.report-periods.toggle', $activePeriod) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-500/80 hover:bg-rose-600 text-white text-xs font-semibold shadow-sm transition inline-flex items-center">
                                <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                </svg>
                                Tutup Periode Ini
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            <!-- Tabel Daftar Periode -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
                <div class="p-4 sm:px-6 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-slate-800">Daftar Siklus Periode Pelaporan</h3>
                        <p class="text-xs text-slate-400 mt-0.5">Riwayat periode dan progres pengisian laporan tiap bulan</p>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50/75 border-b border-slate-200/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                <th class="py-3 px-4">Nama Periode</th>
                                <th class="py-3 px-4">Jadwal Pengisian</th>
                                <th class="py-3 px-4 text-center">Status</th>
                                <th class="py-3 px-4">Progres Laporan Santri</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($periods as $period)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-3.5 px-4">
                                        <div class="font-bold text-slate-900 text-sm">{{ $period->nama }}</div>
                                        <div class="text-[11px] text-slate-400">Bulan {{ $period->bulan }} &bull; Tahun {{ $period->tahun }}</div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="text-slate-700 font-medium">
                                            {{ $period->tgl_buka->isoFormat('D MMM Y') }} &mdash; {{ $period->tgl_tutup->isoFormat('D MMM Y') }}
                                        </div>
                                        @if ($period->catatan)
                                            <div class="text-[11px] text-slate-400 italic truncate max-w-xs">{{ $period->catatan }}</div>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-center">
                                        @if ($period->status === 'buka')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5 animate-pulse"></span>
                                                Buka
                                            </span>
                                        @elseif ($period->status === 'tutup')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600">
                                                Ditutup
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-700">
                                                Draft
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="space-y-1.5">
                                            <div class="flex items-center space-x-2 text-[11px] font-semibold text-slate-600">
                                                <span>Total Slot: <strong>{{ $period->laporans_count }}</strong></span>
                                                <span>&bull;</span>
                                                <span class="text-emerald-700">Disetujui: {{ $period->disetujui_count }}</span>
                                                <span>&bull;</span>
                                                <span class="text-amber-700">Diajukan: {{ $period->diajukan_count }}</span>
                                            </div>
                                            <!-- Mini Badges Status Breakdown -->
                                            <div class="flex flex-wrap items-center gap-1 text-[10px]">
                                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-600" title="Belum Diisi">
                                                    Belum: {{ $period->belum_diisi_count }}
                                                </span>
                                                <span class="px-2 py-0.5 rounded bg-blue-50 text-blue-700" title="Draft Tersimpan">
                                                    Draft: {{ $period->draft_count }}
                                                </span>
                                                <span class="px-2 py-0.5 rounded bg-amber-100 text-amber-800 font-bold" title="Menunggu Review">
                                                    Diajukan: {{ $period->diajukan_count }}
                                                </span>
                                                @if ($period->perlu_revisi_count > 0)
                                                    <span class="px-2 py-0.5 rounded bg-rose-100 text-rose-700 font-bold" title="Perlu Revisi">
                                                        Revisi: {{ $period->perlu_revisi_count }}
                                                    </span>
                                                @endif
                                                <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-800 font-bold" title="Disetujui">
                                                    ACC: {{ $period->disetujui_count }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        <div class="inline-flex items-center space-x-1">
                                            <!-- Toggle Buka/Tutup -->
                                            <form action="{{ route('admin.report-periods.toggle', $period) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit"
                                                        class="p-1.5 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition"
                                                        title="{{ $period->status === 'buka' ? 'Tutup Periode' : 'Buka Periode' }}">
                                                    @if ($period->status === 'buka')
                                                        <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                                        </svg>
                                                    @else
                                                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/>
                                                        </svg>
                                                    @endif
                                                </button>
                                            </form>

                                            <!-- Sync Slot Baru -->
                                            <form action="{{ route('admin.report-periods.slots', $period) }}" method="POST" class="inline">
                                                @csrf
                                                <button type="submit"
                                                        class="p-1.5 rounded-lg text-slate-500 hover:text-teal-700 hover:bg-teal-50 transition"
                                                        title="Sync Slot Anak Baru">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                                    </svg>
                                                </button>
                                            </form>

                                            <!-- Edit -->
                                            <a href="{{ route('admin.report-periods.edit', $period) }}"
                                               class="p-1.5 rounded-lg text-slate-500 hover:text-teal-700 hover:bg-teal-50 transition"
                                               title="Edit Periode">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </a>

                                            <!-- Hapus -->
                                            <form action="{{ route('admin.report-periods.destroy', $period) }}" method="POST" class="inline"
                                                  onsubmit="return confirm('Apakah Anda yakin ingin menghapus periode ini? Tindakan ini tidak dapat dibatalkan.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition"
                                                        title="Hapus Periode">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-slate-400 text-xs">
                                        Belum ada data periode pelaporan. Silakan klik tombol "Buka Periode Baru" di atas.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($periods->hasPages())
                    <div class="p-4 border-t border-slate-100">
                        {{ $periods->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>

