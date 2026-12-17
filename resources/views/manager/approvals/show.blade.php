<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <a href="{{ route('manager.approvals.index') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700 flex items-center mb-1">
                    &larr; Kembali ke Daftar Persetujuan
                </a>
                <h2 class="font-bold text-xl text-slate-900 leading-tight flex items-center space-x-2">
                    <span>Keputusan Manajer:</span>
                    <span class="font-mono text-emerald-800">{{ $application->nomor_pengajuan }}</span>
                </h2>
            </div>
            <div>
                @php
                    $badgeClasses = match($application->status) {
                        'menunggu_keputusan' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                        'disetujui' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                        'ditolak' => 'bg-rose-100 text-rose-800 border-rose-300',
                        'terverifikasi' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                        'disurvei' => 'bg-purple-100 text-purple-800 border-purple-200',
                        default => 'bg-slate-100 text-slate-700 border-slate-200',
                    };
                @endphp
                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold uppercase border {{ $badgeClasses }}">
                    Status: {{ str_replace('_', ' ', $application->status) }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-8" x-data="{
        previewModal: false,
        previewUrl: '',
        previewTitle: '',
        previewSubtitle: '',
        previewType: 'image',
        openPreview(url, title, subtitle, mime) {
            this.previewUrl = url;
            this.previewTitle = title;
            this.previewSubtitle = subtitle;
            if (mime && (mime.startsWith('image/') || mime === 'image')) {
                this.previewType = 'image';
            } else if (mime === 'application/pdf' || mime === 'pdf') {
                this.previewType = 'pdf';
            } else {
                this.previewType = 'other';
            }
            this.previewModal = true;
        }
    }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Flash Message Alerts -->
            @if (session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center space-x-2">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center space-x-2">
                    <svg class="w-5 h-5 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Duplicate Data Warning Alert -->
            @include('partials.duplicate-alert')

            <!-- Segregation of Duties Conflict Alert -->
            @php
                $isConflict = $application->diperiksa_oleh && $application->diperiksa_oleh === Auth::id();
            @endphp
            @if ($isConflict)
                <div class="p-5 rounded-2xl bg-rose-50 border-2 border-rose-300 text-rose-900 shadow-sm">
                    <div class="flex items-start space-x-3">
                        <svg class="w-6 h-6 text-rose-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <span class="font-bold text-sm block">Pelanggaran Pemisahan Tugas (Segregation of Duties)!</span>
                            <p class="text-xs sm:text-sm mt-1 leading-relaxed">
                                Anda tercatat sebagai staf yang <strong>memeriksa berkas</strong> pada permohonan ini.
                                Sesuai prinsip Good Governance LAZ GSC, staf yang sama <strong>dilarang keras mengambil keputusan persetujuan</strong> atas permohonan yang diverifikasinya sendiri.
                                Keputusan harus diambil oleh manajer lain.
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Previous Approval / Decision Card if already decided -->
            @if ($application->approval)
                <div class="p-6 rounded-2xl border-2 {{ $application->approval->keputusan === 'disetujui' ? 'border-emerald-300 bg-emerald-50/50' : 'border-rose-300 bg-rose-50/50' }} shadow-sm">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-sm font-bold uppercase tracking-wider {{ $application->approval->keputusan === 'disetujui' ? 'text-emerald-800' : 'text-rose-800' }}">
                            Keputusan: {{ $application->approval->keputusan }}
                        </span>
                        <span class="text-xs text-slate-500">
                            Diputuskan: {{ $application->approval->decided_at->translatedFormat('d F Y H:i') }} WIB
                        </span>
                    </div>
                    <div class="space-y-2 text-xs sm:text-sm text-slate-800">
                        <p><strong>Manajer:</strong> {{ $application->approval->manager->name }}</p>
                        @if ($application->approval->skema_bantuan)
                            @php
                                $skemaKey = $application->approval->skema_bantuan;
                                $skemaConfig = match ($skemaKey) {
                                    'lanjutan' => ['label' => 'Anak Asuh Lanjutan (Rutin)', 'class' => 'bg-emerald-100 text-emerald-800'],
                                    'insidental' => ['label' => 'Anak Asuh Insidental (Sekali Selesai)', 'class' => 'bg-blue-100 text-blue-800'],
                                    'sponsorship' => ['label' => 'Sponsorship (Dukungan Dana)', 'class' => 'bg-teal-100 text-teal-800'],
                                    'sinergi' => ['label' => 'Sinergi Kolaborasi Program', 'class' => 'bg-indigo-100 text-indigo-800'],
                                    'fasilitas' => ['label' => 'Dukungan Fasilitas / Non-Dana', 'class' => 'bg-amber-100 text-amber-800'],
                                    default => ['label' => ucfirst($skemaKey), 'class' => 'bg-slate-100 text-slate-800'],
                                };
                            @endphp
                            <p><strong>Bentuk Dukungan / Skema:</strong> 
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $skemaConfig['class'] }}">
                                    {{ $skemaConfig['label'] }}
                                </span>
                            </p>
                        @endif
                        @if ($application->approval->nilai_disetujui)
                            <p><strong>Nilai Bantuan Disetujui:</strong> Rp {{ number_format($application->approval->nilai_disetujui, 0, ',', '.') }}</p>
                        @endif
                        <p><strong>Alasan / Dasar Pertimbangan:</strong> {{ $application->approval->alasan }}</p>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Left 2 Cols: Details & Documents -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Applicant Summary -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6">
                        <h3 class="font-bold text-slate-900 text-sm border-b border-slate-100 pb-3 mb-4">
                            Ringkasan Permohonan
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div>
                                <span class="text-slate-400 block">Nama Pemohon</span>
                                <span class="font-bold text-slate-800 text-sm">{{ $application->nama_pemohon }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block">Program Bantuan</span>
                                <span class="font-bold text-emerald-700 text-sm">{{ $application->program->nama }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block">NIK / KK</span>
                                <span class="font-mono font-bold text-slate-800">{{ $application->nik }} / {{ $application->no_kk ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block">No. HP / WA</span>
                                <span class="font-mono font-bold text-slate-800">{{ $application->no_hp }}</span>
                            </div>
                            <div class="sm:col-span-2">
                                <span class="text-slate-400 block">Alamat</span>
                                <span class="font-medium text-slate-800 leading-relaxed">{{ $application->alamat }}</span>
                            </div>
                        </div>

                        <!-- Dynamic Answers -->
                        @if (! empty($application->jawaban_form))
                            <div class="mt-4 pt-4 border-t border-slate-100">
                                <span class="font-bold text-xs text-slate-700 block mb-2">Kebutuhan Spesifik Program:</span>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                    @foreach ($application->jawaban_form as $k => $v)
                                        <div>
                                            <span class="text-slate-400 block capitalize">{{ str_replace('_', ' ', $k) }}</span>
                                            <span class="font-bold text-slate-800">
                                                {{ is_array($v) ? implode(', ', $v) : ($v ?: '-') }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Documents Overview -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6">
                        <h3 class="font-bold text-slate-900 text-sm border-b border-slate-100 pb-3 mb-4">
                            Dokumen & Bukti Persyaratan
                        </h3>
                        <div class="divide-y divide-slate-100">
                            @foreach ($application->documents as $doc)
                                <div class="py-3 flex items-center justify-between text-xs">
                                    <div>
                                        <span class="font-bold text-slate-800 block">{{ $doc->jenis_dokumen }}</span>
                                        <span class="text-slate-500 font-mono">{{ $doc->nama_asli }} ({{ $doc->ukuran_kb }} KB)</span>
                                    </div>
                                    <div class="flex items-center space-x-3">
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold {{ $doc->status === 'lengkap' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                            {{ $doc->status }}
                                        </span>
                                        <button type="button"
                                                @click="openPreview('{{ route('documents.stream', $doc->id) }}', '{{ addslashes($doc->jenis_dokumen) }}', '{{ addslashes($doc->nama_asli) }} ({{ $doc->ukuran_kb }} KB)', '{{ $doc->mime_type }}')"
                                                class="text-xs font-semibold text-emerald-600 hover:text-emerald-700 underline cursor-pointer">
                                            Lihat File
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Survey Report / Status if available -->
                    @if ($application->survey)
                        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                                <h3 class="font-bold text-slate-900 text-sm">
                                    Hasil Survei Lapangan
                                </h3>
                                @php
                                    $surveyBadge = match($application->survey->status) {
                                        'selesai' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                        'dijadwalkan' => 'bg-amber-100 text-amber-800 border-amber-200',
                                        'dibatalkan' => 'bg-rose-100 text-rose-800 border-rose-200',
                                        default => 'bg-slate-100 text-slate-700 border-slate-200',
                                    };
                                @endphp
                                <span class="px-2.5 py-0.5 rounded text-[11px] font-semibold border {{ $surveyBadge }}">
                                    Survei {{ ucfirst($application->survey->status) }}
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs mb-4">
                                <div>
                                    <span class="text-slate-400 block">Petugas Survei</span>
                                    <span class="font-bold text-slate-800">{{ $application->survey->officer->name ?? '-' }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block">Jadwal / Tanggal Pelaksanaan</span>
                                    <span class="font-bold text-slate-800">
                                        {{ $application->survey->tanggal_survei ? date('d/m/Y', strtotime($application->survey->tanggal_survei)) : date('d/m/Y H:i', strtotime($application->survey->jadwal_survei)) }}
                                    </span>
                                </div>

                                @if ($application->survey->status === 'selesai')
                                    <div>
                                        <span class="text-slate-400 block">Rekomendasi Petugas</span>
                                        @php
                                            $rekomendasiBadge = match($application->survey->rekomendasi) {
                                                'layak' => 'text-emerald-700 font-bold',
                                                'tidak_layak' => 'text-rose-700 font-bold',
                                                'perlu_pertimbangan' => 'text-amber-700 font-bold',
                                                default => 'text-slate-700 font-medium',
                                            };
                                        @endphp
                                        <span class="capitalize {{ $rekomendasiBadge }}">
                                            {{ str_replace('_', ' ', $application->survey->rekomendasi) }}
                                        </span>
                                    </div>
                                    <div>
                                        <span class="text-slate-400 block">Skor Kelayakan</span>
                                        <span class="font-extrabold text-slate-900 text-sm">
                                            {{ $application->survey->skor_kelayakan }} <span class="text-xs font-normal text-slate-400">/ 100</span>
                                        </span>
                                    </div>
                                @endif
                            </div>

                            @if ($application->survey->status === 'selesai')
                                @if ($application->survey->hasil)
                                    <div class="mb-4">
                                        <span class="text-slate-400 block text-xs mb-1">Hasil Observasi Lapangan:</span>
                                        <div class="bg-slate-50 rounded-xl p-3 text-xs text-slate-700 whitespace-pre-line border border-slate-200/70">
                                            {{ $application->survey->hasil }}
                                        </div>
                                    </div>
                                @endif

                                @if ($application->survey->catatan)
                                    <div class="mb-4 text-xs text-slate-600">
                                        <span class="text-slate-400 block mb-0.5">Catatan Tambahan:</span>
                                        <p>{{ $application->survey->catatan }}</p>
                                    </div>
                                @endif

                                @if ($application->survey->photos && $application->survey->photos->count() > 0)
                                    <div>
                                        <span class="text-slate-400 block text-xs mb-2">Foto Dokumentasi Survei:</span>
                                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                            @foreach ($application->survey->photos as $photo)
                                                <div class="rounded-xl overflow-hidden border border-slate-200 group bg-slate-50">
                                                    <button type="button"
                                                            onclick="openFilePreview('{{ Storage::url($photo->file_path) }}', 'Foto Dokumentasi Survei', '{{ addslashes($photo->keterangan ?? '') }}', 'image/jpeg')"
                                                            class="w-full block text-left cursor-pointer focus:outline-hidden">
                                                        <img src="{{ Storage::url($photo->file_path) }}" alt="Foto Survei" class="w-full h-28 object-cover group-hover:scale-105 transition-transform duration-200">
                                                    </button>
                                                    @if ($photo->keterangan)
                                                        <p class="text-[10px] text-slate-500 p-1.5 truncate">{{ $photo->keterangan }}</p>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @else
                                <div class="p-3 bg-amber-50 rounded-xl border border-amber-200/80 text-xs text-amber-800">
                                    Survei lapangan telah dijadwalkan kepada petugas. Laporan dan skor kelayakan akan tampil di sini setelah petugas menyelesaikan survei di lapangan.
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Right Col: Decision Action Forms -->
                <div class="space-y-6">
                    @php
                        $progSlug = $application->program?->slug ?? '';
                        $isRumahSholeh = $application->program && (
                            $progSlug === 'rumah-sholeh' ||
                            $application->program->kode === 'RSH' ||
                            $application->program->jenis === 'kegiatan' ||
                            str_contains(strtolower($application->program->nama), 'rumah sholeh')
                        );
                        $isRumahSinggah = $application->program && (
                            $progSlug === 'rumah-singgah' ||
                            $application->program->kode === 'RSG' ||
                            str_contains(strtolower($application->program->nama), 'rumah singgah')
                        );
                        $isSinergiSponsorship = $application->program && (
                            $progSlug === 'sinergi-sponsorship' ||
                            $application->program->kode === 'SSP' ||
                            str_contains(strtolower($application->program->nama), 'sponsorship') ||
                            str_contains(strtolower($application->program->nama), 'sinergi')
                        );

                        $isBenahRumah = $application->program && (
                            $progSlug === 'benah-rumah' ||
                            $application->program->kode === 'BNR' ||
                            str_contains(strtolower($application->program->nama), 'benah rumah')
                        );
                        $isBeasiswaCard = $application->program && (
                            $progSlug === 'beasiswa-anak-asuh' ||
                            $application->program->kode === 'BAA' ||
                            str_contains(strtolower($application->program->nama), 'anak asuh')
                        );
                        $isAmbulans = $application->program && (
                            $progSlug === 'layanan-ambulans' ||
                            $application->program->kode === 'AMB' ||
                            str_contains(strtolower($application->program->nama), 'ambulans')
                        );

                        if ($isRumahSholeh) {
                            $approveTitle = 'Setujui Pendaftaran Kegiatan';
                            $approveSubtitle = 'Konfirmasi penerimaan peserta kegiatan Rumah Sholeh.';
                            $approveLabel = 'Catatan / Keterangan Persetujuan';
                            $approvePlaceholder = 'Contoh: Pendaftaran diterima, peserta dijadwalkan bergabung pada kelas pekan ini...';
                            $approveBtn = 'Terima Pendaftaran';
                            $approveConfirm = 'Apakah Anda yakin menerima pendaftaran kegiatan Rumah Sholeh ini?';
                            $rejectTitle = 'Tolak Pendaftaran Kegiatan';
                            $rejectSubtitle = 'Penolakan pendaftaran peserta dengan alasan wajib.';
                            $rejectPlaceholder = 'Contoh: Kuota kelas sudah penuh atau jadwal kegiatan belum tersedia...';
                            $rejectBtn = 'Tolak Pendaftaran';
                            $rejectConfirm = 'Apakah Anda yakin menolak pendaftaran kegiatan ini?';
                        } elseif ($isRumahSinggah) {
                            $approveTitle = 'Setujui Permohonan Singgah';
                            $approveSubtitle = 'Pengesahan izin transit/singgah pasien di Rumah Singgah GSC.';
                            $approveLabel = 'Catatan / Dasar Persetujuan';
                            $approvePlaceholder = 'Contoh: Data rujukan lengkap, kamar transit tersedia sesuai jadwal check-in...';
                            $approveBtn = 'Setujui Permohonan Singgah';
                            $approveConfirm = 'Apakah Anda yakin menyetujui permohonan Rumah Singgah ini?';
                            $rejectTitle = 'Tolak Permohonan Singgah';
                            $rejectSubtitle = 'Penolakan permohonan singgah dengan alasan wajib.';
                            $rejectPlaceholder = 'Contoh: Kamar penuh pada tanggal rencana masuk atau berkas rujukan belum sesuai...';
                            $rejectBtn = 'Tolak Permohonan';
                            $rejectConfirm = 'Apakah Anda yakin menolak permohonan Rumah Singgah ini?';
                        } elseif ($isBenahRumah) {
                            $approveTitle = 'Setujui Bantuan Benah Rumah';
                            $approveSubtitle = 'Pengesahan persetujuan renovasi rumah tidak layak huni (RTLH).';
                            $approveLabel = 'Alasan / Dasar Pertimbangan Persetujuan';
                            $approvePlaceholder = 'Contoh: Hasil survei layak, kondisi atap dan dinding perlu segera direnovasi...';
                            $approveBtn = 'Setujui Benah Rumah';
                            $approveConfirm = 'Apakah Anda yakin menyetujui bantuan Benah Rumah ini?';
                            $rejectTitle = 'Tolak Bantuan Benah Rumah';
                            $rejectSubtitle = 'Penolakan permohonan renovasi rumah dengan alasan wajib.';
                            $rejectPlaceholder = 'Contoh: Kondisi rumah masih layak huni atau kepemilikan lahan belum sesuai syarat...';
                            $rejectBtn = 'Tolak Permohonan';
                            $rejectConfirm = 'Apakah Anda yakin menolak permohonan Benah Rumah ini?';
                        } elseif ($isBeasiswaCard) {
                            $approveTitle = 'Setujui Beasiswa Anak Asuh';
                            $approveSubtitle = 'Pengesahan skema dan bantuan pendidikan untuk anak asuh.';
                            $approveLabel = 'Alasan / Dasar Pertimbangan Persetujuan';
                            $approvePlaceholder = 'Contoh: Layak dibantu sesuai hasil survei ekonomi keluarga dan tunggakan sekolah...';
                            $approveBtn = 'Setujui Beasiswa';
                            $approveConfirm = 'Apakah Anda yakin menyetujui permohonan Beasiswa Anak Asuh ini?';
                            $rejectTitle = 'Tolak Beasiswa Anak Asuh';
                            $rejectSubtitle = 'Penolakan permohonan beasiswa dengan alasan wajib.';
                            $rejectPlaceholder = 'Contoh: Tidak memenuhi kriteria ekonomi mustahik atau sudah menerima beasiswa serupa...';
                            $rejectBtn = 'Tolak Permohonan';
                            $rejectConfirm = 'Apakah Anda yakin menolak permohonan Beasiswa Anak Asuh ini?';
                        } elseif ($isAmbulans) {
                            $approveTitle = 'Setujui Layanan Ambulans';
                            $approveSubtitle = 'Pengesahan permintaan armada ambulans kemanusiaan LAZ GSC.';
                            $approveLabel = 'Catatan / Dasar Persetujuan';
                            $approvePlaceholder = 'Contoh: Armada dan sopir tersedia sesuai jadwal penjemputan/pengantaran pasien...';
                            $approveBtn = 'Setujui Layanan Ambulans';
                            $approveConfirm = 'Apakah Anda yakin menyetujui permintaan Layanan Ambulans ini?';
                            $rejectTitle = 'Tolak Layanan Ambulans';
                            $rejectSubtitle = 'Penolakan permintaan layanan ambulans dengan alasan wajib.';
                            $rejectPlaceholder = 'Contoh: Seluruh armada sedang bertugas pada jadwal tersebut atau di luar jangkauan...';
                            $rejectBtn = 'Tolak Permohonan';
                            $rejectConfirm = 'Apakah Anda yakin menolak permintaan Layanan Ambulans ini?';
                        } elseif ($isSinergiSponsorship) {
                            $approveTitle = 'Setujui Proposal Kemitraan';
                            $approveSubtitle = 'Pengesahan keputusan sponsorship, sinergi, atau dukungan fasilitas.';
                            $approveLabel = 'Alasan / Dasar Pertimbangan Persetujuan';
                            $approvePlaceholder = 'Jelaskan alasan dan kesepakatan kemitraan/sponsorship yang disetujui...';
                            $approveBtn = 'Tetapkan Persetujuan';
                            $approveConfirm = 'Apakah Anda yakin menyetujui proposal kemitraan ini?';
                            $rejectTitle = 'Tolak Proposal Kemitraan';
                            $rejectSubtitle = 'Penolakan proposal kemitraan dengan alasan wajib.';
                            $rejectPlaceholder = 'Tuliskan alasan penolakan proposal secara jelas dan objektif...';
                            $rejectBtn = 'Tetapkan Penolakan';
                            $rejectConfirm = 'Apakah Anda yakin menolak proposal kemitraan ini?';
                        } else {
                            $approveTitle = 'Setujui Permohonan Bantuan';
                            $approveSubtitle = 'Pengesahan persetujuan bantuan untuk mustahik.';
                            $approveLabel = 'Alasan / Dasar Pertimbangan Persetujuan';
                            $approvePlaceholder = 'Jelaskan alasan dan dasar kelayakan permohonan disetujui...';
                            $approveBtn = 'Tetapkan Persetujuan';
                            $approveConfirm = 'Apakah Anda yakin menyetujui permohonan bantuan ini?';
                            $rejectTitle = 'Tolak Permohonan Bantuan';
                            $rejectSubtitle = 'Penolakan permohonan dengan alasan wajib.';
                            $rejectPlaceholder = 'Tuliskan alasan penolakan secara jelas dan objektif...';
                            $rejectBtn = 'Tetapkan Penolakan';
                            $rejectConfirm = 'Apakah Anda yakin menolak permohonan bantuan ini?';
                        }
                    @endphp

                    @can('approve', $application)
                        <!-- Approval Form -->
                        <div class="bg-white rounded-2xl border-2 border-emerald-200 shadow-sm p-6">
                            <h3 class="font-bold text-emerald-900 text-sm mb-1 flex items-center">
                                <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center mr-2 text-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </span>
                                {{ $approveTitle }}
                            </h3>
                            <p class="text-[11px] text-slate-500 mb-4">{{ $approveSubtitle }}</p>

                            <form action="{{ route('manager.approvals.approve', $application->id) }}" method="POST" class="space-y-4">
                                @csrf

                                @php
                                    $isBeasiswa = $application->program && (
                                        $application->program->slug === 'beasiswa-anak-asuh' ||
                                        $application->program->kode === 'BAA' ||
                                        str_contains(strtolower($application->program->nama), 'anak asuh')
                                    );

                                    $isNonMonetaryService = $application->program && (
                                        in_array($application->program->slug, ['rumah-singgah', 'layanan-ambulans', 'rumah-sholeh'], true) ||
                                        in_array($application->program->kode, ['RSG', 'AMB', 'RSH'], true) ||
                                        str_contains(strtolower($application->program->nama), 'rumah singgah') ||
                                        str_contains(strtolower($application->program->nama), 'ambulans') ||
                                        str_contains(strtolower($application->program->nama), 'rumah sholeh')
                                    );
                                @endphp

                                @if ($isBeasiswa)
                                    <div class="bg-emerald-50/60 p-3.5 rounded-xl border border-emerald-200">
                                        <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                                            Skema Anak Asuh <span class="text-rose-500">*</span>
                                        </label>
                                        <div class="space-y-2">
                                            <label class="flex items-start p-2.5 rounded-lg border bg-white hover:border-emerald-400 cursor-pointer transition">
                                                <input type="radio" name="skema_bantuan" value="lanjutan" {{ old('skema_bantuan', 'lanjutan') === 'lanjutan' ? 'checked' : '' }} required
                                                       class="text-emerald-600 focus:ring-emerald-500 mt-0.5">
                                                <div class="ml-2.5 text-xs">
                                                    <span class="font-bold text-slate-900 block">Anak Asuh Lanjutan</span>
                                                    <span class="text-[11px] text-slate-500 block leading-tight mt-0.5">
                                                        Bantuan beasiswa rutin / berkala bulanan (anak binaan jangka panjang).
                                                    </span>
                                                </div>
                                            </label>
                                            <label class="flex items-start p-2.5 rounded-lg border bg-white hover:border-blue-400 cursor-pointer transition">
                                                <input type="radio" name="skema_bantuan" value="insidental" {{ old('skema_bantuan') === 'insidental' ? 'checked' : '' }}
                                                       class="text-blue-600 focus:ring-blue-500 mt-0.5">
                                                <div class="ml-2.5 text-xs">
                                                    <span class="font-bold text-slate-900 block">Anak Asuh Insidental</span>
                                                    <span class="text-[11px] text-slate-500 block leading-tight mt-0.5">
                                                        Bantuan darurat satu kali selesai (tunggakan SPP, ujian, tebus ijazah, seragam).
                                                    </span>
                                                </div>
                                            </label>
                                        </div>
                                        @error('skema_bantuan')
                                            <p class="text-[11px] text-rose-600 font-medium mt-1.5">{{ $message }}</p>
                                        @enderror
                                    </div>
                                @elseif ($isSinergiSponsorship)
                                    <div class="bg-teal-50/60 p-3.5 rounded-xl border border-teal-200" x-data="{ bentuk: '{{ old('skema_bantuan', 'sponsorship') }}' }">
                                        <label class="block text-xs font-bold text-slate-800 uppercase tracking-wider mb-2">
                                            Bentuk Keputusan Kemitraan / Output <span class="text-rose-500">*</span>
                                        </label>
                                        <div class="space-y-2">
                                            <label class="flex items-start p-2.5 rounded-lg border bg-white hover:border-teal-400 cursor-pointer transition">
                                                <input type="radio" name="skema_bantuan" value="sponsorship" x-model="bentuk" {{ old('skema_bantuan', 'sponsorship') === 'sponsorship' ? 'checked' : '' }} required
                                                       class="text-teal-600 focus:ring-teal-500 mt-0.5">
                                                <div class="ml-2.5 text-xs">
                                                    <span class="font-bold text-slate-900 block">Sponsorship (Dukungan Dana)</span>
                                                    <span class="text-[11px] text-slate-500 block leading-tight mt-0.5">
                                                        Bantuan dana sponsorship event kegiatan dengan kontraprestasi branding publikasi LAZ GSC. (Wajib isi nominal disetujui).
                                                    </span>
                                                </div>
                                            </label>
                                            <label class="flex items-start p-2.5 rounded-lg border bg-white hover:border-indigo-400 cursor-pointer transition">
                                                <input type="radio" name="skema_bantuan" value="sinergi" x-model="bentuk" {{ old('skema_bantuan') === 'sinergi' ? 'checked' : '' }}
                                                       class="text-indigo-600 focus:ring-indigo-500 mt-0.5">
                                                <div class="ml-2.5 text-xs">
                                                    <span class="font-bold text-slate-900 block">Sinergi Kolaborasi Program</span>
                                                    <span class="text-[11px] text-slate-500 block leading-tight mt-0.5">
                                                        Kemitraan pelaksanaan bersama (co-hosting program) atau kolaborasi aksi sosial kemasyarakatan.
                                                    </span>
                                                </div>
                                            </label>
                                            <label class="flex items-start p-2.5 rounded-lg border bg-white hover:border-amber-400 cursor-pointer transition">
                                                <input type="radio" name="skema_bantuan" value="fasilitas" x-model="bentuk" {{ old('skema_bantuan') === 'fasilitas' ? 'checked' : '' }}
                                                       class="text-amber-600 focus:ring-amber-500 mt-0.5">
                                                <div class="ml-2.5 text-xs">
                                                    <span class="font-bold text-slate-900 block">Dukungan Fasilitas / Non-Dana</span>
                                                    <span class="text-[11px] text-slate-500 block leading-tight mt-0.5">
                                                        Bantuan peminjaman sarana/fasilitas LAZ GSC (contoh: armada ambulans standby, stan acara, relawan pendamping).
                                                    </span>
                                                </div>
                                            </label>
                                        </div>
                                        @error('skema_bantuan')
                                            <p class="text-[11px] text-rose-600 font-medium mt-1.5">{{ $message }}</p>
                                        @enderror
                                    </div>
                                @endif

                                @if (! $isNonMonetaryService)
                                    <div>
                                        <label for="nilai_disetujui" class="block text-xs font-semibold text-slate-700 mb-1">
                                            Nominal Nilai Bantuan Disetujui (Rp)
                                            @if ($isSinergiSponsorship)
                                                <span class="text-[11px] font-normal text-slate-500">(Wajib diisi jika memilih Sponsorship Dana)</span>
                                            @endif
                                        </label>
                                        <x-rupiah-input
                                            name="nilai_disetujui"
                                            id="nilai_disetujui"
                                            :value="old('nilai_disetujui')"
                                            placeholder="Contoh: 5.000.000"
                                            inputClass="text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2"
                                        />
                                        @error('nilai_disetujui')
                                            <p class="text-[11px] text-rose-600 font-medium mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                @endif

                                <div>
                                    <label for="alasan_setuju" class="block text-xs font-semibold text-slate-700 mb-1">
                                        {{ $approveLabel }} <span class="text-rose-500">*</span>
                                    </label>
                                    <textarea id="alasan_setuju" name="alasan" rows="3" required placeholder="{{ $approvePlaceholder }}" class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2 px-3 text-slate-800">{{ old('alasan') }}</textarea>
                                </div>

                                <button type="submit" onclick="return confirm('{{ $approveConfirm }}');" class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm transition">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    {{ $approveBtn }}
                                </button>
                            </form>
                        </div>
                    @else
                        @if ($application->status === 'disurvei' && $application->program->survei_wajib && ! $isConflict)
                            <div class="bg-amber-50 rounded-2xl border border-amber-200 p-5 text-xs text-amber-800">
                                <span class="font-bold block mb-1">Survei Lapangan Sedang Berlangsung</span>
                                <p class="leading-relaxed">
                                    Program ini mewajibkan survei lapangan sebelum bantuan dapat disetujui. Tombol persetujuan akan aktif setelah tim program menyelesaikan penginputan hasil survei. Namun Anda dapat menolak permohonan saat ini jika berkas tidak memenuhi syarat.
                                </p>
                            </div>
                        @endif
                    @endcan

                    @can('reject', $application)
                        <!-- Rejection Form -->
                        <div class="bg-white rounded-2xl border-2 border-rose-200 shadow-sm p-6">
                            <h3 class="font-bold text-rose-900 text-sm mb-1 flex items-center">
                                <span class="w-6 h-6 rounded-full bg-rose-100 text-rose-700 flex items-center justify-center mr-2 text-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </span>
                                {{ $rejectTitle }}
                            </h3>
                            <p class="text-[11px] text-slate-500 mb-4">{{ $rejectSubtitle }}</p>

                            <form action="{{ route('manager.approvals.reject', $application->id) }}" method="POST" class="space-y-4">
                                @csrf
                                <div>
                                    <label for="alasan_tolak" class="block text-xs font-semibold text-slate-700 mb-1">
                                        Alasan Penolakan <span class="text-rose-500">*</span>
                                    </label>
                                    <textarea id="alasan_tolak" name="alasan" rows="3" required placeholder="{{ $rejectPlaceholder }}" class="w-full text-xs rounded-xl border-rose-300 focus:border-rose-500 focus:ring-rose-500 py-2 px-3 text-slate-800">{{ old('alasan') }}</textarea>
                                </div>

                                <button type="submit" onclick="return confirm('{{ $rejectConfirm }}');" class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 shadow-sm transition">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    {{ $rejectBtn }}
                                </button>
                            </form>
                        </div>
                    @else
                        @if (! $isConflict && in_array($application->status, ['disetujui', 'ditolak', 'selesai']))
                            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200 text-slate-600 text-xs text-center">
                                Permohonan ini telah selesai diputuskan dan tidak dapat diubah kembali.
                            </div>
                        @endif
                    @endcan


                    @if (! in_array($application->status, ['selesai', 'dibatalkan']))
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6" x-data="{ openCancel: false }">
                            <button type="button" @click="openCancel = !openCancel" class="w-full py-2 px-3 rounded-xl border border-rose-200 text-rose-700 hover:bg-rose-50 text-xs font-bold flex items-center justify-between transition">
                                <span>Batalkan Permohonan</span>
                                <svg class="w-4 h-4 transition-transform" :class="{'rotate-180': openCancel}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div x-show="openCancel" x-cloak class="mt-3 p-3 bg-rose-50 rounded-xl border border-rose-200 space-y-2">
                                <form action="{{ route('manager.approvals.cancel', $application->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pengajuan ini?');">
                                    @csrf
                                    <label class="block text-[11px] font-bold text-rose-900 mb-1">Alasan Pembatalan Wajib Diisi <span class="text-rose-600">*</span></label>
                                    <textarea name="alasan" rows="2" required placeholder="Tuliskan alasan pembatalan resmi..." class="w-full text-xs rounded-lg border-rose-300 focus:border-rose-500 focus:ring-rose-500 mb-2"></textarea>
                                    <button type="submit" class="w-full py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-lg transition shadow-xs">
                                        Konfirmasi Batalkan Pengajuan
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Modal Popup Pratinjau Dokumen -->
        <div x-show="previewModal" x-cloak
             class="fixed inset-0 z-50 overflow-y-auto"
             aria-labelledby="modal-preview-title" role="dialog" aria-modal="true"
             @keydown.escape.window="previewModal = false">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"
                 @click="previewModal = false"
                 x-show="previewModal"
                 x-transition:enter="ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"></div>

            <!-- Modal Content Wrapper -->
            <div class="flex min-h-screen items-center justify-center p-3 sm:p-6 text-center">
                <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all w-full max-w-4xl border border-slate-200"
                     x-show="previewModal"
                     x-transition:enter="ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">

                    <!-- Modal Header -->
                    <div class="flex items-center justify-between px-5 py-3.5 border-b border-slate-100 bg-slate-50">
                        <div class="flex items-center space-x-3 overflow-hidden pr-2">
                            <div class="w-8 h-8 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </div>
                            <div class="truncate">
                                <h4 class="text-sm font-bold text-slate-900 truncate" id="modal-preview-title" x-text="previewTitle">Pratinjau Dokumen</h4>
                                <p class="text-[11px] text-slate-500 font-mono truncate" x-text="previewSubtitle"></p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2 shrink-0">
                            <a :href="previewUrl" target="_blank" download class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition shadow-2xs">
                                <svg class="w-3.5 h-3.5 mr-1 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                </svg>
                                Unduh File
                            </a>
                            <button type="button" @click="previewModal = false" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Modal Body / Content -->
                    <div class="p-4 bg-slate-100 flex items-center justify-center min-h-[300px] max-h-[75vh] overflow-auto">
                        <template x-if="previewType === 'image'">
                            <img :src="previewUrl" :alt="previewTitle" class="max-h-[70vh] max-w-full rounded-lg shadow-sm object-contain bg-white">
                        </template>
                        <template x-if="previewType === 'pdf'">
                            <iframe :src="previewUrl" class="w-full h-[70vh] rounded-lg border border-slate-200 bg-white shadow-sm"></iframe>
                        </template>
                        <template x-if="previewType === 'other'">
                            <div class="text-center py-12 px-4 bg-white rounded-xl border border-slate-200 w-full max-w-md shadow-xs">
                                <svg class="w-12 h-12 mx-auto text-slate-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <p class="text-xs text-slate-600 mb-3">Format file ini tidak mendukung pratinjau langsung di dalam browser.</p>
                                <a :href="previewUrl" target="_blank" download class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm transition">
                                    Unduh Dokumen
                                </a>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
