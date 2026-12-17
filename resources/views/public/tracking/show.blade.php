@extends('layouts.public')

@section('title', 'Status Pengajuan ' . $application->nomor_pengajuan)
@section('meta_description', 'Pantau rincian proses pemeriksaan dan perkembangan permohonan bantuan ' . $application->nomor_pengajuan . ' di LAZ GSC Cilacap.')

@section('content')
<div class="py-8 lg:py-12 bg-[#f8fbfb]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Top Navigation -->
        <div class="flex items-center justify-between mb-6">
            @if(session('verified_tracking_nik') || count(session('verified_tracking_application_ids', [])) > 1)
                <a href="{{ route('public.tracking.history') }}" class="text-xs font-semibold text-teal-700 hover:text-teal-800 flex items-center transition">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali ke Daftar Pengajuan Saya
                </a>
            @else
                <a href="{{ route('public.tracking.index') }}" class="text-xs font-semibold text-slate-500 hover:text-teal-700 flex items-center transition">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Lacak Permohonan Lain
                </a>
            @endif
            <span class="text-xs text-slate-400">Pembaruan: {{ $application->updated_at->translatedFormat('d F Y H:i') }} WIB</span>
        </div>

        <!-- Application Status Header Card -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 sm:p-8 mb-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-slate-100 pb-5 mb-5">
                <div>
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wider block">Nomor Pengajuan</span>
                    <div class="flex items-center space-x-2 mt-0.5" x-data="{ copied: false }">
                        <span class="text-2xl font-black text-slate-900 font-mono tracking-wide">{{ $application->nomor_pengajuan }}</span>
                        <button type="button"
                                @click="navigator.clipboard.writeText('{{ $application->nomor_pengajuan }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-700 transition"
                                title="Salin Nomor Registrasi">
                            <svg x-show="!copied" class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                            <svg x-show="copied" x-cloak class="w-3.5 h-3.5 mr-1 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span x-text="copied ? 'Tersalin!' : 'Salin'"></span>
                        </button>
                    </div>
                </div>
                <div>
                    @php
                        $statusBadge = match($application->status) {
                            'diajukan' => ['bg' => 'bg-blue-50 text-blue-800 border-blue-200', 'label' => 'Diajukan'],
                            'diperiksa' => ['bg' => 'bg-amber-50 text-amber-800 border-amber-200', 'label' => 'Sedang Diperiksa'],
                            'perlu_perbaikan' => ['bg' => 'bg-rose-50 text-rose-800 border-rose-300', 'label' => 'Perlu Perbaikan Dokumen'],
                            'terverifikasi' => ['bg' => 'bg-indigo-50 text-indigo-800 border-indigo-200', 'label' => 'Berkas Terverifikasi'],
                            'disurvei' => ['bg' => 'bg-purple-50 text-purple-800 border-purple-200', 'label' => 'Tahap Survei Lapangan'],
                            'menunggu_keputusan' => ['bg' => 'bg-yellow-50 text-yellow-800 border-yellow-200', 'label' => 'Menunggu Keputusan Manajer'],
                            'disetujui' => ['bg' => 'bg-teal-50 text-teal-800 border-teal-300', 'label' => 'Disetujui'],
                            'ditolak' => ['bg' => 'bg-rose-50 text-rose-800 border-rose-300', 'label' => 'Ditolak'],
                            'menunggu_jadwal' => ['bg' => 'bg-teal-50 text-teal-800 border-teal-200', 'label' => 'Menunggu Jadwal Pelaksanaan'],
                            'dilaksanakan' => ['bg' => 'bg-teal-100 text-teal-900 border-teal-300', 'label' => 'Sedang Dilaksanakan'],
                            'selesai' => ['bg' => 'bg-teal-200 text-teal-950 border-teal-400', 'label' => 'Selesai'],
                            'dibatalkan' => ['bg' => 'bg-slate-100 text-slate-700 border-slate-300', 'label' => 'Dibatalkan'],
                            default => ['bg' => 'bg-slate-100 text-slate-700 border-slate-200', 'label' => $application->status],
                        };
                    @endphp
                    <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-bold border {{ $statusBadge['bg'] }}">
                        {{ $statusBadge['label'] }}
                    </span>
                </div>
            </div>

            <!-- Program & Applicant Info (Masked, No Private Leak) -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                <div class="p-3.5 rounded-2xl bg-[#f8fafb] border border-slate-100">
                    <span class="text-slate-500 block mb-0.5">Program Bantuan:</span>
                    <span class="font-bold text-slate-900 text-sm">{{ $application->program->nama }}</span>
                </div>
                <div class="p-3.5 rounded-2xl bg-[#f8fafb] border border-slate-100">
                    <span class="text-slate-500 block mb-0.5">Nama Pemohon:</span>
                    <span class="font-bold text-slate-900 text-sm">{{ $application->nama_pemohon }}</span>
                </div>
                <div class="p-3.5 rounded-2xl bg-[#f8fafb] border border-slate-100">
                    <span class="text-slate-500 block mb-0.5">Waktu Pengajuan:</span>
                    <span class="font-bold text-slate-900 text-sm">{{ $application->diajukan_at->translatedFormat('d M Y, H:i') }} WIB</span>
                </div>
            </div>

            <!-- Public Notes Banner & Decision Output -->
            @if ($application->approval && $application->approval->keputusan === 'disetujui')
                @php
                    $skemaKey = $application->approval->skema_bantuan;
                    $skemaConfig = match ($skemaKey) {
                        'lanjutan' => ['label' => 'Anak Asuh Lanjutan (Rutin)', 'class' => 'bg-emerald-100 text-emerald-800'],
                        'insidental' => ['label' => 'Anak Asuh Insidental (Sekali Selesai)', 'class' => 'bg-blue-100 text-blue-800'],
                        'sponsorship' => ['label' => 'Sponsorship (Dukungan Dana)', 'class' => 'bg-teal-100 text-teal-800'],
                        'sinergi' => ['label' => 'Sinergi Kolaborasi Program', 'class' => 'bg-indigo-100 text-indigo-800'],
                        'fasilitas' => ['label' => 'Dukungan Fasilitas / Non-Dana', 'class' => 'bg-amber-100 text-amber-800'],
                        default => $skemaKey ? ['label' => ucfirst($skemaKey), 'class' => 'bg-slate-100 text-slate-800'] : null,
                    };
                @endphp
                <div class="mt-5 p-4 rounded-2xl bg-teal-50 border border-teal-200">
                    <div class="flex items-start space-x-3">
                        <svg class="w-5 h-5 shrink-0 mt-0.5 text-teal-700" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <div class="space-y-1">
                            <span class="font-bold block text-sm text-teal-950">Permohonan Telah Disetujui</span>
                            @if ($skemaConfig)
                                <div class="text-xs text-teal-800 flex items-center gap-1.5 pt-0.5">
                                    <span>Bentuk Dukungan:</span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full font-bold {{ $skemaConfig['class'] }}">
                                        {{ $skemaConfig['label'] }}
                                    </span>
                                </div>
                            @endif
                            @if ($application->approval->nilai_disetujui)
                                <p class="text-xs font-semibold text-teal-900">
                                    Nominal Disetujui: Rp {{ number_format($application->approval->nilai_disetujui, 0, ',', '.') }}
                                </p>
                            @endif
                            <p class="text-xs text-teal-800 italic mt-1 leading-relaxed">
                                "{{ $application->approval->alasan }}"
                            </p>
                        </div>
                    </div>
                </div>
            @elseif ($application->catatan_publik)
                <div class="mt-5 p-4 rounded-2xl {{ $application->status === 'perlu_perbaikan' ? 'bg-rose-50 border border-rose-200 text-rose-900' : 'bg-teal-50 border border-teal-200 text-teal-900' }}">
                    <div class="flex items-start space-x-3">
                        <svg class="w-5 h-5 shrink-0 mt-0.5 {{ $application->status === 'perlu_perbaikan' ? 'text-rose-600' : 'text-teal-700' }}" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        <div>
                            <span class="font-bold block text-sm">Pesan dari Petugas LAZ GSC:</span>
                            <p class="text-xs sm:text-sm mt-1 leading-relaxed">{{ $application->catatan_publik }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Section: Dokumen Persyaratan & Fitur Perbaikan Berkas -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 sm:p-8 mb-6">
            <h2 class="text-lg font-bold text-slate-900 mb-1">Status Berkas Persyaratan</h2>
            <p class="text-xs text-slate-500 mb-5">Daftar dokumen yang telah Anda unggah dan status verifikasinya.</p>

            <div class="divide-y divide-slate-100">
                @forelse ($application->documents as $doc)
                    <div class="py-4 first:pt-0 last:pb-0">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <span class="font-bold text-sm text-slate-900 block">{{ $doc->jenis_dokumen }}</span>
                                <span class="text-xs text-slate-500">{{ $doc->nama_asli }} ({{ $doc->ukuran_kb }} KB)</span>
                                @if ($doc->catatan)
                                    <p class="text-xs text-rose-700 bg-rose-50 px-2 py-1 rounded-md mt-1 inline-block">
                                        Catatan pemeriksa: {{ $doc->catatan }}
                                    </p>
                                @endif
                            </div>

                            <div class="flex items-center space-x-3">
                                @if ($doc->status === 'lengkap')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-teal-100 text-teal-800">
                                        <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        Lengkap
                                    </span>
                                @elseif ($doc->status === 'perlu_diperbaiki')
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800">
                                        Perlu Diperbaiki
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                        Menunggu Pemeriksaan
                                    </span>
                                @endif

                                <button type="button"
                                        onclick="openFilePreview('{{ route('documents.stream', $doc->id) }}', '{{ addslashes($doc->jenis_dokumen) }}', '{{ addslashes($doc->nama_asli) }} ({{ $doc->ukuran_kb }} KB)', '{{ $doc->mime_type }}')"
                                        class="inline-flex items-center text-xs font-semibold text-teal-700 hover:text-teal-800 underline cursor-pointer">
                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Lihat Berkas
                                </button>
                            </div>
                        </div>

                        <!-- Form Ringkas Unggah Ulang Berkas -->
                        @if ($doc->status === 'perlu_diperbaiki')
                            <form action="{{ route('public.tracking.reupload', $doc->id) }}" method="POST" enctype="multipart/form-data" class="mt-2.5 p-2.5 bg-rose-50/70 border border-rose-200 rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                                @csrf
                                <div class="flex items-center space-x-2 text-xs text-rose-800 font-semibold shrink-0">
                                    <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                    </svg>
                                    <span>Pilih Berkas Pengganti:</span>
                                </div>
                                <div class="flex items-center gap-2 flex-1 sm:justify-end">
                                    <input type="file" name="file_dokumen" required accept=".jpg,.jpeg,.png,.pdf" class="block w-full sm:max-w-xs text-xs text-slate-600 file:mr-2.5 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-rose-600 file:text-white hover:file:bg-rose-700 cursor-pointer bg-white rounded-lg border border-rose-200">
                                    <button type="submit" class="inline-flex items-center px-3.5 py-1.5 rounded-lg text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 shadow-2xs transition shrink-0 cursor-pointer">
                                        Unggah
                                    </button>
                                </div>
                            </form>
                        @endif
                    </div>
                @empty
                    <p class="text-xs text-slate-500 py-2">Tidak ada berkas yang diunggah.</p>
                @endforelse
            </div>
        </div>

        <!-- Section: Riwayat Perkembangan Status (Timeline) -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 sm:p-8">
            <h2 class="text-lg font-bold text-slate-900 mb-1">Riwayat Proses Pengajuan</h2>
            <p class="text-xs text-slate-500 mb-6">Catatan tahapan proses dari awal diajukan hingga saat ini.</p>

            <div class="relative pl-6 space-y-6 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
                @foreach ($application->statusHistories as $history)
                    <div class="relative">
                        <div class="absolute -left-6 top-1 w-4 h-4 rounded-full border-2 border-white bg-teal-700 shadow-sm"></div>
                        <div>
                            <div class="flex items-center space-x-2">
                                <span class="text-xs font-bold uppercase tracking-wider text-slate-900">
                                    {{ str_replace('_', ' ', $history->ke_status) }}
                                </span>
                                <span class="text-[11px] text-slate-400">
                                    {{ $history->created_at->translatedFormat('d M Y H:i') }} WIB
                                </span>
                            </div>
                            <p class="text-xs text-slate-600 mt-1 leading-relaxed">
                                {{ $history->catatan }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
