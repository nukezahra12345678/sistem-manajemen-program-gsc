@extends('layouts.public')

@section('title', 'Riwayat Pengajuan Bantuan - ' . $applicant->nama_pemohon)
@section('meta_description', 'Daftar riwayat permohonan bantuan yang diajukan oleh ' . $applicant->nama_pemohon . ' di LAZ GSC Cilacap.')

@section('content')
<div class="py-8 lg:py-12 bg-[#f8fbfb]">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        <!-- Top Navigation -->
        <div class="flex items-center justify-between">
            <a href="{{ route('public.tracking.index') }}" class="text-xs font-semibold text-slate-500 hover:text-teal-700 flex items-center transition">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Cari dengan Identitas Lain
            </a>
            <span class="text-xs text-slate-400">Pembaruan: {{ now()->translatedFormat('d F Y, H:i') }} WIB</span>
        </div>

        <!-- Applicant Profile Summary Card -->
        <div class="bg-gradient-to-r from-teal-600 via-teal-700 to-teal-800 rounded-3xl p-6 sm:p-8 text-white shadow-xl shadow-teal-900/10 relative overflow-hidden">
            <div class="absolute -right-8 -bottom-8 w-44 h-44 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>

            <div class="relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                <div class="flex items-start sm:items-center space-x-4">
                    <div class="w-14 h-14 rounded-2xl bg-white/10 backdrop-blur border border-white/20 flex items-center justify-center shrink-0 shadow-sm text-teal-200">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center space-x-2 mb-1">
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-teal-400/20 text-teal-200 border border-teal-300/30 uppercase tracking-wider">
                                Identitas Pemohon
                            </span>
                        </div>
                        <h1 class="text-xl sm:text-2xl font-black text-white tracking-tight">
                            {{ $applicant->nama_pemohon }}
                        </h1>
                        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-teal-100/80 mt-1">
                            <span>NIK: <strong>{{ substr($applicant->nik, 0, 6) . '******' . substr($applicant->nik, -4) }}</strong></span>
                            <span>•</span>
                            <span>WhatsApp: <strong>{{ substr($applicant->no_hp, 0, 4) . '****' . substr($applicant->no_hp, -4) }}</strong></span>
                        </div>
                    </div>
                </div>

                <div class="sm:text-right shrink-0 pt-3 sm:pt-0 border-t sm:border-t-0 border-white/10">
                    <span class="text-[11px] text-teal-200 block uppercase font-semibold tracking-wider">Total Permohonan</span>
                    <span class="text-2xl font-extrabold text-white">{{ $applications->count() }} Pengajuan</span>
                </div>
            </div>
        </div>

        <!-- Section Title -->
        <div class="flex items-center justify-between pt-2">
            <div>
                <h2 class="text-base sm:text-lg font-bold text-slate-900">
                    Daftar Pengajuan Bantuan
                </h2>
                <p class="text-xs text-slate-500">
                    Berikut adalah seluruh permohonan yang terdaftar menggunakan NIK dan Nomor HP Anda.
                </p>
            </div>
        </div>

        <!-- Applications List -->
        <div class="space-y-4">
            @foreach ($applications as $item)
                @php
                    $statusBadge = match($item->status) {
                        'diajukan' => ['bg' => 'bg-blue-50 text-blue-800 border-blue-200', 'label' => 'Diajukan', 'dot' => 'bg-blue-500'],
                        'diperiksa' => ['bg' => 'bg-amber-50 text-amber-800 border-amber-200', 'label' => 'Sedang Diperiksa', 'dot' => 'bg-amber-500'],
                        'perlu_perbaikan' => ['bg' => 'bg-rose-50 text-rose-800 border-rose-300', 'label' => 'Perlu Perbaikan Dokumen', 'dot' => 'bg-rose-500'],
                        'terverifikasi' => ['bg' => 'bg-indigo-50 text-indigo-800 border-indigo-200', 'label' => 'Berkas Terverifikasi', 'dot' => 'bg-indigo-500'],
                        'disurvei' => ['bg' => 'bg-purple-50 text-purple-800 border-purple-200', 'label' => 'Tahap Survei Lapangan', 'dot' => 'bg-purple-500'],
                        'menunggu_keputusan' => ['bg' => 'bg-yellow-50 text-yellow-800 border-yellow-200', 'label' => 'Menunggu Keputusan Manajer', 'dot' => 'bg-yellow-500'],
                        'disetujui' => ['bg' => 'bg-teal-50 text-teal-800 border-teal-300', 'label' => 'Disetujui', 'dot' => 'bg-teal-500'],
                        'ditolak' => ['bg' => 'bg-rose-50 text-rose-800 border-rose-300', 'label' => 'Ditolak', 'dot' => 'bg-rose-500'],
                        'menunggu_jadwal' => ['bg' => 'bg-teal-50 text-teal-800 border-teal-200', 'label' => 'Menunggu Jadwal Pelaksanaan', 'dot' => 'bg-teal-500'],
                        'dilaksanakan' => ['bg' => 'bg-teal-100 text-teal-900 border-teal-300', 'label' => 'Sedang Dilaksanakan', 'dot' => 'bg-teal-600'],
                        'selesai' => ['bg' => 'bg-teal-200 text-teal-950 border-teal-400', 'label' => 'Selesai', 'dot' => 'bg-teal-700'],
                        'dibatalkan' => ['bg' => 'bg-slate-100 text-slate-700 border-slate-300', 'label' => 'Dibatalkan', 'dot' => 'bg-slate-400'],
                        default => ['bg' => 'bg-slate-100 text-slate-700 border-slate-200', 'label' => $item->status, 'dot' => 'bg-slate-500'],
                    };
                @endphp

                <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-5 sm:p-6 hover:border-teal-300 transition space-y-4">
                    <!-- Top line: Category and status -->
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                        <div class="flex items-center space-x-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-teal-50 text-teal-800 border border-teal-200/60">
                                {{ $item->program->kategori ?? 'Program Bantuan' }}
                            </span>
                            <span class="text-xs text-slate-400">
                                Diajukan: {{ $item->diajukan_at ? $item->diajukan_at->translatedFormat('d M Y, H:i') : $item->created_at->translatedFormat('d M Y, H:i') }} WIB
                            </span>
                        </div>

                        <!-- Status Badge -->
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border {{ $statusBadge['bg'] }} space-x-1.5">
                            <span class="w-2 h-2 rounded-full {{ $statusBadge['dot'] }}"></span>
                            <span>{{ $statusBadge['label'] }}</span>
                        </span>
                    </div>

                    <!-- Program details -->
                    <div class="space-y-1">
                        <h3 class="text-base sm:text-lg font-bold text-slate-900">
                            {{ $item->program->nama }}
                        </h3>
                        <div class="flex items-center space-x-2 text-xs text-slate-500" x-data="{ copied: false }">
                            <span>Nomor Registrasi:</span>
                            <span class="font-mono font-bold text-slate-800 px-2 py-0.5 bg-slate-100 rounded-lg border border-slate-200">
                                {{ $item->nomor_pengajuan }}
                            </span>
                            <button type="button"
                                    @click="navigator.clipboard.writeText('{{ $item->nomor_pengajuan }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                    class="text-[11px] font-semibold text-teal-700 hover:text-teal-900 underline transition">
                                <span x-show="!copied">Salin</span>
                                <span x-show="copied" x-cloak class="text-emerald-600 font-bold">Tersalin!</span>
                            </button>
                        </div>
                    </div>

                    <!-- Message from Admin/Officer (if exists) -->
                    @if ($item->catatan_publik)
                        <div class="p-3.5 rounded-2xl {{ $item->status === 'perlu_perbaikan' ? 'bg-rose-50/70 border border-rose-200 text-rose-900' : 'bg-teal-50/70 border border-teal-200 text-teal-900' }} text-xs">
                            <div class="flex items-start space-x-2">
                                <svg class="w-4 h-4 shrink-0 mt-0.5 {{ $item->status === 'perlu_perbaikan' ? 'text-rose-600' : 'text-teal-700' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                </svg>
                                <div>
                                    <span class="font-bold">Pesan Petugas LAZ GSC:</span>
                                    <p class="mt-0.5 leading-relaxed">{{ $item->catatan_publik }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Action Footer -->
                    <div class="pt-2 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <span class="text-[11px] text-slate-500">
                            Pembaruan terakhir: {{ $item->updated_at->diffForHumans() }}
                        </span>

                        <a href="{{ route('public.tracking.show', ['nomor_pengajuan' => $item->nomor_pengajuan, 'no_hp' => $item->no_hp]) }}"
                           class="inline-flex items-center justify-center px-4 py-2.5 rounded text-xs font-bold uppercase tracking-[0.05em] text-white bg-primary-600 hover:bg-primary-700 transition shadow-xs space-x-1.5 self-end sm:self-auto">
                            <span>Buka Rincian Status & Dokumen</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</div>
@endsection

