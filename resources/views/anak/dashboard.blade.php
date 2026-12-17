@php
    $statusColors = [
        'belum_diisi' => 'bg-slate-100 text-slate-700 border-slate-200',
        'draft' => 'bg-blue-100 text-blue-800 border-blue-200',
        'diajukan' => 'bg-amber-100 text-amber-800 border-amber-200',
        'perlu_revisi' => 'bg-rose-100 text-rose-800 border-rose-200',
        'disetujui' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
    ];
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <title>Portal Santri & Wali &mdash; LAZ GSC</title>

    <!-- Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />

    <style>
        body, button, input, select, textarea {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface-alt text-slate-800 antialiased min-h-screen flex flex-col selection:bg-primary-600 selection:text-white pb-12">

    <!-- Header Navigation -->
    <header class="bg-white border-b border-slate-200/90 sticky top-0 z-30 shadow-2xs">
        <div class="max-w-xl mx-auto px-4 h-16 flex items-center justify-between">
            <div class="flex items-center space-x-2.5">
                <div class="w-8 h-8 rounded-xl bg-teal-600 text-white flex items-center justify-center font-bold text-sm shadow-xs">
                    GS
                </div>
                <div>
                    <span class="block text-xs font-bold text-teal-800 uppercase tracking-wider leading-tight">GSC Care</span>
                    <span class="block text-[10px] text-slate-500 font-medium leading-none">Portal Santri & Wali</span>
                </div>
            </div>

            <div>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-xl text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition text-xs font-semibold inline-flex items-center" title="Keluar">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <main class="flex-1 max-w-xl w-full mx-auto px-4 py-5 space-y-4">

        <!-- Flash Messages -->
        @if (session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-start space-x-2.5 shadow-2xs">
                <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <div class="leading-relaxed">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('info'))
            <div class="p-4 rounded-2xl bg-blue-50 border border-blue-200 text-blue-800 text-xs flex items-start space-x-2.5 shadow-2xs">
                <svg class="w-5 h-5 text-blue-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <div class="leading-relaxed">
                    {{ session('info') }}
                </div>
            </div>
        @endif

        <!-- Card Salam & Profil Santri -->
        <div class="bg-statement-card rounded-statement p-5 text-white shadow-md relative overflow-hidden">
            <div class="flex items-center space-x-4">
                <div class="w-16 h-16 rounded bg-white/20 p-1 shrink-0 backdrop-blur-sm border border-white/25">
                    @if ($anak->foto_url)
                        <img src="{{ $anak->foto_url }}" alt="{{ $anak->nama_lengkap }}" class="w-full h-full object-cover rounded">
                    @else
                        <div class="w-full h-full rounded bg-primary-700/80 flex items-center justify-center text-xl font-black text-white">
                            {{ strtoupper(substr($anak->nama_lengkap, 0, 2)) }}
                        </div>
                    @endif
                </div>

                <div class="flex-1 min-w-0">
                    <span class="px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider rounded-full bg-white/20 text-teal-100">
                        {{ $anak->tipe_label }}
                    </span>
                    <h1 class="text-lg font-bold text-white mt-1 truncate">
                        {{ $anak->nama_lengkap }}
                    </h1>
                    <p class="text-xs text-teal-100 mt-0.5">
                        Kode: <span class="font-mono font-semibold text-white">{{ $anak->kode }}</span>
                        @if ($anak->usia)
                            &bull; {{ $anak->usia }} Tahun
                        @endif
                    </p>
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-white/15 grid grid-cols-2 gap-2 text-xs text-teal-100">
                <div>
                    <span class="text-[10px] text-teal-200 uppercase tracking-wider block">Pendidikan:</span>
                    <span class="font-medium text-white truncate block">{{ $anak->sekolah ?: '-' }} {{ $anak->kelas ? '(Kelas ' . $anak->kelas . ')' : '' }}</span>
                </div>
                <div>
                    <span class="text-[10px] text-teal-200 uppercase tracking-wider block">Status Binaan:</span>
                    <span class="font-semibold text-emerald-300 capitalize">{{ $anak->status }}</span>
                </div>
            </div>
        </div>

        <!-- Kartu Donatur Asuh Pendamping -->
        @if ($sponsorships->isNotEmpty())
            <div class="bg-amber-50/80 rounded-2xl border border-amber-200/80 p-4 shadow-2xs">
                <div class="flex items-center space-x-2 text-amber-900 mb-2">
                    <span class="w-6 h-6 rounded-lg bg-amber-200 text-amber-800 flex items-center justify-center shrink-0">
                        <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/>
                        </svg>
                    </span>
                    <span class="text-xs font-bold uppercase tracking-wider">Orang Tua Asuh Pendamping</span>
                </div>
                <div class="space-y-1.5">
                    @foreach ($sponsorships as $sponsor)
                        <div class="flex items-center justify-between text-xs">
                            <span class="font-semibold text-slate-800">
                                {{ $sponsor->donatur->is_anonim ? 'Hamba Allah (Anonim)' : $sponsor->donatur->nama }}
                            </span>
                            <span class="text-[11px] text-amber-800 font-medium">
                                Sejak {{ $sponsor->tgl_mulai ? $sponsor->tgl_mulai->isoFormat('MMM Y') : '-' }}
                            </span>
                        </div>
                    @endforeach
                </div>
                <p class="text-[11px] text-amber-800/90 italic mt-2.5 pt-2 border-t border-amber-200/60 leading-relaxed">
                    "Mari senantiasa mendoakan orang tua asuh kita dalam setiap shalat, agar beliau sekeluarga selalu dilimpahi keberkahan dan kesehatan."
                </p>
            </div>
        @endif

        <!-- Banner Peringatan Revisi dari Admin -->
        @if ($currentLaporan && $currentLaporan->status === 'perlu_revisi')
            <div class="bg-rose-50 border-2 border-rose-400/90 rounded-2xl p-4 shadow-sm animate-pulse-subtle">
                <div class="flex items-start space-x-3">
                    <div class="w-8 h-8 rounded-xl bg-rose-200 text-rose-700 flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div class="flex-1">
                        <h3 class="text-xs font-bold text-rose-900 uppercase tracking-wider">Perhatian: Laporan Perlu Perbaikan</h3>
                        <p class="text-xs text-rose-800 mt-1 leading-relaxed">
                            Pengurus LAZ GSC meminta Anda untuk memperbaiki atau melengkapi laporan:
                        </p>
                        @if ($currentLaporan->catatan_admin)
                            <div class="p-2.5 mt-2 rounded-xl bg-white/90 border border-rose-200 text-xs text-slate-800 font-medium italic">
                                "{{ $currentLaporan->catatan_admin }}"
                            </div>
                        @endif
                        <div class="mt-3">
                            <a href="{{ route('anak.laporan.wizard', $currentLaporan) }}"
                               class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 shadow-sm transition">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                Perbaiki Laporan Sekarang &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Card Laporan Bulan Berjalan -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs p-5 space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-teal-700 block">Siklus Laporan Rutin</span>
                    <h2 class="text-base font-bold text-slate-900 mt-0.5">
                        {{ $activePeriod ? $activePeriod->nama : 'Belum Ada Periode Aktif' }}
                    </h2>
                </div>
                @if ($currentLaporan)
                    <span class="px-3 py-1 rounded-full text-xs font-bold border {{ $statusColors[$currentLaporan->status] ?? 'bg-slate-100 text-slate-700' }}">
                        {{ $currentLaporan->status_label }}
                    </span>
                @endif
            </div>

            @if ($activePeriod && $currentLaporan)
                <div class="p-3.5 bg-slate-50 rounded-2xl border border-slate-100 space-y-2 text-xs">
                    <div class="flex items-center justify-between text-slate-600">
                        <span>Batas Akhir Pengisian:</span>
                        <strong class="text-slate-900">{{ $activePeriod->tgl_tutup->isoFormat('D MMMM Y') }}</strong>
                    </div>
                    @if ($activePeriod->catatan)
                        <div class="text-[11px] text-slate-500 italic pt-1 border-t border-slate-200/70">
                            Pesan Pengurus: {{ $activePeriod->catatan }}
                        </div>
                    @endif
                </div>

                <!-- Tombol Aksi Sesuai Status Laporan -->
                @if (in_array($currentLaporan->status, ['belum_diisi', 'draft', 'perlu_revisi']))
                    <div class="pt-2">
                        <a href="{{ route('anak.laporan.wizard', $currentLaporan) }}"
                           class="w-full flex items-center justify-center px-5 py-3 rounded-2xl text-xs font-bold text-white bg-teal-600 hover:bg-teal-700 shadow-md shadow-teal-700/20 transition space-x-2">
                            <span>
                                @if ($currentLaporan->status === 'belum_diisi')
                                    Mulai Isi Laporan Bulan Ini
                                @elseif ($currentLaporan->status === 'draft')
                                    Lanjutkan Pengisian Laporan
                                @else
                                    Perbaiki Laporan
                                @endif
                            </span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    </div>
                @elseif ($currentLaporan->status === 'diajukan')
                    <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 space-y-1 text-center">
                        <div class="font-bold flex items-center justify-center space-x-1.5">
                            <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                            <span>Laporan Berhasil Terkirim</span>
                        </div>
                        <p class="text-[11px] text-amber-800 leading-relaxed">
                            Laporan Anda dikirim pada {{ $currentLaporan->submitted_at ? $currentLaporan->submitted_at->isoFormat('D MMMM Y, HH:mm') : '-' }} WIB dan sedang dalam antrean pemeriksaan oleh pengurus.
                        </p>
                    </div>
                @elseif ($currentLaporan->status === 'disetujui')
                    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900 space-y-1 text-center">
                        <div class="font-bold text-emerald-800 flex items-center justify-center space-x-1.5">
                            <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <span>Laporan Telah Disetujui!</span>
                        </div>
                        <p class="text-[11px] text-emerald-700 leading-relaxed">
                            Alhamdulillah, laporan perkembangan Anda telah diverifikasi oleh pengurus dan telah siap dikirimkan kepada Orang Tua Asuh.
                        </p>
                    </div>
                @endif
            @else
                <div class="py-6 text-center text-xs text-slate-400">
                    Belum ada siklus periode pelaporan aktif yang dibuka saat ini.
                </div>
            @endif
        </div>

        <!-- Riwayat Laporan Sebelumnya -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs p-5 space-y-3">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-800">Riwayat Laporan Sebelumnya</h3>

            @forelse ($historyLaporans as $hist)
                <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-between text-xs">
                    <div>
                        <div class="font-bold text-slate-800">{{ $hist->period->nama ?? 'Periode Laporan' }}</div>
                        <div class="text-[10px] text-slate-400 mt-0.5">
                            @if ($hist->submitted_at)
                                Dikirim: {{ $hist->submitted_at->isoFormat('D MMM Y') }}
                            @else
                                Dibuat: {{ $hist->created_at->isoFormat('D MMM Y') }}
                            @endif
                            &bull; {{ $hist->fotos->count() }} Foto
                        </div>
                    </div>
                    <div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold border {{ $statusColors[$hist->status] ?? 'bg-slate-100 text-slate-700' }}">
                            {{ $hist->status_label }}
                        </span>
                    </div>
                </div>
            @empty
                <p class="text-center py-4 text-xs text-slate-400">
                    Belum ada riwayat laporan masa lalu.
                </p>
            @endforelse
        </div>

    </main>

    <!-- Footer Copyright -->
    <footer class="mt-auto py-4 text-center text-xs text-slate-400">
        <p>&copy; {{ date('Y') }} LAZ Gerak Sedekah Cilacap &bull; GSC Care Report</p>
    </footer>

</body>
</html>
