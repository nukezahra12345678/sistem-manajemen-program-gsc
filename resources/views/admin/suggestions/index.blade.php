<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center space-x-2.5 mb-1">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-teal-100 text-teal-800 uppercase">
                        Aspirasi Publik
                    </span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-teal-50 text-teal-700 border border-teal-200">
                        {{ $suggestions->total() }} Usulan Masuk
                    </span>
                </div>
                <h2 class="font-bold text-xl text-slate-900 leading-tight">
                    Kotak Usulan & Saran Program
                </h2>
                <p class="text-xs text-slate-500">Kelola dan kaji gagasan program kebaikan dari masyarakat yang dikirim melalui beranda website.</p>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('home') }}#kotak-saran" target="_blank" class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold text-teal-700 bg-teal-50 border border-teal-200 hover:bg-teal-100 transition shadow-sm">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    Lihat Form di Beranda
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Flash Alerts -->
            @if (session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-2 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- Search & Live Auto Filter Bar -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sm:p-5" x-data="autoFilter('#table-container')">
                <form action="{{ route('admin.suggestions.index') }}" method="GET" @submit.prevent="filter()" class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-end">
                    <div class="sm:col-span-8 lg:col-span-8">
                        <label for="q" class="block text-xs font-semibold text-slate-600 mb-1 flex items-center justify-between">
                            <span>Pencarian Usulan</span>
                            <span x-show="loading" x-cloak class="text-[10px] text-teal-600 font-normal flex items-center">
                                <svg class="animate-spin mr-1 h-3 w-3 text-teal-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Memfilter...
                            </span>
                        </label>
                        <div class="relative">
                            <input type="text"
                                   name="q"
                                   id="q"
                                   value="{{ request('q') }}"
                                   @input.debounce.350ms="filter()"
                                   placeholder="Cari judul usulan, uraian, nama pengusul, atau nomor kontak..."
                                   class="w-full pl-9 pr-3.5 py-2 rounded-xl border border-slate-200 text-xs text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="sm:col-span-4 lg:col-span-4">
                        <label for="kategori" class="block text-xs font-semibold text-slate-600 mb-1">Kategori Program</label>
                        <div class="flex items-center space-x-2">
                            <select name="kategori" id="kategori" @change="filter()" class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 text-xs text-slate-900 focus:outline-none focus:ring-2 focus:ring-teal-500/20 focus:border-teal-600 bg-white">
                                <option value="">Semua Kategori</option>
                                <option value="Sosial & Kemanusiaan" {{ request('kategori') === 'Sosial & Kemanusiaan' ? 'selected' : '' }}>Sosial & Kemanusiaan</option>
                                <option value="Pendidikan & Beasiswa" {{ request('kategori') === 'Pendidikan & Beasiswa' ? 'selected' : '' }}>Pendidikan & Beasiswa</option>
                                <option value="Kesehatan Masyarakat" {{ request('kategori') === 'Kesehatan Masyarakat' ? 'selected' : '' }}>Kesehatan Masyarakat</option>
                                <option value="Ekonomi & Pemberdayaan" {{ request('kategori') === 'Ekonomi & Pemberdayaan' ? 'selected' : '' }}>Ekonomi & Pemberdayaan</option>
                                <option value="Dakwah & Advokasi" {{ request('kategori') === 'Dakwah & Advokasi' ? 'selected' : '' }}>Dakwah & Advokasi</option>
                                <option value="Lainnya" {{ request('kategori') === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            @if(request()->anyFilled(['q', 'kategori']))
                                <a href="{{ route('admin.suggestions.index') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-600 rounded-xl text-xs font-semibold transition shrink-0" title="Reset filter">
                                    Reset
                                </a>
                            @endif
                        </div>
                    </div>
                </form>
            </div>

            <!-- Suggestions List Container (Auto Filter Target) -->
            <div id="table-container">
                @if ($suggestions->isEmpty())
                    <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center">
                        <div class="w-16 h-16 mx-auto rounded-full bg-teal-50 text-teal-600 flex items-center justify-center mb-4">
                            <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 mb-1">Belum Ada Usulan Saran Program</h3>
                        <p class="text-xs text-slate-500 max-w-sm mx-auto">
                            @if(request()->anyFilled(['q', 'kategori']))
                                Tidak ditemukan data saran yang cocok dengan filter yang Anda gunakan.
                            @else
                                Aspirasi dan gagasan program dari pengunjung website yang dikirim melalui formulir beranda akan muncul di sini.
                            @endif
                        </p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($suggestions as $item)
                            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 hover:border-teal-300 transition">
                                <!-- Top Bar: Kategori & Tanggal -->
                                <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                                    <div class="flex items-center space-x-2">
                                        @if($item->kategori)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-teal-50 text-teal-800 border border-teal-200/60">
                                                {{ $item->kategori }}
                                            </span>
                                        @endif
                                    </div>
                                    <span class="text-xs text-slate-400">
                                        {{ $item->created_at->translatedFormat('d M Y, H:i') }} ({{ $item->created_at->diffForHumans() }})
                                    </span>
                                </div>

                                <!-- Judul Program -->
                                <h3 class="text-base font-bold text-slate-900 leading-snug mb-2">
                                    {{ $item->judul_program }}
                                </h3>

                                <!-- Uraian Alasan / Ide Program -->
                                <div class="p-3.5 bg-slate-50 rounded-xl text-xs text-slate-700 leading-relaxed whitespace-pre-line border border-slate-100 mb-4">
                                    {{ $item->alasan }}
                                </div>

                                <!-- Bottom Row: Pengusul & Aksi -->
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-3 border-t border-slate-100">
                                    <!-- Pengusul Info -->
                                    <div class="flex flex-wrap items-center gap-3 text-xs text-slate-600">
                                        <div class="inline-flex items-center space-x-1.5 font-medium text-slate-800">
                                            <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                            </svg>
                                            <span>{{ $item->nama_display }}</span>
                                        </div>

                                        @if($item->kontak)
                                            <div class="inline-flex items-center space-x-1.5 text-slate-500">
                                                <span>•</span>
                                                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                                </svg>
                                                <span>{{ $item->kontak }}</span>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Action Buttons -->
                                    <div class="flex items-center space-x-2 shrink-0">
                                        @php
                                            $cleanPhone = preg_replace('/[^0-9]/', '', $item->kontak ?? '');
                                            if (str_starts_with($cleanPhone, '0')) {
                                                $waPhone = '62' . substr($cleanPhone, 1);
                                            } else {
                                                $waPhone = $cleanPhone;
                                            }
                                            $hasWa = strlen($cleanPhone) >= 9;
                                        @endphp

                                        @if($hasWa)
                                            <a href="https://wa.me/{{ $waPhone }}?text={{ urlencode('Halo ' . $item->nama_display . ', kami dari tim LAZ GSC ingin menindaklanjuti usulan program Anda: *' . $item->judul_program . '*. Terima kasih atas usulan dan kepedulian Anda!') }}"
                                               target="_blank"
                                               class="inline-flex items-center px-3.5 py-1.5 rounded-xl text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 transition shadow-sm space-x-1.5">
                                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                                    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/>
                                                </svg>
                                                <span>Hubungi WA</span>
                                            </a>
                                        @endif

                                        <form action="{{ route('admin.suggestions.destroy', $item) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus usulan saran ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-semibold text-rose-600 hover:text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200/60 transition space-x-1" title="Hapus usulan">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <!-- Pagination -->
                        <div class="pt-4">
                            {{ $suggestions->links() }}
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
