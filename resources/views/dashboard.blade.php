<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-slate-900 leading-tight">
                    @if ($user->isManajer())
                        Dashboard Manajer Program
                    @else
                        Dashboard Operasional
                    @endif
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Pemantauan indikator program, antrean persetujuan, dan progres pelaksanaan bantuan.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Flash Alerts -->
            @if (session('success'))
                <div class="p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-center space-x-2 text-xs">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="p-3.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-800 flex items-center space-x-2 text-xs">
                    <svg class="w-4 h-4 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif



            <!-- Warning if duplicate detected (untuk admin non-manajer) -->
            @if ($stats['duplikat_terindikasi'] > 0 && !$user->isManajer())
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs">
                    <div class="flex items-center space-x-2.5">
                        <svg class="w-4 h-4 text-amber-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        <span>Terdapat <strong>{{ $stats['duplikat_terindikasi'] }}</strong> pengajuan terindikasi memiliki kesamaan NIK / KK / No HP dengan pengajuan lain.</span>
                    </div>
                    <a href="{{ route('admin.applications.index', ['duplikat' => 1]) }}" class="font-semibold text-amber-800 underline hover:text-amber-950 shrink-0">
                        Lihat Data Duplikat &rarr;
                    </a>
                </div>
            @endif

            <!-- Dashboard Filter Section -->
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs"
                 x-data="{ periodeType: '{{ $filters['periode_tipe'] ?? 'semua' }}' }">
                <form method="GET" action="{{ route('dashboard') }}" class="space-y-3">
                    <div class="flex flex-col lg:flex-row lg:items-end gap-3">
                        <!-- Program Filter -->
                        <div class="w-full lg:w-1/4">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Filter Program</label>
                            <select name="program_id" onchange="this.form.submit()" class="w-full text-xs rounded-lg border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                                <option value="">Semua Program Bantuan</option>
                                @foreach ($programs as $prog)
                                    <option value="{{ $prog->id }}" {{ (string) $filters['program_id'] === (string) $prog->id ? 'selected' : '' }}>
                                        {{ $prog->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Periode Mode Switcher -->
                        <div class="w-full lg:w-1/5">
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Metode Periode</label>
                            <select name="periode_tipe" x-model="periodeType" @change="if (periodeType === 'semua') $nextTick(() => $el.form.submit())" class="w-full text-xs rounded-lg border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                                <option value="semua">Semua Waktu</option>
                                <option value="bulan">Bulan & Tahun</option>
                                <option value="rentang">Rentang Tanggal</option>
                            </select>
                        </div>

                        <!-- Month & Year Selector -->
                        <div x-show="periodeType === 'bulan'" class="flex-1 grid grid-cols-2 gap-2" style="display: none;">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Bulan</label>
                                <select name="bulan" onchange="this.form.submit()" class="w-full text-xs rounded-lg border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                                    @for ($m = 1; $m <= 12; $m++)
                                        @php
                                            $mName = \Carbon\Carbon::create(2026, $m, 1)->translatedFormat('F');
                                        @endphp
                                        <option value="{{ $m }}" {{ (int) $filters['bulan'] === $m ? 'selected' : '' }}>
                                            {{ $mName }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Tahun</label>
                                <select name="tahun" onchange="this.form.submit()" class="w-full text-xs rounded-lg border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                                    @for ($y = now()->year + 1; $y >= 2023; $y--)
                                        <option value="{{ $y }}" {{ (int) $filters['tahun'] === $y ? 'selected' : '' }}>
                                            {{ $y }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        <!-- Date Range Selector -->
                        <div x-show="periodeType === 'rentang'" class="flex-1 grid grid-cols-2 gap-2" style="display: none;">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Dari Tanggal</label>
                                <input type="date" name="dari_tanggal" value="{{ $filters['dari_tanggal'] }}"
                                       onchange="if(this.form.sampai_tanggal.value) this.form.submit()"
                                       class="w-full text-xs rounded-lg border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 mb-1">Sampai Tanggal</label>
                                <input type="date" name="sampai_tanggal" value="{{ $filters['sampai_tanggal'] }}"
                                       onchange="if(this.form.dari_tanggal.value) this.form.submit()"
                                       class="w-full text-xs rounded-lg border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                            </div>
                        </div>

                        <!-- Reset Button (jika ada filter aktif) -->
                        @if (request()->hasAny(['program_id', 'periode_tipe', 'bulan', 'tahun', 'dari_tanggal', 'sampai_tanggal']))
                            <div class="flex items-center shrink-0">
                                <a href="{{ route('dashboard') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-lg text-xs font-semibold transition">
                                    Reset Filter
                                </a>
                            </div>
                        @endif
                    </div>
                </form>
            </div>

            <!-- 7 Manager KPI Cards Grid -->
            <div>
                <div class="flex items-center justify-between mb-2.5">
                    <h2 class="text-xs font-bold text-slate-500 uppercase tracking-wider">
                        Ringkasan Alur Pengajuan
                    </h2>
                    @if (request()->hasAny(['program_id', 'dari_tanggal', 'bulan']))
                        <span class="text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200">
                            Filter Aktif
                        </span>
                    @endif
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-7 gap-3">
                    <!-- 1. Total Pengajuan -->
                    <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs flex flex-col justify-between">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-semibold text-slate-500">Total Pengajuan</span>
                            <div class="w-6 h-6 rounded bg-slate-100 text-slate-500 flex items-center justify-center">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-2">
                            <div class="text-2xl font-bold text-slate-900">{{ $stats['total_pengajuan'] }}</div>
                            <p class="text-[10px] text-slate-400 mt-0.5">Semua permohonan</p>
                        </div>
                    </div>

                    <!-- 2. Belum Diproses -->
                    <div class="bg-white p-4 rounded-xl border border-blue-200 shadow-xs flex flex-col justify-between bg-blue-50/20">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-semibold text-blue-700">Belum Diproses</span>
                            <div class="w-6 h-6 rounded bg-blue-100 text-blue-700 flex items-center justify-center">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-2">
                            <div class="text-2xl font-bold text-blue-800">{{ $stats['belum_diproses'] }}</div>
                            <p class="text-[10px] text-blue-600 mt-0.5">Berkas baru masuk</p>
                        </div>
                    </div>

                    <!-- 3. Menunggu Keputusan -->
                    <div class="bg-white p-4 rounded-xl border border-amber-200 shadow-xs flex flex-col justify-between bg-amber-50/30">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-semibold text-amber-800">Menunggu Keputusan</span>
                            <div class="w-6 h-6 rounded bg-amber-100 text-amber-700 flex items-center justify-center">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-2">
                            <div class="text-2xl font-bold text-amber-900">{{ $stats['menunggu_keputusan'] }}</div>
                            <p class="text-[10px] text-amber-700 mt-0.5">Siap diputuskan</p>
                        </div>
                    </div>

                    <!-- 4. Disetujui -->
                    <div class="bg-white p-4 rounded-xl border border-emerald-200 shadow-xs flex flex-col justify-between bg-emerald-50/20">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-semibold text-emerald-700">Disetujui</span>
                            <div class="w-6 h-6 rounded bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-2">
                            <div class="text-2xl font-bold text-emerald-800">{{ $stats['disetujui'] }}</div>
                            <p class="text-[10px] text-emerald-600 mt-0.5">Disetujui manajer</p>
                        </div>
                    </div>

                    <!-- 5. Ditolak -->
                    <div class="bg-white p-4 rounded-xl border border-rose-200 shadow-xs flex flex-col justify-between bg-rose-50/20">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-semibold text-rose-700">Ditolak</span>
                            <div class="w-6 h-6 rounded bg-rose-100 text-rose-700 flex items-center justify-center">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-2">
                            <div class="text-2xl font-bold text-rose-800">{{ $stats['ditolak'] }}</div>
                            <p class="text-[10px] text-rose-600 mt-0.5">Tidak disetujui</p>
                        </div>
                    </div>

                    <!-- 6. Sedang Dilaksanakan -->
                    <div class="bg-white p-4 rounded-xl border border-sky-200 shadow-xs flex flex-col justify-between bg-sky-50/20">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-semibold text-sky-700">Sedang Dilaksanakan</span>
                            <div class="w-6 h-6 rounded bg-sky-100 text-sky-700 flex items-center justify-center">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-2">
                            <div class="text-2xl font-bold text-sky-800">{{ $stats['sedang_dilaksanakan'] }}</div>
                            <p class="text-[10px] text-sky-600 mt-0.5">Proses penyaluran</p>
                        </div>
                    </div>

                    <!-- 7. Selesai -->
                    <div class="bg-white p-4 rounded-xl border border-teal-200 shadow-xs flex flex-col justify-between bg-teal-50/20">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-semibold text-teal-700">Selesai</span>
                            <div class="w-6 h-6 rounded bg-teal-100 text-teal-700 flex items-center justify-center">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-2">
                            <div class="text-2xl font-bold text-teal-800">{{ $stats['selesai'] }}</div>
                            <p class="text-[10px] text-teal-600 mt-0.5">Tuntas tersalurkan</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Visual Charts Section (2 Columns) -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Chart 1: Pengajuan per Program -->
                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Jumlah Pengajuan per Program</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Distribusi permohonan berdasarkan program bantuan</p>
                        </div>
                    </div>
                    <div class="relative h-64">
                        <canvas id="chartProgramCanvas"></canvas>
                    </div>
                </div>

                <!-- Chart 2: Pengajuan per Status -->
                <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-xs">
                    <div class="flex items-center justify-between mb-4">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">Distribusi Pengajuan per Status</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Komposisi status terkini dari pengajuan</p>
                        </div>
                    </div>
                    <div class="relative h-64 flex items-center justify-center">
                        <canvas id="chartStatusCanvas"></canvas>
                    </div>
                </div>
            </div>

            <!-- Full-width Recent Applications Table -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-bold text-slate-900">
                            Pengajuan Bantuan Terbaru
                        </h2>
                        <p class="text-[11px] text-slate-500 mt-0.5">
                            Daftar permohonan bantuan yang baru masuk atau baru diperbarui.
                        </p>
                    </div>

                    @if ($user->isManajer())
                        <div class="flex items-center space-x-3">
                            <a href="{{ route('manager.approvals.index') }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-800 transition">
                                Antrean Keputusan &rarr;
                            </a>
                            <span class="text-slate-300">|</span>
                            <a href="{{ route('manager.applications.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
                                Semua Pengajuan &rarr;
                            </a>
                        </div>
                    @else
                        <a href="{{ route('admin.applications.index') }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-800 transition">
                            Lihat Semua &rarr;
                        </a>
                    @endif
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 text-slate-600 font-semibold border-b border-slate-200 text-[11px]">
                            <tr>
                                <th class="py-3 px-5">Nomor Pengajuan</th>
                                <th class="py-3 px-4">Nama Pemohon</th>
                                <th class="py-3 px-4">Program</th>
                                <th class="py-3 px-4">Tanggal Pengajuan</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($recentApplications as $app)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-3.5 px-5 font-mono font-semibold text-slate-900">
                                        {{ $app->nomor_pengajuan }}
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="font-semibold text-slate-800">{{ $app->nama_pemohon }}</div>
                                        <div class="text-[11px] text-slate-400 font-mono">{{ $app->nik }}</div>
                                    </td>
                                    <td class="py-3.5 px-4 font-medium text-slate-700">
                                        {{ $app->program->nama }}
                                    </td>
                                    <td class="py-3.5 px-4 text-slate-500">
                                        {{ $app->diajukan_at ? $app->diajukan_at->format('d/m/Y H:i') : '-' }}
                                    </td>
                                    <td class="py-3.5 px-4">
                                        @php
                                            $statusStyle = match($app->status) {
                                                'diajukan' => 'bg-blue-50 text-blue-700 border-blue-200',
                                                'diperiksa' => 'bg-amber-50 text-amber-700 border-amber-200',
                                                'perlu_perbaikan' => 'bg-rose-50 text-rose-700 border-rose-200',
                                                'terverifikasi' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                                'disurvei' => 'bg-purple-50 text-purple-700 border-purple-200',
                                                'menunggu_keputusan' => 'bg-yellow-50 text-yellow-800 border-yellow-200',
                                                'disetujui' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                                'menunggu_jadwal' => 'bg-teal-50 text-teal-700 border-teal-200',
                                                'dilaksanakan' => 'bg-sky-50 text-sky-700 border-sky-200',
                                                'selesai' => 'bg-emerald-100 text-emerald-800 border-emerald-300 font-bold',
                                                'ditolak', 'dibatalkan' => 'bg-slate-100 text-slate-600 border-slate-200',
                                                default => 'bg-slate-50 text-slate-700 border-slate-200',
                                            };
                                        @endphp
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold uppercase border {{ $statusStyle }}">
                                            {{ str_replace('_', ' ', $app->status) }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-5 text-right">
                                        @if ($user->isManajer())
                                            @if ($app->status === 'menunggu_keputusan')
                                                <a href="{{ route('manager.approvals.show', $app->id) }}"
                                                   class="inline-flex items-center px-2.5 py-1 rounded text-xs font-semibold text-emerald-700 hover:text-emerald-800 hover:bg-emerald-50 transition">
                                                    Putuskan &rarr;
                                                </a>
                                            @else
                                                <a href="{{ route('manager.applications.show', $app->id) }}"
                                                   class="inline-flex items-center px-2.5 py-1 rounded text-xs font-semibold text-slate-700 hover:text-slate-900 hover:bg-slate-100 transition">
                                                    Detail &rarr;
                                                </a>
                                            @endif
                                        @else
                                            <a href="{{ route('admin.applications.show', $app->id) }}"
                                               class="inline-flex items-center px-2.5 py-1 rounded text-xs font-semibold text-emerald-700 hover:text-emerald-800 hover:bg-emerald-50 transition">
                                                Periksa &rarr;
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-slate-400 text-xs">
                                        Tidak ada permohonan bantuan yang sesuai dengan filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

    <!-- Chart.js Initialization Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof window.Chart === 'undefined') {
                console.warn('Chart.js not loaded');
                return;
            }

            // 1. Chart Program (Bar Chart)
            const programCtx = document.getElementById('chartProgramCanvas');
            if (programCtx) {
                const programData = @json($chartProgram);
                new window.Chart(programCtx, {
                    type: 'bar',
                    data: {
                        labels: programData.labels,
                        datasets: [{
                            label: 'Jumlah Pengajuan',
                            data: programData.values,
                            backgroundColor: '#059669',
                            borderRadius: 6,
                            maxBarThickness: 36,
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.parsed.y + ' Pengajuan';
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0
                                },
                                grid: {
                                    color: '#f1f5f9'
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    font: {
                                        size: 11
                                    }
                                }
                            }
                        }
                    }
                });
            }

            // 2. Chart Status (Doughnut Chart)
            const statusCtx = document.getElementById('chartStatusCanvas');
            if (statusCtx) {
                const statusData = @json($chartStatus);
                const totalValue = statusData.values.reduce((a, b) => a + b, 0);

                if (totalValue === 0) {
                    statusCtx.parentNode.innerHTML = '<div class="text-xs text-slate-400 text-center py-12">Belum ada data pengajuan pada periode ini.</div>';
                } else {
                    new window.Chart(statusCtx, {
                        type: 'doughnut',
                        data: {
                            labels: statusData.labels,
                            datasets: [{
                                data: statusData.values,
                                backgroundColor: statusData.colors,
                                borderWidth: 2,
                                borderColor: '#ffffff',
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'right',
                                    labels: {
                                        boxWidth: 12,
                                        font: {
                                            size: 11
                                        }
                                    }
                                },
                                tooltip: {
                                    callbacks: {
                                        label: function(context) {
                                            const val = context.parsed;
                                            const pct = totalValue > 0 ? ((val / totalValue) * 100).toFixed(1) : 0;
                                            return ` ${context.label}: ${val} (${pct}%)`;
                                        }
                                    }
                                }
                            },
                            cutout: '62%'
                        }
                    });
                }
            }
        });
    </script>
</x-app-layout>
