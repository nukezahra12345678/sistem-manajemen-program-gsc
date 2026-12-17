<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-slate-900 leading-tight flex items-center space-x-2">
                    <a href="{{ route('admin.anak-asuh.index') }}" class="text-slate-400 hover:text-slate-600 transition">
                        &larr;
                    </a>
                    <span>Tambah Data Anak Asuh Baru</span>
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Lengkapi profil santri/anak asuh, penetapan tipe (Asrama / Keluarga), dan pengaturan akun login.
                </p>
            </div>
            <a href="{{ route('admin.anak-asuh.index') }}"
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

            <form action="{{ route('admin.anak-asuh.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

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
                                Kode Anak Asuh <span class="text-teal-600">(Otomatis)</span>
                            </label>
                            <input type="text" value="{{ $suggestedKode }}" disabled
                                   class="w-full text-xs rounded-xl border-slate-200 bg-slate-50 text-slate-500 font-mono py-2.5">
                        </div>

                        <div>
                            <label for="nama" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Nama Lengkap Anak Asuh <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required
                                   placeholder="Contoh: Muhammad Yusuf Al-Fatih"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                        </div>

                        <div>
                            <label for="tipe" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Tipe Anak Asuh <span class="text-rose-500">*</span>
                            </label>
                            <select id="tipe" name="tipe" required
                                    class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                                <option value="A" {{ old('tipe') === 'A' ? 'selected' : '' }}>Tipe A - Asrama / Pondok Pesantren</option>
                                <option value="B" {{ old('tipe') === 'B' ? 'selected' : '' }}>Tipe B - Non-Asrama (Tinggal Bersama Keluarga)</option>
                            </select>
                            <p class="text-[11px] text-slate-400 mt-1">Tipe A fokus pada tahfiz & adab asrama; Tipe B fokus pada sekolah & kondisi keluarga.</p>
                        </div>

                        <div>
                            <label for="jenis_kelamin" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Jenis Kelamin <span class="text-rose-500">*</span>
                            </label>
                            <select id="jenis_kelamin" name="jenis_kelamin" required
                                    class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                                <option value="L" {{ old('jenis_kelamin') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>

                        <div>
                            <label for="tgl_lahir" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Tanggal Lahir
                            </label>
                            <input type="date" id="tgl_lahir" name="tgl_lahir" value="{{ old('tgl_lahir') }}"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                        </div>

                        <div>
                            <label for="tgl_masuk" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Tanggal Mulai Masuk Pembinaan
                            </label>
                            <input type="date" id="tgl_masuk" name="tgl_masuk" value="{{ old('tgl_masuk', now()->toDateString()) }}"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                        </div>

                        <div class="md:col-span-2">
                            <label for="foto" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Foto Profil Anak (Opsional)
                            </label>
                            <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/jpg,image/webp"
                                   class="w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-50 file:text-teal-700 hover:file:bg-teal-100">
                            <p class="text-[11px] text-slate-400 mt-1">Format: JPG, PNG, WEBP. Maks 3 MB. Foto sopan untuk lampiran laporan donatur.</p>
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
                            <input type="text" id="sekolah" name="sekolah" value="{{ old('sekolah') }}"
                                   placeholder="Contoh: SMP Islam Al-Ihsan Cilacap"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                        </div>

                        <div>
                            <label for="kelas" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Tingkat / Kelas
                            </label>
                            <input type="text" id="kelas" name="kelas" value="{{ old('kelas') }}"
                                   placeholder="Contoh: Kelas VII (1 SMP) / Jilid 3"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                        </div>

                        <div>
                            <label for="wali_nama" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Nama Wali / Ustadz Pembina
                            </label>
                            <input type="text" id="wali_nama" name="wali_nama" value="{{ old('wali_nama') }}"
                                   placeholder="Contoh: Ust. Ahmad Fauzi / Ibu Mariyam"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                        </div>

                        <div>
                            <label for="wali_hubungan" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Hubungan Wali / Pembina
                            </label>
                            <input type="text" id="wali_hubungan" name="wali_hubungan" value="{{ old('wali_hubungan') }}"
                                   placeholder="Contoh: Ibu Kandung, Paman, Wali Asrama Putra"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                        </div>

                        <div>
                            <label for="wali_hp" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Nomor WhatsApp / HP Wali
                            </label>
                            <input type="text" id="wali_hp" name="wali_hp" value="{{ old('wali_hp') }}"
                                   placeholder="Contoh: 081234567890"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                        </div>

                        <div class="md:col-span-2">
                            <label for="alamat" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Alamat Domisili / Lokasi Asrama
                            </label>
                            <textarea id="alamat" name="alamat" rows="2"
                                      placeholder="Alamat tempat tinggal anak..."
                                      class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">{{ old('alamat') }}</textarea>
                            <p class="text-[11px] text-slate-400 mt-1">Catatan privasi: Alamat detail ini tidak akan pernah dicetak ke PDF publik donatur.</p>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Akun Login & Kepatuhan Privasi -->
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 space-y-5" x-data="{ buatAkun: true }">
                    <div class="flex items-center space-x-3 pb-3 border-b border-slate-100">
                        <span class="w-8 h-8 rounded-xl bg-teal-100 text-teal-700 font-bold text-xs flex items-center justify-center">3</span>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wide">Pengaturan Akun & Izin Publikasi</h2>
                            <p class="text-[11px] text-slate-500">Pembuatan akun otomatis untuk login pelaporan bulanan dan persetujuan wali.</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <label class="flex items-start space-x-3 cursor-pointer p-3.5 rounded-xl border border-teal-200 bg-teal-50/60">
                            <input type="checkbox" name="buat_akun" value="1" x-model="buatAkun" class="mt-0.5 rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                            <div>
                                <span class="text-xs font-bold text-slate-800 block">Buat Akun Login Otomatis</span>
                                <span class="text-[11px] text-slate-500 block mt-0.5">
                                    Sistem akan membuat akun login anak asuh dengan email otomatis berbasis kode anak (misal: <code class="font-mono text-teal-700">{{ strtolower(str_replace('-', '', $suggestedKode)) }}@anak.gsc.test</code>).
                                </span>
                            </div>
                        </label>

                        <div x-show="buatAkun" class="grid grid-cols-1 md:grid-cols-2 gap-4 pl-4 pt-1 border-l-2 border-teal-500">
                            <div>
                                <label for="password_akun" class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Password Akun Login
                                </label>
                                <input type="text" id="password_akun" name="password_akun" value="{{ old('password_akun', 'anak12345') }}"
                                       class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5 font-mono">
                                <p class="text-[11px] text-slate-400 mt-1">Default: <span class="font-mono text-slate-600">anak12345</span>. Dapat disesuaikan atau direset kapan saja.</p>
                            </div>
                        </div>

                        <label class="flex items-start space-x-3 cursor-pointer p-3.5 rounded-xl border border-slate-200 hover:bg-slate-50 transition">
                            <input type="checkbox" name="consent_foto" value="1" {{ old('consent_foto') ? 'checked' : '' }}
                                   class="mt-0.5 rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                            <div>
                                <span class="text-xs font-bold text-slate-800 block">Persetujuan Tertulis Publikasi Foto (Consent Form)</span>
                                <span class="text-[11px] text-slate-500 block mt-0.5">
                                    Wali/anak telah memberikan izin tertulis agar dokumentasi kegiatan anak boleh disertakan dalam PDF personal laporan donatur (Kepatuhan Perlindungan Data Anak).
                                </span>
                            </div>
                        </label>

                        <div>
                            <label for="catatan_internal" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Catatan Khusus Internal GSC (Rahasia)
                            </label>
                            <textarea id="catatan_internal" name="catatan_internal" rows="2"
                                      placeholder="Catatan riwayat latar belakang anak, kebutuhan khusus, atau pesan khusus pendamping..."
                                      class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">{{ old('catatan_internal') }}</textarea>
                            <p class="text-[11px] text-slate-400 mt-1">Catatan ini hanya dapat dibaca oleh staf/manajer internal dan tidak akan pernah dicetak ke laporan luar.</p>
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex items-center justify-end space-x-3 pt-2">
                    <a href="{{ route('admin.anak-asuh.index') }}"
                       class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 border border-slate-300 transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl text-xs font-bold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition">
                        Simpan Data Anak Asuh
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>

