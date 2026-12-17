@extends('layouts.public')

@section('title', 'Alur & Tata Cara Pengajuan Bantuan')
@section('meta_description', 'Panduan lengkap tata cara mengajukan bantuan di Lembaga Amil Zakat GSC Cilacap. Proses transparan, terarah, objektif, dan 100% bebas biaya.')

@section('content')
<!-- Hero Section: Modern Editorial Style -->
<section class="relative bg-surface-alt pt-12 pb-16 lg:pt-16 lg:pb-20 border-b border-slate-200 overflow-hidden rounded-none">
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
        <div class="max-w-3xl space-y-4">
            <div class="inline-flex items-center space-x-3 text-[11px] sm:text-xs font-bold uppercase tracking-[0.18em] text-primary-600">
                <span class="w-8 h-[2px] bg-primary-600 shrink-0"></span>
                <span>Panduan Resmi Pelayanan Umat LAZ GSC</span>
            </div>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-[-0.025em] leading-[1.15]">
                Alur &amp; Tata Cara <span class="text-primary-600">Pengajuan Bantuan</span>
            </h1>

            <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                LAZ Gerak Sedekah Cilacap menyelenggarakan mekanisme permohonan bantuan yang mudah diakses, terarah, dan transparan untuk memastikan dana zakat, infak, dan sedekah disalurkan tepat sasaran kepada mustahik yang membutuhkan.
            </p>
        </div>

        <!-- 3 Highlight Pillars -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-8 pt-6 border-t border-slate-200/60">
            <div class="flex items-center space-x-3 p-3.5 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-slate-900">100% Gratis</h4>
                    <p class="text-[11px] text-slate-500">Tanpa potongan atau biaya calo</p>
                </div>
            </div>

            <div class="flex items-center space-x-3 p-3.5 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-slate-900">Survei Faktual</h4>
                    <p class="text-[11px] text-slate-500">Verifikasi lapangan objektif & adil</p>
                </div>
            </div>

            <div class="flex items-center space-x-3 p-3.5 rounded-2xl bg-white border border-slate-200/80 shadow-sm">
                <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                    </svg>
                </div>
                <div>
                    <h4 class="text-xs font-bold text-slate-900">Pelacakan Mandiri</h4>
                    <p class="text-[11px] text-slate-500">Cek status berkas secara berkala</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 1: Detailed Step-by-Step Interactive Roadmap -->
