<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-slate-900 leading-tight flex items-center space-x-2">
                    <a href="{{ route('admin.anak-asuh.show', $anakAsuh->id) }}" class="text-slate-400 hover:text-slate-600 transition">
                        &larr;
                    </a>
                    <span>Ubah Data Anak Asuh: {{ $anakAsuh->nama }}</span>
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Perbarui profil santri/anak asuh, status pembinaan, sekolah, dan wali.
                </p>
            </div>
            <a href="{{ route('admin.anak-asuh.show', $anakAsuh->id) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 shadow-2xs transition">
                Batal
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
                    <p class="font-bold">Mohon perbaiki kesalahan berikut:</p>
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.anak-asuh.update', $anakAsuh->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Section 1: Profil & Identitas -->
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 space-y-5">
                    <div class="flex items-center space-x-3 pb-3 border-b border-slate-100">
                        <span class="w-8 h-8 rounded-xl bg-teal-100 text-teal-700 font-bold text-xs flex items-center justify-center">1</span>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wide">Data Diri & Identitas</h2>
                            <p class="text-[11px] text-slate-500">Nama lengkap anak, tanggal lahir, dan penetapan tipe asrama/keluarga.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                Kode Anak Asuh
                            </label>
                            <input type="text" value="{{ $anakAsuh->kode }}" disabled
                                   class="w-full text-xs rounded-xl border-slate-200 bg-slate-50 text-slate-500 font-mono py-2.5">
                        </div>

                        <div>
                            <label for="nama" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Nama Lengkap Anak Asuh <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama', $anakAsuh->nama) }}" required
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                        </div>

                        <div>
                            <label for="tipe" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Tipe Anak Asuh <span class="text-rose-500">*</span>
                            </label>
                            <select id="tipe" name="tipe" required
                                    class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                                <option value="A" {{ old('tipe', $anakAsuh->tipe) === 'A' ? 'selected' : '' }}>Tipe A - Asrama / Pondok Pesantren</option>
                                <option value="B" {{ old('tipe', $anakAsuh->tipe) === 'B' ? 'selected' : '' }}>Tipe B - Non-Asrama (Tinggal Bersama Keluarga)</option>
                            </select>
                        </div>

                        <div>
                            <label for="status" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Status Anak Asuh <span class="text-rose-500">*</span>
                            </label>
                            <select id="status" name="status" required
                                    class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                                <option value="aktif" {{ old('status', $anakAsuh->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="lulus" {{ old('status', $anakAsuh->status) === 'lulus' ? 'selected' : '' }}>Lulus</option>
                                <option value="nonaktif" {{ old('status', $anakAsuh->status) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>

                        <div>
                            <label for="jenis_kelamin" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Jenis Kelamin <span class="text-rose-500">*</span>
                            </label>
                            <select id="jenis_kelamin" name="jenis_kelamin" required
                                    class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                                <option value="L" {{ old('jenis_kelamin', $anakAsuh->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin', $anakAsuh->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>

                        <div>
                            <label for="tgl_lahir" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Tanggal Lahir
                            </label>
                            <input type="date" id="tgl_lahir" name="tgl_lahir"
                                   value="{{ old('tgl_lahir', $anakAsuh->tgl_lahir ? $anakAsuh->tgl_lahir->format('Y-m-d') : '') }}"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                        </div>

                        <div>
                            <label for="tgl_masuk" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Tanggal Mulai Masuk Pembinaan
                            </label>
                            <input type="date" id="tgl_masuk" name="tgl_masuk"
                                   value="{{ old('tgl_masuk', $anakAsuh->tgl_masuk ? $anakAsuh->tgl_masuk->format('Y-m-d') : '') }}"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                        </div>

                        <div>
                            <label for="foto" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Foto Profil Anak (Ganti)
                            </label>
                            <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/jpg,image/webp"
                                   class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                        </div>
                    </div>
                </div>

                <!-- Section 2: Pendidikan & Wali / Asrama -->
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 space-y-5">
                    <div class="flex items-center space-x-3 pb-3 border-b border-slate-100">
                        <span class="w-8 h-8 rounded-xl bg-teal-100 text-teal-700 font-bold text-xs flex items-center justify-center">2</span>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wide">Pendidikan & Wali / Pembina</h2>
                            <p class="text-[11px] text-slate-500">Nama sekolah, kelas saat ini, dan kontak wali atau pengasuh asrama.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="sekolah" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Nama Sekolah / Pesantren
                            </label>
                            <input type="text" id="sekolah" name="sekolah" value="{{ old('sekolah', $anakAsuh->sekolah) }}"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                        </div>

                        <div>
                            <label for="kelas" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Tingkat / Kelas
                            </label>
                            <input type="text" id="kelas" name="kelas" value="{{ old('kelas', $anakAsuh->kelas) }}"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                        </div>

                        <div>
                            <label for="wali_nama" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Nama Wali / Ustadz Pembina
                            </label>
                            <input type="text" id="wali_nama" name="wali_nama" value="{{ old('wali_nama', $anakAsuh->wali_nama) }}"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                        </div>

                        <div>
                            <label for="wali_hubungan" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Hubungan Wali / Pembina
                            </label>
                            <input type="text" id="wali_hubungan" name="wali_hubungan" value="{{ old('wali_hubungan', $anakAsuh->wali_hubungan) }}"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                        </div>

                        <div>
                            <label for="wali_hp" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Nomor WhatsApp / HP Wali
                            </label>
                            <input type="text" id="wali_hp" name="wali_hp" value="{{ old('wali_hp', $anakAsuh->wali_hp) }}"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                        </div>

                        <div class="md:col-span-2">
                            <label for="alamat" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Alamat Domisili / Lokasi Asrama
                            </label>
                            <textarea id="alamat" name="alamat" rows="2"
                                      class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">{{ old('alamat', $anakAsuh->alamat) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Izin Publikasi & Catatan -->
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 space-y-4">
                    <div class="flex items-center space-x-3 pb-3 border-b border-slate-100">
                        <span class="w-8 h-8 rounded-xl bg-teal-100 text-teal-700 font-bold text-xs flex items-center justify-center">3</span>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wide">Izin Publikasi & Catatan</h2>
                            <p class="text-[11px] text-slate-500">Persetujuan foto wali dan catatan internal.</p>
                        </div>
                    </div>

                    <label class="flex items-start space-x-3 cursor-pointer p-3.5 rounded-xl border border-slate-200 hover:bg-slate-50 transition">
                        <input type="checkbox" name="consent_foto" value="1" {{ old('consent_foto', $anakAsuh->consent_foto) ? 'checked' : '' }}
                               class="mt-0.5 rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                        <div>
                            <span class="text-xs font-bold text-slate-800 block">Persetujuan Tertulis Publikasi Foto (Consent Form)</span>
                            <span class="text-[11px] text-slate-500 block mt-0.5">
                                Wali/anak telah memberikan izin tertulis agar dokumentasi kegiatan anak boleh disertakan dalam PDF personal laporan donatur.
                            </span>
                        </div>
                    </label>

                    <div>
                        <label for="catatan_internal" class="block text-xs font-bold text-slate-700 mb-1.5">
                            Catatan Khusus Internal GSC (Rahasia)
                        </label>
                        <textarea id="catatan_internal" name="catatan_internal" rows="2"
                                  class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">{{ old('catatan_internal', $anakAsuh->catatan_internal) }}</textarea>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex items-center justify-between pt-2">
                    <button type="button"
                            onclick="if(confirm('Apakah Anda yakin ingin menghapus/menonaktifkan anak asuh ini?')) document.getElementById('delete-anak-form').submit();"
                            class="px-4 py-2.5 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50 transition">
                        Hapus / Nonaktifkan
                    </button>
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('admin.anak-asuh.show', $anakAsuh->id) }}"
                           class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 border border-slate-300 transition">
                            Batal
                        </a>
                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl text-xs font-bold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </div>
            </form>

            <form id="delete-anak-form" action="{{ route('admin.anak-asuh.destroy', $anakAsuh->id) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>

        </div>
    </div>
</x-app-layout>

