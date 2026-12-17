<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div class="flex items-center space-x-3">
                <a href="{{ route('tim.surveys.index') }}" class="p-2 rounded-xl bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 transition shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                        {{ __('Formulir Survei Lapangan') }}
                    </h2>
                    <p class="text-sm text-slate-500 mt-0.5">
                        Pengajuan: <span class="font-mono font-semibold text-slate-700">{{ $survey->application->nomor_pengajuan }}</span> • {{ $survey->application->nama_pemohon }}
                    </p>
                </div>
            </div>
            <div>
                @if ($survey->status === 'dijadwalkan')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">
                        Status Survei: Dijadwalkan
                    </span>
                @elseif ($survey->status === 'selesai')
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                        Status Survei: Selesai
                    </span>
                @else
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200">
                        Status Survei: {{ ucfirst($survey->status) }}
                    </span>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Flash alerts -->
            @if (session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 flex items-start space-x-3 shadow-sm">
                    <svg class="w-5 h-5 text-emerald-600 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <div>
                        <h4 class="font-bold text-sm">Berhasil!</h4>
                        <p class="text-xs mt-0.5">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 shadow-sm">
                    <h4 class="font-bold text-sm mb-1">Terdapat kesalahan pengisian data:</h4>
                    <ul class="list-disc list-inside text-xs space-y-0.5">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Left Column: Applicant & Program Info -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-4 border-b border-slate-100 pb-2">
                            Informasi Calon Penerima
                        </h3>

                        <dl class="space-y-3 text-xs">
                            <div>
                                <dt class="text-slate-400 font-medium">Program</dt>
                                <dd class="font-bold text-emerald-700 text-sm mt-0.5">{{ $survey->application->program->nama }}</dd>
                            </div>
                            <div>
                                <dt class="text-slate-400 font-medium">Nama Lengkap</dt>
                                <dd class="font-semibold text-slate-800 text-sm mt-0.5">{{ $survey->application->nama_pemohon }}</dd>
                            </div>
                            <div>
                                <dt class="text-slate-400 font-medium">NIK / No. KK</dt>
                                <dd class="font-mono text-slate-700 mt-0.5">{{ $survey->application->nik }} / {{ $survey->application->no_kk ?? '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-slate-400 font-medium">Nomor WhatsApp / HP</dt>
                                <dd class="font-semibold text-slate-800 mt-0.5">
                                    <a href="https://wa.me/{{ preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $survey->application->no_hp)) }}" target="_blank" class="text-emerald-600 hover:underline flex items-center">
                                        {{ $survey->application->no_hp }}
                                        <svg class="w-3.5 h-3.5 ml-1" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M12 0a12 12 0 1012 12A12.013 12.013 0 0012 0zm6.06 17.5a8.94 8.94 0 01-4.24 1.08 8.87 8.87 0 01-4.38-1.15l-3.32.87.89-3.24a8.88 8.88 0 01-1.39-4.8 9.06 9.06 0 1112.44 7.24z"/>
                                        </svg>
                                    </a>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-slate-400 font-medium">Alamat Domisili</dt>
                                <dd class="text-slate-700 mt-0.5 leading-relaxed">
                                    {{ $survey->application->alamat }}, Kel. {{ $survey->application->kelurahan }}, Kec. {{ $survey->application->kecamatan }}, {{ $survey->application->kota_kabupaten }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-slate-400 font-medium">Jadwal Survei dari Admin</dt>
                                <dd class="font-semibold text-slate-800 mt-0.5">
                                    {{ $survey->jadwal_survei ? $survey->jadwal_survei->format('d/m/Y H:i') : '-' }} WIB
                                </dd>
                            </div>
                            @if ($survey->catatan && $survey->status === 'dijadwalkan')
                                <div class="p-3 bg-amber-50 rounded-xl border border-amber-200">
                                    <dt class="text-amber-800 font-bold mb-0.5">Catatan Penugasan Admin:</dt>
                                    <dd class="text-amber-700">{{ $survey->catatan }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>

                    <!-- Application Documents List -->
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                        <h3 class="text-sm font-bold text-slate-800 uppercase tracking-wider mb-3 border-b border-slate-100 pb-2">
                            Dokumen Persyaratan Awal
                        </h3>
                        <ul class="divide-y divide-slate-100 text-xs">
                            @forelse ($survey->application->documents as $doc)
                                <li class="py-2.5 flex items-center justify-between">
                                    <div>
                                        <p class="font-semibold text-slate-800">{{ $doc->jenis_dokumen }}</p>
                                        <p class="text-[10px] text-slate-400">{{ $doc->nama_asli }} ({{ round($doc->ukuran_kb) }} KB)</p>
                                    </div>
                                    <button type="button"
                                            onclick="openFilePreview('{{ route('documents.stream', $doc->id) }}', '{{ addslashes($doc->jenis_dokumen) }}', '{{ addslashes($doc->nama_asli) }} ({{ round($doc->ukuran_kb) }} KB)', '{{ $doc->mime_type }}')"
                                            class="px-2.5 py-1 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold rounded-lg text-xs transition cursor-pointer">
                                        Lihat
                                    </button>
                                </li>
                            @empty
                                <li class="py-3 text-slate-400 italic">Tidak ada dokumen persyaratan.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <!-- Right Column: Survey Form (if scheduled) or Results (if completed) -->
                <div class="lg:col-span-2 space-y-6">

                    @if ($survey->status === 'dijadwalkan')
                        <!-- Survey Submission Form -->
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8">
                            <h3 class="text-lg font-bold text-slate-800 mb-1">
                                Input Laporan & Hasil Observasi Survei
                            </h3>
                            <p class="text-xs text-slate-500 mb-6">
                                Lengkapi temuan faktual di lokasi, evaluasi kelayakan mustahik, beri skor, serta lampirkan foto dokumentasi lapangan.
                            </p>

                            <form action="{{ route('tim.surveys.submit', $survey->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6"
                                  x-data="{
                                      skor: {{ old('skor_kelayakan', 80) }},
                                      rekomendasi: '{{ old('rekomendasi', 'layak') }}',
                                      rubrikEkonomi: 40,
                                      rubrikFisik: 25,
                                      rubrikUrgensi: 15,
                                      hitungOtomatis() {
                                          this.skor = parseInt(this.rubrikEkonomi) + parseInt(this.rubrikFisik) + parseInt(this.rubrikUrgensi);
                                          if (this.skor >= 65) {
                                              this.rekomendasi = 'layak';
                                          } else if (this.skor >= 50) {
                                              this.rekomendasi = 'perlu_pertimbangan';
                                          } else {
                                              this.rekomendasi = 'tidak_layak';
                                          }
                                      }
                                  }">
                                @csrf

                                @php
                                    $isBeasiswaSurvey = $survey->application->program && (
                                        $survey->application->program->slug === 'beasiswa-anak-asuh' ||
                                        $survey->application->program->kode === 'BAA' ||
                                        str_contains(strtolower($survey->application->program->nama), 'anak asuh')
                                    );
                                @endphp

                                <!-- Tanggal Survei -->
                                <div>
                                    <label for="tanggal_survei" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                        Tanggal Pelaksanaan Survei <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="date" id="tanggal_survei" name="tanggal_survei"
                                           value="{{ old('tanggal_survei', date('Y-m-d')) }}" required
                                           class="w-full sm:w-1/2 rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">
                                </div>

                                <!-- Hasil Observasi -->
                                <div>
                                    <label for="hasil" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                                        Hasil Observasi & Kondisi Faktual <span class="text-rose-500">*</span>
                                    </label>
                                    <textarea id="hasil" name="hasil" rows="4" required
                                              placeholder="{{ $isBeasiswaSurvey ? 'Jelaskan kondisi ekonomi keluarga/wali, kesungguhan belajar & kondisi sekolah anak, verifikasi tunggakan/rapor, serta temuan penting saat kunjungan...' : 'Jelaskan kondisi ekonomi calon mustahik, kondisi rumah/tempat tinggal, verifikasi kebenaran berkas, dan temuan penting di lapangan...' }}"
                                              class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">{{ old('hasil') }}</textarea>
                                </div>

                                <!-- Panel Alat Bantu Rubrik (3 Dropdown Ringkas) -->
                                <div class="bg-gradient-to-r from-emerald-50/70 via-teal-50/40 to-slate-50 rounded-2xl border border-emerald-200/90 p-4">
                                    <div class="flex items-center justify-between mb-3 border-b border-emerald-100/80 pb-2.5">
                                        <div class="flex items-center space-x-2">
                                            <span class="w-6 h-6 rounded-md bg-emerald-600 text-white flex items-center justify-center font-bold text-xs shrink-0">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                                </svg>
                                            </span>
                                            <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">
                                                Bantu Hitung Skor (3 Indikator Ringkas)
                                            </span>
                                        </div>
                                        <span class="text-xs font-semibold text-slate-600">
                                            Hasil Hitung: <strong class="text-emerald-700 font-black text-sm" x-text="skor"></strong> / 100
                                        </span>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                                        <!-- 1. Kondisi Ekonomi -->
                                        <div>
                                            <label class="block text-[11px] font-semibold text-slate-700 mb-1">
                                                {{ $isBeasiswaSurvey ? '1. Kondisi Ekonomi Keluarga' : '1. Kondisi Ekonomi' }}
                                            </label>
                                            <select x-model="rubrikEkonomi" @change="hitungOtomatis()"
                                                    class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2 bg-white">
                                                <option value="40">Sangat Minim / Tanpa Pemasukan (+40)</option>
                                                <option value="25">Pas-pasan di Bawah UMR (+25)</option>
                                                <option value="10">Cukup untuk Kebutuhan Pokok (+10)</option>
                                                <option value="0">Mampu / Penghasilan Mapan (+0)</option>
                                            </select>
                                        </div>

                                        <!-- 2. Indikator Khusus Program -->
                                        <div>
                                            <label class="block text-[11px] font-semibold text-slate-700 mb-1">
                                                {{ $isBeasiswaSurvey ? '2. Urgensi Biaya Pendidikan' : '2. Kerusakan / Kondisi Fisik' }}
                                            </label>
                                            <select x-model="rubrikFisik" @change="hitungOtomatis()"
                                                    class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2 bg-white">
                                                @if ($isBeasiswaSurvey)
                                                    <option value="40">Terancam Putus Sekolah / Tunggakan Mendesak (+40)</option>
                                                    <option value="25">Menunggak SPP / Butuh Dukungan Rutin (+25)</option>
                                                    <option value="10">Butuh Tambahan Perlengkapan Sekolah (+10)</option>
                                                    <option value="0">Biaya Pendidikan Sudah Terpenuhi (+0)</option>
                                                @else
                                                    <option value="40">Rusak Berat / Darurat / Roboh (+40)</option>
                                                    <option value="25">Rusak Sedang / Mendesak (+25)</option>
                                                    <option value="10">Rusak Ringan / Relatif Layak (+10)</option>
                                                    <option value="0">Kondisi Baik / Tidak Mendesak (+0)</option>
                                                @endif
                                            </select>
                                        </div>

                                        <!-- 3. Urgensi & Tanggungan -->
                                        <div>
                                            <label class="block text-[11px] font-semibold text-slate-700 mb-1">
                                                {{ $isBeasiswaSurvey ? '3. Status Anak & Kerentanan' : '3. Urgensi & Kerentanan Keluarga' }}
                                            </label>
                                            <select x-model="rubrikUrgensi" @change="hitungOtomatis()"
                                                    class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2 bg-white">
                                                @if ($isBeasiswaSurvey)
                                                    <option value="20">Yatim / Piatu / Yatim Piatu / Banyak Tanggungan (+20)</option>
                                                    <option value="15">Keluarga Dhuafa / Orang Tua Tunggal (+15)</option>
                                                    <option value="5">Keluarga Lengkap / Tanpa Kerentanan Khusus (+5)</option>
                                                @else
                                                    <option value="20">Sangat Mendesak / Lansia / Yatim / >4 Anak (+20)</option>
                                                    <option value="15">Mendesak Wajar / Tanggungan Sedang (+15)</option>
                                                    <option value="5">Normal / Tanpa Kerentanan Khusus (+5)</option>
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Rekomendasi & Skor Kelayakan (Terkunci & Otomatis dari 3 Indikator di Atas) -->
                                <input type="hidden" name="rekomendasi" :value="rekomendasi">

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2 flex items-center justify-between">
                                            <span>Rekomendasi Petugas <span class="text-rose-500">*</span></span>
                                            <span class="text-[10px] text-slate-400 font-normal">Terkunci otomatis</span>
                                        </label>
                                        <div class="space-y-2 select-none pointer-events-none">
                                            <div class="flex items-center p-3 rounded-xl border transition"
                                                 :class="rekomendasi === 'layak' ? 'bg-emerald-50/80 border-emerald-400 ring-2 ring-emerald-400/20 text-emerald-950 font-bold' : 'bg-slate-50 border-slate-200 text-slate-400 opacity-60'">
                                                <div class="w-4 h-4 rounded-full border flex items-center justify-center mr-2.5"
                                                     :class="rekomendasi === 'layak' ? 'border-emerald-600 bg-emerald-600' : 'border-slate-300'">
                                                    <div class="w-1.5 h-1.5 rounded-full bg-white" x-show="rekomendasi === 'layak'"></div>
                                                </div>
                                                <span class="text-xs">LAYAK BANTUAN</span>
                                            </div>
                                            <div class="flex items-center p-3 rounded-xl border transition"
                                                 :class="rekomendasi === 'perlu_pertimbangan' ? 'bg-amber-50/80 border-amber-400 ring-2 ring-amber-400/20 text-amber-950 font-bold' : 'bg-slate-50 border-slate-200 text-slate-400 opacity-60'">
                                                <div class="w-4 h-4 rounded-full border flex items-center justify-center mr-2.5"
                                                     :class="rekomendasi === 'perlu_pertimbangan' ? 'border-amber-600 bg-amber-600' : 'border-slate-300'">
                                                    <div class="w-1.5 h-1.5 rounded-full bg-white" x-show="rekomendasi === 'perlu_pertimbangan'"></div>
                                                </div>
                                                <span class="text-xs">PERLU PERTIMBANGAN KOMITE</span>
                                            </div>
                                            <div class="flex items-center p-3 rounded-xl border transition"
                                                 :class="rekomendasi === 'tidak_layak' ? 'bg-rose-50/80 border-rose-400 ring-2 ring-rose-400/20 text-rose-950 font-bold' : 'bg-slate-50 border-slate-200 text-slate-400 opacity-60'">
                                                <div class="w-4 h-4 rounded-full border flex items-center justify-center mr-2.5"
                                                     :class="rekomendasi === 'tidak_layak' ? 'border-rose-600 bg-rose-600' : 'border-slate-300'">
                                                    <div class="w-1.5 h-1.5 rounded-full bg-white" x-show="rekomendasi === 'tidak_layak'"></div>
                                                </div>
                                                <span class="text-xs">TIDAK LAYAK BANTUAN</span>
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <label for="skor_kelayakan" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5 flex items-center justify-between">
                                            <span>Skor Kelayakan (1 - 100) <span class="text-rose-500">*</span></span>
                                            <span class="text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full border border-emerald-200"
                                                  x-text="'Kategori: ' + (skor >= 65 ? 'Layak' : (skor >= 50 ? 'Dipertimbangkan' : 'Tidak Layak'))"></span>
                                        </label>
                                        <div class="relative">
                                            <input type="number" id="skor_kelayakan" name="skor_kelayakan" min="1" max="100"
                                                   :value="skor" readonly required
                                                   class="w-full rounded-xl border-slate-300 bg-slate-50/80 text-xl font-black text-slate-900 py-3 px-4 focus:ring-0 focus:border-slate-300 cursor-not-allowed select-none">
                                            <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none text-xs text-slate-400 font-semibold">
                                                / 100
                                            </div>
                                        </div>
                                        <p class="text-[11px] text-slate-500 mt-1.5 flex items-center space-x-1">
                                            <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd" />
                                            </svg>
                                            <span>Terkunci & terhitung otomatis dari 3 indikator rubrik di atas.</span>
                                        </p>
                                    </div>
                                </div>

                                <!-- Unggah Beberapa Foto Dokumentasi -->
                                <div class="border-t border-slate-100 pt-6" x-data="{ photoInputs: [0] }">
                                    <div class="flex justify-between items-center mb-3">
                                        <div>
                                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                                                Foto Dokumentasi Survei Lapangan
                                            </label>
                                            <p class="text-[11px] text-slate-500">
                                                {{ $isBeasiswaSurvey ? 'Unggah foto kunjungan bersama anak/orang tua wali, kondisi tempat tinggal, atau bukti tunggakan/rapor asli (format JPG/PNG maks 10MB per foto).' : 'Unggah foto kondisi rumah, situasi penerima, atau bukti observasi lainnya (format JPG/PNG maks 10MB per foto).' }}
                                            </p>
                                        </div>
                                        <button type="button" @click="photoInputs.push(photoInputs.length)"
                                                class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition flex items-center">
                                            <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                            </svg>
                                            Tambah Foto
                                        </button>
                                    </div>

                                    <div class="space-y-3">
                                        <template x-for="(item, index) in photoInputs" :key="index">
                                            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-3 items-center">
                                                <div>
                                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">
                                                        Pilih Berkas Foto <span x-text="index + 1"></span>
                                                    </label>
                                                    <input type="file" name="foto[]" accept="image/*"
                                                           class="block w-full text-xs text-slate-500 file:mr-2 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-700 hover:file:bg-emerald-100">
                                                </div>
                                                <div>
                                                    <label class="block text-[11px] font-semibold text-slate-600 mb-1">Keterangan Foto</label>
                                                    <input type="text" name="keterangan_foto[]" placeholder="{{ $isBeasiswaSurvey ? 'Contoh: Kunjungan bersama anak asuh dan ibu/wali' : 'Contoh: Kondisi atap dapur bocor' }}"
                                                           class="w-full text-xs rounded-lg border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                                    <a href="{{ route('tim.surveys.index') }}"
                                       class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-700 font-semibold text-xs hover:bg-slate-50 transition">
                                        Batal
                                    </a>
                                    <button type="submit" onclick="return confirm('Apakah Anda yakin data hasil survei lapangan ini sudah benar? Setelah disimpan, pengajuan akan langsung dialihkan ke tahap Menunggu Keputusan Manajer.')"
                                            class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs shadow-sm transition">
                                        Simpan & Selesaikan Survei
                                    </button>
                                </div>
                            </form>
                        </div>
                    @else
                        <!-- Survey Completed Results View -->
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 sm:p-8 space-y-6">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                                <div>
                                    <h3 class="text-lg font-bold text-slate-800">
                                        Laporan Hasil Survei Lapangan
                                    </h3>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        Disurvei oleh <strong>{{ $survey->officer->name }}</strong> pada {{ $survey->tanggal_survei ? $survey->tanggal_survei->format('d/m/Y') : '-' }}
                                    </p>
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                                    {{ $survey->rekomendasi === 'layak' ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : ($survey->rekomendasi === 'tidak_layak' ? 'bg-rose-100 text-rose-800 border border-rose-200' : 'bg-amber-100 text-amber-800 border border-amber-200') }}">
                                    Rekomendasi: {{ str_replace('_', ' ', $survey->rekomendasi) }}
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                                    <span class="text-xs text-slate-400 font-medium">Skor Kelayakan</span>
                                    <p class="text-2xl font-black text-slate-800 mt-1">{{ $survey->skor_kelayakan }} <span class="text-xs font-normal text-slate-500">/ 100</span></p>
                                </div>
                                <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                                    <span class="text-xs text-slate-400 font-medium">Status Pengajuan Terkini</span>
                                    <p class="text-base font-bold text-emerald-700 mt-1 uppercase">{{ str_replace('_', ' ', $survey->application->status) }}</p>
                                </div>
                            </div>

                            <div>
                                <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Temuan Observasi Lapangan</h4>
                                <div class="p-4 bg-slate-50 rounded-xl text-slate-800 text-sm leading-relaxed border border-slate-100 whitespace-pre-line">
                                    {{ $survey->hasil }}
                                </div>
                            </div>

                            @if ($survey->catatan)
                                <div>
                                    <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2">Catatan Tambahan Petugas</h4>
                                    <div class="p-4 bg-amber-50 rounded-xl text-amber-900 text-sm leading-relaxed border border-amber-200 whitespace-pre-line">
                                        {{ $survey->catatan }}
                                    </div>
                                </div>
                            @endif

                            <!-- Photos Gallery -->
                            <div>
                                <h4 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Foto Dokumentasi Survei ({{ $survey->photos->count() }})</h4>
                                @if ($survey->photos->isEmpty())
                                    <p class="text-xs text-slate-400 italic">Tidak ada foto dokumentasi yang dilampirkan.</p>
                                @else
                                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                                        @foreach ($survey->photos as $photo)
                                            <div class="rounded-xl border border-slate-200 overflow-hidden bg-slate-50 shadow-sm flex flex-col justify-between">
                                                <button type="button"
                                                        onclick="openFilePreview('{{ route('surveys.photo.stream', $photo->id) }}', 'Foto Dokumentasi Survei', '{{ addslashes($photo->keterangan ?: 'Dokumentasi Lapangan') }}', 'image/jpeg')"
                                                        class="block aspect-video bg-slate-200 overflow-hidden group w-full text-left cursor-pointer">
                                                    <img src="{{ route('surveys.photo.stream', $photo->id) }}" alt="Foto Survei" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                                                </button>
                                                <div class="p-2.5">
                                                    <p class="text-xs text-slate-700 font-medium truncate">{{ $photo->keterangan ?: 'Dokumentasi survei' }}</p>
                                                    <button type="button"
                                                            onclick="openFilePreview('{{ route('surveys.photo.stream', $photo->id) }}', 'Foto Dokumentasi Survei', '{{ addslashes($photo->keterangan ?: 'Dokumentasi Lapangan') }}', 'image/jpeg')"
                                                            class="text-[10px] text-emerald-600 font-bold hover:underline mt-1 inline-block cursor-pointer">
                                                        Lihat Foto Penuh
                                                    </button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
