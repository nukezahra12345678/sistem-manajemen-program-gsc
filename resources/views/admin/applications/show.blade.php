<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <a href="{{ route('admin.applications.index') }}" class="text-xs font-semibold text-emerald-600 hover:text-emerald-700 flex items-center mb-1">
                    &larr; Kembali ke Daftar Pengajuan
                </a>
                <h2 class="font-bold text-xl text-slate-900 leading-tight flex items-center space-x-2">
                    <span>Pemeriksaan Berkas:</span>
                    <span class="font-mono text-emerald-800">{{ $application->nomor_pengajuan }}</span>
                </h2>
            </div>
            <div>
                @php
                    $badgeClasses = match($application->status) {
                        'diajukan' => 'bg-blue-100 text-blue-800 border-blue-200',
                        'diperiksa' => 'bg-amber-100 text-amber-800 border-amber-200',
                        'perlu_perbaikan' => 'bg-rose-100 text-rose-800 border-rose-300',
                        'terverifikasi' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                        'disurvei' => 'bg-purple-100 text-purple-800 border-purple-200',
                        'menunggu_keputusan' => 'bg-yellow-100 text-yellow-800 border-yellow-200',
                        'disetujui' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                        'ditolak' => 'bg-rose-100 text-rose-800 border-rose-300',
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
        openCancelModal: {{ $errors->has('alasan') ? 'true' : 'false' }},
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

            <!-- Duplicate Data Warning Banner -->
            @include('partials.duplicate-alert')

            <!-- Quick Action: Mulai Pemeriksaan jika masih 'diajukan' -->
            @if ($application->status === 'diajukan')
                <div class="p-5 rounded-2xl bg-blue-50 border border-blue-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <span class="font-bold text-sm text-blue-900 block">Permohonan Baru Masuk</span>
                        <p class="text-xs text-blue-700 mt-0.5">Mulai proses pemeriksaan berkas agar tercatat resmi diperiksa oleh Anda.</p>
                    </div>
                    <form action="{{ route('admin.applications.start_review', $application->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="inline-flex items-center px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 shadow transition">
                            Mulai Pemeriksaan Sekarang
                        </button>
                    </form>
                </div>
            @endif

            <!-- Manager Approval Decision Card if decided -->
            @if ($application->approval)
                <div class="p-6 rounded-2xl border-2 {{ $application->approval->keputusan === 'disetujui' ? 'border-emerald-300 bg-emerald-50/50' : 'border-rose-300 bg-rose-50/50' }} shadow-sm">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-sm font-bold uppercase tracking-wider {{ $application->approval->keputusan === 'disetujui' ? 'text-emerald-800' : 'text-rose-800' }}">
                            Keputusan Manajer: {{ $application->approval->keputusan }}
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
                        <p><strong>Alasan / Pertimbangan:</strong> {{ $application->approval->alasan }}</p>
                    </div>
                </div>
            @endif

            <!-- Grid: Left side data, Right side actions -->
            @php
                $hasRightCol = in_array($application->status, ['terverifikasi', 'menunggu_jadwal']);
            @endphp
            <div class="grid grid-cols-1 {{ $hasRightCol ? 'lg:grid-cols-3' : '' }} gap-6">
                <!-- Left 2 Cols: Application Information & Documents -->
                <div class="{{ $hasRightCol ? 'lg:col-span-2' : '' }} space-y-6">
                    <!-- Applicant Basic Information -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6">
                        <h3 class="font-bold text-slate-900 text-sm border-b border-slate-100 pb-3 mb-4">
                            1. Data Diri Pemohon
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                            <div>
                                <span class="text-slate-400 block">Nama Lengkap</span>
                                <span class="font-bold text-slate-800 text-sm">{{ $application->nama_pemohon }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block">Program Terdaftar</span>
                                <span class="font-bold text-emerald-700 text-sm">{{ $application->program->nama }} ({{ $application->program->kode }})</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block">NIK</span>
                                <span class="font-mono font-bold text-slate-800">{{ $application->nik }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block">Nomor KK</span>
                                <span class="font-mono font-bold text-slate-800">{{ $application->no_kk ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block">Nomor Handphone / WA</span>
                                <span class="font-mono font-bold text-slate-800">{{ $application->no_hp }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block">Alamat Email</span>
                                <span class="font-medium text-slate-700">{{ $application->email ?? '-' }}</span>
                            </div>
                            <div class="sm:col-span-2">
                                <span class="text-slate-400 block">Alamat Lengkap</span>
                                <span class="font-medium text-slate-800 leading-relaxed">{{ $application->alamat }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block">Kelurahan / Kecamatan</span>
                                <span class="font-medium text-slate-700">{{ $application->kelurahan ?? '-' }} / {{ $application->kecamatan ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="text-slate-400 block">Kota / Kabupaten</span>
                                <span class="font-medium text-slate-700">{{ $application->kota_kabupaten ?? '-' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Program Specific Answers -->
                    @if (! empty($application->jawaban_form))
                        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6">
                            <h3 class="font-bold text-slate-900 text-sm border-b border-slate-100 pb-3 mb-4">
                                2. Isian Kebutuhan Khusus ({{ $application->program->nama }})
                            </h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                                @foreach ($application->jawaban_form as $key => $val)
                                    @php
                                        $fieldConfig = $application->program->formFields->firstWhere('nama_field', $key);
                                        $label = $fieldConfig ? $fieldConfig->label : ucwords(str_replace('_', ' ', $key));
                                        $isTextarea = $fieldConfig && $fieldConfig->tipe === 'textarea';
                                    @endphp
                                    <div class="{{ $isTextarea ? 'sm:col-span-2' : '' }}">
                                        <span class="text-slate-400 block">{{ $label }}</span>
                                        <span class="font-bold text-slate-800 text-sm leading-relaxed">
                                            @if (is_numeric($val) && str_contains($key, 'penghasilan') || str_contains($key, 'tunggakan'))
                                                Rp {{ number_format((float) $val, 0, ',', '.') }}
                                            @else
                                                {{ is_array($val) ? implode(', ', $val) : ($val ?: '-') }}
                                            @endif
                                        </span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Section: Pemeriksaan Dokumen Persyaratan -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                            <div>
                                <h3 class="font-bold text-slate-900 text-sm">3. Pemeriksaan Berkas Dokumen</h3>
                                <p class="text-[11px] text-slate-500">Periksa keabsahan setiap berkas dan tandai 'Lengkap' atau 'Perlu Diperbaiki'.</p>
                            </div>
                            <span class="text-xs font-semibold px-2.5 py-1 rounded-full bg-slate-100 text-slate-700">
                                Total: {{ $application->documents->count() }} Berkas
                            </span>
                        </div>

                        <div class="space-y-4">
                            @forelse ($application->documents as $doc)
                                <div class="p-4 rounded-xl transition {{ $doc->status === 'lengkap' ? 'border-2 border-sky-500 border-l-4 border-l-sky-600 bg-white shadow-xs' : ($doc->status === 'perlu_diperbaiki' ? 'border-2 border-rose-400 border-l-4 border-l-rose-600 bg-white shadow-xs' : 'border border-slate-200 bg-slate-50/50') }}">
                                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                                        <div>
                                            <div class="flex items-center space-x-2">
                                                <span class="font-bold text-sm {{ $doc->status === 'lengkap' ? 'text-sky-950' : 'text-slate-900' }}">{{ $doc->jenis_dokumen }}</span>
                                                @if ($doc->status === 'lengkap')
                                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-sky-600 text-white shadow-2xs">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                        Terverifikasi Lengkap
                                                    </span>
                                                @elseif ($doc->status === 'perlu_diperbaiki')
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-600 text-white">Perlu Diperbaiki</span>
                                                @else
                                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800">Menunggu Review</span>
                                                @endif
                                            </div>
                                            <span class="text-xs text-slate-500 block mt-0.5 font-mono">
                                                {{ $doc->nama_asli }} ({{ $doc->ukuran_kb }} KB) &bull; {{ $doc->mime_type }}
                                            </span>
                                            @if ($doc->catatan)
                                                <p class="text-xs text-rose-700 mt-1 font-medium">Catatan: {{ $doc->catatan }}</p>
                                            @endif
                                        </div>

                                        <div>
                                            <button type="button"
                                                    @click="openPreview('{{ route('documents.stream', $doc->id) }}', '{{ addslashes($doc->jenis_dokumen) }}', '{{ addslashes($doc->nama_asli) }} ({{ $doc->ukuran_kb }} KB)', '{{ $doc->mime_type }}')"
                                                    class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-emerald-700 bg-emerald-100 hover:bg-emerald-200 transition cursor-pointer">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                                Lihat Berkas
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Review Action Form for this Document -->
                                    <form action="{{ route('admin.documents.review', $doc->id) }}" method="POST" class="pt-3 border-t border-slate-200/60 flex flex-col sm:flex-row items-center gap-2">
                                        @csrf
                                        <div class="flex-1 w-full">
                                            <input type="text" name="catatan" value="{{ $doc->catatan }}" placeholder="Catatan untuk dokumen ini jika kurang/salah..." class="w-full text-xs rounded-lg border-slate-300 py-1.5 px-3">
                                        </div>
                                        <div class="flex items-center space-x-2 shrink-0">
                                            <button type="submit" name="status" value="lengkap" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 transition">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                Lengkap
                                            </button>
                                            <button type="submit" name="status" value="perlu_diperbaiki" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold text-white bg-rose-600 hover:bg-rose-700 transition">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                                Perlu Perbaikan
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            @empty
                                <p class="text-xs text-slate-500">Tidak ada dokumen persyaratan.</p>
                            @endforelse
                        </div>

                        <!-- Action Buttons: Sahkan Berkas, Minta Perbaikan & Batalkan Permohonan -->
                        @if (! in_array($application->status, ['selesai', 'dibatalkan']))
                            @php
                                $allDocsComplete = $application->documents->isNotEmpty() && $application->documents->every(fn($d) => $d->status === 'lengkap');
                                $hasRepairDocs = $application->documents->some(fn($d) => $d->status === 'perlu_diperbaiki');
                                $canVerify = in_array($application->status, ['diajukan', 'diperiksa', 'perlu_perbaikan']);
                            @endphp
                            <div class="mt-4 pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                                <div>
                                    <button type="button" @click="openCancelModal = true" class="inline-flex items-center px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 shadow-sm transition cursor-pointer">
                                        Batalkan Permohonan Ini
                                    </button>
                                </div>

                                <div class="flex flex-col sm:flex-row items-center sm:justify-end gap-2.5">
                                    @if ($canVerify)
                                        <div class="flex items-center gap-2">
                                            @if (! $allDocsComplete)
                                                <span class="text-[11px] text-amber-700 italic">*Tombol Sahkan Berkas aktif setelah seluruh berkas ditandai 'Lengkap'.</span>
                                            @endif
                                            <form action="{{ route('admin.applications.verify', $application->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin seluruh berkas telah lengkap dan terverifikasi?');">
                                                @csrf
                                                <button type="submit" {{ ! $allDocsComplete ? 'disabled' : '' }} class="inline-flex items-center px-5 py-2.5 rounded-xl text-xs font-bold text-white {{ $allDocsComplete ? 'bg-emerald-600 hover:bg-emerald-700 shadow-sm cursor-pointer' : 'bg-slate-300 text-slate-500 cursor-not-allowed' }} transition">
                                                    Sahkan Berkas
                                                </button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif
                    </div>
                    <!-- 4. Hasil Survei Lapangan (Jika ada survei) -->
                    @if ($application->survey)
                        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 space-y-4">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                <h3 class="font-bold text-slate-900 text-sm">
                                    4. Hasil Survei Lapangan
                                </h3>
                                <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase
                                    {{ $application->survey->status === 'selesai' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    Survei: {{ $application->survey->status }}
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                                <div>
                                    <span class="text-slate-400 block">Petugas Survei</span>
                                    <span class="font-bold text-slate-800">{{ $application->survey->officer?->name ?? 'Belum ditentukan' }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block">Jadwal / Tanggal Survei</span>
                                    <span class="font-semibold text-slate-700">
                                        {{ $application->survey->tanggal_survei ? $application->survey->tanggal_survei->format('d/m/Y') : ($application->survey->jadwal_survei ? $application->survey->jadwal_survei->format('d/m/Y H:i') : '-') }}
                                    </span>
                                </div>
                                @if ($application->survey->status === 'selesai')
                                    <div>
                                        <span class="text-slate-400 block">Rekomendasi</span>
                                        <span class="font-bold uppercase {{ $application->survey->rekomendasi === 'layak' ? 'text-emerald-700' : ($application->survey->rekomendasi === 'tidak_layak' ? 'text-rose-700' : 'text-amber-700') }}">
                                            {{ str_replace('_', ' ', $application->survey->rekomendasi) }}
                                        </span>
                                    </div>
                                    <div>
                                        <span class="text-slate-400 block">Skor Kelayakan</span>
                                        <span class="font-black text-slate-800 text-sm">{{ $application->survey->skor_kelayakan }} / 100</span>
                                    </div>
                                @endif
                            </div>

                            @if ($application->survey->hasil)
                                <div class="text-xs">
                                    <span class="text-slate-400 block font-medium mb-1">Hasil Observasi Lapangan:</span>
                                    <div class="p-3 bg-slate-50 rounded-xl text-slate-800 leading-relaxed border border-slate-100 whitespace-pre-line">
                                        {{ $application->survey->hasil }}
                                    </div>
                                </div>
                            @endif

                            @if ($application->survey->catatan)
                                <div class="text-xs">
                                    <span class="text-slate-400 block font-medium mb-1">Catatan Tambahan:</span>
                                    <div class="p-3 bg-amber-50 text-amber-900 rounded-xl border border-amber-200">
                                        {{ $application->survey->catatan }}
                                    </div>
                                </div>
                            @endif

                            @if ($application->survey->photos->isNotEmpty())
                                <div>
                                    <span class="text-slate-400 block text-xs font-medium mb-2">Foto Dokumentasi Lapangan ({{ $application->survey->photos->count() }}):</span>
                                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                        @foreach ($application->survey->photos as $photo)
                                            <button type="button"
                                                    @click="openPreview('{{ route('surveys.photo.stream', $photo->id) }}', 'Foto Dokumentasi Survei', '{{ addslashes($photo->deskripsi ?? 'Dokumentasi Lapangan') }}', 'image/jpeg')"
                                                    class="rounded-xl overflow-hidden border border-slate-200 bg-slate-50 block aspect-square group text-left cursor-pointer focus:outline-hidden">
                                                <img src="{{ route('surveys.photo.stream', $photo->id) }}" alt="Foto Survei" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- 5. Pelaksanaan Penyaluran Bantuan (Jika ada pelaksanaan) -->
                    @if ($application->implementation)
                        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 space-y-4">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                <h3 class="font-bold text-slate-900 text-sm">
                                    5. Pelaksanaan Penyaluran Bantuan
                                </h3>
                                <span class="px-3 py-1 rounded-full text-[11px] font-bold uppercase
                                    {{ $application->implementation->status === 'selesai' ? 'bg-emerald-100 text-emerald-800' : 'bg-blue-100 text-blue-800' }}">
                                    Pelaksanaan: {{ str_replace('_', ' ', $application->implementation->status) }}
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                                <div>
                                    <span class="text-slate-400 block">Petugas Pelaksana</span>
                                    <span class="font-bold text-slate-800">{{ $application->implementation->officer?->name ?? 'Belum ditentukan' }}</span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block">Jadwal Pelaksanaan</span>
                                    <span class="font-semibold text-slate-700">
                                        {{ $application->implementation->jadwal_pelaksanaan ? $application->implementation->jadwal_pelaksanaan->format('d/m/Y') : '-' }}
                                    </span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block">Nilai Rencana</span>
                                    <span class="font-bold text-slate-900">
                                        {{ $application->implementation->nilai_rencana ? 'Rp ' . number_format($application->implementation->nilai_rencana, 0, ',', '.') : '-' }}
                                    </span>
                                </div>
                                <div>
                                    <span class="text-slate-400 block">Nilai Realisasi</span>
                                    <span class="font-bold text-emerald-700">
                                        {{ $application->implementation->nilai_realisasi ? 'Rp ' . number_format($application->implementation->nilai_realisasi, 0, ',', '.') : '-' }}
                                    </span>
                                </div>
                            </div>

                            @if ($application->implementation->laporan)
                                <div class="text-xs">
                                    <span class="text-slate-400 block font-medium mb-1">Laporan Pelaksanaan:</span>
                                    <div class="p-3 bg-slate-50 rounded-xl text-slate-800 leading-relaxed border border-slate-100 whitespace-pre-line">
                                        {{ $application->implementation->laporan }}
                                    </div>
                                </div>
                            @endif

                            @if ($application->implementation->documents->isNotEmpty())
                                <div>
                                    <span class="text-slate-400 block text-xs font-medium mb-2">Dokumen & Bukti Penyaluran ({{ $application->implementation->documents->count() }}):</span>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                        @foreach ($application->implementation->documents as $doc)
                                            <div class="p-2.5 rounded-xl border border-slate-200 bg-slate-50 flex items-center justify-between">
                                                <div>
                                                    <span class="font-bold text-[10px] uppercase text-emerald-700 block">{{ str_replace('_', ' ', $doc->jenis) }}</span>
                                                    <span class="text-slate-700 truncate block">{{ $doc->keterangan ?: 'Dokumen ' . $doc->jenis }}</span>
                                                </div>
                                                <button type="button"
                                                        @click="openPreview('{{ route('implementations.document.stream', $doc->id) }}', '{{ addslashes(str_replace('_', ' ', $doc->jenis)) }}', '{{ addslashes($doc->keterangan ?: 'Dokumen ' . $doc->jenis) }}', '{{ $doc->mime_type ?? (str_ends_with(strtolower($doc->file_path), '.pdf') ? 'application/pdf' : 'image/jpeg') }}')"
                                                        class="px-2.5 py-1 bg-white hover:bg-slate-100 border border-slate-200 text-slate-700 font-semibold rounded-lg text-[11px] transition cursor-pointer">
                                                    Lihat
                                                </button>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Right Col: Workflow Action Card (if active for scheduling) -->
                @if ($hasRightCol)
                    <div class="space-y-6">
                        <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 space-y-5">
                            <h3 class="font-bold text-slate-900 text-sm border-b border-slate-100 pb-3">
                                Aksi Lanjutan Alur Bantuan
                            </h3>

                            <!-- 3. Form Penjadwalan Survei Lapangan (saat terverifikasi) -->
                            @if ($application->status === 'terverifikasi')
                                <div class="p-4 rounded-xl bg-purple-50 border border-purple-200 space-y-3">
                                    <div>
                                        <span class="font-bold text-xs text-purple-900 block mb-1">Jadwalkan Survei Lapangan:</span>
                                        <p class="text-[11px] text-purple-700">Tentukan petugas Tim Program dan waktu survei faktual lapangan.</p>
                                    </div>
                                    <form action="{{ route('admin.applications.schedule_survey', $application->id) }}" method="POST" class="space-y-3">
                                        @csrf
                                        <div>
                                            <label class="block text-[11px] font-bold text-purple-900 mb-1">Pilih Petugas Tim Program <span class="text-rose-500">*</span></label>
                                            <select name="petugas_id" required class="w-full text-xs rounded-lg border-purple-300 focus:border-purple-500 focus:ring-purple-500">
                                                <option value="">-- Pilih Petugas --</option>
                                                @foreach ($programOfficers as $officer)
                                                    <option value="{{ $officer->id }}">{{ $officer->name }} ({{ $officer->email }})</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-purple-900 mb-1">Waktu / Jadwal Survei <span class="text-rose-500">*</span></label>
                                            <input type="datetime-local" name="jadwal_survei" required class="w-full text-xs rounded-lg border-purple-300 focus:border-purple-500 focus:ring-purple-500">
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-purple-900 mb-1">Catatan Penugasan</label>
                                            <input type="text" name="catatan" placeholder="Contoh: Fokus cek kelayakan atap dan penghasilan" class="w-full text-xs rounded-lg border-purple-300 focus:border-purple-500 focus:ring-purple-500">
                                        </div>
                                        <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-purple-600 hover:bg-purple-700 transition shadow-sm">
                                            Jadwalkan Survei Petugas
                                        </button>
                                    </form>
                                </div>

                                <!-- Opsi langsung teruskan ke manajer jika program survei_wajib == false -->
                                @if (! $application->program->survei_wajib)
                                    <div class="p-4 rounded-xl bg-amber-50 border border-amber-200">
                                        <span class="font-bold text-xs text-amber-900 block mb-1">Program Tanpa Wajib Survei:</span>
                                        <p class="text-[11px] text-amber-700 mb-3">Program ini tidak mewajibkan survei lapangan. Anda dapat langsung meneruskan ke komite manajer untuk keputusan.</p>
                                        <form action="{{ route('admin.applications.forward_decision', $application->id) }}" method="POST" onsubmit="return confirm('Teruskan pengajuan langsung ke komite keputusan manajer tanpa survei lapangan?');">
                                            @csrf
                                            <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-bold text-amber-900 bg-amber-400 hover:bg-amber-500 transition shadow-sm">
                                                Teruskan ke Keputusan Manajer (Tanpa Survei)
                                            </button>
                                        </form>
                                    </div>
                                @endif
                            @endif

                            <!-- 4. Form Penjadwalan Pelaksanaan (saat status menunggu_jadwal) -->
                            @if ($application->status === 'menunggu_jadwal')
                                <div class="p-4 rounded-xl bg-blue-50 border border-blue-200 space-y-3">
                                    <div>
                                        <span class="font-bold text-xs text-blue-900 block mb-1">Tetapkan Jadwal Pelaksanaan:</span>
                                        <p class="text-[11px] text-blue-700">Tentukan petugas Tim Program yang mengeksekusi penyaluran bantuan.</p>
                                    </div>
                                    <form action="{{ route('admin.applications.setup_implementation', $application->id) }}" method="POST" class="space-y-3">
                                        @csrf
                                        <div>
                                            <label class="block text-[11px] font-bold text-blue-900 mb-1">Petugas Pelaksana <span class="text-rose-500">*</span></label>
                                            <select name="petugas_id" required class="w-full text-xs rounded-lg border-blue-300 focus:border-blue-500 focus:ring-blue-500">
                                                <option value="">-- Pilih Petugas --</option>
                                                @foreach ($programOfficers as $officer)
                                                    <option value="{{ $officer->id }}" {{ $application->implementation?->petugas_id === $officer->id ? 'selected' : '' }}>
                                                        {{ $officer->name }} ({{ $officer->email }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-blue-900 mb-1">Jadwal Pelaksanaan <span class="text-rose-500">*</span></label>
                                            <input type="date" name="jadwal_pelaksanaan" value="{{ old('jadwal_pelaksanaan', $application->implementation?->jadwal_pelaksanaan?->format('Y-m-d')) }}" required class="w-full text-xs rounded-lg border-blue-300 focus:border-blue-500 focus:ring-blue-500">
                                        </div>
                                        <div>
                                            <label for="nilai_rencana" class="block text-[11px] font-bold text-blue-900 mb-1">Nilai Rencana Bantuan (Rp)</label>
                                            <x-rupiah-input
                                                name="nilai_rencana"
                                                id="nilai_rencana"
                                                :value="old('nilai_rencana', $application->implementation?->nilai_rencana ?? $application->approval?->nilai_disetujui)"
                                                placeholder="Contoh: 5.000.000"
                                                inputClass="text-xs rounded-lg border-blue-300 focus:border-blue-500 focus:ring-blue-500 py-2"
                                            />
                                        </div>
                                        <div>
                                            <label class="block text-[11px] font-bold text-blue-900 mb-1">Catatan Pelaksanaan</label>
                                            <input type="text" name="catatan" value="{{ old('catatan', $application->implementation?->catatan) }}" placeholder="Contoh: Bawa kwitansi dan berita acara penyerahan" class="w-full text-xs rounded-lg border-blue-300 focus:border-blue-500 focus:ring-blue-500">
                                        </div>
                                        <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-blue-600 hover:bg-blue-700 transition shadow-sm">
                                            Simpan Penugasan Pelaksanaan
                                        </button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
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

        <!-- Modal Popup Konfirmasi Batalkan Pengajuan -->
        <div x-show="openCancelModal" x-cloak
             class="fixed inset-0 z-50 overflow-y-auto"
             aria-labelledby="modal-cancel-title" role="dialog" aria-modal="true"
             @keydown.escape.window="openCancelModal = false">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"
                 @click="openCancelModal = false"
                 x-show="openCancelModal"
                 x-transition:enter="ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"></div>

            <!-- Modal Content Wrapper -->
            <div class="flex min-h-screen items-center justify-center p-3 sm:p-6 text-center">
                <div class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all w-full max-w-lg border border-slate-200"
                     x-show="openCancelModal"
                     x-transition:enter="ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">

                    <!-- Modal Header -->
                    <div class="flex items-center justify-between px-5 py-4 border-b border-slate-100 bg-rose-50/60">
                        <div class="flex items-center space-x-2.5">
                            <div class="w-8 h-8 rounded-full bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm" id="modal-cancel-title">
                                    Batalkan Permohonan Ini
                                </h4>
                                <p class="text-[11px] text-slate-500 font-mono">{{ $application->nomor_pengajuan }} &bull; {{ $application->nama_pemohon }}</p>
                            </div>
                        </div>
                        <button type="button" @click="openCancelModal = false" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-white/80 transition cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <!-- Modal Form Body -->
                    <form action="{{ route('admin.applications.cancel', $application->id) }}" method="POST" class="p-6 space-y-4" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan pengajuan ini? Tindakan pembatalan bersifat permanen.');">
                        @csrf
                        <div class="p-3 bg-amber-50 rounded-xl border border-amber-200/80 text-xs text-amber-800 leading-relaxed">
                            <strong>Perhatian:</strong> Pembatalan permohonan bersifat permanen dan akan mencatat alasan pembatalan ke log aktivitas serta riwayat status permohonan mustahik.
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-800 mb-1.5">
                                Alasan Pembatalan Wajib Diisi <span class="text-rose-600">*</span>
                            </label>
                            <textarea name="alasan" rows="3" required placeholder="Tuliskan alasan pembatalan resmi..." class="w-full text-xs rounded-xl border-slate-300 focus:border-rose-500 focus:ring-rose-500 py-2.5 px-3 text-slate-800">{{ old('alasan') }}</textarea>
                            @error('alasan')
                                <span class="text-xs text-rose-600 font-semibold mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="flex items-center justify-end space-x-2.5 pt-3 border-t border-slate-100">
                            <button type="button" @click="openCancelModal = false" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition cursor-pointer">
                                Tutup
                            </button>
                            <button type="submit" class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 shadow-sm transition cursor-pointer">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                Konfirmasi Batalkan Pengajuan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
