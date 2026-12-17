<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <nav class="flex items-center space-x-2 text-xs text-slate-500 mb-1">
                    <a href="{{ route('admin.programs.index') }}" class="hover:text-emerald-600 transition">Kelola Program</a>
                    <span>/</span>
                    <span class="text-slate-800 font-semibold">Ubah Program {{ $program->kode }}</span>
                </nav>
                <h2 class="font-bold text-xl text-slate-900 leading-tight">
                    Ubah Data Program: {{ $program->nama }}
                </h2>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('admin.programs.requirements.index', $program) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 hover:text-slate-900 transition shadow-2xs">
                    <svg class="w-3.5 h-3.5 mr-1.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    Dokumen Persyaratan ({{ $program->requirements()->count() }})
                </a>
                <a href="{{ route('admin.programs.fields.index', $program) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 hover:text-slate-900 transition shadow-2xs">
                    <svg class="w-3.5 h-3.5 mr-1.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                    Form Builder ({{ $program->formFields()->count() }})
                </a>
                <a href="{{ route('admin.programs.index') }}" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium text-slate-600 bg-white border border-slate-300 hover:bg-slate-50 transition">
                    &larr; Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8">
                <form action="{{ route('admin.programs.update', $program) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Grid Info Utama -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <!-- Kode Program -->
                        <div>
                            <label for="kode" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Kode Program <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="kode" name="kode" value="{{ old('kode', $program->kode) }}" required maxlength="5" class="w-full text-sm uppercase rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2.5 px-3">
                            <p class="text-[11px] text-slate-400 mt-1">Maksimal 5 karakter unik.</p>
                            @error('kode') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Nama Program -->
                        <div class="sm:col-span-2">
                            <label for="nama" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Nama Program <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama', $program->nama) }}" required class="w-full text-sm rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2.5 px-3">
                            <p class="text-[11px] text-slate-400 mt-1">Slug saat ini: <code class="text-slate-600 bg-slate-100 px-1 py-0.5 rounded">{{ $program->slug }}</code></p>
                            @error('nama') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Jenis Program & Urutan -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="jenis" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Jenis Layanan <span class="text-rose-500">*</span>
                            </label>
                            <select id="jenis" name="jenis" required class="w-full text-sm rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2.5 px-3">
                                <option value="bantuan" {{ old('jenis', $program->jenis) === 'bantuan' ? 'selected' : '' }}>Bantuan Sosial</option>
                                <option value="kegiatan" {{ old('jenis', $program->jenis) === 'kegiatan' ? 'selected' : '' }}>Kegiatan & Dakwah</option>
                            </select>
                            @error('jenis') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="urutan" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Urutan Prioritas Tampil
                            </label>
                            <input type="number" id="urutan" name="urutan" value="{{ old('urutan', $program->urutan) }}" min="0" class="w-full text-sm rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2.5 px-3">
                            @error('urutan') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Deskripsi Program -->
                    <div>
                        <label for="deskripsi" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Deskripsi Ringkas Program <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="deskripsi" name="deskripsi" rows="3" required class="w-full text-sm rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2.5 px-3">{{ old('deskripsi', $program->deskripsi) }}</textarea>
                        @error('deskripsi') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Info Jadwal / Catatan Operasional -->
                    <div>
                        <label for="info_jadwal" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Informasi Jadwal & Catatan Operasional (Opsional)
                        </label>
                        <input type="text" id="info_jadwal" name="info_jadwal" value="{{ old('info_jadwal', $program->info_jadwal) }}" class="w-full text-sm rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2.5 px-3">
                        @error('info_jadwal') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Periode Buka - Tutup -->
                    <div class="border-t border-slate-100 pt-5">
                        <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-3">
                            Pengaturan Periode Pendaftaran (Opsional)
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="periode_buka" class="block text-xs font-semibold text-slate-600 mb-1">
                                    Tanggal Mulai Dibuka
                                </label>
                                <input type="date" id="periode_buka" name="periode_buka" value="{{ old('periode_buka', $program->periode_buka?->format('Y-m-d')) }}" class="w-full text-sm rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2.5 px-3">
                                @error('periode_buka') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="periode_tutup" class="block text-xs font-semibold text-slate-600 mb-1">
                                    Tanggal Terakhir Ditutup
                                </label>
                                <input type="date" id="periode_tutup" name="periode_tutup" value="{{ old('periode_tutup', $program->periode_tutup?->format('Y-m-d')) }}" class="w-full text-sm rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2.5 px-3">
                                @error('periode_tutup') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Checkboxes: Survei Wajib & Status Buka -->
                    <div class="border-t border-slate-100 pt-5 space-y-3">
                        <label class="flex items-start space-x-3 cursor-pointer">
                            <input type="checkbox" name="survei_wajib" value="1" {{ old('survei_wajib', $program->survei_wajib) ? 'checked' : '' }} class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 mt-0.5">
                            <div>
                                <span class="text-xs font-bold text-slate-800 block">Wajib Survei Lapangan Faktual</span>
                                <span class="text-xs text-slate-500">Centang jika pengajuan program ini wajib melalui survei langsung oleh Tim Program GSC.</span>
                            </div>
                        </label>

                        <label class="flex items-start space-x-3 cursor-pointer">
                            <input type="checkbox" name="status_buka" value="1" {{ old('status_buka', $program->status_buka) ? 'checked' : '' }} class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 mt-0.5">
                            <div>
                                <span class="text-xs font-bold text-slate-800 block">Status Pendaftaran Dibuka</span>
                                <span class="text-xs text-slate-500">Jika tidak dicentang, masyarakat tidak dapat mengajukan permohonan pada program ini.</span>
                            </div>
                        </label>
                    </div>

                    <!-- Submit Actions -->
                    <div class="border-t border-slate-200 pt-5 flex items-center justify-end space-x-3">
                        <a href="{{ route('admin.programs.index') }}" class="px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center px-6 py-2.5 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm transition">
                            Simpan Perubahan Program
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
