<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-slate-900 leading-tight flex items-center space-x-2">
                    <span class="w-7 h-7 rounded-lg bg-teal-100 text-teal-700 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </span>
                    <span>Data Anak Asuh (Care Report)</span>
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Kelola data master santri/anak asuh binaan LAZ GSC, profil asrama/keluarga, dan akun pelaporan.
                </p>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('admin.anak-asuh.create') }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Anak Asuh
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Flash Message -->
            @if (session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center space-x-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <!-- 5 KPI Cards -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3">
                <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-2xs">
                    <span class="text-[11px] font-semibold text-slate-500 uppercase tracking-wider block">Total Anak Asuh</span>
                    <span class="text-2xl font-black text-slate-900 mt-1 block">{{ $stats['total'] }}</span>
                    <span class="text-[11px] text-slate-400 mt-0.5 block">Semua rekam data</span>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-2xs">
                    <span class="text-[11px] font-semibold text-emerald-600 uppercase tracking-wider block">Aktif Dibina</span>
                    <span class="text-2xl font-black text-emerald-700 mt-1 block">{{ $stats['aktif'] }}</span>
                    <span class="text-[11px] text-slate-400 mt-0.5 block">Status aktif</span>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-2xs">
                    <span class="text-[11px] font-semibold text-indigo-600 uppercase tracking-wider block">Tipe A (Asrama)</span>
                    <span class="text-2xl font-black text-indigo-700 mt-1 block">{{ $stats['tipe_a'] }}</span>
                    <span class="text-[11px] text-slate-400 mt-0.5 block">Santri pondok</span>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-2xs">
                    <span class="text-[11px] font-semibold text-amber-600 uppercase tracking-wider block">Tipe B (Keluarga)</span>
                    <span class="text-2xl font-black text-amber-700 mt-1 block">{{ $stats['tipe_b'] }}</span>
                    <span class="text-[11px] text-slate-400 mt-0.5 block">Non-asrama</span>
                </div>
                <div class="bg-white p-4 rounded-2xl border border-slate-200/90 shadow-2xs">
                    <span class="text-[11px] font-semibold text-teal-600 uppercase tracking-wider block">Punya Donatur</span>
                    <span class="text-2xl font-black text-teal-700 mt-1 block">{{ $stats['terpetakan'] }}</span>
                    <span class="text-[11px] text-slate-400 mt-0.5 block">Sudah ada orang tua asuh</span>
                </div>
            </div>

            <!-- Filter & Search Bar -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-4">
                <form method="GET" action="{{ route('admin.anak-asuh.index') }}" class="flex flex-col sm:flex-row gap-3 items-center">
                    <div class="flex-1 w-full relative">
                        <input type="text" name="q" value="{{ request('q') }}"
                               placeholder="Cari nama anak, kode (AA-...), sekolah, nama wali..."
                               class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5 pl-3 pr-10">
                        <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </div>
                    </div>

                    <div class="w-full sm:w-48">
                        <select name="tipe" onchange="this.form.submit()" class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                            <option value="">Semua Tipe</option>
                            <option value="A" {{ request('tipe') === 'A' ? 'selected' : '' }}>Tipe A (Asrama)</option>
                            <option value="B" {{ request('tipe') === 'B' ? 'selected' : '' }}>Tipe B (Keluarga)</option>
                        </select>
                    </div>

                    <div class="w-full sm:w-44">
                        <select name="status" onchange="this.form.submit()" class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                            <option value="">Semua Status</option>
                            <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="lulus" {{ request('status') === 'lulus' ? 'selected' : '' }}>Lulus</option>
                            <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>

                    @if(request()->hasAny(['q', 'tipe', 'status']))
                        <a href="{{ route('admin.anak-asuh.index') }}" class="px-3 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 border border-slate-300 transition shrink-0">
                            Reset
                        </a>
                    @endif
                </form>
            </div>

            <!-- Table Card -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-xs text-left">
                        <thead class="bg-slate-50/75 text-slate-600 font-bold uppercase tracking-wider text-[11px]">
                            <tr>
                                <th class="py-3 px-4">Anak Asuh</th>
                                <th class="py-3 px-4">Tipe & Usia</th>
                                <th class="py-3 px-4">Sekolah & Kelas</th>
                                <th class="py-3 px-4">Wali / Asrama</th>
                                <th class="py-3 px-4 text-center">Donatur</th>
                                <th class="py-3 px-4 text-center">Status</th>
                                <th class="py-3 px-4 text-center">Akun Login</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-slate-700">
                            @forelse ($anakAsuhList as $anak)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center space-x-3">
                                            @if ($anak->foto_url)
                                                <img src="{{ $anak->foto_url }}" alt="{{ $anak->nama }}" class="w-10 h-10 rounded-xl object-cover shrink-0 border border-slate-200">
                                            @else
                                                <div class="w-10 h-10 rounded-xl bg-teal-100 text-teal-700 font-bold flex items-center justify-center shrink-0 text-sm">
                                                    {{ strtoupper(substr($anak->nama, 0, 2)) }}
                                                </div>
                                            @endif
                                            <div>
                                                <a href="{{ route('admin.anak-asuh.show', $anak->id) }}" class="font-bold text-slate-900 hover:text-teal-700 text-xs block">
                                                    {{ $anak->nama }}
                                                </a>
                                                <span class="text-[11px] text-slate-500 font-mono">{{ $anak->kode }}</span>
                                                <span class="text-[10px] text-slate-400 ml-1">({{ $anak->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }})</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 whitespace-nowrap">
                                        @if ($anak->tipe === 'A')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                                Tipe A (Asrama)
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[10px] font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                                Tipe B (Keluarga)
                                            </span>
                                        @endif
                                        <div class="text-[11px] text-slate-500 mt-0.5">
                                            {{ $anak->usia ? $anak->usia . ' tahun' : '-' }}
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="font-medium text-slate-800 block">{{ $anak->sekolah ?? '-' }}</span>
                                        <span class="text-[11px] text-slate-500 block">Kelas: {{ $anak->kelas ?? '-' }}</span>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="font-medium text-slate-800 block">{{ $anak->wali_nama ?? '-' }}</span>
                                        <span class="text-[11px] text-slate-500 block">{{ $anak->wali_hubungan ? '('.$anak->wali_hubungan.') ' : '' }}{{ $anak->wali_hp ?? '' }}</span>
                                    </td>
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                        @if ($anak->active_sponsorships_count > 0)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-teal-50 text-teal-700 border border-teal-200">
                                                {{ $anak->active_sponsorships_count }} Donatur
                                            </span>
                                        @else
                                            <span class="text-[11px] text-slate-400 italic">Belum Ada</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                        @if ($anak->status === 'aktif')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                Aktif
                                            </span>
                                        @elseif ($anak->status === 'lulus')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                                Lulus
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                        @if ($anak->user)
                                            <span class="inline-flex items-center text-[11px] font-semibold text-emerald-600" title="{{ $anak->user->email }}">
                                                <svg class="w-3.5 h-3.5 mr-1 text-emerald-500" fill="currentColor" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                                </svg>
                                                Tersedia
                                            </span>
                                        @else
                                            <span class="text-[11px] text-rose-500 font-semibold">Belum Ada</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center space-x-1.5">
                                            <a href="{{ route('admin.anak-asuh.show', $anak->id) }}"
                                               class="p-1.5 rounded-lg text-slate-600 hover:text-teal-600 hover:bg-slate-100 transition"
                                               title="Lihat Detail">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </a>
                                            <a href="{{ route('admin.anak-asuh.edit', $anak->id) }}"
                                               class="p-1.5 rounded-lg text-slate-600 hover:text-indigo-600 hover:bg-slate-100 transition"
                                               title="Ubah Data">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-10 text-center text-slate-400">
                                        <svg class="w-12 h-12 mx-auto mb-2 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                        </svg>
                                        <p class="font-medium text-slate-600">Belum ada data anak asuh yang sesuai</p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">Silakan tambahkan data baru melalui tombol "Tambah Anak Asuh" di atas.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($anakAsuhList->hasPages())
                    <div class="px-4 py-3 border-t border-slate-100">
                        {{ $anakAsuhList->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>