<section class="py-16 sm:py-24 bg-white relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mx-auto text-center space-y-3 mb-16">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-teal-50 text-teal-800 border border-teal-200/80 uppercase tracking-wider">
                Tahapan Pengajuan
            </span>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-tight">
                6 Langkah Mudah Mengajukan Permohonan
            </h2>
            <p class="text-sm sm:text-base text-slate-600">
                Ikuti alur berikut dari registrasi berkas awal hingga penyaluran manfaat di lapangan.
            </p>
        </div>

        <!-- Distinct Modern Connected Timeline Cards -->
        <div class="space-y-8 relative before:absolute before:inset-0 before:left-8 md:before:left-1/2 before:-translate-x-px before:w-0.5 before:bg-gradient-to-b before:from-teal-600 before:via-teal-400 before:to-slate-200 before:hidden md:before:block">
            
            <!-- Step 1 -->
            <div class="relative flex flex-col md:flex-row items-center justify-between group">
                <div class="w-full md:w-[46%] order-2 md:order-1">
                    <div class="p-6 sm:p-7 rounded-3xl bg-slate-50 border border-slate-200/80 shadow-sm hover:border-teal-400 hover:shadow-md transition duration-300">
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-teal-100 text-teal-800 uppercase tracking-wide">
                                Tahap 01
                            </span>
                            <span class="text-xs font-semibold text-slate-400">Eksplorasi</span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Pilih Program Bantuan Sesuai Kebutuhan</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-4">
                            Kunjungi menu <strong>Program Bantuan</strong> untuk melihat program apa saja yang sedang dibuka (seperti Benah Rumah RTLH, Layanan Ambulans 24 Jam, Rumah Singgah Pasien, atau Beasiswa Anak Asuh). Pastikan kondisi pemohon sesuai dengan kriteria penerima manfaat.
                        </p>
                        <a href="{{ route('public.programs.index') }}" class="inline-flex items-center text-xs font-bold text-teal-700 hover:text-teal-800 transition group/link">
                            <span>Lihat Katalog Program Aktif</span>
                            <svg class="w-3.5 h-3.5 ml-1.5 group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <div class="w-12 h-12 rounded bg-primary-600 text-white font-black text-lg flex items-center justify-center shadow-sm ring-4 ring-white z-10 my-4 md:my-0 order-1 md:order-2 shrink-0">
                    1
                </div>

                <div class="w-full md:w-[46%] order-3 hidden md:block"></div>
            </div>

            <!-- Step 2 -->
            <div class="relative flex flex-col md:flex-row items-center justify-between group">
                <div class="w-full md:w-[46%] order-3 md:order-1 hidden md:block"></div>

                <div class="w-12 h-12 rounded bg-primary-600 text-white font-black text-lg flex items-center justify-center shadow-sm ring-4 ring-white z-10 my-4 md:my-0 order-1 md:order-2 shrink-0">
                    2
                </div>

                <div class="w-full md:w-[46%] order-2 md:order-3">
                    <div class="p-6 sm:p-7 rounded-3xl bg-slate-50 border border-slate-200/80 shadow-sm hover:border-teal-400 hover:shadow-md transition duration-300">
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-teal-100 text-teal-800 uppercase tracking-wide">
                                Tahap 02
                            </span>
                            <span class="text-xs font-semibold text-slate-400">Persiapan Berkas</span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Pelajari Syarat & Siapkan Dokumen</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-3">
                            Setiap program memiliki rincian syarat wajib (misal: KTP pemohon, KK, SKTM dari kelurahan/desa, serta foto kondisi riil seperti foto rumah rusak atau surat diagnosa dokter).
                        </p>
                        <div class="p-3 rounded-xl bg-amber-50 border border-amber-200/70 text-amber-900 text-xs flex items-start space-x-2">
                            <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>Siapkan file foto dokumen dalam format foto jelas (JPG/PNG/PDF) maksimal 2MB per file agar proses upload lancar.</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="relative flex flex-col md:flex-row items-center justify-between group">
                <div class="w-full md:w-[46%] order-2 md:order-1">
                    <div class="p-6 sm:p-7 rounded-3xl bg-slate-50 border border-slate-200/80 shadow-sm hover:border-teal-400 hover:shadow-md transition duration-300">
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-teal-100 text-teal-800 uppercase tracking-wide">
                                Tahap 03
                            </span>
                            <span class="text-xs font-semibold text-slate-400">Pendaftaran Online</span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Isi Formulir Permohonan & Unggah Berkas</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-3">
                            Klik tombol <strong>"Ajukan Permohonan"</strong> pada halaman program yang dipilih. Lengkapi formulir identitas calon penerima manfaat, nomor WhatsApp aktif, deskripsi permohonan, serta unggah dokumen persyaratan.
                        </p>
                        <div class="p-3 rounded-xl bg-teal-50 border border-teal-200/70 text-teal-900 text-xs flex items-start space-x-2">
                            <svg class="w-4 h-4 text-teal-700 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Setelah berhasil dikirim, sistem akan menerbitkan <strong>Nomor Registrasi Unik</strong> (contoh: <code>GSC-BNR-2026-0001</code>). Simpan nomor ini baik-baik!</span>
                        </div>
                    </div>
                </div>

                <div class="w-12 h-12 rounded bg-primary-600 text-white font-black text-lg flex items-center justify-center shadow-sm ring-4 ring-white z-10 my-4 md:my-0 order-1 md:order-2 shrink-0">
                    3
                </div>

                <div class="w-full md:w-[46%] order-3 hidden md:block"></div>
            </div>

            <!-- Step 4 -->
            <div class="relative flex flex-col md:flex-row items-center justify-between group">
                <div class="w-full md:w-[46%] order-3 md:order-1 hidden md:block"></div>

                <div class="w-12 h-12 rounded bg-primary-600 text-white font-black text-lg flex items-center justify-center shadow-sm ring-4 ring-white z-10 my-4 md:my-0 order-1 md:order-2 shrink-0">
                    4
                </div>

                <div class="w-full md:w-[46%] order-2 md:order-3">
                    <div class="p-6 sm:p-7 rounded-3xl bg-slate-50 border border-slate-200/80 shadow-sm hover:border-teal-400 hover:shadow-md transition duration-300">
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-teal-100 text-teal-800 uppercase tracking-wide">
                                Tahap 04
                            </span>
                            <span class="text-xs font-semibold text-slate-400">Verifikasi Tim</span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Verifikasi Dokumen & Survei Faktual Lapangan</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-3">
                            Petugas verifikator LAZ GSC akan memeriksa keabsahan berkas permohonan. Jika dokumen memenuhi syarat awal, petugas lapangan akan menghubungi pemohon untuk menjadwalkan <strong>survei faktual ke tempat tinggal pemohon</strong> guna memastikan kelayakan dan asnaf zakat.
                        </p>
                        <p class="text-xs text-slate-500 italic">
                            *Jika ada dokumen yang kurang jelas, Anda akan menerima status "Perlu Perbaikan" dan dapat langsung mengunggah ulang dokumen revisi melalui menu lacak.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Step 5 -->
            <div class="relative flex flex-col md:flex-row items-center justify-between group">
                <div class="w-full md:w-[46%] order-2 md:order-1">
                    <div class="p-6 sm:p-7 rounded-3xl bg-slate-50 border border-slate-200/80 shadow-sm hover:border-teal-400 hover:shadow-md transition duration-300">
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-teal-100 text-teal-800 uppercase tracking-wide">
                                Tahap 05
                            </span>
                            <span class="text-xs font-semibold text-slate-400">Keputusan & Penyaluran</span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Penetapan Manajer & Penyaluran Bantuan</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            Hasil survei lapangan diajukan ke Manajer Pendistribusian untuk musyawarah penetapan. Jika permohonan disetujui, tim operasional LAZ GSC akan segera berkoordinasi dengan penerima manfaat untuk pelaksanaan bantuan teknis, penyerahan dana, atau layanan ambulans/singgah.
                        </p>
                    </div>
                </div>

                <div class="w-12 h-12 rounded bg-primary-600 text-white font-black text-lg flex items-center justify-center shadow-sm ring-4 ring-white z-10 my-4 md:my-0 order-1 md:order-2 shrink-0">
                    5
                </div>

                <div class="w-full md:w-[46%] order-3 hidden md:block"></div>
            </div>

            <!-- Step 6 -->
            <div class="relative flex flex-col md:flex-row items-center justify-between group">
                <div class="w-full md:w-[46%] order-3 md:order-1 hidden md:block"></div>

                <div class="w-12 h-12 rounded bg-primary-600 text-white font-black text-lg flex items-center justify-center shadow-sm ring-4 ring-white z-10 my-4 md:my-0 order-1 md:order-2 shrink-0">
                    6
                </div>

                <div class="w-full md:w-[46%] order-2 md:order-3">
                    <div class="p-6 sm:p-7 rounded bg-surface-card border border-slate-200 shadow-sm hover:border-primary-300 hover:shadow-md transition duration-300">
                        <div class="flex items-center justify-between mb-3">
                            <span class="px-2.5 py-1 rounded text-[11px] font-bold bg-primary-50 text-primary-600 uppercase tracking-wide">
                                Tahap 06
                            </span>
                            <span class="text-xs font-semibold text-slate-400">Monitoring Mandiri</span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 mb-2">Pantau Status Pengajuan Secara Real-Time</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mb-4">
                            Kapan saja Anda ingin memeriksa apakah berkas Anda sedang diverifikasi, dijadwalkan survei, atau disetujui, cukup masukkan Nomor Pengajuan dan Nomor HP Anda pada menu <strong>Lacak Berkas</strong>.
                        </p>
                        <a href="{{ route('public.tracking.index') }}" class="inline-flex items-center px-4 py-2 rounded text-xs font-bold uppercase tracking-[0.05em] text-white bg-primary-600 hover:bg-primary-700 shadow-xs transition">
                            <span>Buka Portal Lacak Berkas</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Section 2: Persyaratan Dokumen Umum (Checklist Grid) -->
