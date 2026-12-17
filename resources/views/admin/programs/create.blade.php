<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <nav class="flex items-center space-x-2 text-xs text-slate-500 mb-1">
                    <a href="{{ route('admin.programs.index') }}" class="hover:text-emerald-600 transition">Kelola Program</a>
                    <span>/</span>
                    <span class="text-slate-800 font-semibold">Tambah Program Baru</span>
                </nav>
                <h2 class="font-bold text-xl text-slate-900 leading-tight">
                    Tambah Program Baru
                </h2>
            </div>
            <a href="{{ route('admin.programs.index') }}" class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8">
                <form action="{{ route('admin.programs.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Grid Info Utama -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                        <!-- Kode Program -->
                        <div>
                            <label for="kode" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Kode Program <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="kode" name="kode" value="{{ old('kode') }}" required maxlength="5" placeholder="Contoh: BNR" class="w-full text-sm uppercase rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2.5 px-3">
                            <p class="text-[11px] text-slate-400 mt-1">Maksimal 5 karakter unik (huruf/angka kapital).</p>
                            @error('kode') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <!-- Nama Program -->
                        <div class="sm:col-span-2">
                            <label for="nama" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Nama Program <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Bantuan Benah Rumah Layak Huni" class="w-full text-sm rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2.5 px-3">
                            <p class="text-[11px] text-slate-400 mt-1">Slug URL akan dibuat secara otomatis dari nama ini.</p>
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
                                <option value="bantuan" {{ old('jenis') === 'bantuan' ? 'selected' : '' }}>Bantuan Sosial (Kesehatan, Hunian, Pendidikan, dsb)</option>
                                <option value="kegiatan" {{ old('jenis') === 'kegiatan' ? 'selected' : '' }}>Kegiatan & Dakwah (Pelatihan, Kajian, dsb)</option>
                            </select>
                            @error('jenis') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="urutan" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Urutan Prioritas Tampil
                            </label>
                            <input type="number" id="urutan" name="urutan" value="{{ old('urutan', 1) }}" min="0" class="w-full text-sm rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2.5 px-3">
                            <p class="text-[11px] text-slate-400 mt-1">Angka lebih kecil akan tampil lebih awal di halaman publik.</p>
                            @error('urutan') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- Deskripsi Program -->
                    <div>
                        <label for="deskripsi" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Deskripsi Ringkas Program <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="deskripsi" name="deskripsi" rows="3" required placeholder="Jelaskan gambaran umum, tujuan, dan sasaran bantuan ini..." class="w-full text-sm rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2.5 px-3">{{ old('deskripsi') }}</textarea>
                        @error('deskripsi') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Info Jadwal / Catatan Operasional -->
                    <div>
                        <label for="info_jadwal" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Informasi Jadwal & Catatan Operasional (Opsional)
                        </label>
                        <input type="text" id="info_jadwal" name="info_jadwal" value="{{ old('info_jadwal') }}" placeholder="Contoh: Buka setiap hari kerja pukul 08.00 - 15.00 WIB" class="w-full text-sm rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2.5 px-3">
                        @error('info_jadwal') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Periode Buka - Tutup -->
                    <div class="border-t border-slate-100 pt-5">
                        <h3 class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-3">
                            Pengaturan Periode Pendaftaran (Opsional)
                        </h3>
                        <p class="text-xs text-slate-500 mb-4">Kosongkan jika pendaftaran dibuka sepanjang tahun tanpa batas waktu.</p>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="periode_buka" class="block text-xs font-semibold text-slate-600 mb-1">
                                    Tanggal Mulai Dibuka
                                </label>
                                <input type="date" id="periode_buka" name="periode_buka" value="{{ old('periode_buka') }}" class="w-full text-sm rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2.5 px-3">
                                @error('periode_buka') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="periode_tutup" class="block text-xs font-semibold text-slate-600 mb-1">
                                    Tanggal Terakhir Ditutup
                                </label>
                                <input type="date" id="periode_tutup" name="periode_tutup" value="{{ old('periode_tutup') }}" class="w-full text-sm rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2.5 px-3">
                                @error('periode_tutup') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Checkboxes: Survei Wajib & Status Buka -->
                    <div class="border-t border-slate-100 pt-5 space-y-3">
                        <label class="flex items-start space-x-3 cursor-pointer">
                            <input type="checkbox" name="survei_wajib" value="1" {{ old('survei_wajib') ? 'checked' : '' }} class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 mt-0.5">
                            <div>
                                <span class="text-xs font-bold text-slate-800 block">Wajib Survei Lapangan Faktual</span>
                                <span class="text-xs text-slate-500">Centang jika pengajuan program ini wajib melalui tinjauan lokasi oleh Tim Program sebelum disetujui.</span>
                            </div>
                        </label>

                        <label class="flex items-start space-x-3 cursor-pointer">
                            <input type="checkbox" name="status_buka" value="1" {{ old('status_buka', true) ? 'checked' : '' }} class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500 mt-0.5">
                            <div>
                                <span class="text-xs font-bold text-slate-800 block">Langsung Buka Pendaftaran</span>
                                <span class="text-xs text-slate-500">Program langsung aktif dan dapat diajukan oleh masyarakat pada portal publik.</span>
                            </div>
                        </label>
                    </div>

                    <!-- Submit Actions -->
                    <div class="border-t border-slate-200 pt-5 flex items-center justify-end space-x-3">
                        <a href="{{ route('admin.programs.index') }}" class="px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center px-6 py-2.5 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm transition">
                            Simpan Program Baru
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
