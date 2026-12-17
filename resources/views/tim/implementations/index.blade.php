<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    {{ __('Daftar Tugas Pelaksanaan Penyaluran Bantuan') }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Kelola eksekusi penyaluran, dokumentasi sebelum & sesudah, tanda terima, dan laporan pertanggungjawaban program.
                </p>
            </div>
            <div class="flex items-center space-x-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                    Petugas: {{ Auth::user()->name }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Filter Status Tab -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('tim.implementations.index') }}"
                           class="px-4 py-2 rounded-xl text-sm font-semibold transition {{ !request()->filled('status') ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                            Semua
                        </a>
                        <a href="{{ route('tim.implementations.index', ['status' => 'menunggu_jadwal']) }}"
                           class="px-4 py-2 rounded-xl text-sm font-semibold transition {{ request('status') === 'menunggu_jadwal' ? 'bg-amber-500 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                            Siap Dilaksanakan
                        </a>
                        <a href="{{ route('tim.implementations.index', ['status' => 'dilaksanakan']) }}"
                           class="px-4 py-2 rounded-xl text-sm font-semibold transition {{ request('status') === 'dilaksanakan' ? 'bg-blue-600 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                            Sedang Berjalan
                        </a>
                        <a href="{{ route('tim.implementations.index', ['status' => 'selesai']) }}"
                           class="px-4 py-2 rounded-xl text-sm font-semibold transition {{ request('status') === 'selesai' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                            Tuntas (Selesai)
                        </a>
                    </div>
                    <div class="text-xs text-slate-500 font-medium">
                        Total: {{ $implementations->total() }} penugasan
                    </div>
                </div>
            </div>

            <!-- List of Implementations -->
            @if ($implementations->isEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center shadow-sm">
                    <div class="w-16 h-16 bg-slate-100 text-slate-400 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800 mb-1">Belum Ada Tugas Pelaksanaan</h3>
                    <p class="text-sm text-slate-500 max-w-md mx-auto">
                        Tugas pelaksanaan akan muncul setelah permohonan disetujui oleh Manajer dan dijadwalkan oleh Admin.
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($implementations as $item)
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition p-6 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-xs font-mono font-bold px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ $item->application->nomor_pengajuan }}
                                    </span>
                                    @if ($item->status === 'menunggu_jadwal')
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">
                                            Siap Dimulai
                                        </span>
                                    @elseif ($item->status === 'dilaksanakan')
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 border border-blue-200">
                                            Sedang Berjalan
                                        </span>
                                    @elseif ($item->status === 'selesai')
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            Selesai
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    @endif
                                </div>

                                <h4 class="text-base font-bold text-slate-900 mb-1">
                                    {{ $item->application->nama_pemohon }}
                                </h4>
                                <div class="text-xs font-medium text-emerald-700 mb-3">
                                    {{ $item->application->program->nama }}
                                </div>

                                <div class="space-y-1.5 text-xs text-slate-600 mb-4 border-t border-slate-100 pt-3">
                                    <div class="flex items-center justify-between">
                                        <span class="text-slate-400">Jadwal Rencana:</span>
                                        <span class="font-semibold text-slate-800">{{ $item->jadwal_pelaksanaan ? $item->jadwal_pelaksanaan->format('d/m/Y') : 'Menunggu penetapan' }}</span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span class="text-slate-400">Nilai Rencana:</span>
                                        <span class="font-bold text-slate-900">
                                            {{ $item->nilai_rencana ? 'Rp ' . number_format($item->nilai_rencana, 0, ',', '.') : '-' }}
                                        </span>
                                    </div>
                                    @if ($item->nilai_realisasi)
                                        <div class="flex items-center justify-between">
                                            <span class="text-slate-400">Nilai Realisasi:</span>
                                            <span class="font-bold text-emerald-700">
                                                Rp {{ number_format($item->nilai_realisasi, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    @endif
                                    <div class="flex items-start pt-1">
                                        <svg class="w-4 h-4 text-slate-400 mr-1.5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <span class="line-clamp-2 text-[11px]">{{ $item->application->alamat }}, {{ $item->application->kelurahan }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="pt-3 border-t border-slate-100">
                                <a href="{{ route('tim.implementations.show', $item->id) }}"
                                   class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-xl font-semibold text-xs {{ $item->status === 'dilaksanakan' ? 'bg-blue-600 hover:bg-blue-700 text-white shadow-sm' : ($item->status === 'menunggu_jadwal' ? 'bg-amber-600 hover:bg-amber-700 text-white shadow-sm' : 'bg-slate-100 hover:bg-slate-200 text-slate-800') }} transition">
                                    {{ $item->status === 'menunggu_jadwal' ? 'Buka & Mulai Pelaksanaan' : ($item->status === 'dilaksanakan' ? 'Kelola Bukti & Laporan' : 'Lihat Detail Pelaksanaan') }}
                                    <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $implementations->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
