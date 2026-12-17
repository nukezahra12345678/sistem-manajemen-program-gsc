@extends('layouts.public')

@section('title', 'Katalog Program Bantuan & Layanan Umat')
@section('meta_description', 'Daftar lengkap program bantuan sosial, kemanusiaan, hunian layak, kesehatan, dan pendidikan LAZ Gerak Sedekah Cilacap.')

@section('content')
<div class="py-8 lg:py-12 bg-[#f8fbfb]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Top Navigation / Breadcrumb -->
        <div class="mb-6">
            <nav class="flex items-center space-x-2 text-xs sm:text-sm text-slate-500 font-medium">
                <a href="{{ route('home') }}" class="hover:text-teal-700 transition flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Beranda</span>
                </a>
                <span class="text-slate-300">/</span>
                <span class="text-teal-800 font-semibold">Katalog Program</span>
            </nav>
        </div>

        <!-- Header Banner -->
        <div class="max-w-3xl mx-auto text-center mb-10 space-y-3">
            <p class="text-xs sm:text-sm font-bold uppercase tracking-wider text-teal-700">
                Katalog Pelayanan Umat
            </p>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                Daftar Program Bantuan GSC
            </h1>
            <p class="text-sm sm:text-base text-slate-600 leading-relaxed">
                Pilih dan pelajari rincian setiap program untuk mengetahui kriteria penerima manfaat, berkas persyaratan, serta tahapan penyalurannya sebelum mengajukan permohonan.
            </p>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="bg-white rounded-2xl border border-slate-200/80 p-4 sm:p-5 shadow-sm mb-10" x-data="autoFilter('#programs-grid')">
            <form action="{{ route('public.programs.index') }}" method="GET" @submit.prevent="filter()" class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <!-- Category Filter Tabs -->
                <div class="flex items-center space-x-2 w-full sm:w-auto overflow-x-auto pb-1 sm:pb-0">
                    <a href="{{ route('public.programs.index', array_filter(['q' => request('q')])) }}" class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition {{ !request('kategori') ? 'bg-teal-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        Semua Program
                    </a>
                    <a href="{{ route('public.programs.index', array_filter(['kategori' => 'bantuan', 'q' => request('q')])) }}" class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition {{ request('kategori') === 'bantuan' ? 'bg-teal-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        Program Bantuan
                    </a>
                    <a href="{{ route('public.programs.index', array_filter(['kategori' => 'kegiatan', 'q' => request('q')])) }}" class="px-4 py-2 rounded-xl text-xs font-bold whitespace-nowrap transition {{ request('kategori') === 'kegiatan' ? 'bg-teal-600 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        Kegiatan Dakwah
                    </a>
                </div>

                <!-- Search Input -->
                <div class="relative w-full sm:w-72">
                    <input type="text" name="q" value="{{ request('q') }}"
                           @input.debounce.350ms="filter()"
                           placeholder="Cari nama program..."
                           class="w-full text-xs rounded-xl border-slate-300 pl-9 pr-9 py-2.5 focus:border-teal-600 focus:ring-teal-600">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <div class="absolute right-3 top-3" x-show="loading" x-cloak>
                        <svg class="animate-spin h-4 w-4 text-teal-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                    @if (request('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif
                </div>
            </form>
        </div>

        <!-- Programs Grid -->
        <div id="programs-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse ($programs as $prog)
                <a href="{{ route('public.programs.show', $prog->slug) }}" class="bg-white rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md hover:border-teal-300 transition duration-300 flex flex-col overflow-hidden group cursor-pointer">
                    <!-- Program Photo -->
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
                        <h2 class="text-xl font-bold text-slate-900 group-hover:text-teal-700 transition leading-snug">
                            {{ $prog->nama }}
                        </h2>

                        <p class="mt-2 text-xs sm:text-sm text-slate-600 line-clamp-3 leading-relaxed">
                            {{ $prog->deskripsi }}
                        </p>
                    </div>
                </a>
            @empty
                <div class="col-span-3 text-center py-16 bg-white rounded-3xl border border-dashed border-slate-300 space-y-3">
                    <p class="text-sm font-medium text-slate-600">Tidak ada program yang sesuai dengan kriteria pencarian.</p>
                    <a href="{{ route('public.programs.index') }}" class="inline-flex items-center text-xs font-bold text-teal-700 hover:underline">
                        Reset Filter & Pencarian
                    </a>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