<section class="py-16 sm:py-20 bg-[#f8fafb] border-y border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
            <div>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-teal-100 text-teal-800 mb-2">
                    Kelengkapan Berkas
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Dokumen yang Perlu Anda Siapkan
                </h2>
                <p class="mt-2 text-sm text-slate-600 max-w-2xl">
                    Pastikan seluruh berkas dalam kondisi jelas, tidak blur, dan sesuai dengan identitas calon penerima manfaat.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Dokumen 1 -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm hover:border-teal-300 transition">
                <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-700 flex items-center justify-center font-bold text-xl mb-4">
                    <svg class="w-6 h-6 text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/>
                    </svg>
                </div>
                <h3 class="font-bold text-base text-slate-900 mb-2">KTP & Kartu Keluarga</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Fotokopi/foto asli KTP pemohon dan KK yang masih berlaku untuk verifikasi domisili wilayah Kabupaten Cilacap.
                </p>
                <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] font-semibold text-teal-700">
                    Wajib untuk semua program
                </div>
            </div>

            <!-- Dokumen 2 -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm hover:border-teal-300 transition">
                <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-700 flex items-center justify-center font-bold text-xl mb-4">
                    <svg class="w-6 h-6 text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <h3 class="font-bold text-base text-slate-900 mb-2">SKTM dari Kelurahan/Desa</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Surat Keterangan Tidak Mampu resmi yang dikeluarkan oleh pihak Desa/Kelurahan setempat domisili mustahik.
                </p>
                <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] font-semibold text-teal-700">
                    Bukti formal status mustahik
                </div>
            </div>

            <!-- Dokumen 3 -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm hover:border-teal-300 transition">
                <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-700 flex items-center justify-center font-bold text-xl mb-4">
                    <svg class="w-6 h-6 text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-base text-slate-900 mb-2">Foto Kondisi Nyata</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Foto fisik rumah tampak depan/dalam (Benah Rumah) atau surat rujukan/resume medis dari dokter (Layanan Ambulans / Rumah Singgah).
                </p>
                <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] font-semibold text-teal-700">
                    Sesuai jenis bantuan
                </div>
            </div>

            <!-- Dokumen 4 -->
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-sm hover:border-teal-300 transition">
                <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-700 flex items-center justify-center font-bold text-xl mb-4">
                    <svg class="w-6 h-6 text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-base text-slate-900 mb-2">Kontak Aktif / WhatsApp</h3>
                <p class="text-xs text-slate-600 leading-relaxed">
                    Nomor telepon atau WhatsApp pemohon/pendamping yang selalu aktif agar tim survei dapat mengonfirmasi jadwal kunjungan.
                </p>
                <div class="mt-4 pt-3 border-t border-slate-100 text-[11px] font-semibold text-teal-700">
                    Koordinasi lapangan
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 3: FAQ (Tanya Jawab Pengajuan) -->
<section class="py-16 sm:py-20 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center space-y-3 mb-12">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-teal-50 text-teal-800 border border-teal-200/80 uppercase tracking-wider">
                FAQ Pengajuan
            </span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Pertanyaan yang Sering Diajukan
            </h2>
            <p class="text-sm text-slate-600">
                Temukan jawaban cepat atas pertanyaan seputar mekanisme pengajuan bantuan.
            </p>
        </div>

        <div class="space-y-4" x-data="{ activeAccordion: null }">
            <!-- FAQ 1 -->
            <div class="border border-slate-200 rounded-2xl overflow-hidden transition">
                <button @click="activeAccordion = activeAccordion === 1 ? null : 1" class="w-full flex justify-between items-center p-5 text-left bg-slate-50 hover:bg-slate-100/70 transition">
                    <span class="text-sm sm:text-base font-bold text-slate-900">Apakah ada biaya pendaftaran atau administrasi pengajuan?</span>
                    <svg class="w-5 h-5 text-teal-700 transform transition-transform duration-200" :class="{ 'rotate-180': activeAccordion === 1 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="activeAccordion === 1" x-collapse class="p-5 text-xs sm:text-sm text-slate-600 leading-relaxed bg-white border-t border-slate-200">
                    <strong>Sama sekali TIDAK ADA.</strong> Seluruh layanan pengajuan dan pendampingan bantuan di Lembaga Amil Zakat GSC Cilacap adalah <strong>100% GRATIS</strong> tanpa dipungut biaya apapun oleh pihak manapun. Waspadai pihak luar yang mengatasnamakan LAZ GSC dengan meminta imbalan.
                </div>
            </div>

            <!-- FAQ 2 -->
            <div class="border border-slate-200 rounded-2xl overflow-hidden transition">
                <button @click="activeAccordion = activeAccordion === 2 ? null : 2" class="w-full flex justify-between items-center p-5 text-left bg-slate-50 hover:bg-slate-100/70 transition">
                    <span class="text-sm sm:text-base font-bold text-slate-900">Berapa lama proses dari pengajuan hingga survei lapangan?</span>
                    <svg class="w-5 h-5 text-teal-700 transform transition-transform duration-200" :class="{ 'rotate-180': activeAccordion === 2 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="activeAccordion === 2" x-collapse class="p-5 text-xs sm:text-sm text-slate-600 leading-relaxed bg-white border-t border-slate-200">
                    Pemeriksaan berkas administrasi biasanya memerlukan waktu <strong>1 - 3 hari kerja</strong>. Jika berkas lengkap, tim surveyor akan menghubungi untuk menjadwalkan kunjungan lapangan dalam rentang <strong>3 - 7 hari kerja</strong> tergantung lokasi dan antrean program. Untuk kondisi darurat medis (layanan ambulans siaga), koordinasi dilakukan langsung secara cepat 24 jam.
                </div>
            </div>

            <!-- FAQ 3 -->
            <div class="border border-slate-200 rounded-2xl overflow-hidden transition">
                <button @click="activeAccordion = activeAccordion === 3 ? null : 3" class="w-full flex justify-between items-center p-5 text-left bg-slate-50 hover:bg-slate-100/70 transition">
                    <span class="text-sm sm:text-base font-bold text-slate-900">Bolehkah saya mendaftarkan tetangga atau kerabat yang membutuhkan?</span>
                    <svg class="w-5 h-5 text-teal-700 transform transition-transform duration-200" :class="{ 'rotate-180': activeAccordion === 3 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="activeAccordion === 3" x-collapse class="p-5 text-xs sm:text-sm text-slate-600 leading-relaxed bg-white border-t border-slate-200">
                    <strong>Boleh dan sangat dianjurkan.</strong> Anda dapat bertindak sebagai <em>pendamping/pengaju perantara</em>. Pastikan Anda memasukkan data identitas mustahik yang bersangkutan secara benar, serta mencantumkan nomor kontak pendamping yang dapat dihubungi tim survei.
                </div>
            </div>

            <!-- FAQ 4 -->
            <div class="border border-slate-200 rounded-2xl overflow-hidden transition">
                <button @click="activeAccordion = activeAccordion === 4 ? null : 4" class="w-full flex justify-between items-center p-5 text-left bg-slate-50 hover:bg-slate-100/70 transition">
                    <span class="text-sm sm:text-base font-bold text-slate-900">Bagaimana jika dokumen saya dinyatakan "Perlu Perbaikan"?</span>
                    <svg class="w-5 h-5 text-teal-700 transform transition-transform duration-200" :class="{ 'rotate-180': activeAccordion === 4 }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </button>
                <div x-show="activeAccordion === 4" x-collapse class="p-5 text-xs sm:text-sm text-slate-600 leading-relaxed bg-white border-t border-slate-200">
                    Tidak perlu khawatir. Anda tidak perlu mengulang pengisian dari awal. Cukup buka menu <strong>Lacak Berkas</strong>, masukkan Nomor Pengajuan dan Nomor HP Anda, lalu pada berkas yang diberi catatan revisi, Anda dapat mengunggah file dokumen yang baru.
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section 4: Helpdesk & Call to Action Card (Fresh Light Contrast Style) -->
<section class="py-14 sm:py-16 bg-gradient-to-br from-[#f0f9f8] via-[#e6f4f1] to-teal-50/70 border-t border-teal-100 text-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
            <div class="space-y-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-teal-100/90 text-teal-800 border border-teal-200 uppercase tracking-wider">
                    Layanan Konsultasi & Bantuan
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight leading-snug">
                    Mengalami Kesulitan Saat Mengajukan Permohonan?
                </h2>
                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed max-w-xl">
                    Petugas layanan mustahik LAZ GSC siap mendampingi Anda jika membutuhkan bantuan pengisian formulir, konsultasi kelayakan program, atau penanganan darurat ambulans.
                </p>
                <div class="pt-2">
                    <a href="https://wa.me/6285701223333" target="_blank" rel="noopener noreferrer" class="inline-flex items-center px-6 py-3.5 rounded text-xs sm:text-sm font-bold uppercase tracking-[0.05em] text-white bg-primary-600 hover:bg-primary-700 shadow-xs transition-all duration-200 group">
                        <span>Konsultasi via WhatsApp</span>
                    </a>
                </div>
            </div>

            <!-- Kantor & Jam Layanan Card -->
            <div class="bg-white rounded p-6 sm:p-8 border border-slate-200 text-xs text-slate-600 space-y-4 shadow-sm">
                <div class="flex items-center space-x-3 pb-3.5 border-b border-slate-100">
                    <div class="w-11 h-11 rounded bg-primary-600 text-white font-extrabold flex items-center justify-center text-sm shadow-xs ring-4 ring-primary-50">
                        GSC
                    </div>
                    <div>
                        <div class="font-bold text-slate-900 text-sm">Kantor Pusat Layanan LAZ GSC</div>
                        <div class="text-teal-700 font-medium text-[11px]">Gerak Sedekah Cilacap</div>
                    </div>
                </div>

                <div class="space-y-3">
                    <div class="flex items-start space-x-2.5">
                        <svg class="w-4 h-4 text-teal-600 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span class="leading-relaxed">Jalan Sulawesi, Perum Puri Tanjung Intan No.B2, Karang Lor, Gunungsimping, Cilacap Tengah 53224</span>
                    </div>
                    <div class="flex items-center space-x-2.5">
                        <svg class="w-4 h-4 text-teal-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>Senin - Jumat: 08.00 - 16.00 WIB</span>
                    </div>
                    <div class="flex items-center space-x-2.5">
                        <svg class="w-4 h-4 text-teal-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <span>Hotline Siaga Ambulans Kemanusiaan: 24 Jam Siaga</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
