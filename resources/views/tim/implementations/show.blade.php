<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div class="flex items-center space-x-3">
                <a href="{{ route('tim.implementations.index') }}" class="p-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 transition shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                        {{ __('Pelaksanaan Bantuan & Penyaluran') }}
                    </h2>
                    <p class="text-sm text-slate-500 mt-0.5">
                        Pengajuan: <span class="font-mono font-semibold text-slate-700">{{ $implementation->application->nomor_pengajuan }}</span> • {{ $implementation->application->nama_pemohon }}
                    </p>
                </div>
            </div>
            <div>
                @if ($implementation->status === 'menunggu_jadwal')
                    <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">
                        Status: Menunggu Dimulai
                    </span>
                @elseif ($implementation->status === 'dilaksanakan')
                    <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold bg-blue-100 text-blue-800 border border-blue-200">
                        Status: Sedang Dilaksanakan
                    </span>
                @elseif ($implementation->status === 'selesai')
                    <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                        Status: Selesai Ditunaikan
                    </span>
                @else
                    <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200">
                        Status: {{ ucfirst($implementation->status) }}
                    </span>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Flash alerts -->
            @if (session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start space-x-3 shadow-sm">
                    <svg class="w-5 h-5 text-emerald-600 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <div>
                        <h4 class="font-bold text-sm">Berhasil!</h4>
                        <p class="text-xs mt-0.5">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 flex items-start space-x-3 shadow-sm">
                    <svg class="w-5 h-5 text-rose-600 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                    </svg>
                    <div>
                        <h4 class="font-bold text-sm">Perhatian</h4>
                        <p class="text-xs mt-0.5">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 shadow-sm">
                    <h4 class="font-bold text-sm mb-1">Terdapat kesalahan validasi:</h4>
                    <ul class="list-disc list-inside text-xs space-y-0.5">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @php
                $prog = $implementation->application->program;
                $progSlug = $prog?->slug ?? '';
                $isBeasiswaImpl = $prog && (
                    $progSlug === 'beasiswa-anak-asuh' ||
                    $prog->kode === 'BAA' ||
                    str_contains(strtolower($prog->nama), 'anak asuh')
                );
                $skemaBantuan = $implementation->application->approval?->skema_bantuan;
                $skemaLabel = match ($skemaBantuan) {
                    'lanjutan' => 'Anak Asuh Lanjutan',
                    'insidental' => 'Anak Asuh Insidental',
                    'sponsorship' => 'Sponsorship (Dukungan Dana)',
                    'sinergi' => 'Sinergi Kolaborasi Program',
                    'fasilitas' => 'Dukungan Fasilitas / Non-Dana',
                    default => $skemaBantuan,
                };
                $keteranganPlaceholder = match ($progSlug) {
                    'beasiswa-anak-asuh' => 'Contoh: Kwitansi pelunasan SPP / serah terima beasiswa',
                    'layanan-ambulans' => 'Contoh: Foto pengantaran pasien / surat jalan ambulans',
                    'sinergi-sponsorship' => 'Contoh: Dokumentasi acara / tanda terima sponsorship',
                    'rumah-sholeh' => 'Contoh: Dokumentasi kegiatan / tanda terima bantuan',
                    default => 'Contoh: Kwitansi belanja material / foto renovasi',
                };
                $realisasiHelper = match ($progSlug) {
                    'beasiswa-anak-asuh' => 'Total dana beasiswa atau pelunasan biaya pendidikan yang tersalurkan.',
                    'sinergi-sponsorship' => 'Total dana sponsorship atau dukungan kegiatan yang tersalurkan.',
                    default => 'Total dana atau nilai riil material yang tersalurkan kepada penerima.',
                };
                $jawabanForm = is_array($implementation->application->jawaban_form) ? $implementation->application->jawaban_form : [];
            @endphp

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Left Column: Penerima & Persetujuan Manajer -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">
                            Penerima & Alokasi Bantuan
                        </h3>

                        <dl class="space-y-3 text-xs">
                            <div>
                                <dt class="text-slate-400 font-medium">Program</dt>
                                <dd class="font-bold text-emerald-700 text-sm mt-0.5">
                                    {{ $implementation->application->program->nama }}
                                    <span class="text-[10px] uppercase font-bold px-2 py-0.5 rounded-full {{ $implementation->application->program->jenis === 'kegiatan' ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-emerald-50 text-emerald-700 border border-emerald-200' }}">
                                        {{ $implementation->application->program->jenis }}
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-slate-400 font-medium">{{ $isBeasiswaImpl ? 'Nama Pemohon (Orang Tua / Wali)' : 'Nama Penerima' }}</dt>
                                <dd class="font-bold text-slate-800 text-sm mt-0.5">{{ $implementation->application->nama_pemohon }}</dd>
                            </div>
                            @if ($isBeasiswaImpl && !empty($jawabanForm['nama_anak']))
                                <div>
                                    <dt class="text-slate-400 font-medium">Anak Asuh &amp; Sekolah</dt>
                                    <dd class="font-bold text-slate-800 text-sm mt-0.5">
                                        {{ $jawabanForm['nama_anak'] }}
                                        @if (!empty($jawabanForm['sekolah']))
                                            <span class="block text-xs font-normal text-slate-500 mt-0.5">{{ $jawabanForm['sekolah'] }}</span>
                                        @endif
                                    </dd>
                                </div>
                            @elseif ($progSlug === 'sinergi-sponsorship' && (!empty($jawabanForm['nama_lembaga']) || !empty($jawabanForm['nama_kegiatan'])))
                                <div>
                                    <dt class="text-slate-400 font-medium">Lembaga &amp; Nama Kegiatan</dt>
                                    <dd class="font-bold text-slate-800 text-sm mt-0.5">
                                        {{ $jawabanForm['nama_kegiatan'] ?? '-' }}
                                        @if (!empty($jawabanForm['nama_lembaga']))
                                            <span class="block text-xs font-normal text-slate-500 mt-0.5">{{ $jawabanForm['nama_lembaga'] }}</span>
                                        @endif
                                    </dd>
                                </div>
                            @endif
                            <div>
                                <dt class="text-slate-400 font-medium">Alamat</dt>
                                <dd class="text-slate-700 mt-0.5 leading-relaxed">
                                    {{ $implementation->application->alamat }}, Kel. {{ $implementation->application->kelurahan }}, Kec. {{ $implementation->application->kecamatan }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-slate-400 font-medium">Nomor WhatsApp / HP</dt>
                                <dd class="font-semibold text-slate-800 mt-0.5">
                                    <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $implementation->application->no_hp)) }}" target="_blank" class="text-emerald-600 hover:underline">
                                        {{ $implementation->application->no_hp }}
                                    </a>
                                </dd>
                            </div>
                            <div class="p-3 bg-slate-50 rounded-xl border border-slate-100 space-y-2">
                                <div>
                                    <dt class="text-slate-500 font-medium">Jadwal Rencana</dt>
                                    <dd class="font-bold text-slate-800">
                                        {{ $implementation->jadwal_pelaksanaan ? $implementation->jadwal_pelaksanaan->format('d/m/Y') : '-' }}
                                    </dd>
                                </div>
                                <div>
                                    <dt class="text-slate-500 font-medium">Nilai Rencana (Disetujui Manajer)</dt>
                                    <dd class="font-bold text-emerald-700 text-base">
                                        {{ $implementation->nilai_rencana ? 'Rp ' . number_format($implementation->nilai_rencana, 0, ',', '.') : '-' }}
                                    </dd>
                                </div>
                                @if ($skemaLabel)
                                    <div>
                                        <dt class="text-slate-500 font-medium">Skema / Bentuk Bantuan</dt>
                                        <dd class="mt-0.5">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-teal-50 text-teal-800 border border-teal-200">
                                                {{ $skemaLabel }}
                                            </span>
                                        </dd>
                                    </div>
                                @endif
                                @if ($implementation->application->approval)
                                    <div>
                                        <dt class="text-slate-500 font-medium">Alasan/Catatan Persetujuan Manajer</dt>
                                        <dd class="text-slate-700 italic">"{{ $implementation->application->approval->alasan }}"</dd>
                                    </div>
                                @endif
                            </div>
                        </dl>
                    </div>

                    <!-- Petugas Pelaksana -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-3 border-b border-slate-100 pb-2">
                            Penugasan Lapangan
                        </h3>
                        <div class="space-y-2 text-xs">
                            <div class="flex justify-between items-center">
                                <span class="text-slate-400">Petugas Ditugaskan:</span>
                                <span class="font-bold text-slate-800">{{ $implementation->officer?->name ?? 'Belum ditentukan' }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-slate-400">Tanggal Mulai:</span>
                                <span class="font-semibold text-slate-700">{{ $implementation->tanggal_mulai ? $implementation->tanggal_mulai->format('d/m/Y') : '-' }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-slate-400">Tanggal Selesai:</span>
                                <span class="font-semibold text-slate-700">{{ $implementation->tanggal_selesai ? $implementation->tanggal_selesai->format('d/m/Y') : '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Implementation Actions & Documents -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- State 1: Menunggu Jadwal -> Button to Start -->
                    @if ($implementation->status === 'menunggu_jadwal')
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8 text-center space-y-4">
                            <div class="w-16 h-16 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center mx-auto">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-bold text-slate-800">Mulai Pelaksanaan Bantuan</h3>
                            <p class="text-xs text-slate-500 max-w-md mx-auto">
                                Permohonan ini telah disetujui Manajer dan siap disalurkan. Tekan tombol di bawah untuk memulai tahap pelaksanaan di lapangan.
                            </p>
                            <form action="{{ route('tim.implementations.start', $implementation->id) }}" method="POST">
                                @csrf
                                <button type="submit" onclick="return confirm('Mulai pelaksanaan penyaluran bantuan ini sekarang?')"
                                        class="px-8 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs uppercase tracking-wider shadow-sm transition">
                                    Mulai Pelaksanaan Sekarang
                                </button>
                            </form>
                        </div>
                    @endif

                    <!-- State 2: Dilaksanakan -> Evidence Upload & Finish Form -->
                    @if ($implementation->status === 'dilaksanakan')

                        @php
                            $isKegiatan = $implementation->application->program->jenis === 'kegiatan';
                            $hasFotoSesudah = $implementation->documents->where('jenis', 'foto_sesudah')->isNotEmpty();
                            $hasTandaTerima = $implementation->documents->where('jenis', 'tanda_terima')->isNotEmpty();
                            $canFinish = $isKegiatan || ($hasFotoSesudah && $hasTandaTerima);
                        @endphp

                        <!-- Mandatory Evidence Checklist Box -->
                        <div class="bg-white rounded-2xl border {{ $canFinish ? 'border-emerald-200 bg-emerald-50/30' : 'border-amber-200 bg-amber-50/30' }} p-5 shadow-sm">
                            <h4 class="text-xs font-bold uppercase tracking-wider mb-2 {{ $canFinish ? 'text-emerald-800' : 'text-amber-800' }}">
                                Syarat Kelengkapan Bukti Sebelum Ditandai Selesai:
                            </h4>

                            @if ($isKegiatan)
                                <div class="flex items-center text-xs text-emerald-800 font-semibold">
                                    <svg class="w-4 h-4 mr-2 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                    Program berjenis kegiatan: tidak diwajibkan foto sesudah & tanda terima fisik barang.
                                </div>
                            @else
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                    <div class="flex items-center p-2.5 rounded-xl border {{ $hasFotoSesudah ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-slate-50 border-slate-200 text-slate-600' }}">
                                        @if ($hasFotoSesudah)
                                            <svg class="w-4 h-4 mr-2 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="font-bold">Minimal 1 Foto Sesudah (Terpenuhi)</span>
                                        @else
                                            <span class="w-4 h-4 mr-2 rounded-full border-2 border-amber-500 shrink-0"></span>
                                            <span>Minimal 1 Foto Sesudah (Wajib)</span>
                                        @endif
                                    </div>

                                    <div class="flex items-center p-2.5 rounded-xl border {{ $hasTandaTerima ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-slate-50 border-slate-200 text-slate-600' }}">
                                        @if ($hasTandaTerima)
                                            <svg class="w-4 h-4 mr-2 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                            </svg>
                                            <span class="font-bold">Minimal 1 Tanda Terima (Terpenuhi)</span>
                                        @else
                                            <span class="w-4 h-4 mr-2 rounded-full border-2 border-amber-500 shrink-0"></span>
                                            <span>Minimal 1 Tanda Terima (Wajib)</span>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>

                        <!-- Upload Evidence Document Form -->
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                            <h4 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-1">
                                Unggah Bukti Penyaluran Bantuan
                            </h4>
                            <p class="text-xs text-slate-500 mb-4">
                                Unggah foto sesudah pelaksanaan dan tanda terima fisik/kwitansi penyaluran bantuan.
                            </p>

                            <form action="{{ route('tim.implementations.upload_document', $implementation->id) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                                @csrf
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div>
                                        <label for="jenis" class="block text-[11px] font-bold text-slate-600 uppercase mb-1">
                                            Jenis Bukti <span class="text-rose-500">*</span>
                                        </label>
                                        <select id="jenis" name="jenis" required class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                                            <option value="">-- Pilih Jenis --</option>
                                            <option value="foto_sesudah">Foto Sesudah (Wajib)</option>
                                            <option value="tanda_terima">Tanda Terima (Wajib)</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label for="file_dokumen" class="block text-[11px] font-bold text-slate-600 uppercase mb-1">
                                            Pilih Berkas (Foto/PDF) <span class="text-rose-500">*</span>
                                        </label>
                                        <input type="file" id="file_dokumen" name="file_dokumen" required
                                               class="block w-full text-xs text-slate-500 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                                    </div>
                                    <div>
                                        <label for="keterangan" class="block text-[11px] font-bold text-slate-600 uppercase mb-1">
                                            Keterangan Singkat
                                        </label>
                                        <input type="text" id="keterangan" name="keterangan" placeholder="{{ $keteranganPlaceholder }}"
                                               class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                                    </div>
                                </div>
                                <div class="flex justify-end">
                                    <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs shadow-sm transition">
                                        Unggah Dokumen Bukti
                                    </button>
                                </div>
                            </form>
                        </div>

                    @endif

                    <!-- Uploaded Documents Archive (visible on all active/finished states) -->
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
                        <div class="flex justify-between items-center border-b border-slate-100 pb-3">
                            <h4 class="text-sm font-bold text-slate-800 uppercase tracking-wider">
                                Berkas & Dokumen Bukti Penyaluran ({{ $implementation->documents->count() }})
                            </h4>
                        </div>

                        @if ($implementation->documents->isEmpty())
                            <p class="text-xs text-slate-400 italic py-4 text-center">Belum ada dokumen bukti yang diunggah.</p>
                        @else
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                @foreach ($implementation->documents as $doc)
                                    <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 flex items-start justify-between space-x-3 shadow-xs">
                                        <div class="space-y-1">
                                            <span class="inline-block px-2 py-0.5 rounded-md text-[10px] font-bold uppercase
                                                {{ $doc->jenis === 'foto_sesudah' ? 'bg-emerald-100 text-emerald-800' : ($doc->jenis === 'tanda_terima' ? 'bg-blue-100 text-blue-800' : 'bg-slate-200 text-slate-700') }}">
                                                {{ str_replace('_', ' ', $doc->jenis) }}
                                            </span>
                                            <p class="text-xs font-semibold text-slate-800 line-clamp-1">
                                                {{ $doc->keterangan ?: 'Dokumen ' . $doc->jenis }}
                                            </p>
                                            <p class="text-[10px] text-slate-400">
                                                Diunggah oleh {{ $doc->uploader?->name ?? 'Petugas' }} • {{ $doc->created_at->format('d/m/Y H:i') }}
                                            </p>
                                        </div>
                                        <div class="flex items-center space-x-2 shrink-0">
                                            <button type="button"
                                                    onclick="openFilePreview('{{ route('implementations.document.stream', $doc->id) }}', '{{ addslashes(str_replace('_', ' ', $doc->jenis)) }}', '{{ addslashes($doc->nama_asli) }} ({{ $doc->ukuran_kb }} KB)', '{{ $doc->mime_type ?? (str_ends_with(strtolower($doc->file_path), '.pdf') ? 'application/pdf' : 'image/jpeg') }}')"
                                                    class="p-1.5 rounded-lg bg-white border border-slate-200 text-slate-600 hover:text-emerald-600 transition cursor-pointer" title="Lihat Berkas">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </button>
                                            @if ($implementation->status === 'dilaksanakan')
                                                <form action="{{ route('tim.implementations.delete_document', $doc->id) }}" method="POST"
                                                      onsubmit="return confirm('Hapus berkas bukti ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="p-1.5 rounded-lg bg-white border border-slate-200 text-slate-400 hover:text-rose-600 transition" title="Hapus Dokumen">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Finalization Form when status == 'dilaksanakan' -->
                    @if ($implementation->status === 'dilaksanakan')
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6">
                            <h4 class="text-base font-bold text-slate-800">
                                Selesaikan Pelaksanaan Bantuan
                            </h4>
                            <p class="text-xs text-slate-500">
                                Pastikan bukti fisik telah lengkap. Setelah ditandai selesai, status pengajuan mustahik akan otomatis menjadi <strong>Selesai</strong> dan tanggal selesai terisi.
                            </p>

                            <form action="{{ route('tim.implementations.finish', $implementation->id) }}" method="POST" class="space-y-4">
                                @csrf

                                <div>
                                    <label for="nilai_realisasi" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                        Nilai Realisasi Bantuan (Rp)
                                    </label>
                                    <x-rupiah-input
                                        name="nilai_realisasi"
                                        id="nilai_realisasi"
                                        :value="old('nilai_realisasi', $implementation->nilai_rencana)"
                                        placeholder="Contoh: 15.000.000"
                                        wrapperClass="w-full sm:w-1/2"
                                        inputClass="text-sm rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2"
                                    />
                                    <p class="text-[11px] text-slate-400 mt-1">
                                        {{ $realisasiHelper }}
                                    </p>
                                </div>

                                <div>
                                    <label for="laporan" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                        Laporan Akhir Pelaksanaan <span class="text-rose-500">*</span>
                                    </label>
                                    <textarea id="laporan" name="laporan" rows="4" required
                                              placeholder="Jelaskan ringkasan penyerahan bantuan, pihak-pihak yang menyaksikan, kendala jika ada, dan konfirmasi mustahik..."
                                              class="w-full text-sm rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">{{ old('laporan', $implementation->laporan) }}</textarea>
                                </div>

                                <div class="pt-4 border-t border-slate-100 flex items-center justify-end">
                                    <button type="submit"
                                            onclick="return confirm('Apakah Anda yakin ingin menyelesaikan pelaksanaan bantuan ini? Status pengajuan akan ditutup selesai.')"
                                            class="px-8 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs uppercase tracking-wider shadow-sm transition">
                                        Tandai Selesai Pelaksanaan
                                    </button>
                                </div>
                            </form>
                        </div>
                    @endif

                    <!-- State 3: Selesai Summary -->
                    @if ($implementation->status === 'selesai')
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-5">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                                <div>
                                    <h4 class="text-lg font-bold text-slate-800">
                                        Laporan Penyaluran Bantuan Tuntas
                                    </h4>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        Diselesaikan oleh <strong>{{ $implementation->officer?->name }}</strong> pada {{ $implementation->tanggal_selesai ? $implementation->tanggal_selesai->format('d/m/Y') : '-' }}
                                    </p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200 uppercase tracking-wider">
                                    Tuntas
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                                    <span class="text-xs text-slate-400 font-medium">Nilai Realisasi</span>
                                    <p class="text-xl font-black text-emerald-700 mt-1">
                                        {{ $implementation->nilai_realisasi ? 'Rp ' . number_format($implementation->nilai_realisasi, 0, ',', '.') : '-' }}
                                    </p>
                                </div>
                                <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                                    <span class="text-xs text-slate-400 font-medium">Tanggal Selesai Pengajuan</span>
                                    <p class="text-base font-bold text-slate-800 mt-1">
                                        {{ $implementation->application->tanggal_selesai ? $implementation->application->tanggal_selesai->format('d/m/Y') : '-' }}
                                    </p>
                                </div>
                            </div>

                            <div>
                                <h5 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Laporan Akhir Petugas</h5>
                                <div class="p-4 bg-slate-50 rounded-xl text-slate-800 text-sm leading-relaxed border border-slate-100 whitespace-pre-line">
                                    {{ $implementation->laporan ?: 'Tidak ada teks laporan tambahan.' }}
                                </div>
                            </div>
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
