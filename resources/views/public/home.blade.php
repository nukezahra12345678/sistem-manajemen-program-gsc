@extends('layouts.public')

@section('title', 'Beranda Layanan Bantuan Umat')
@section('meta_description', 'Portal layanan bantuan LAZ Gerak Sedekah Cilacap untuk membantu masyarakat mengakses program secara lebih mudah, transparan, dan terarah.')

@section('content')
<!-- Hero Section: Full-Bleed Edge-to-Edge Banner (Overlay 2 Lapis Resmi Design System) -->
<section id="beranda" class="relative bg-slate-950 min-h-[460px] sm:min-h-[500px] lg:min-h-[580px] flex items-center overflow-hidden rounded-none">
    <!-- Full-Width Background Photograph of GSC Volunteers & Community -->
    <img src="{{ asset('images/hero_gsc.jpg') }}?v={{ filemtime(public_path('images/hero_gsc.jpg')) }}" 
         alt="Aksi Kemanusiaan dan Pendampingan Masyarakat LAZ GSC Cilacap" 
         class="absolute inset-0 w-full h-full object-cover object-center" 
         loading="eager">

    <!-- Overlay Gelap 2 Lapis Resmi -->
    <div class="absolute inset-0" style="background: rgba(0, 0, 0, 0.25);"></div>
    <div class="absolute inset-0" style="background: linear-gradient(to right, rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0.40), transparent);"></div>

    <!-- Content Container -->
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 pt-24 pb-12 sm:pt-28 sm:pb-16 w-full">
        <div class="max-w-2xl space-y-4 text-left">
            
            <!-- Editorial Eyebrow (Garis 32px x 2px #FBBF24 + teks #FCD34D) -->
            <div class="inline-flex items-center space-x-3 text-[11px] sm:text-xs font-bold text-amber-300 tracking-[0.18em] uppercase drop-shadow-sm" data-aos="fade-down" data-aos-duration="700">
                <span class="w-8 h-[2px] bg-amber-400 shrink-0"></span>
                <span>Layanan Bantuan LAZ GSC Cilacap</span>
            </div>

            <!-- Hero Headline (30px / 48px / 60px, font-black, -0.03em, 1.15) -->
            <h1 class="text-[30px] sm:text-[48px] lg:text-[60px] font-black text-white tracking-[-0.03em] leading-[1.15] drop-shadow-md" data-aos="fade-up" data-aos-delay="100" data-aos-duration="800">
                Bersama GSC, Hadirkan <span class="text-primary-300">Harapan</span> dan Kebaikan
            </h1>

            <!-- Hero Subtitle -->
            <p class="text-xs sm:text-sm lg:text-base text-white/90 font-medium leading-relaxed max-w-xl drop-shadow-xs" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
                LAZ Gerak Sedekah Cilacap hadir untuk memfasilitasi masyarakat dalam mengakses layanan bantuan yang lebih mudah, terarah, dan transparan. Bersama kita kuatkan mustahik dan hadirkan manfaat nyata bagi sesama.
            </p>

            <!-- Action Button -->
            <div class="pt-2 flex flex-wrap items-center gap-3" data-aos="fade-up" data-aos-delay="300" data-aos-duration="800">
                <a href="#program" @click.prevent="scrollToSection('program')" class="inline-flex items-center justify-center px-6 py-3 rounded text-xs sm:text-sm font-bold tracking-[0.05em] uppercase text-white bg-primary-600 hover:bg-primary-700 shadow-sm transition duration-200">
                    Jelajahi Program
                </a>
                <a href="{{ route('public.tracking.index') }}" class="inline-flex items-center justify-center px-6 py-3 rounded text-xs sm:text-sm font-bold tracking-[0.05em] uppercase text-white bg-white/10 hover:bg-white/20 border-[1.5px] border-white/75 backdrop-blur-xs transition duration-200">
                    Cek Status
                </a>
            </div>

            <!-- Trust Highlights Badges in White/Slate -->
            <div class="pt-4 border-t border-white/15 flex flex-wrap items-center gap-y-2 gap-x-5 text-[11px] sm:text-xs text-slate-200" data-aos="fade-up" data-aos-delay="400" data-aos-duration="800">
                <div class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-teal-400 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-medium">Penyaluran Transparan</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-teal-400 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-medium">Verifikasi Faktual</span>
                </div>
                <div class="flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-teal-400 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-medium">Amanah Mustahik</span>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ========================================== -->
<!-- 2. SECTION TENTANG GSC (PROFIL LENGKAP)    -->
<!-- ========================================== -->
<div id="tentang" class="scroll-mt-20">
    <!-- Hero Banner Mengenal Lebih Dekat LAZ GSC -->
    <section class="relative bg-surface-alt pt-14 pb-16 lg:pt-20 lg:pb-20 border-b border-slate-200 overflow-hidden rounded-none">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-12 text-center space-y-4" data-aos="fade-up">
            <div class="inline-flex items-center justify-center space-x-3 text-[11px] sm:text-xs font-bold uppercase tracking-[0.18em] text-primary-600">
                <span class="w-8 h-[2px] bg-primary-600 shrink-0"></span>
                <span>Profil Resmi Lembaga Amil Zakat GSC</span>
            </div>

            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-[-0.025em] leading-[1.2]">
                Mengenal Lebih Dekat <span class="text-primary-600">LAZ GSC</span>
            </h2>

            <p class="text-base sm:text-lg text-slate-600 max-w-2xl mx-auto leading-relaxed">
                Melayani dengan Kepedulian, Bertumbuh Bersama Masyarakat. Perjalanan dedikasi, arah perjuangan, serta amanah kepengurusan dalam menghadirkan kebaikan dan kemaslahatan bagi masyarakat Kabupaten Cilacap.
            </p>

            <!-- Quick Jump Navigation Pills -->
            <div class="pt-4 flex flex-wrap justify-center items-center gap-2 sm:gap-3 text-xs sm:text-sm font-semibold">
                <a href="#sejarah" @click.prevent="scrollToSection('sejarah')" class="px-4 py-2 rounded-lg bg-white text-slate-700 border border-slate-200 shadow-sm hover:border-teal-300 hover:text-teal-700 transition">
                    Sejarah Lembaga
                </a>
                <a href="#visi-misi" @click.prevent="scrollToSection('visi-misi')" class="px-4 py-2 rounded-lg bg-white text-slate-700 border border-slate-200 shadow-sm hover:border-teal-300 hover:text-teal-700 transition">
                    Visi & Misi
                </a>
            </div>
        </div>
    </section>

    <!-- Sub-Section 1: Sejarah Lembaga (Modern Editorial Showcase) -->
    <section id="sejarah" class="py-16 sm:py-24 bg-white relative scroll-mt-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
                
                <!-- Left: Historical Narrative & Values -->
                <div class="lg:col-span-7 space-y-6" data-aos="fade-right">
                    <div>
                        <span class="text-xs font-bold text-teal-700 uppercase tracking-[0.2em] block mb-2">
                            Dedikasi Sejak 2014
                        </span>
                        <h3 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                            Sejarah Lembaga
                        </h3>
                        <p class="text-base text-teal-800 font-medium mt-1">
                            Perjalanan kami dalam mensejahterakan masyarakat Cilacap
                        </p>
                    </div>

                    <div class="space-y-4 text-slate-600 leading-relaxed text-sm sm:text-base">
                        <p class="first-letter:text-4xl first-letter:font-black first-letter:text-teal-700 first-letter:mr-2 first-letter:float-left">
                            LAZ Gerak Sedekah Cilacap didirikan dengan semangat untuk memberikan kontribusi nyata bagi kesejahteraan masyarakat di Kabupaten Cilacap. Berawal dari kepedulian sekelompok aktivis sosial yang melihat berbagai permasalahan sosial ekonomi di masyarakat, terbentuklah sebuah gerakan filantropi yang terorganisir dan profesional.
                        </p>
                        
                        <div class="p-5 rounded-2xl bg-[#f8fafb] border-l-4 border-teal-600 text-slate-700 italic text-sm sm:text-base">
                            “Komitmen kami adalah menjadi jembatan antara para donatur dengan masyarakat yang membutuhkan, dengan mengedepankan transparansi, akuntabilitas, dan profesionalitas dalam setiap program yang dijalankan. Kami percaya bahwa setiap rupiah yang diamanahkan kepada kami adalah titipan yang harus dikelola dengan sebaik-baiknya.”
                        </div>

                        <p>
                            Hingga saat ini, LAZ Gerak Sedekah Cilacap terus berkembang dan memperluas jangkauan program untuk memberikan manfaat yang lebih luas kepada masyarakat Kabupaten Cilacap.
                        </p>
                    </div>

                    <!-- Three Highlights Counter Cards -->
                    <div class="pt-4 grid grid-cols-3 gap-4 border-t border-slate-100">
                        <div class="p-3 sm:p-4 rounded-2xl bg-teal-50/60 border border-teal-100 text-center">
                            <span class="block text-xl sm:text-2xl font-black text-teal-800">10+ Th</span>
                            <span class="text-[11px] text-slate-600 font-medium">Dedikasi Sosial</span>
                        </div>
                        <div class="p-3 sm:p-4 rounded-2xl bg-teal-50/60 border border-teal-100 text-center">
                            <span class="block text-xl sm:text-2xl font-black text-teal-800">5 Pilar</span>
                            <span class="text-[11px] text-slate-600 font-medium">Layanan Bantuan</span>
                        </div>
                        <div class="p-3 sm:p-4 rounded-2xl bg-teal-50/60 border border-teal-100 text-center">
                            <span class="block text-xl sm:text-2xl font-black text-teal-800">100%</span>
                            <span class="text-[11px] text-slate-600 font-medium">Faktual & Amanah</span>
                        </div>
                    </div>
                </div>

                <!-- Right: Real Documentation Showcase with Modern Layered Backdrop -->
                <div class="lg:col-span-5" data-aos="fade-left">
                    <div class="relative mx-auto max-w-md lg:max-w-none">
                        <!-- Decorative Soft Backdrop -->
                        <div class="absolute -top-3 -right-3 -bottom-3 -left-3 bg-primary-100/70 rounded -rotate-1 transform"></div>

                        <!-- Main Image Frame -->
                        <div class="relative rounded overflow-hidden bg-white p-2.5 shadow-lg border border-slate-200">
                            <img src="{{ asset('images/sejarah-lembaga.jpg') }}" 
                                 alt="Dokumentasi Kebersamaan Relawan dan Penerima Manfaat LAZ GSC Cilacap" 
                                 class="w-full h-80 sm:h-96 object-cover rounded" 
                                 loading="lazy">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Sub-Section 2: Visi & Misi (Modern Card Architecture) -->
    <section id="visi-misi" class="py-16 sm:py-24 bg-surface-alt border-t border-slate-200 scroll-mt-20 rounded-none">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
            <div class="text-center space-y-3 mb-14" data-aos="fade-up">
                <div class="inline-flex items-center justify-center space-x-3 text-[11px] sm:text-xs font-bold uppercase tracking-[0.18em] text-primary-600">
                    <span class="w-8 h-[2px] bg-primary-600 shrink-0"></span>
                    <span>Komitmen &amp; Nilai Dasar</span>
                </div>
                <h3 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-[-0.025em]">
                    Visi &amp; Misi
                </h3>
                <p class="text-sm text-slate-600 max-w-xl mx-auto">
                    Tujuan dan komitmen kami untuk masyarakat
                </p>
            </div>

            <div class="space-y-8 max-w-5xl mx-auto">
                <!-- Visi Statement Card (Official 18px radius + #077A97 diagonal pattern) -->
                <div class="relative bg-statement-card rounded-statement p-8 sm:p-12 text-white shadow-lg overflow-hidden" data-aos="fade-up">
                    <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center gap-6">
                        <div class="w-14 h-14 rounded bg-white/15 border border-white/25 flex items-center justify-center shrink-0 text-white">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                        </div>
                        <div class="space-y-2">
                            <div class="inline-flex items-center space-x-2.5 text-[11px] font-bold uppercase tracking-[0.18em] text-amber-300">
                                <span class="w-8 h-[2px] bg-amber-400 shrink-0"></span>
                                <span>Visi Lembaga</span>
                            </div>
                            <p class="text-xl sm:text-2xl lg:text-3xl font-bold text-white leading-snug">
                                “Menjadi lembaga filantropi profesional dalam mensejahterakan masyarakat di Kabupaten Cilacap”
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Misi 3-Pillars Grid -->
                <div>
                    <div class="mb-4">
                        <h4 class="text-base font-bold text-slate-900 uppercase tracking-wider">
                            Tiga Pilar Misi Utama:
                        </h4>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <!-- Misi 1 -->
                        <div class="bg-[#f8fafb] rounded-3xl p-7 border border-slate-200/80 hover:border-teal-300 hover:shadow-md transition duration-300 space-y-3 flex flex-col justify-between" data-aos="fade-up" data-aos-delay="100">
                            <div>
                                <div class="h-14 mb-4 flex items-center">
                                    <img src="{{ asset('images/icons/misi-kesejahteraan.png') }}" alt="Kesejahteraan Mustahik" class="w-14 h-14 object-contain drop-shadow-md">
                                </div>
                                <h5 class="font-bold text-base text-slate-900 leading-snug">
                                    Kesejahteraan Mustahik
                                </h5>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mt-2">
                                    Memfasilitasi kesejahteraan dhuafa di Kabupaten Cilacap melalui pelayanan bantuan terarah, renovasi hunian layak, dan pendampingan ekonomi.
                                </p>
                            </div>
                            <div class="text-[11px] font-semibold text-teal-700 pt-2 border-t border-slate-200/60">
                                Fokus: Dhuafa & Mustahik
                            </div>
                        </div>

                        <!-- Misi 2 -->
                        <div class="bg-[#f8fafb] rounded-3xl p-7 border border-slate-200/80 hover:border-teal-300 hover:shadow-md transition duration-300 space-y-3 flex flex-col justify-between" data-aos="fade-up" data-aos-delay="200">
                            <div>
                                <div class="h-14 mb-4 flex items-center">
                                    <img src="{{ asset('images/icons/misi-silaturahmi.png') }}" alt="Silaturahmi Global" class="w-14 h-14 object-contain drop-shadow-md">
                                </div>
                                <h5 class="font-bold text-base text-slate-900 leading-snug">
                                    Silaturahmi Global
                                </h5>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mt-2">
                                    Menjadi wadah silaturahmi warga Cilacap di seluruh dunia untuk menyatukan kepedulian dan mengalirkan kontribusi bagi tanah kelahiran.
                                </p>
                            </div>
                            <div class="text-[11px] font-semibold text-teal-700 pt-2 border-t border-slate-200/60">
                                Fokus: Sinergi Diaspora & Perantau
                            </div>
                        </div>

                        <!-- Misi 3 -->
                        <div class="bg-[#f8fafb] rounded-3xl p-7 border border-slate-200/80 hover:border-teal-300 hover:shadow-md transition duration-300 space-y-3 flex flex-col justify-between" data-aos="fade-up" data-aos-delay="300">
                            <div>
                                <div class="h-14 mb-4 flex items-center">
                                    <img src="{{ asset('images/icons/misi-keunggulan.png') }}" alt="Keunggulan Insani" class="w-14 h-14 object-contain drop-shadow-md">
                                </div>
                                <h5 class="font-bold text-base text-slate-900 leading-snug">
                                    Keunggulan Insani
                                </h5>
                                <p class="text-xs sm:text-sm text-slate-600 leading-relaxed mt-2">
                                    Mengoptimalkan seluruh aspek sumber daya melalui keunggulan insani dengan penguatan tata kelola profesional dan etika syariah.
                                </p>
                            </div>
                            <div class="text-[11px] font-semibold text-teal-700 pt-2 border-t border-slate-200/60">
                                Fokus: Kapasitas SDM & Integritas
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


</div>

<!-- Bagian Program Unggulan -->
<section id="program" class="py-16 sm:py-24 bg-white border-t border-slate-200 scroll-mt-20 rounded-none">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
        <!-- Section Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4" data-aos="fade-up">
            <div>
                <div class="inline-flex items-center space-x-3 text-[11px] sm:text-xs font-bold uppercase tracking-[0.18em] text-primary-600 mb-2">
                    <span class="w-8 h-[2px] bg-primary-600 shrink-0"></span>
                    <span>Layanan Bantuan Resmi</span>
                </div>
                <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-[-0.025em]">
                    Program Bantuan untuk Masyarakat
                </h2>
                <p class="mt-2 text-sm sm:text-base text-slate-600 max-w-2xl">
                    Kenali berbagai program GSC dan temukan layanan yang sesuai dengan kebutuhan Anda.
                </p>
            </div>

            <a href="{{ route('public.programs.index') }}" class="inline-flex items-center text-sm font-bold text-teal-700 hover:text-teal-800 transition shrink-0 group">
                <span>Lihat Semua Program</span>
                <svg class="w-4 h-4 ml-1.5 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>
        </div>

        <!-- Program Cards Grid (Inspired by Dompet Dhuafa modern layout) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse ($featuredPrograms as $prog)
                <a href="{{ route('public.programs.show', $prog->slug) }}" class="bg-white rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md hover:border-teal-300 transition duration-300 flex flex-col overflow-hidden group cursor-pointer" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 + 100 }}">
                    <!-- Program Photo Container -->
                    <div class="relative h-52 sm:h-56 bg-slate-100 overflow-hidden">
                        <img src="{{ $prog->foto_url }}" alt="{{ $prog->nama }}" class="w-full h-full object-cover object-center group-hover:scale-105 transition duration-500" loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-900/60 via-transparent to-transparent"></div>

                        @if ($prog->survei_wajib)
                            <div class="absolute bottom-3 left-3 flex items-center text-[11px] font-medium text-amber-200 bg-slate-900/80 backdrop-blur-sm px-2.5 py-1 rounded-md">
                                <svg class="w-3.5 h-3.5 mr-1 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Survei Faktual Lapangan
                            </div>
                        @endif
                    </div>

                    <!-- Card Body -->
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-slate-900 group-hover:text-teal-700 transition leading-snug">
                            {{ $prog->nama }}
                        </h3>

                        <p class="mt-2 text-xs sm:text-sm text-slate-600 line-clamp-3 leading-relaxed">
                            {{ $prog->deskripsi }}
                        </p>
                    </div>
                </a>
            @empty
                <div class="col-span-3 text-center py-12 bg-white rounded-3xl border border-dashed border-slate-300">
                    <p class="text-slate-500">Saat ini belum ada program bantuan aktif yang dibuka.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Bagian Cara Pengajuan -->
