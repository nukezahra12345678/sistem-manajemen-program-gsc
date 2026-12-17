<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="font-extrabold text-xl text-slate-900 leading-tight">
                    Laporan &amp; Rekapitulasi Penyaluran Bantuan
                </h2>
                <p class="text-xs text-slate-500 mt-1">
                    Rekapitulasi agregat performa program, volume pengajuan, dan perputaran dana bantuan LAZ GSC.
                </p>
            </div>

            <!-- Export Buttons -->
            <div class="flex items-center space-x-2.5">
                <a href="{{ route('manager.reports.export_excel', request()->query()) }}"
                   class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-xs hover:shadow transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Unduh Excel (.xlsx)
                </a>

                <a href="{{ route('manager.reports.export_pdf', request()->query()) }}" target="_blank"
                   class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 shadow-xs hover:shadow transition">
                    <svg class="w-4 h-4 mr-1.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    Cetak PDF
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Filter Card -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5" x-data="{ mode: '{{ $filters['periode_tipe'] }}' }">
                <form method="GET" action="{{ route('manager.reports.index') }}" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <!-- Program Filter -->
                        <div>
                            <label for="program_id" class="block text-xs font-bold text-slate-700 mb-1">
                                Program Bantuan
                            </label>
                            <select id="program_id" name="program_id" onchange="this.form.submit()" class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2">
                                <option value="">Semua Program</option>
                                @foreach ($programs as $prog)
                                    <option value="{{ $prog->id }}" {{ $filters['program_id'] == $prog->id ? 'selected' : '' }}>
                                        {{ $prog->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Mode Filter Switch -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">
                                Model Periode
                            </label>
                            <div class="grid grid-cols-2 gap-1 bg-slate-100 p-1 rounded-xl text-xs font-semibold">
                                <button type="button" @click="mode = 'bulan'; $nextTick(() => $el.form.submit())"
                                        :class="mode === 'bulan' ? 'bg-white shadow-xs text-emerald-700' : 'text-slate-600'"
                                        class="py-1.5 px-2 rounded-lg transition text-center">
                                    Bulan &amp; Tahun
                                </button>
                                <button type="button" @click="mode = 'rentang'"
                                        :class="mode === 'rentang' ? 'bg-white shadow-xs text-emerald-700' : 'text-slate-600'"
                                        class="py-1.5 px-2 rounded-lg transition text-center">
                                    Rentang Tanggal
                                </button>
                            </div>
                            <input type="hidden" name="periode_tipe" :value="mode">
                        </div>

                        <!-- Month & Year Selector -->
                        <div x-show="mode === 'bulan'" class="md:col-span-2 grid grid-cols-2 gap-2">
                            <div>
                                <label for="bulan" class="block text-xs font-bold text-slate-700 mb-1">Bulan</label>
                                <select id="bulan" name="bulan" onchange="this.form.submit()" class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2">
                                    @for ($m = 1; $m <= 12; $m++)
                                        <option value="{{ $m }}" {{ $filters['bulan'] == $m ? 'selected' : '' }}>
                                            {{ Carbon\Carbon::create(2026, $m, 1)->translatedFormat('F') }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div>
                                <label for="tahun" class="block text-xs font-bold text-slate-700 mb-1">Tahun</label>
                                <select id="tahun" name="tahun" onchange="this.form.submit()" class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2">
                                    @for ($y = now()->year + 1; $y >= 2024; $y--)
                                        <option value="{{ $y }}" {{ $filters['tahun'] == $y ? 'selected' : '' }}>{{ $y }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        <!-- Date Range Selector -->
                        <div x-show="mode === 'rentang'" x-cloak class="md:col-span-2 grid grid-cols-2 gap-2">
                            <div>
                                <label for="dari_tanggal" class="block text-xs font-bold text-slate-700 mb-1">Dari Tanggal</label>
                                <input type="date" id="dari_tanggal" name="dari_tanggal" value="{{ $filters['dari_tanggal'] }}"
                                       onchange="if(this.form.sampai_tanggal.value) this.form.submit()"
                                       class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2">
                            </div>
                            <div>
                                <label for="sampai_tanggal" class="block text-xs font-bold text-slate-700 mb-1">Sampai Tanggal</label>
                                <input type="date" id="sampai_tanggal" name="sampai_tanggal" value="{{ $filters['sampai_tanggal'] }}"
                                       onchange="if(this.form.dari_tanggal.value) this.form.submit()"
                                       class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2">
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                        <span class="text-xs text-slate-500">
                            Periode aktif: <strong class="text-slate-800">{{ $filters['periode_label'] }}</strong> &bull; Program: <strong class="text-slate-800">{{ $filters['program_label'] }}</strong>
                        </span>

                        <div class="flex items-center space-x-2">
                            <a href="{{ route('manager.reports.index') }}" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:bg-slate-100 transition border border-slate-200">
                                Reset Filter
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Financial Summary Cards -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5">
                    <span class="text-[11px] font-bold tracking-wider text-slate-400 uppercase block">Total Pengajuan</span>
                    <span class="text-2xl font-black text-slate-900 mt-1 block">
                        {{ number_format($totals['total_pengajuan'], 0, ',', '.') }}
                    </span>
                    <span class="text-[11px] text-slate-500 mt-0.5 block">Semua berkas masuk</span>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5">
                    <span class="text-[11px] font-bold tracking-wider text-emerald-600 uppercase block">Disetujui</span>
                    <span class="text-2xl font-black text-emerald-700 mt-1 block">
                        {{ number_format($totals['total_disetujui'], 0, ',', '.') }}
                    </span>
                    <span class="text-[11px] text-slate-500 mt-0.5 block">{{ number_format($totals['total_selesai'], 0, ',', '.') }} telah selesai</span>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5">
                    <span class="text-[11px] font-bold tracking-wider text-blue-600 uppercase block">Nilai Disetujui</span>
                    <span class="text-lg sm:text-xl font-black text-blue-900 mt-1 block truncate">
                        Rp {{ number_format($totals['total_nilai_disetujui'], 0, ',', '.') }}
                    </span>
                    <span class="text-[11px] text-slate-500 mt-0.5 block">Komitmen bantuan manajer</span>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5">
                    <span class="text-[11px] font-bold tracking-wider text-teal-600 uppercase block">Nilai Realisasi</span>
                    <span class="text-lg sm:text-xl font-black text-teal-900 mt-1 block truncate">
                        Rp {{ number_format($totals['total_nilai_realisasi'], 0, ',', '.') }}
                    </span>
                    <span class="text-[11px] text-slate-500 mt-0.5 block">Tersalurkan di lapangan</span>
                </div>
            </div>

            <!-- Aggregate / By-Name Data Table -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
                <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        @if ($isByName)
                            <h3 class="font-bold text-slate-900 text-sm">
                                Tabel Rekapitulasi By Name &mdash; {{ $filters['program_label'] }}
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Menampilkan daftar pemohon/mustahik beserta status dan nilai dana pada program {{ $filters['program_label'] }} tanpa menampilkan NIK, No. KK, atau nomor telepon pribadi.
                            </p>
                        @else
                            <h3 class="font-bold text-slate-900 text-sm">
                                Tabel Rekapitulasi per Program Bantuan
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Menampilkan agregat volume dan nilai dana tanpa menampilkan informasi identitas pribadi mustahik.
                            </p>
                        @endif
                    </div>
                </div>

                <div class="overflow-x-auto">
                    @if ($isByName)
                        <table class="w-full text-xs text-left">
                            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase text-[11px] tracking-wider">
                                <tr>
                                    <th class="py-3 px-3 text-center w-12">No</th>
                                    <th class="py-3 px-4">No. Pengajuan</th>
                                    <th class="py-3 px-4">Nama Pemohon / Mustahik</th>
                                    <th class="py-3 px-4">Wilayah</th>
                                    <th class="py-3 px-3 text-center">Tanggal</th>
                                    <th class="py-3 px-3 text-center">Status</th>
                                    <th class="py-3 px-4 text-right">Nilai Disetujui</th>
                                    <th class="py-3 px-4 text-right">Nilai Realisasi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium">
                                @forelse ($detailRows as $idx => $item)
                                    @php
                                        $statusColor = match($item['status']) {
                                            'selesai' => 'text-emerald-700',
                                            'disetujui', 'menunggu_jadwal', 'dilaksanakan' => 'text-primary-700',
                                            'ditolak' => 'text-rose-700',
                                            default => 'text-amber-700',
                                        };
                                    @endphp
                                    <tr class="hover:bg-slate-50/70 transition">
                                        <td class="py-3.5 px-3 text-center text-slate-500 font-semibold">
                                            {{ $idx + 1 }}
                                        </td>
                                        <td class="py-3.5 px-4 font-mono text-[11px] font-bold text-slate-700 whitespace-nowrap">
                                            {{ $item['nomor_pengajuan'] }}
                                        </td>
                                        <td class="py-3.5 px-4 font-bold text-slate-900">
                                            {{ $item['nama_pemohon'] }}
                                        </td>
                                        <td class="py-3.5 px-4 text-slate-600">
                                            {{ $item['wilayah'] }}
                                        </td>
                                        <td class="py-3.5 px-3 text-center text-slate-600 whitespace-nowrap">
                                            {{ $item['tanggal'] }}
                                        </td>
                                        <td class="py-3.5 px-3 text-center font-bold {{ $statusColor }} whitespace-nowrap">
                                            {{ $item['status_label'] }}
                                        </td>
                                        <td class="py-3.5 px-4 text-right font-bold text-blue-900 whitespace-nowrap">
                                            Rp {{ number_format($item['nilai_disetujui'], 0, ',', '.') }}
                                        </td>
                                        <td class="py-3.5 px-4 text-right font-bold text-teal-900 whitespace-nowrap">
                                            Rp {{ number_format($item['nilai_realisasi'], 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="py-8 text-center text-slate-400">
                                            Belum ada data pengajuan untuk program {{ $filters['program_label'] }} pada periode ini.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-slate-50 border-t-2 border-slate-200 font-bold text-slate-900">
                                <tr>
                                    <td colspan="6" class="py-3 px-4">TOTAL ({{ number_format(count($detailRows), 0, ',', '.') }} Pengajuan)</td>
                                    <td class="py-3 px-4 text-right text-blue-900 whitespace-nowrap">Rp {{ number_format($totals['total_nilai_disetujui'], 0, ',', '.') }}</td>
                                    <td class="py-3 px-4 text-right text-teal-900 whitespace-nowrap">Rp {{ number_format($totals['total_nilai_realisasi'], 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    @else
                        <table class="w-full text-xs text-left">
                            <thead class="bg-slate-50 border-b border-slate-200 text-slate-600 font-bold uppercase text-[11px] tracking-wider">
                                <tr>
                                    <th class="py-3 px-4">Program Bantuan</th>
                                    <th class="py-3 px-3 text-center">Pengajuan</th>
                                    <th class="py-3 px-3 text-center">Diproses</th>
                                    <th class="py-3 px-3 text-center">Disetujui</th>
                                    <th class="py-3 px-3 text-center">Ditolak</th>
                                    <th class="py-3 px-3 text-center">Selesai</th>
                                    <th class="py-3 px-4 text-right">Nilai Disetujui</th>
                                    <th class="py-3 px-4 text-right">Nilai Realisasi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 font-medium">
                                @forelse ($rows as $row)
                                    <tr class="hover:bg-slate-50/70 transition">
                                        <td class="py-3.5 px-4 font-bold text-slate-900">
                                            {{ $row['program_nama'] }}
                                            <span class="block text-[10px] font-normal text-slate-400 capitalize">{{ $row['program_jenis'] }}</span>
                                        </td>
                                        <td class="py-3.5 px-3 text-center font-bold text-slate-800">
                                            {{ number_format($row['total_pengajuan'], 0, ',', '.') }}
                                        </td>
                                        <td class="py-3.5 px-3 text-center text-amber-700 font-semibold">
                                            {{ number_format($row['total_diproses'], 0, ',', '.') }}
                                        </td>
                                        <td class="py-3.5 px-3 text-center text-emerald-700 font-bold">
                                            {{ number_format($row['total_disetujui'], 0, ',', '.') }}
                                        </td>
                                        <td class="py-3.5 px-3 text-center text-rose-700 font-semibold">
                                            {{ number_format($row['total_ditolak'], 0, ',', '.') }}
                                        </td>
                                        <td class="py-3.5 px-3 text-center text-slate-800 font-semibold">
                                            {{ number_format($row['total_selesai'], 0, ',', '.') }}
                                        </td>
                                        <td class="py-3.5 px-4 text-right font-bold text-blue-900">
                                            Rp {{ number_format($row['total_nilai_disetujui'], 0, ',', '.') }}
                                        </td>
                                        <td class="py-3.5 px-4 text-right font-bold text-teal-900">
                                            Rp {{ number_format($row['total_nilai_realisasi'], 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="py-8 text-center text-slate-400">
                                            Belum ada data program pada sistem.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                            <tfoot class="bg-slate-50 border-t-2 border-slate-200 font-bold text-slate-900">
                                <tr>
                                    <td class="py-3 px-4">TOTAL KESELURUHAN</td>
                                    <td class="py-3 px-3 text-center">{{ number_format($totals['total_pengajuan'], 0, ',', '.') }}</td>
                                    <td class="py-3 px-3 text-center text-amber-800">{{ number_format($totals['total_diproses'], 0, ',', '.') }}</td>
                                    <td class="py-3 px-3 text-center text-emerald-800">{{ number_format($totals['total_disetujui'], 0, ',', '.') }}</td>
                                    <td class="py-3 px-3 text-center text-rose-800">{{ number_format($totals['total_ditolak'], 0, ',', '.') }}</td>
                                    <td class="py-3 px-3 text-center">{{ number_format($totals['total_selesai'], 0, ',', '.') }}</td>
                                    <td class="py-3 px-4 text-right text-blue-900">Rp {{ number_format($totals['total_nilai_disetujui'], 0, ',', '.') }}</td>
                                    <td class="py-3 px-4 text-right text-teal-900">Rp {{ number_format($totals['total_nilai_realisasi'], 0, ',', '.') }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    @endif
                </div>
            </div>

            <!-- Privacy Policy Notice Banner -->
            <div class="p-4 rounded-2xl bg-slate-100 border border-slate-200 text-xs text-slate-600 flex items-start space-x-3">
                <svg class="w-5 h-5 text-slate-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="leading-relaxed">
                    <strong>Kepatuhan Privasi Data:</strong> Laporan manajerial ini disusun dalam format rekapitulasi agregat angka dan nominal keuangan. Data pribadi sensitif mustahik (seperti NIK lengkap, No. KK, dan nomor telepon pribadi) dilindungi dan tidak dimuat dalam dokumen ekspor publik demi kepatuhan regulasi perlindungan data.
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
