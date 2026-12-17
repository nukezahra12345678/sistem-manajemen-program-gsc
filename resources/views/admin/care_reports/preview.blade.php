<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-slate-900 leading-tight flex items-center space-x-2">
                    <span class="w-7 h-7 rounded-lg bg-teal-100 text-teal-700 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </span>
                    <span>Pratinjau Template Laporan Donatur (Care Report)</span>
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Prototipe tampilan PDF personal 3 halaman A4 untuk orang tua asuh (Tipe A Asrama & Tipe B Keluarga).
                </p>
            </div>

            <div class="flex items-center space-x-2">
                <a href="{{ route('admin.care-reports.stream', ['tipe' => $tipe, 'anak_asuh_id' => $anakAsuh?->id, 'donatur_id' => $donatur?->id]) }}"
                   target="_blank"
                   class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 shadow-2xs transition">
                    <svg class="w-4 h-4 mr-1.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    Buka PDF (Tab Baru)
                </a>

                <a href="{{ route('admin.care-reports.download', ['tipe' => $tipe, 'anak_asuh_id' => $anakAsuh?->id, 'donatur_id' => $donatur?->id]) }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Unduh PDF Asli (.pdf)
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Filter & Mode Switcher Bar -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-4">
                <form method="GET" action="{{ route('admin.care-reports.preview') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 items-end">

                    <!-- Switcher Tipe A vs B -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tipe Template Laporan</label>
                        <div class="grid grid-cols-2 gap-1 bg-slate-100 p-1 rounded-xl text-xs font-semibold">
                            <a href="{{ route('admin.care-reports.preview', array_merge(request()->query(), ['tipe' => 'A'])) }}"
                               class="py-1.5 px-3 rounded-lg text-center transition {{ $tipe === 'A' ? 'bg-white text-teal-800 shadow-2xs font-bold' : 'text-slate-600 hover:text-slate-900' }}">
                                Tipe A (Asrama)
                            </a>
                            <a href="{{ route('admin.care-reports.preview', array_merge(request()->query(), ['tipe' => 'B'])) }}"
                               class="py-1.5 px-3 rounded-lg text-center transition {{ $tipe === 'B' ? 'bg-white text-teal-800 shadow-2xs font-bold' : 'text-slate-600 hover:text-slate-900' }}">
                                Tipe B (Keluarga)
                            </a>
                        </div>
                    </div>

                    <!-- Pilih Anak Asuh -->
                    <div>
                        <label for="anak_asuh_id" class="block text-xs font-bold text-slate-700 mb-1">Data Anak Asuh</label>
                        <select id="anak_asuh_id" name="anak_asuh_id" onchange="this.form.submit()"
                                class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2">
                            <option value="">-- Contoh Data Sampel (Mock) --</option>
                            @foreach ($anakAsuhList as $a)
                                <option value="{{ $a->id }}" {{ (string) request('anak_asuh_id') === (string) $a->id ? 'selected' : '' }}>
                                    {{ $a->nama }} ({{ $a->kode }} - Tipe {{ $a->tipe }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Pilih Donatur -->
                    <div>
                        <label for="donatur_id" class="block text-xs font-bold text-slate-700 mb-1">Donatur (Orang Tua Asuh)</label>
                        <select id="donatur_id" name="donatur_id" onchange="this.form.submit()"
                                class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2">
                            <option value="">-- Contoh Data Sampel (Mock) --</option>
                            @foreach ($donaturList as $d)
                                <option value="{{ $d->id }}" {{ (string) request('donatur_id') === (string) $d->id ? 'selected' : '' }}>
                                    {{ $d->sapaan_nama }} ({{ $d->kode }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status Info & Reset -->
                    <div class="flex items-center justify-between sm:justify-end space-x-2">
                        <span class="text-[11px] text-slate-500">
                            Mode: <strong class="text-teal-700">{{ $tipe === 'A' ? 'Santri Asrama' : 'Non-Asrama' }}</strong>
                        </span>
                        @if (request()->hasAny(['anak_asuh_id', 'donatur_id']))
                            <a href="{{ route('admin.care-reports.preview', ['tipe' => $tipe]) }}"
                               class="px-3 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 border border-slate-300 transition">
                                Reset Mock
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Preview Card Banner -->
            <div class="p-4 rounded-2xl bg-teal-50/70 border border-teal-200 text-teal-900 text-xs flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
                <div class="flex items-center space-x-2.5">
                    <svg class="w-5 h-5 text-teal-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <div>
                        <span class="font-bold block">Pratinjau Live Dokumen Laporan Personal:</span>
                        <span class="text-[11px] text-teal-800">
                            Di bawah adalah tampilan persis 3 halaman A4 yang akan digenerate ke format PDF dan dikirimkan ke WhatsApp orang tua asuh: <strong>{{ $payload['donatur']->sapaan_nama }}</strong>.
                        </span>
                    </div>
                </div>
                <div class="flex items-center space-x-2 shrink-0">
                    <span class="px-2.5 py-1 rounded-lg text-[10px] font-bold bg-white text-teal-800 border border-teal-300">
                        Format: A4 Portrait (3 Halaman)
                    </span>
                </div>
            </div>

            <!-- Authentic A4 Paper Canvas Container -->
            <div class="flex justify-center bg-slate-200/60 p-4 sm:p-8 rounded-3xl overflow-x-auto">
                <div class="w-full max-w-[210mm] bg-white rounded-2xl shadow-xl border border-slate-300/80 p-8 sm:p-12 text-slate-900">
                    @if ($tipe === 'B')
                        @include('pdf.care_reports.tipe_b', $payload)
                    @else
                        @include('pdf.care_reports.tipe_a', $payload)
                    @endif
                </div>
            </div>

        </div>
    </div>
</x-app-layout>

