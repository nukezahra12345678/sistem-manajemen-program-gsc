<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-slate-900 leading-tight flex items-center space-x-2">
                    <span class="w-7 h-7 rounded-lg bg-teal-100 text-teal-700 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2H9a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                        </svg>
                    </span>
                    <span>Verifikasi & Review Laporan Santri (QC Panel)</span>
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Pemeriksaan kualitas laporan perkembangan anak asuh, kendali privasi data keluarga, dan persetujuan PDF donatur.
                </p>
            </div>
            <div class="flex items-center space-x-2">
                @if ($selectedPeriodId)
                    <a href="{{ route('admin.care-reports.batch_zip', $selectedPeriodId) }}"
                       class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                        </svg>
                        Ekspor Batch ZIP (PDF Disetujui)
                    </a>
                @endif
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

            @if (session('error'))
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs flex items-center space-x-2">
                    <svg class="w-4 h-4 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if (session('info'))
                <div class="p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 text-xs flex items-center space-x-2">
                    <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            <!-- KPI Metric Chips -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3">
                <a href="{{ request()->fullUrlWithQuery(['status' => 'semua']) }}"
                   class="bg-white p-3.5 rounded-2xl border transition {{ request('status') === 'semua' || !request('status') ? 'border-teal-500 ring-2 ring-teal-500/20' : 'border-slate-200/90' }}">
                    <span class="text-[10px] font-semibold text-slate-500 uppercase tracking-wider block">Total Slot</span>
                    <span class="text-xl font-black text-slate-900 mt-0.5 block">{{ $stats['total'] }}</span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'diajukan']) }}"
                   class="bg-white p-3.5 rounded-2xl border transition {{ request('status') === 'diajukan' ? 'border-amber-500 ring-2 ring-amber-500/20' : 'border-slate-200/90' }}">
                    <span class="text-[10px] font-semibold text-amber-600 uppercase tracking-wider block">Menunggu Review</span>
                    <span class="text-xl font-black text-amber-600 mt-0.5 block">{{ $stats['diajukan'] }}</span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'perlu_revisi']) }}"
                   class="bg-white p-3.5 rounded-2xl border transition {{ request('status') === 'perlu_revisi' ? 'border-rose-500 ring-2 ring-rose-500/20' : 'border-slate-200/90' }}">
                    <span class="text-[10px] font-semibold text-rose-600 uppercase tracking-wider block">Perlu Revisi</span>
                    <span class="text-xl font-black text-rose-600 mt-0.5 block">{{ $stats['perlu_revisi'] }}</span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'disetujui']) }}"
                   class="bg-white p-3.5 rounded-2xl border transition {{ request('status') === 'disetujui' ? 'border-emerald-500 ring-2 ring-emerald-500/20' : 'border-slate-200/90' }}">
                    <span class="text-[10px] font-semibold text-emerald-600 uppercase tracking-wider block">Disetujui (ACC)</span>
                    <span class="text-xl font-black text-emerald-600 mt-0.5 block">{{ $stats['disetujui'] }}</span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'draft']) }}"
                   class="bg-white p-3.5 rounded-2xl border transition {{ request('status') === 'draft' ? 'border-blue-500 ring-2 ring-blue-500/20' : 'border-slate-200/90' }}">
                    <span class="text-[10px] font-semibold text-blue-600 uppercase tracking-wider block">Draf Santri</span>
                    <span class="text-xl font-black text-blue-600 mt-0.5 block">{{ $stats['draft'] }}</span>
                </a>
                <a href="{{ request()->fullUrlWithQuery(['status' => 'belum_diisi']) }}"
                   class="bg-white p-3.5 rounded-2xl border transition {{ request('status') === 'belum_diisi' ? 'border-slate-500 ring-2 ring-slate-500/20' : 'border-slate-200/90' }}">
                    <span class="text-[10px] font-semibold text-slate-400 uppercase tracking-wider block">Belum Diisi</span>
                    <span class="text-xl font-black text-slate-400 mt-0.5 block">{{ $stats['belum_diisi'] }}</span>
                </a>
            </div>

            <!-- Filter Controls Form -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-4">
                <form method="GET" action="{{ route('admin.care-reports.reviews.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    <div>
                        <label for="period_id" class="block text-[11px] font-semibold text-slate-600 mb-1">Periode Pelaporan</label>
                        <select name="period_id" id="period_id" onchange="this.form.submit()"
                                class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">
                            @foreach ($periods as $prd)
                                <option value="{{ $prd->id }}" @selected($selectedPeriodId == $prd->id)>
                                    {{ $prd->nama }} (Bulan {{ $prd->bulan }}/{{ $prd->tahun }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="tipe" class="block text-[11px] font-semibold text-slate-600 mb-1">Tipe Santri / Binaan</label>
                        <select name="tipe" id="tipe" onchange="this.form.submit()"
                                class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">
                            <option value="">Semua Tipe (Asrama & Keluarga)</option>
                            <option value="A" @selected(request('tipe') === 'A')>Tipe A &bull; Asrama / Santri</option>
                            <option value="B" @selected(request('tipe') === 'B')>Tipe B &bull; Non-Asrama / Keluarga</option>
                        </select>
                    </div>

                    <div>
                        <label for="status" class="block text-[11px] font-semibold text-slate-600 mb-1">Status Laporan</label>
                        <select name="status" id="status" onchange="this.form.submit()"
                                class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">
                            <option value="semua">Semua Status</option>
                            <option value="diajukan" @selected(request('status') === 'diajukan')>Menunggu Review (Diajukan)</option>
                            <option value="perlu_revisi" @selected(request('status') === 'perlu_revisi')>Perlu Revisi</option>
                            <option value="disetujui" @selected(request('status') === 'disetujui')>Disetujui (ACC)</option>
                            <option value="draft" @selected(request('status') === 'draft')>Draf Santri</option>
                            <option value="belum_diisi" @selected(request('status') === 'belum_diisi')>Belum Diisi</option>
                        </select>
                    </div>

                    <div>
                        <label for="q" class="block text-[11px] font-semibold text-slate-600 mb-1">Cari Nama / Kode</label>
                        <div class="relative">
                            <input type="text" name="q" id="q" value="{{ request('q') }}"
                                   placeholder="Ketik nama santri atau kode..."
                                   class="w-full text-xs rounded-xl border-slate-300 pr-8 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">
                            <button type="submit" class="absolute inset-y-0 right-0 px-2.5 flex items-center text-slate-400 hover:text-teal-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Table Laporan -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-slate-50/75 border-b border-slate-200/80 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                                <th class="py-3 px-4">Santri / Binaan</th>
                                <th class="py-3 px-4">Orang Tua Asuh (Donatur)</th>
                                <th class="py-3 px-4">Pengisi & Waktu</th>
                                <th class="py-3 px-4 text-center">Foto</th>
                                <th class="py-3 px-4 text-center">Status</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($laporans as $lap)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center space-x-2.5">
                                            <div class="w-8 h-8 rounded-xl bg-teal-100 text-teal-800 flex items-center justify-center font-bold text-xs shrink-0">
                                                {{ $lap->anakAsuh->tipe }}
                                            </div>
                                            <div>
                                                <div class="font-bold text-slate-900 text-xs">{{ $lap->anakAsuh->nama }}</div>
                                                <div class="text-[10px] text-slate-400">
                                                    {{ $lap->anakAsuh->kode }} &bull; {{ $lap->anakAsuh->tipe_label }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        @if ($lap->anakAsuh->activeDonaturs->isNotEmpty())
                                            @foreach ($lap->anakAsuh->activeDonaturs as $dnt)
                                                <div class="font-medium text-slate-800">{{ $dnt->nama }}</div>
                                                <div class="text-[10px] text-slate-400">WA: {{ $dnt->no_wa ?: '-' }}</div>
                                            @endforeach
                                        @else
                                            <span class="text-[11px] text-amber-600 italic">Belum dimapping donatur</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="font-medium text-slate-700">{{ $lap->pengisi_label }}</div>
                                        <div class="text-[10px] text-slate-400">
                                            @if ($lap->submitted_at)
                                                {{ $lap->submitted_at->isoFormat('D MMM Y, HH:mm') }}
                                            @else
                                                -
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 text-center">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-700">
                                            {{ $lap->fotos->count() }} Foto
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-center">
                                        @if ($lap->status === 'disetujui')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800">
                                                Disetujui
                                            </span>
                                        @elseif ($lap->status === 'diajukan')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 animate-pulse">
                                                Diajukan
                                            </span>
                                        @elseif ($lap->status === 'perlu_revisi')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800">
                                                Perlu Revisi
                                            </span>
                                        @elseif ($lap->status === 'draft')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-blue-100 text-blue-700">
                                                Draf
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-500">
                                                Belum Diisi
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        <div class="inline-flex items-center space-x-1">
                                            <!-- Review / Detail -->
                                            <a href="{{ route('admin.care-reports.reviews.show', $lap) }}"
                                               class="px-2.5 py-1.5 rounded-lg text-xs font-semibold bg-teal-50 text-teal-700 hover:bg-teal-100 transition inline-flex items-center"
                                               title="Periksa Laporan">
                                                <span>Review</span>
                                                <svg class="w-3.5 h-3.5 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                </svg>
                                            </a>

                                            <!-- Unduh PDF -->
                                            @if ($lap->status === 'disetujui' || $lap->status === 'diajukan')
                                                <a href="{{ route('admin.care-reports.pdf.download', $lap) }}"
                                                   class="p-1.5 rounded-lg text-slate-500 hover:text-teal-700 hover:bg-teal-50 transition"
                                                   title="Unduh PDF Donatur">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                                    </svg>
                                                </a>

                                                <a href="{{ route('admin.care-reports.pdf.stream', $lap) }}" target="_blank"
                                                   class="p-1.5 rounded-lg text-slate-500 hover:text-slate-800 hover:bg-slate-100 transition"
                                                   title="Pratinjau PDF di Tab Baru">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                    </svg>
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-slate-400 text-xs">
                                        Tidak ada laporan yang sesuai dengan filter pencarian pada periode ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($laporans->hasPages())
                    <div class="p-4 border-t border-slate-100">
                        {{ $laporans->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>

