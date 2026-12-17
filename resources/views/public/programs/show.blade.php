@extends('layouts.public')

@section('title', $program->nama . ' - Detail Program Bantuan')
@section('meta_description', Str::limit($program->deskripsi, 160))

@section('content')
<div class="py-8 lg:py-12 bg-[#f8fbfb]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <div class="mb-6">
            <nav class="flex items-center space-x-2 text-xs sm:text-sm text-slate-500 font-medium">
                <a href="{{ route('home') }}" class="hover:text-teal-700 transition flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Beranda</span>
                </a>
                <span class="text-slate-300">/</span>
                <a href="{{ route('public.programs.index') }}" class="hover:text-teal-700 transition">Katalog Program</a>
                <span class="text-slate-300">/</span>
                <span class="text-teal-800 font-semibold">{{ $program->nama }}</span>
            </nav>
        </div>

        <!-- Main Grid: Content (8 Cols) & Sticky Sidebar (4 Cols) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <!-- Left / Main Content: Program Detail -->
            <div class="lg:col-span-8 space-y-8">
                <!-- Program Header Card with Photo -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <div class="relative h-72 sm:h-96 w-full bg-slate-100">
                        <img src="{{ $program->foto_url }}" alt="{{ $program->nama }}" class="w-full h-full object-cover object-center" priority="high">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-slate-900/30 to-transparent"></div>

                        <!-- Bottom Header Title on Photo -->
                        <div class="absolute bottom-6 left-6 right-6 text-white space-y-2">
                            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight">
                                {{ $program->nama }}
                            </h1>
                            <p class="text-xs sm:text-sm text-slate-200 max-w-2xl leading-relaxed">
                                {{ $program->deskripsi }}
                            </p>
                        </div>
                    </div>

                    <!-- Fast Facts Bar under photo -->
                    <div class="p-4 sm:p-6 bg-slate-50/70 border-t border-slate-100 grid grid-cols-2 sm:grid-cols-3 gap-4 text-xs">
                        <div>
                            <span class="text-slate-500 block">Jenis Layanan:</span>
                            <span class="font-bold text-slate-900 capitalize">{{ $program->jenis === 'bantuan' ? 'Bantuan Sosial Mustahik' : 'Pemberdayaan Umat' }}</span>
                        </div>
                        <div>
                            <span class="text-slate-500 block">Survei Faktual:</span>
                            <span class="font-bold {{ $program->survei_wajib ? 'text-amber-700' : 'text-slate-800' }}">
                                {{ $program->survei_wajib ? 'Wajib Survei Lapangan' : 'Verifikasi Administratif' }}
                            </span>
                        </div>
                        <div class="col-span-2 sm:col-span-1">
                            <span class="text-slate-500 block">Jadwal / Waktu:</span>
                            <span class="font-bold text-slate-900">{{ $program->info_jadwal ?? 'Sesuai Ketentuan Program' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Structured Details Card: Tujuan, Sasaran, Manfaat -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-8">
                    <!-- Tujuan Program -->
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-slate-900 border-l-4 border-teal-600 pl-3 mb-2">
                            Latar Belakang & Tujuan Program
                        </h2>
                        <p class="text-sm text-slate-600 leading-relaxed pl-4">
                            {{ $program->detail_informasi['tujuan'] }}
                        </p>
                    </div>

                    <!-- Sasaran Penerima Manfaat -->
                    <div class="pt-6 border-t border-slate-100">
                        <h2 class="text-base sm:text-lg font-bold text-slate-900 border-l-4 border-teal-600 pl-3 mb-2">
                            Sasaran & Calon Penerima Manfaat
                        </h2>
                        <p class="text-sm text-slate-600 leading-relaxed pl-4">
                            {{ $program->detail_informasi['sasaran'] }}
                        </p>
                    </div>

                    <!-- Bentuk Bantuan -->
                    <div class="pt-6 border-t border-slate-100">
                        <h2 class="text-base sm:text-lg font-bold text-slate-900 border-l-4 border-teal-600 pl-3 mb-2">
                            Manfaat & Bentuk Bantuan
                        </h2>
                        <p class="text-sm text-slate-600 leading-relaxed pl-4">
                            {{ $program->detail_informasi['manfaat'] }}
                        </p>
                    </div>
                </div>

                <!-- Mekanisme / Tahapan Alur Program -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-6">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 border-l-4 border-teal-600 pl-3">
                        Mekanisme & Tahapan Penyaluran
                    </h2>

                    <div class="space-y-3.5 pl-4">
                        @foreach ($program->detail_informasi['tahapan'] as $step)
                            <div class="flex items-start space-x-3">
                                <span class="w-1.5 h-1.5 rounded-full bg-teal-600 mt-2 shrink-0"></span>
                                <p class="text-sm text-slate-700 leading-relaxed">
                                    {{ $step }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Persyaratan Berkas Dokumen (Dinamis dari Database) -->
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-6">
                    <h2 class="text-base sm:text-lg font-bold text-slate-900 border-l-4 border-teal-600 pl-3">
                        Persyaratan Dokumen yang Wajib Disiapkan
                    </h2>

                    <div class="pl-4">
                        @if ($program->requirements->isNotEmpty())
                            <div class="divide-y divide-slate-100 rounded-2xl border border-slate-200 overflow-hidden">
                                @foreach ($program->requirements as $req)
                                    <div class="p-4 bg-white flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                                        <div class="flex items-start space-x-3">
                                            <span class="w-2 h-2 rounded-full bg-teal-600 mt-2 shrink-0"></span>
                                            <div>
                                                <span class="text-sm font-bold text-slate-900">{{ $req->nama_dokumen }}</span>
                                                @if ($req->keterangan)
                                                    <span class="block text-xs text-slate-500 mt-0.5">{{ $req->keterangan }}</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div>
                                            @if ($req->wajib)
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                                    Wajib Diunggah
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium bg-slate-100 text-slate-600">
                                                    Opsional
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-sm text-slate-500 italic">Program ini tidak memerlukan berkas khusus pada pendaftaran awal.</p>
                        @endif

                        <div class="mt-4 p-3.5 rounded-xl bg-teal-50/70 border border-teal-100 text-xs text-teal-900 leading-relaxed">
                            <strong>Format Berkas yang Didukung:</strong> File berupa foto/scan gambar (JPG, PNG) atau dokumen PDF dengan ukuran berkas maksimal 5 MB per dokumen. Seluruh berkas disimpan aman dan berstatus privat.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Sticky Action Box & Information Summary -->
            <div class="lg:col-span-4 space-y-6 lg:sticky lg:top-28">
                <!-- Action Card (Primary Apply Button) -->
                <div class="bg-white rounded-3xl border border-teal-200/90 shadow-md p-6 sm:p-7 space-y-6">
                    <div class="space-y-2">
                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold bg-teal-50 text-teal-800">
                            Layanan Bantuan Resmi GSC
                        </span>
                        <h3 class="text-xl font-extrabold text-slate-900">
                            {{ $program->nama }}
                        </h3>
                        <p class="text-xs text-slate-500">
                            Pastikan Anda telah membaca persyaratan dan menyiapkan berkas sebelum mengajukan permohonan.
                        </p>
                    </div>

                    <!-- Important Information Points -->
                    <div class="space-y-3 pt-3 border-t border-slate-100 text-xs text-slate-600">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Kelengkapan Berkas:</span>
                            <span class="font-bold text-slate-800">{{ $program->requirements_count }} Dokumen</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Pertanyaan Spesifik:</span>
                            <span class="font-bold text-slate-800">{{ $program->form_fields_count }} Isian Data</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Tahap Survei:</span>
                            <span class="font-bold {{ $program->survei_wajib ? 'text-amber-700' : 'text-slate-700' }}">
                                {{ $program->survei_wajib ? 'Survei Faktual' : 'Verifikasi Berkas' }}
                            </span>
                        </div>
                    </div>

                    @if ($program->isOpen())
                        <!-- Main Action Button: Ajukan Permohonan -->
                        <div class="pt-2">
                            <a href="{{ route('public.programs.apply', $program->slug) }}" class="w-full inline-flex items-center justify-center px-6 py-4 rounded-2xl text-sm font-bold text-white bg-teal-600 hover:bg-teal-700 shadow-md hover:shadow-lg transition group">
                                <span>Ajukan Permohonan</span>
                                <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                </svg>
                            </a>
                            <p class="text-[11px] text-slate-400 text-center mt-2.5">
                                Formulir akan langsung terhubung dengan program {{ $program->nama }}.
                            </p>
                        </div>
                    @else
                        <div class="pt-2">
                            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs space-y-2">
                                <div class="font-bold flex items-center">
                                    <svg class="w-4 h-4 mr-1.5 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                    </svg>
                                    Pendaftaran Ditutup
                                </div>
                                <p class="leading-relaxed">
                                    {{ $program->getStatusMessage() ?? "Pendaftaran untuk program ini sedang ditutup atau di luar periode yang ditentukan." }}
                                </p>
                            </div>
                            <button disabled class="w-full mt-3 inline-flex items-center justify-center px-6 py-3.5 rounded-2xl text-sm font-bold text-slate-400 bg-slate-100 border border-slate-200 cursor-not-allowed">
                                <span>Pendaftaran Tidak Tersedia</span>
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
