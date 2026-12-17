@extends('layouts.public')

@section('title', 'Formulir Pengajuan ' . $program->nama)
@section('meta_description', 'Formulir resmi pendaftaran permohonan ' . $program->nama . ' melalui portal LAZ Gerak Sedekah Cilacap.')

@section('content')
<div class="py-8 lg:py-12 bg-surface-alt">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <div class="mb-6">
            <nav class="flex items-center space-x-2 text-xs sm:text-sm text-slate-500 font-medium">
                <a href="{{ route('home') }}" class="hover:text-teal-700 transition flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Beranda</span>
                </a>
                <span class="text-slate-300">/</span>
                <a href="{{ route('public.programs.index') }}" class="hover:text-teal-700 transition">Katalog Program</a>
                <span class="text-slate-300">/</span>
                <a href="{{ route('public.programs.show', $program->slug) }}" class="hover:text-teal-700 transition">{{ $program->nama }}</a>
                <span class="text-slate-300">/</span>
                <span class="text-teal-800 font-semibold">Formulir Pengajuan</span>
            </nav>
        </div>

        <!-- Program Selected Summary Card (Statement Card Resmi #077A97) -->
        <div class="bg-statement-card rounded-statement p-6 sm:p-8 text-white shadow-lg mb-8">
            <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
                <span class="inline-flex items-center px-3 py-1 rounded text-xs font-bold uppercase tracking-[0.05em] bg-white/15 text-amber-300 border border-white/25">
                    Kode Program: {{ $program->kode }}
                </span>
                <span class="text-xs font-semibold text-white bg-white/15 px-3 py-1 rounded">
                    {{ $program->survei_wajib ? 'Wajib Survei Kelayakan Lapangan' : 'Verifikasi Administratif Berkas' }}
                </span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                Pengajuan: {{ $program->nama }}
            </h1>
            <p class="mt-2 text-xs sm:text-sm text-teal-100 leading-relaxed max-w-2xl">
                {{ $program->deskripsi }}
            </p>
        </div>

        <!-- Form container -->
        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 sm:p-10">
            <form action="{{ route('public.programs.store', $program->slug) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf

                @php
                    $isSinergiSponsorship = $program->slug === 'sinergi-sponsorship' ||
                        $program->kode === 'SSP' ||
                        str_contains(strtolower($program->nama), 'sponsorship') ||
                        str_contains(strtolower($program->nama), 'sinergi');
                @endphp

                <!-- Section 1: Identitas Pemohon -->
                <div>
                    <div class="border-b border-slate-100 pb-3.5 mb-6">
                        <div class="flex items-center">
                            <span class="w-6 h-6 rounded-full bg-teal-100 text-teal-800 text-xs font-bold inline-flex items-center justify-center mr-2.5 shrink-0">1</span>
                            <h2 class="text-xs sm:text-sm font-bold tracking-wider uppercase text-slate-900">
                                @if ($isSinergiSponsorship)
                                    Data Identitas Penanggung Jawab
                                @else
                                    Data Diri & Identitas Pemohon
                                @endif
                            </h2>
                        </div>
                        <p class="text-xs text-slate-400 mt-1 pl-8">
                            {{ $isSinergiSponsorship ? 'Data penanggung jawab atau kontak perwakilan lembaga/panitia pengaju proposal.' : 'Data pemohon digunakan untuk verifikasi kependudukan dan koordinasi petugas lapangan.' }}
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-6">
                        <div class="sm:col-span-2">
                            <label for="nama_pemohon" class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                                {{ $isSinergiSponsorship ? 'Nama Lengkap Penanggung Jawab' : 'Nama Lengkap Pemohon' }} <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="nama_pemohon" name="nama_pemohon" value="{{ old('nama_pemohon') }}" required placeholder="Contoh: Muhammad Yusuf" class="w-full rounded-2xl bg-slate-50/80 border border-slate-200/90 text-sm text-slate-800 placeholder:text-slate-400 py-3.5 px-4 focus:bg-white focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10 transition">
                            @error('nama_pemohon') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="nik" class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                                NIK (Nomor Induk Kependudukan) <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="nik" name="nik" value="{{ old('nik') }}" required maxlength="16" placeholder="16 digit angka KTP" class="w-full rounded-2xl bg-slate-50/80 border border-slate-200/90 text-sm text-slate-800 placeholder:text-slate-400 py-3.5 px-4 focus:bg-white focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10 transition">
                            <span class="text-xs text-slate-400 mt-1.5 block">Digunakan untuk melacak status pengajuan secara aman.</span>
                            @error('nik') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="no_hp" class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                                Nomor WhatsApp / Handphone <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" required placeholder="Contoh: 081234567890" class="w-full rounded-2xl bg-slate-50/80 border border-slate-200/90 text-sm text-slate-800 placeholder:text-slate-400 py-3.5 px-4 focus:bg-white focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10 transition">
                            <span class="text-xs text-slate-400 mt-1.5 block">Digunakan untuk konfirmasi dan cek status permohonan.</span>
                            @error('no_hp') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        @if (! $isSinergiSponsorship)
                            <div>
                                <label for="no_kk" class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                                    Nomor Kartu Keluarga (KK) <span class="text-xs font-normal text-slate-400 ml-1">(Opsional)</span>
                                </label>
                                <input type="text" id="no_kk" name="no_kk" value="{{ old('no_kk') }}" maxlength="16" placeholder="16 digit angka KK" class="w-full rounded-2xl bg-slate-50/80 border border-slate-200/90 text-sm text-slate-800 placeholder:text-slate-400 py-3.5 px-4 focus:bg-white focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10 transition">
                                @error('no_kk') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                                    Alamat Email <span class="text-xs font-normal text-slate-400 ml-1">(Opsional)</span>
                                </label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com" class="w-full rounded-2xl bg-slate-50/80 border border-slate-200/90 text-sm text-slate-800 placeholder:text-slate-400 py-3.5 px-4 focus:bg-white focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10 transition">
                                @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label for="alamat" class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                                    Alamat Lengkap Domisili / Lokasi Bantuan <span class="text-rose-500">*</span>
                                </label>
                                <textarea id="alamat" name="alamat" rows="2" required placeholder="Jalan, RT/RW, Desa/Kelurahan, Kecamatan" class="w-full rounded-2xl bg-slate-50/80 border border-slate-200/90 text-sm text-slate-800 placeholder:text-slate-400 py-3 px-4 focus:bg-white focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10 transition">{{ old('alamat') }}</textarea>
                                @error('alamat') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="kelurahan" class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                                    Kelurahan / Desa <span class="text-xs font-normal text-slate-400 ml-1">(Opsional)</span>
                                </label>
                                <input type="text" id="kelurahan" name="kelurahan" value="{{ old('kelurahan') }}" placeholder="Contoh: Sidanegara" class="w-full rounded-2xl bg-slate-50/80 border border-slate-200/90 text-sm text-slate-800 placeholder:text-slate-400 py-3.5 px-4 focus:bg-white focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10 transition">
                            </div>

                            <div>
                                <label for="kecamatan" class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                                    Kecamatan <span class="text-xs font-normal text-slate-400 ml-1">(Opsional)</span>
                                </label>
                                <input type="text" id="kecamatan" name="kecamatan" value="{{ old('kecamatan') }}" placeholder="Contoh: Cilacap Tengah" class="w-full rounded-2xl bg-slate-50/80 border border-slate-200/90 text-sm text-slate-800 placeholder:text-slate-400 py-3.5 px-4 focus:bg-white focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10 transition">
                            </div>

                            <div class="sm:col-span-2">
                                <label for="kota_kabupaten" class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                                    Kota / Kabupaten <span class="text-xs font-normal text-slate-400 ml-1">(Opsional)</span>
                                </label>
                                <input type="text" id="kota_kabupaten" name="kota_kabupaten" value="{{ old('kota_kabupaten', 'Cilacap') }}" placeholder="Contoh: Cilacap" class="w-full rounded-2xl bg-slate-50/80 border border-slate-200/90 text-sm text-slate-800 placeholder:text-slate-400 py-3.5 px-4 focus:bg-white focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10 transition">
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Section 2: Isian Khusus Program (Dinamis dari form_fields) -->
                @if ($program->formFields->isNotEmpty())
                    <div>
                        <div class="border-b border-slate-100 pb-3.5 mb-6">
                            <div class="flex items-center">
                                <span class="w-6 h-6 rounded-full bg-teal-100 text-teal-800 text-xs font-bold inline-flex items-center justify-center mr-2.5 shrink-0">2</span>
                                <h2 class="text-xs sm:text-sm font-bold tracking-wider uppercase text-slate-900">
                                    Data Kebutuhan Program
                                </h2>
                            </div>
                            <p class="text-xs text-slate-400 mt-1 pl-8">Isian spesifik yang disyaratkan untuk program {{ $program->nama }}.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-6">
                            @foreach ($program->formFields as $field)
                                @php
                                    $inputName = "jawaban[{$field->nama_field}]";
                                    $errorKey = "jawaban.{$field->nama_field}";
                                    $fieldValue = old("jawaban.{$field->nama_field}");
                                    $isFullWidth = in_array($field->tipe, ['textarea', 'radio', 'checkbox']);
                                @endphp

                                <div class="{{ $isFullWidth ? 'sm:col-span-2' : '' }}">
                                    <label for="{{ $field->nama_field }}" class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                                        {{ $field->label }}
                                        @if ($field->wajib)
                                            <span class="text-rose-500">*</span>
                                        @else
                                            <span class="text-xs font-normal text-slate-400 ml-1">(Opsional)</span>
                                        @endif
                                    </label>

                                    @if ($field->tipe === 'textarea')
                                        <textarea id="{{ $field->nama_field }}" name="{{ $inputName }}" rows="3" {{ $field->wajib ? 'required' : '' }} placeholder="Tuliskan keterangan secara rinci..." class="w-full rounded-2xl bg-slate-50/80 border border-slate-200/90 text-sm text-slate-800 placeholder:text-slate-400 py-3 px-4 focus:bg-white focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10 transition">{{ $fieldValue }}</textarea>
                                    @elseif ($field->tipe === 'select')
                                        <select id="{{ $field->nama_field }}" name="{{ $inputName }}" {{ $field->wajib ? 'required' : '' }} class="w-full rounded-2xl bg-slate-50/80 border border-slate-200/90 text-sm text-slate-800 py-3.5 px-4 focus:bg-white focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10 transition">
                                            <option value="">-- Pilih {{ $field->label }} --</option>
                                            @if (is_array($field->opsi))
                                                @foreach ($field->opsi as $opt)
                                                    <option value="{{ $opt }}" {{ $fieldValue == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    @elseif ($field->tipe === 'radio')
                                        <div class="flex flex-wrap gap-3 pt-1">
                                            @if (is_array($field->opsi))
                                                @foreach ($field->opsi as $idx => $opt)
                                                    <label class="inline-flex items-center cursor-pointer text-sm text-slate-700 bg-slate-50/80 border border-slate-200/90 px-4 py-2.5 rounded-2xl hover:bg-white transition">
                                                        <input type="radio" name="{{ $inputName }}" value="{{ $opt }}" {{ $fieldValue == $opt ? 'checked' : '' }} class="text-teal-600 focus:ring-teal-500 rounded-full border-slate-300">
                                                        <span class="ml-2 font-medium">{{ $opt }}</span>
                                                    </label>
                                                @endforeach
                                            @endif
                                        </div>
                                    @elseif ($field->tipe === 'checkbox')
                                        <div class="flex flex-wrap gap-3 pt-1">
                                            @php
                                                $checkedValues = is_array($fieldValue) ? $fieldValue : (old("jawaban.{$field->nama_field}") ?? []);
                                            @endphp
                                            @if (is_array($field->opsi))
                                                @foreach ($field->opsi as $opt)
                                                    <label class="inline-flex items-center cursor-pointer text-sm text-slate-700 bg-slate-50/80 border border-slate-200/90 px-4 py-2.5 rounded-2xl hover:bg-white transition">
                                                        <input type="checkbox" name="{{ $inputName }}[]" value="{{ $opt }}" {{ in_array($opt, (array)$checkedValues) ? 'checked' : '' }} class="text-teal-600 focus:ring-teal-500 rounded border-slate-300">
                                                        <span class="ml-2 font-medium">{{ $opt }}</span>
                                                    </label>
                                                @endforeach
                                            @endif
                                        </div>
                                    @elseif ($field->tipe === 'number')
                                        <input type="number" id="{{ $field->nama_field }}" name="{{ $inputName }}" value="{{ $fieldValue }}" {{ $field->wajib ? 'required' : '' }} placeholder="Masukkan nominal angka" class="w-full rounded-2xl bg-slate-50/80 border border-slate-200/90 text-sm text-slate-800 placeholder:text-slate-400 py-3.5 px-4 focus:bg-white focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10 transition">
                                    @elseif ($field->tipe === 'date')
                                        <input type="date" id="{{ $field->nama_field }}" name="{{ $inputName }}" value="{{ $fieldValue }}" {{ $field->wajib ? 'required' : '' }} class="w-full rounded-2xl bg-slate-50/80 border border-slate-200/90 text-sm text-slate-800 py-3.5 px-4 focus:bg-white focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10 transition">
                                    @else
                                        <input type="text" id="{{ $field->nama_field }}" name="{{ $inputName }}" value="{{ $fieldValue }}" {{ $field->wajib ? 'required' : '' }} placeholder="Contoh isian..." class="w-full rounded-2xl bg-slate-50/80 border border-slate-200/90 text-sm text-slate-800 placeholder:text-slate-400 py-3.5 px-4 focus:bg-white focus:border-teal-600 focus:ring-4 focus:ring-teal-600/10 transition">
                                    @endif

                                    @if ($field->bantuan_teks)
                                        <p class="text-xs text-slate-400 mt-1.5">{{ $field->bantuan_teks }}</p>
                                    @endif
                                    @error($errorKey) <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Section 3: Unggah Dokumen Persyaratan (Dinamis dari program_requirements) -->
                <div>
                    <div class="border-b border-slate-100 pb-3.5 mb-6">
                        <div class="flex items-center">
                            <span class="w-6 h-6 rounded-full bg-teal-100 text-teal-800 text-xs font-bold inline-flex items-center justify-center mr-2.5 shrink-0">3</span>
                            <h2 class="text-xs sm:text-sm font-bold tracking-wider uppercase text-slate-900">
                                Unggah Dokumen & Berkas Persyaratan
                            </h2>
                        </div>
                        <p class="text-xs text-slate-400 mt-1 pl-8">Format file: JPG, PNG, atau PDF. Maksimal 5 MB per berkas. Disimpan aman dan privat.</p>
                    </div>

                    <div class="space-y-4">
                        @forelse ($program->requirements as $req)
                            <div class="p-4 rounded-2xl border border-slate-200/90 bg-slate-50/60 hover:bg-slate-50 transition">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2.5">
                                    <div>
                                        <span class="text-sm font-bold text-slate-900">{{ $req->nama_dokumen }}</span>
                                        @if ($req->wajib)
                                            <span class="ml-1 text-xs font-semibold text-rose-600">* Wajib</span>
                                        @else
                                            <span class="ml-1 text-xs text-slate-400">(Opsional)</span>
                                        @endif
                                    </div>
                                    @if ($req->keterangan)
                                        <span class="text-xs text-slate-500">{{ $req->keterangan }}</span>
                                    @endif
                                </div>
                                <input type="file" name="dokumen[{{ $req->id }}]" {{ $req->wajib ? 'required' : '' }} accept=".jpg,.jpeg,.png,.pdf" class="block w-full text-xs text-slate-600 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-100 file:text-teal-800 hover:file:bg-teal-200 cursor-pointer">
                                @error('dokumen.' . $req->id) <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>
                        @empty
                            <p class="text-sm text-slate-500 italic">Tidak ada berkas khusus yang dipersyaratkan untuk program ini.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Pernyataan & Submit -->
                <div class="pt-4 border-t border-slate-200">
                    <div class="rounded-2xl p-4 bg-teal-50 border border-teal-200 text-xs text-teal-900 leading-relaxed mb-6">
                        <strong>Pernyataan Pemohon:</strong> Dengan mengirimkan formulir ini, saya menyatakan bahwa seluruh data dan dokumen yang saya berikan adalah benar dan dapat dipertanggungjawabkan kepada Allah SWT dan Lembaga Amil Zakat GSC.
                    </div>

                    <div class="flex items-center justify-end">
                        <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center px-8 py-3.5 rounded-2xl text-sm font-bold text-white bg-teal-600 hover:bg-teal-700 shadow-md hover:shadow-lg transition">
                            <span>Kirim Permohonan Bantuan</span>
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
