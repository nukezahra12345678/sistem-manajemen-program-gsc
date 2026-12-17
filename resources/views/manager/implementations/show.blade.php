<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <a href="{{ route('manager.implementations.index') }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-800 flex items-center mb-1">
                    &larr; Kembali ke Pemantauan Pelaksanaan
                </a>
                <h2 class="font-extrabold text-xl text-slate-900 leading-tight">
                    Pemantauan Pelaksanaan: {{ $implementation->application->nomor_pengajuan }}
                </h2>
            </div>
            @php
                $impBadge = match($implementation->status) {
                    'menunggu_jadwal' => 'bg-amber-50 text-amber-800 border-amber-200',
                    'dilaksanakan' => 'bg-blue-50 text-blue-800 border-blue-200 font-bold',
                    'selesai' => 'bg-emerald-50 text-emerald-800 border-emerald-200 font-bold',
                    'dibatalkan' => 'bg-rose-50 text-rose-800 border-rose-200',
                    default => 'bg-slate-100 text-slate-800 border-slate-200',
                };
            @endphp
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $impBadge }}">
                Status: {{ str_replace('_', ' ', ucfirst($implementation->status)) }}
            </span>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Financial Comparison Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5">
                    <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block">Nilai Rencana (Disetujui)</span>
                    <span class="text-2xl font-black text-slate-900 mt-1 block">
                        Rp {{ number_format($implementation->nilai_rencana ?? 0, 0, ',', '.') }}
                    </span>
                    <span class="text-[11px] text-slate-500 mt-0.5 block">Berdasarkan keputusan manajer</span>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5">
                    <span class="text-[11px] font-bold text-emerald-600 uppercase tracking-wider block">Nilai Realisasi Lapangan</span>
                    <span class="text-2xl font-black text-emerald-700 mt-1 block">
                        Rp {{ number_format($implementation->nilai_realisasi ?? 0, 0, ',', '.') }}
                    </span>
                    <span class="text-[11px] text-slate-500 mt-0.5 block">Total dana terserap/diserahkan</span>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-5">
                    @php
                        $selisih = ($implementation->nilai_rencana ?? 0) - ($implementation->nilai_realisasi ?? 0);
                    @endphp
                    <span class="text-[11px] font-bold text-blue-600 uppercase tracking-wider block">Selisih Anggaran</span>
                    <span class="text-2xl font-black {{ $selisih >= 0 ? 'text-blue-900' : 'text-rose-700' }} mt-1 block">
                        Rp {{ number_format($selisih, 0, ',', '.') }}
                    </span>
                    <span class="text-[11px] text-slate-500 mt-0.5 block">
                        {{ $selisih >= 0 ? 'Efisiensi sisa anggaran' : 'Realisasi melebihi rencana' }}
                    </span>
                </div>
            </div>

            <!-- Details Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Left 2 Cols: Info & Documents -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Basic Summary -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6">
                        <h3 class="font-bold text-slate-900 text-sm border-b border-slate-100 pb-3 mb-4">
                            Data Bantuan &amp; Mustahik
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div>
                                <span class="text-slate-400 block">Nama Penerima Manfaat</span>
                                <span class="font-bold text-slate-900 text-sm">{{ $implementation->application->nama_pemohon }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block">Program</span>
                                <span class="font-bold text-emerald-700 text-sm">{{ $implementation->application->program->nama }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block">Petugas Lapangan</span>
                                <span class="font-bold text-slate-800">{{ $implementation->officer->name ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block">Jadwal &bull; Selesai</span>
                                <span class="font-bold text-slate-800">
                                    {{ $implementation->jadwal_pelaksanaan ? date('d/m/Y', strtotime($implementation->jadwal_pelaksanaan)) : '-' }} &bull;
                                    {{ $implementation->tanggal_selesai ? date('d/m/Y', strtotime($implementation->tanggal_selesai)) : 'Belum selesai' }}
                                </span>
                            </div>
                            <div class="sm:col-span-2">
                                <span class="text-slate-400 block">Alamat Pelaksanaan</span>
                                <span class="font-medium text-slate-800">{{ $implementation->application->alamat }}</span>
                            </div>
                        </div>

                        @if ($implementation->laporan)
                            <div class="mt-4 pt-4 border-t border-slate-100">
                                <span class="text-slate-400 block text-xs mb-1">Laporan Realisasi Petugas:</span>
                                <div class="bg-slate-50 rounded-xl p-3 text-xs text-slate-700 whitespace-pre-line border border-slate-200/70">
                                    {{ $implementation->laporan }}
                                </div>
                            </div>
                        @endif

                        @if ($implementation->catatan)
                            <div class="mt-3 text-xs text-slate-500">
                                <span class="font-semibold text-slate-700">Catatan:</span> {{ $implementation->catatan }}
                            </div>
                        @endif
                    </div>

                    <!-- Evidence Documents -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6">
                        <h3 class="font-bold text-slate-900 text-sm border-b border-slate-100 pb-3 mb-4">
                            Dokumen &amp; Foto Bukti Penyaluran Lapangan
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @forelse ($implementation->documents as $doc)
                                <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/50 flex flex-col justify-between">
                                    <div>
                                        <div class="flex items-center justify-between mb-2">
                                            @php
                                                $jenisBadge = match($doc->jenis) {
                                                    'foto_sesudah' => 'bg-emerald-100 text-emerald-800',
                                                    'tanda_terima' => 'bg-blue-100 text-blue-800',
                                                    'berita_acara' => 'bg-purple-100 text-purple-800',
                                                    default => 'bg-slate-100 text-slate-800',
                                                };
                                            @endphp
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider {{ $jenisBadge }}">
                                                {{ str_replace('_', ' ', $doc->jenis) }}
                                            </span>
                                            <span class="text-[10px] text-slate-400">{{ $doc->ukuran_kb }} KB</span>
                                        </div>
                                        <p class="text-xs font-semibold text-slate-800 truncate" title="{{ $doc->nama_asli }}">
                                            {{ $doc->nama_asli }}
                                        </p>
                                        @if ($doc->keterangan)
                                            <p class="text-[11px] text-slate-500 mt-1 italic">{{ $doc->keterangan }}</p>
                                        @endif
                                    </div>
                                    <div class="mt-3 pt-2 border-t border-slate-200/70">
                                        <button type="button"
                                                onclick="openFilePreview('{{ route('implementations.document.stream', $doc->id) }}', '{{ addslashes(str_replace('_', ' ', $doc->jenis)) }}', '{{ addslashes($doc->nama_asli) }} ({{ $doc->ukuran_kb }} KB)', '{{ $doc->mime_type ?? (str_ends_with(strtolower($doc->file_path), '.pdf') ? 'application/pdf' : 'image/jpeg') }}')"
                                                class="inline-flex items-center text-xs font-bold text-emerald-600 hover:text-emerald-700 cursor-pointer">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            Lihat Berkas &rarr;
                                        </button>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-2 py-8 text-center text-slate-400 text-xs">
                                    Belum ada bukti foto sesudah atau tanda terima yang diunggah oleh tim program.
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>

                <!-- Right Col: Links & Decision Info -->
                <div class="space-y-6">

                    <!-- Application Link Card -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 space-y-3">
                        <span class="text-xs font-bold text-slate-700 block">Tautan Permohonan Terkait:</span>
                        <a href="{{ route('manager.applications.show', $implementation->application_id) }}"
                           class="w-full flex items-center justify-between p-3 rounded-xl border border-slate-200 hover:border-emerald-500 hover:bg-emerald-50/40 text-xs font-bold text-slate-800 transition">
                            <span>Buka Detail Lengkap Pengajuan</span>
                            <span class="text-emerald-600">&rarr;</span>
                        </a>
                    </div>

                    <!-- Manager Decision Info -->
                    @if ($implementation->application->approval)
                        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 space-y-2 text-xs">
                            <span class="text-xs font-bold text-slate-900 block border-b border-slate-100 pb-2">Dasar Persetujuan Manajer</span>
                            <p><strong>Manajer Pengesah:</strong> {{ $implementation->application->approval->manager->name }}</p>
                            <p><strong>Tanggal Pengesahan:</strong> {{ $implementation->application->approval->decided_at->translatedFormat('d F Y') }}</p>
                            <p class="text-slate-600 italic mt-2">"{{ $implementation->application->approval->alasan }}"</p>
                        </div>
                    @endif

                </div>

            </div>

        </div>
    </div>
</x-app-layout>