<section id="cara-pengajuan" class="py-16 sm:py-20 bg-surface-alt border-t border-slate-200 scroll-mt-20 rounded-none">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-12">
        <div class="max-w-3xl mx-auto text-center space-y-3 mb-14" data-aos="fade-up">
            <div class="inline-flex items-center justify-center space-x-3 text-[11px] sm:text-xs font-bold uppercase tracking-[0.18em] text-primary-600">
                <span class="w-8 h-[2px] bg-primary-600 shrink-0"></span>
                <span>Alur Layanan</span>
            </div>
            <h2 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-slate-900 tracking-[-0.025em]">
                Tata Cara Pengajuan Bantuan
            </h2>
            <p class="text-sm sm:text-base text-slate-600">
                Pahami tahapan pengajuan yang terarah dan transparan sebelum mengirimkan permohonan Anda.
            </p>
        </div>

        <!-- 4 Step Flow -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 relative">
            <!-- Step 1 -->
            <div class="relative bg-white rounded p-6 border border-slate-200 flex flex-col justify-between space-y-4" data-aos="fade-up" data-aos-delay="100">
                <div>
                    <div class="w-10 h-10 rounded bg-primary-600 text-white font-extrabold text-sm flex items-center justify-center mb-4">
                        1
                    </div>
                    <h3 class="font-bold text-base text-slate-900 mb-2">
                        Pilih Program
                    </h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Pilih jenis bantuan yang sesuai dengan kebutuhan mendesak Anda (Benah Rumah, Ambulans, Rumah Singgah, atau Beasiswa).
                    </p>
                </div>
                <div class="pt-3 border-t border-slate-200/60 text-[11px] text-primary-600 font-semibold">
                    Langkah 1: Eksplorasi
                </div>
            </div>

            <!-- Step 2 -->
            <div class="relative bg-white rounded p-6 border border-slate-200 flex flex-col justify-between space-y-4" data-aos="fade-up" data-aos-delay="200">
                <div>
                    <div class="w-10 h-10 rounded bg-primary-600 text-white font-extrabold text-sm flex items-center justify-center mb-4">
                        2
                    </div>
                    <h3 class="font-bold text-base text-slate-900 mb-2">
                        Pelajari Syarat
                    </h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Klik program pilihan untuk membaca kriteria sasaran, manfaat bantuan, dan berkas dokumen yang disyaratkan.
                    </p>
                </div>
                <div class="pt-3 border-t border-slate-200/60 text-[11px] text-primary-600 font-semibold">
                    Langkah 2: Pemahaman
                </div>
            </div>

            <!-- Step 3 -->
            <div class="relative bg-white rounded p-6 border border-slate-200 flex flex-col justify-between space-y-4" data-aos="fade-up" data-aos-delay="300">
                <div>
                    <div class="w-10 h-10 rounded bg-primary-600 text-white font-extrabold text-sm flex items-center justify-center mb-4">
                        3
                    </div>
                    <h3 class="font-bold text-base text-slate-900 mb-2">
                        Lengkapi Formulir
                    </h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Klik tombol “Ajukan Permohonan”, isi formulir identitas diri, jawab pertanyaan program, dan unggah berkas pendukung.
                    </p>
                </div>
                <div class="pt-3 border-t border-slate-200/60 text-[11px] text-primary-600 font-semibold">
                    Langkah 3: Registrasi
                </div>
            </div>

            <!-- Step 4 -->
            <div class="relative bg-white rounded p-6 border border-slate-200 flex flex-col justify-between space-y-4" data-aos="fade-up" data-aos-delay="400">
                <div>
                    <div class="w-10 h-10 rounded bg-primary-600 text-white font-extrabold text-sm flex items-center justify-center mb-4">
                        4
                    </div>
                    <h3 class="font-bold text-base text-slate-900 mb-2">
                        Pantau Status
                    </h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Gunakan NIK KTP atau nomor HP Anda pada fitur Cek Status untuk memantau proses verifikasi dan survei.
                    </p>
                </div>
                <div class="pt-3 border-t border-slate-200/60 text-[11px] text-primary-600 font-semibold">
                    Langkah 4: Monitoring
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bagian Kotak Aspirasi & Ide Program (Statement Card Resmi #077A97) -->
<section id="kotak-saran" class="py-16 sm:py-20 bg-white border-t border-slate-200 scroll-mt-20 relative rounded-none">
    <div class="max-w-2xl mx-auto px-4 sm:px-6">
        <!-- Statement Card Resmi -->
        <div class="bg-statement-card text-white rounded-statement p-6 sm:p-9 shadow-xl relative overflow-hidden" data-aos="fade-up">
            <div class="relative z-10">
                <!-- Header di Dalam Kartu -->
                <div class="text-center mb-7 space-y-2">
                    <div class="inline-flex items-center justify-center space-x-2.5 text-[11px] font-bold uppercase tracking-[0.18em] text-amber-300">
                        <span class="w-8 h-[2px] bg-amber-400 shrink-0"></span>
                        <span>Kotak Aspirasi Program</span>
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold tracking-[-0.025em] text-white leading-tight">
                        Punya Ide Program untuk LAZ GSC?
                    </h2>
                    <p class="text-xs sm:text-sm text-teal-50 max-w-lg mx-auto leading-relaxed">
                        Sampaikan usulan program kebaikan atau kebutuhan bantuan di lingkungan Anda untuk dikaji oleh Tim Program LAZ Gerak Sedekah Cilacap.
                    </p>
                </div>

                @if(session('saran_success'))
                    <div class="mb-5 p-4 bg-emerald-500/20 border border-emerald-400/40 rounded-2xl flex items-center space-x-3 text-xs text-emerald-100 shadow-sm animate-fade-in backdrop-blur-sm">
                        <div class="w-7 h-7 rounded-full bg-emerald-400 text-teal-950 flex items-center justify-center shrink-0 font-bold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div>
                            <strong class="font-bold block text-white">Alhamdulillah, usulan berhasil dikirimkan!</strong>
                            <span class="text-emerald-100/90">{{ session('saran_success') }}</span>
                        </div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-5 p-3.5 bg-rose-500/20 border border-rose-400/40 rounded-xl text-xs text-rose-100 backdrop-blur-sm">
                        <ul class="list-disc pl-4 space-y-0.5">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('public.suggestions.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label for="judul_program" class="block text-xs font-bold text-teal-100 mb-1.5">
                            Ide / Usulan Program <span class="text-rose-300">*</span>
                        </label>
                        <input type="text" name="judul_program" id="judul_program" required value="{{ old('judul_program') }}"
                            placeholder="Contoh: Bantuan Gerobak Berkah untuk Pedagang Kecil"
                            class="w-full px-4 py-2.5 rounded-xl bg-white text-slate-900 placeholder-slate-400 border border-transparent focus:outline-none focus:ring-2 focus:ring-teal-300 transition text-xs">
                    </div>

                    <div>
                        <label for="alasan" class="block text-xs font-bold text-teal-100 mb-1.5">
                            Ceritakan Singkat Tentang Ide Ini <span class="text-rose-300">*</span>
                        </label>
                        <textarea name="alasan" id="alasan" rows="3" required
                            placeholder="Ceritakan mengapa program ini bermanfaat dan siapa sasaran penerimanya..."
                            class="w-full px-4 py-2.5 rounded-xl bg-white text-slate-900 placeholder-slate-400 border border-transparent focus:outline-none focus:ring-2 focus:ring-teal-300 transition resize-y text-xs">{{ old('alasan') }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-0.5">
                        <div>
                            <label for="nama" class="block text-xs font-medium text-teal-200 mb-1">
                                Nama Anda <span class="text-teal-300/70 font-normal">(Boleh kosong / Anonim)</span>
                            </label>
                            <input type="text" name="nama" id="nama" value="{{ old('nama') }}"
                                placeholder="Ahmad Fauzi / Hamba Allah"
                                class="w-full px-3.5 py-2 rounded-xl bg-white text-slate-900 placeholder-slate-400 border border-transparent focus:outline-none focus:ring-2 focus:ring-teal-300 transition text-xs">
                        </div>
                        <div>
                            <label for="kontak" class="block text-xs font-medium text-teal-200 mb-1">
                                No. WhatsApp <span class="text-teal-300/70 font-normal">(Opsional)</span>
                            </label>
                            <input type="text" name="kontak" id="kontak" value="{{ old('kontak') }}"
                                placeholder="0812xxxx"
                                class="w-full px-3.5 py-2 rounded-xl bg-white text-slate-900 placeholder-slate-400 border border-transparent focus:outline-none focus:ring-2 focus:ring-teal-300 transition text-xs">
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                            class="w-full inline-flex items-center justify-center px-6 py-3.5 rounded-xl text-xs sm:text-sm font-bold text-teal-900 bg-white hover:bg-teal-50 shadow-lg shadow-teal-950/20 transition-all hover:-translate-y-0.5">
                            <svg class="w-4 h-4 mr-2 text-teal-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                            </svg>
                            <span>Kirimkan Saran Program</span>
                        </button>
                        <div class="flex items-center justify-center space-x-1.5 text-[11px] text-teal-200/80 mt-2.5">
                            <svg class="w-3.5 h-3.5 text-teal-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            <span>Usulan Anda akan ditelaah langsung oleh Tim Program LAZ Gerak Sedekah Cilacap.</span>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action: Lacak Status Berkas & Katalog (Bagian Bawah) -->
<section id="lacak-berkas" class="py-16 sm:py-20 bg-surface-alt border-t border-slate-200 text-center relative overflow-hidden rounded-none">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-12 text-center space-y-4" data-aos="fade-up">
        <div class="inline-flex items-center justify-center space-x-3 text-[11px] sm:text-xs font-bold uppercase tracking-[0.18em] text-primary-600">
            <span class="w-8 h-[2px] bg-primary-600 shrink-0"></span>
            <span>Layanan Mandiri Pemohon</span>
        </div>

        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-[-0.025em]">
            Sudah Mengajukan Permohonan Bantuan?
        </h2>
        <p class="text-sm sm:text-base text-slate-600 max-w-2xl mx-auto leading-relaxed">
            Periksa status verifikasi berkas, jadwal survei lapangan, atau instruksi perbaikan dokumen Anda secara langsung, mudah, dan transparan.
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-3 pt-2">
            <a href="{{ route('public.tracking.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3.5 rounded-xl text-sm font-bold text-white bg-teal-600 hover:bg-teal-700 shadow-md shadow-teal-900/20 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <span>Lacak Status Pengajuan Anda</span>
            </a>
            <a href="{{ route('public.programs.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-3.5 rounded-lg text-sm font-bold text-slate-700 bg-white border border-slate-200 hover:bg-slate-100 shadow-sm transition">
                <span>Buka Katalog Program Bantuan</span>
            </a>
        </div>

        <p class="text-xs text-slate-400">
            Cukup siapkan NIK KTP Anda atau Nomor Registrasi Pengajuan beserta Nomor WhatsApp pemohon.
        </p>
    </div>
</section>
@endsection
