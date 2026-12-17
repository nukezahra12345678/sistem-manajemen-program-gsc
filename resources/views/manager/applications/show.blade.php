<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <a href="{{ route('manager.applications.index') }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-800 flex items-center mb-1">
                    &larr; Kembali ke Daftar Semua Pengajuan
                </a>
                <div class="flex items-center space-x-3">
                    <h2 class="font-extrabold text-xl text-slate-900 leading-tight">
                        Detail Pengajuan: {{ $application->nomor_pengajuan }}
                    </h2>
                    @php
                        $statusBadge = match($application->status) {
                            'diajukan' => 'bg-slate-100 text-slate-800 border-slate-200',
                            'diperiksa' => 'bg-blue-50 text-blue-800 border-blue-200',
                            'perlu_perbaikan' => 'bg-amber-50 text-amber-800 border-amber-200',
                            'terverifikasi' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
                            'disurvei' => 'bg-purple-50 text-purple-800 border-purple-200',
                            'menunggu_keputusan' => 'bg-amber-100 text-amber-900 border-amber-300 font-bold',
                            'disetujui' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                            'ditolak' => 'bg-rose-50 text-rose-800 border-rose-200',
                            'menunggu_jadwal' => 'bg-cyan-50 text-cyan-800 border-cyan-200',
                            'dilaksanakan' => 'bg-teal-50 text-teal-800 border-teal-200',
                            'selesai' => 'bg-emerald-100 text-emerald-900 border-emerald-300 font-bold',
                            'dibatalkan' => 'bg-slate-200 text-slate-700 border-slate-300',
                            default => 'bg-slate-100 text-slate-800 border-slate-200',
                        };
                    @endphp
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $statusBadge }}">
                        {{ str_replace('_', ' ', ucfirst($application->status)) }}
                    </span>
                </div>
            </div>

            <div class="flex items-center space-x-2">
                @if ($application->status === 'menunggu_keputusan')
                    <a href="{{ route('manager.approvals.show', $application->id) }}"
                       class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-xs transition">
                        Buka Form Keputusan &rarr;
                    </a>
                @endif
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

            <!-- Duplicate Warning Alert -->
            @include('partials.duplicate-alert')

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Left 2 Cols: Details -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Applicant Summary -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6">
                        <h3 class="font-bold text-slate-900 text-sm border-b border-slate-100 pb-3 mb-4">
                            Informasi Pemohon
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div>
                                <span class="text-slate-400 block">Nama Lengkap</span>
                                <span class="font-bold text-slate-900 text-sm">{{ $application->nama_pemohon }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block">Program Bantuan</span>
                                <span class="font-bold text-emerald-700 text-sm">{{ $application->program->nama }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block">NIK / No. KK</span>
                                <span class="font-mono font-bold text-slate-800">{{ $application->nik }} / {{ $application->no_kk ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block">Nomor HP / WhatsApp</span>
                                <span class="font-mono font-bold text-slate-800">{{ $application->no_hp }}</span>
                            </div>
                            <div class="sm:col-span-2">
                                <span class="text-slate-400 block">Alamat Tinggal</span>
                                <span class="font-medium text-slate-800 leading-relaxed">{{ $application->alamat }}</span>
                            </div>
                        </div>

                        <!-- Dynamic Answers -->
                        @if (! empty($application->jawaban_form))
                            <div class="mt-4 pt-4 border-t border-slate-100">
                                <span class="font-bold text-xs text-slate-700 block mb-2">Isian Khusus Program:</span>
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
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6">
                        <h3 class="font-bold text-slate-900 text-sm border-b border-slate-100 pb-3 mb-4">
                            Dokumen &amp; Bukti Persyaratan
                        </h3>
                        <div class="divide-y divide-slate-100">
                            @forelse ($application->documents as $doc)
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
                            @empty
                                <p class="text-xs text-slate-400 py-3">Tidak ada dokumen persyaratan yang terunggah.</p>
                            @endforelse
                        </div>
                    </div>

                    <!-- Survey Report if available -->
                    @if ($application->survey)
                        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                                <h3 class="font-bold text-slate-900 text-sm">
                                    Hasil Survei Lapangan
                                </h3>
                                <span class="px-2.5 py-0.5 rounded text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                                    Status: {{ ucfirst($application->survey->status) }}
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs mb-4">
                                <div>
                                    <span class="text-slate-400 block">Petugas Survei</span>
                                    <span class="font-bold text-slate-800">{{ $application->survey->officer->name ?? '-' }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block">Tanggal Survei</span>
                                    <span class="font-bold text-slate-800">
                                        {{ $application->survey->tanggal_survei ? date('d/m/Y', strtotime($application->survey->tanggal_survei)) : '-' }}
                                    </span>
                                </div>
                                @if ($application->survey->status === 'selesai')
                                    <div>
                                        <span class="text-slate-400 block">Rekomendasi Petugas</span>
                                        <span class="font-bold text-emerald-700 capitalize">
                                            {{ str_replace('_', ' ', $application->survey->rekomendasi) }}
                                        </span>
                                    </div>
                                    <div>
                                        <span class="text-slate-400 block">Skor Kelayakan</span>
                                        <span class="font-extrabold text-slate-900 text-sm">
                                            {{ $application->survey->skor_kelayakan }} / 100
                                        </span>
                                    </div>
                                @endif
                            </div>

                            @if ($application->survey->hasil)
                                <div class="mb-4">
                                    <span class="text-slate-400 block text-xs mb-1">Hasil Observasi Lapangan:</span>
                                    <div class="bg-slate-50 rounded-xl p-3 text-xs text-slate-700 whitespace-pre-line border border-slate-200/70">
                                        {{ $application->survey->hasil }}
                                    </div>
                                </div>
                            @endif

                            @if ($application->survey->photos && $application->survey->photos->count() > 0)
                                <div>
                                    <span class="text-slate-400 block text-xs mb-2">Dokumentasi Foto Survei:</span>
                                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                        @foreach ($application->survey->photos as $photo)
                                            <div class="rounded-xl overflow-hidden border border-slate-200 group bg-slate-50">
                                                <button type="button"
                                                        onclick="openFilePreview('{{ Storage::url($photo->file_path) }}', 'Foto Dokumentasi Survei', '{{ addslashes($photo->keterangan ?? '') }}', 'image/jpeg')"
                                                        class="w-full block text-left cursor-pointer focus:outline-hidden">
                                                    <img src="{{ Storage::url($photo->file_path) }}" alt="Foto Survei" class="w-full h-28 object-cover group-hover:scale-105 transition-transform duration-200">
                                                </button>
                                                @if ($photo->keterangan)
                                                    <p class="text-[10px] text-slate-500 p-1 truncate">{{ $photo->keterangan }}</p>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Implementation Monitoring Info if available -->
                    @if ($application->implementation)
                        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                                <h3 class="font-bold text-slate-900 text-sm">
                                    Realisasi &amp; Pelaksanaan Lapangan
                                </h3>
                                <span class="px-2.5 py-0.5 rounded text-[11px] font-semibold bg-teal-100 text-teal-800">
                                    {{ str_replace('_', ' ', ucfirst($application->implementation->status)) }}
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs mb-4">
                                <div>
                                    <span class="text-slate-400 block">Petugas Pelaksana</span>
                                    <span class="font-bold text-slate-800">{{ $application->implementation->officer->name ?? '-' }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block">Jadwal / Tanggal Selesai</span>
                                    <span class="font-bold text-slate-800">
                                        {{ $application->implementation->tanggal_selesai ? date('d/m/Y', strtotime($application->implementation->tanggal_selesai)) : ($application->implementation->jadwal_pelaksanaan ? date('d/m/Y', strtotime($application->implementation->jadwal_pelaksanaan)) : '-') }}
                                    </span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block">Nilai Rencana Bantuan</span>
                                    <span class="font-bold text-slate-900">
                                        Rp {{ number_format($application->implementation->nilai_rencana ?? 0, 0, ',', '.') }}
                                    </span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block">Nilai Realisasi Tersalur</span>
                                    <span class="font-bold text-emerald-700">
                                        Rp {{ number_format($application->implementation->nilai_realisasi ?? 0, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>

                            @if ($application->implementation->laporan)
                                <div class="mb-4">
                                    <span class="text-slate-400 block text-xs mb-1">Laporan Realisasi:</span>
                                    <div class="bg-slate-50 rounded-xl p-3 text-xs text-slate-700 whitespace-pre-line border border-slate-200/70">
                                        {{ $application->implementation->laporan }}
                                    </div>
                                </div>
                            @endif

                            @if ($application->implementation->documents && $application->implementation->documents->count() > 0)
                                <div>
                                    <span class="text-slate-400 block text-xs mb-2">Dokumentasi Bukti Pelaksanaan:</span>
                                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                        @foreach ($application->implementation->documents as $doc)
                                            <div class="rounded-xl overflow-hidden border border-slate-200 p-2 bg-slate-50">
                                                <span class="text-[10px] font-bold block text-slate-700 capitalize">{{ str_replace('_', ' ', $doc->jenis) }}</span>
                                                <button type="button"
                                                        onclick="openFilePreview('{{ route('implementations.document.stream', $doc->id) }}', '{{ addslashes(str_replace('_', ' ', $doc->jenis)) }}', '{{ addslashes($doc->nama_asli) }}', '{{ $doc->mime_type ?? (str_ends_with(strtolower($doc->file_path), '.pdf') ? 'application/pdf' : 'image/jpeg') }}')"
                                                        class="text-[11px] text-emerald-600 hover:underline truncate block text-left w-full cursor-pointer">
                                                    {{ $doc->nama_asli }}
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                </div>

                <!-- Right Col: Approvals & Timeline -->
                <div class="space-y-6">

                    <!-- Read-Only Notice -->
                    <div class="bg-slate-100 border border-slate-200 rounded-2xl p-4 text-xs text-slate-600">
                        <span class="font-bold block text-slate-800 mb-1">Akses Mode Read-Only</span>
                        Manajer memiliki hak untuk memantau seluruh data dan memutuskan permohonan. Perubahan data isian pemohon tidak dapat dilakukan secara langsung demi integritas berkas.
                    </div>

                    <!-- Approval Decision Card -->
                    @if ($application->approval)
                        <div class="p-5 rounded-2xl border-2 {{ $application->approval->keputusan === 'disetujui' ? 'border-emerald-300 bg-emerald-50/50' : 'border-rose-300 bg-rose-50/50' }} shadow-xs">
                            <span class="text-xs font-bold uppercase tracking-wider {{ $application->approval->keputusan === 'disetujui' ? 'text-emerald-800' : 'text-rose-800' }} block mb-2">
                                Keputusan: {{ $application->approval->keputusan }}
                            </span>
                            <div class="space-y-1.5 text-xs text-slate-800">
                                <p><strong>Manajer:</strong> {{ $application->approval->manager->name }}</p>
                                <p><strong>Tanggal Keputusan:</strong> {{ $application->approval->decided_at->translatedFormat('d F Y H:i') }} WIB</p>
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
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold {{ $skemaConfig['class'] }}">
                                            {{ $skemaConfig['label'] }}
                                        </span>
                                    </p>
                                @endif
                                @if ($application->approval->nilai_disetujui)
                                    <p><strong>Nilai Disetujui:</strong> Rp {{ number_format($application->approval->nilai_disetujui, 0, ',', '.') }}</p>
                                @endif
                                <p class="mt-2 text-slate-600 italic">"{{ $application->approval->alasan }}"</p>
                            </div>
                        </div>
                    @endif

                    </div>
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
