<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="font-bold text-xl text-slate-900 leading-tight">
                    Pengelolaan Program Bantuan & Kegiatan
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Kelola data program, periode pendaftaran, persyaratan berkas, dan form isian dinamis.</p>
            </div>
            <div>
                <a href="{{ route('admin.programs.create') }}" class="inline-flex items-center px-3.5 py-2 rounded-lg text-xs font-semibold text-white bg-teal-700 hover:bg-teal-800 shadow-sm transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Program Baru
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            <!-- Flash Alert Messages -->
            @if (session('success'))
                <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm flex items-center shadow-2xs">
                    <svg class="w-4 h-4 mr-2 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm flex items-center shadow-2xs">
                    <svg class="w-4 h-4 mr-2 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Search & Filter Card -->
            <div class="bg-white rounded-xl border border-slate-200/90 shadow-2xs p-4 sm:p-5" x-data="autoFilter('#table-container')">
                <form action="{{ route('admin.programs.index') }}" method="GET" @submit.prevent="filter()" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 items-end">
                    <div class="lg:col-span-2">
                        <label for="q" class="block text-xs font-semibold text-slate-700 mb-1 flex items-center justify-between">
                            <span>Cari Program</span>
                            <span x-show="loading" x-cloak class="text-[10px] text-teal-700 font-normal flex items-center">
                                <svg class="animate-spin -ml-1 mr-1 h-3 w-3 text-teal-700" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Memfilter...
                            </span>
                        </label>
                        <div class="relative">
                            <input type="text" id="q" name="q" value="{{ request('q') }}"
                                   @input.debounce.350ms="filter()"
                                   placeholder="Ketik kode, nama, atau deskripsi..."
                                   class="w-full text-xs rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600 py-2 pl-3 pr-8">
                            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="jenis" class="block text-xs font-semibold text-slate-700 mb-1">Jenis Program</label>
                        <select id="jenis" name="jenis" @change="filter()" class="w-full text-xs rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600 py-2 px-3">
                            <option value="">Semua Jenis</option>
                            <option value="bantuan" {{ request('jenis') === 'bantuan' ? 'selected' : '' }}>Bantuan Sosial</option>
                            <option value="kegiatan" {{ request('jenis') === 'kegiatan' ? 'selected' : '' }}>Kegiatan & Dakwah</option>
                        </select>
                    </div>

                    <div class="flex items-end space-x-2">
                        <div class="flex-1">
                            <label for="status" class="block text-xs font-semibold text-slate-700 mb-1">Status Pendaftaran</label>
                            <select id="status" name="status" @change="filter()" class="w-full text-xs rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600 py-2 px-3">
                                <option value="">Semua Status</option>
                                <option value="buka" {{ request('status') === 'buka' ? 'selected' : '' }}>Buka (Aktif)</option>
                                <option value="tutup" {{ request('status') === 'tutup' ? 'selected' : '' }}>Tutup</option>
                                <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Dinonaktifkan (Arsip)</option>
                            </select>
                        </div>
                        @if (request()->hasAny(['q', 'jenis', 'status']))
                            <a href="{{ route('admin.programs.index') }}" title="Reset Filter" class="inline-flex items-center justify-center px-3 py-2 rounded-lg text-xs font-semibold text-slate-600 border border-slate-300 hover:bg-slate-50 transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Programs Table Card -->
            <div id="table-container" class="bg-white rounded-xl border border-slate-200/90 shadow-2xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50/80 border-b border-slate-200 text-slate-700 font-semibold uppercase tracking-wider text-[11px]">
                            <tr>
                                <th class="px-5 py-3">Urutan & Kode</th>
                                <th class="px-5 py-3">Nama Program</th>
                                <th class="px-5 py-3">Periode Pendaftaran</th>
                                <th class="px-5 py-3 text-center">Status</th>
                                <th class="px-5 py-3 text-center">Form & Dokumen</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-normal">
                            @forelse ($programs as $prog)
                                <tr class="hover:bg-slate-50/70 transition {{ $prog->trashed() ? 'bg-rose-50/30 opacity-75' : '' }}">
                                    <!-- Urutan & Kode -->
                                    <td class="px-5 py-3.5 whitespace-nowrap">
                                        <div class="flex items-center space-x-2">
                                            <span class="text-xs text-slate-400 font-mono">#{{ $prog->urutan }}</span>
                                            <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold font-mono bg-slate-100 text-slate-800 border border-slate-200">
                                                {{ $prog->kode }}
                                            </span>
                                        </div>
                                    </td>

                                    <!-- Nama & Jenis -->
                                    <td class="px-5 py-3.5">
                                        <div class="font-semibold text-slate-900 text-sm">
                                            {{ $prog->nama }}
                                        </div>
                                        <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                            <span class="inline-flex items-center text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 rounded {{ $prog->jenis === 'bantuan' ? 'bg-teal-50 text-teal-700 border border-teal-200/60' : 'bg-slate-100 text-slate-700 border border-slate-200' }}">
                                                {{ $prog->jenis }}
                                            </span>
                                            @if ($prog->survei_wajib)
                                                <span class="inline-flex items-center text-[10px] font-medium text-amber-700 bg-amber-50 px-2 py-0.5 rounded border border-amber-200/60">
                                                    Wajib Survei
                                                </span>
                                            @endif
                                            @if ($prog->trashed())
                                                <span class="inline-flex items-center text-[10px] font-medium text-rose-700 bg-rose-50 px-2 py-0.5 rounded border border-rose-200/60">
                                                    Dinonaktifkan
                                                </span>
                                            @endif
                                        </div>
                                    </td>

                                    <!-- Periode Buka - Tutup -->
                                    <td class="px-5 py-3.5 whitespace-nowrap text-xs">
                                        @if ($prog->periode_buka || $prog->periode_tutup)
                                            <div class="text-slate-800 font-medium">
                                                {{ $prog->periode_buka ? $prog->periode_buka->format('d/m/Y') : 'Tanpa batas awal' }}
                                                <span class="text-slate-400 font-normal mx-0.5">&ndash;</span>
                                                {{ $prog->periode_tutup ? $prog->periode_tutup->format('d/m/Y') : 'Seterusnya' }}
                                            </div>
                                            @if ($prog->isOpen())
                                                <span class="inline-flex items-center text-[11px] font-medium text-emerald-600 mt-0.5">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5"></span>
                                                    Dalam periode aktif
                                                </span>
                                            @else
                                                <span class="inline-flex items-center text-[11px] font-medium text-amber-600 mt-0.5">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 mr-1.5"></span>
                                                    Di luar jadwal
                                                </span>
                                            @endif
                                        @else
                                            <span class="text-slate-400 text-xs">Pendaftaran fleksibel</span>
                                        @endif
                                    </td>

                                    <!-- Status Pendaftaran (Toggle) -->
                                    <td class="px-5 py-3.5 whitespace-nowrap text-center">
                                        @if (! $prog->trashed())
                                            <form action="{{ route('admin.programs.toggle_status', $prog) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" title="Klik untuk mengubah status buka/tutup" class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium transition border {{ $prog->status_buka ? 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100' : 'bg-slate-100 text-slate-600 border-slate-200 hover:bg-slate-200' }}">
                                                    <span class="w-1.5 h-1.5 rounded-full mr-1.5 {{ $prog->status_buka ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                                    {{ $prog->status_buka ? 'Buka' : 'Tutup' }}
                                                </button>
                                            </form>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium bg-rose-50 text-rose-700 border border-rose-200">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Counts: Persyaratan & Form Fields (Clean SVG icons, no emojis) -->
                                    <td class="px-5 py-3.5 whitespace-nowrap text-center">
                                        <div class="inline-flex items-center space-x-1.5 text-xs">
                                            <a href="{{ route('admin.programs.requirements.index', $prog) }}"
                                               class="inline-flex items-center px-2.5 py-1 rounded-md text-slate-700 bg-slate-50 border border-slate-200 hover:bg-white hover:border-slate-300 hover:text-slate-900 transition shadow-2xs group"
                                               title="Kelola Dokumen Persyaratan">
                                                <svg class="w-3.5 h-3.5 mr-1.5 text-slate-400 group-hover:text-slate-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                                </svg>
                                                <span class="font-semibold text-slate-800">{{ $prog->requirements_count }}</span>
                                                <span class="text-slate-500 ml-1">Dokumen</span>
                                            </a>
                                            <a href="{{ route('admin.programs.fields.index', $prog) }}"
                                               class="inline-flex items-center px-2.5 py-1 rounded-md text-slate-700 bg-slate-50 border border-slate-200 hover:bg-white hover:border-slate-300 hover:text-slate-900 transition shadow-2xs group"
                                               title="Kelola Form Builder">
                                                <svg class="w-3.5 h-3.5 mr-1.5 text-slate-400 group-hover:text-slate-600 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                                                </svg>
                                                <span class="font-semibold text-slate-800">{{ $prog->form_fields_count }}</span>
                                                <span class="text-slate-500 ml-1">Kolom</span>
                                            </a>
                                        </div>
                                    </td>

                                    <!-- Action Buttons -->
                                    <td class="px-5 py-3.5 whitespace-nowrap text-right">
                                        <div class="flex items-center justify-end space-x-1">
                                            @if (! $prog->trashed())
                                                <!-- Pratinjau Formulir -->
                                                <a href="{{ route('admin.programs.fields.preview', $prog) }}" title="Pratinjau Formulir" class="p-1.5 rounded-md text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                    </svg>
                                                </a>

                                                <!-- Ubah Program -->
                                                <a href="{{ route('admin.programs.edit', $prog) }}" title="Ubah Program" class="p-1.5 rounded-md text-slate-400 hover:text-teal-700 hover:bg-teal-50 transition">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                    </svg>
                                                </a>

                                                <!-- Nonaktifkan Program -->
                                                <form action="{{ route('admin.programs.destroy', $prog) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menonaktifkan program \'{{ $prog->nama }}\'? Program tidak akan ditampilkan di situs publik.');" class="inline-block">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" title="Nonaktifkan Program" class="p-1.5 rounded-md text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            @else
                                                <!-- Pulihkan Program -->
                                                <form action="{{ route('admin.programs.restore', $prog->id) }}" method="POST" class="inline-block">
                                                    @csrf
                                                    <button type="submit" title="Aktifkan Kembali Program" class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-medium text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 transition">
                                                        Pulihkan
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-5 py-12 text-center text-slate-400 italic">
                                        Tidak ada data program yang sesuai dengan filter pencarian.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($programs->hasPages())
                    <div class="p-4 border-t border-slate-200 bg-slate-50">
                        {{ $programs->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
