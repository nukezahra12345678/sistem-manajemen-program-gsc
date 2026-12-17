<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <nav class="flex items-center space-x-2 text-xs text-slate-500 mb-1">
                    <a href="{{ route('admin.programs.index') }}" class="hover:text-emerald-600 transition">Kelola Program</a>
                    <span>/</span>
                    <a href="{{ route('admin.programs.fields.index', $program) }}" class="hover:text-emerald-600 transition">Form Builder</a>
                    <span>/</span>
                    <span class="text-slate-800 font-semibold">Pratinjau Formulir</span>
                </nav>
                <div class="flex items-center space-x-2">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-indigo-100 text-indigo-800 uppercase">
                        Mode Pratinjau Admin
                    </span>
                    <h2 class="font-bold text-xl text-slate-900 leading-tight">
                        Pratinjau Formulir Publik: {{ $program->nama }}
                    </h2>
                </div>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('admin.programs.fields.index', $program) }}" class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition">
                    &larr; Kembali ke Form Builder
                </a>
                <a href="{{ route('public.programs.show', $program->slug) }}" target="_blank" class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm transition">
                    Buka Halaman Publik ↗
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8 bg-[#f8fbfb]">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Banner Info Pratinjau -->
            <div class="p-4 rounded-2xl bg-indigo-50 border border-indigo-200 text-xs text-indigo-900 flex items-center justify-between shadow-sm">
                <div class="flex items-center space-x-2">
                    <span class="w-2 h-2 rounded-full bg-indigo-600 animate-ping"></span>
                    <span>Ini adalah tampilan simulasi formulir pendaftaran yang akan diakses oleh masyarakat umum. Data pada formulir ini tidak akan disimpan ke database.</span>
                </div>
            </div>

            <!-- Program Header Banner Replica -->
            <div class="bg-gradient-to-r from-teal-900 via-teal-950 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-md">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-3">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-teal-800/80 text-teal-200 border border-teal-600/40">
                        Kode Program: {{ $program->kode }}
                    </span>
                    <span class="text-xs text-teal-200 bg-white/10 px-3 py-1 rounded-full">
                        {{ $program->survei_wajib ? 'Wajib Survei Kelayakan Lapangan' : 'Verifikasi Administratif Berkas' }}
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                    Pengajuan: {{ $program->nama }}
                </h1>
                <p class="mt-2 text-xs sm:text-sm text-slate-300 leading-relaxed max-w-2xl">
                    {{ $program->deskripsi }}
                </p>
            </div>

            <!-- Form Body Simulation -->
            <div class="bg-white rounded-3xl border border-slate-200/90 shadow-sm p-6 sm:p-10 space-y-8">
                
                @php
                    $isSinergiSponsorship = $program->slug === 'sinergi-sponsorship' ||
                        $program->kode === 'SSP' ||
                        str_contains(strtolower($program->nama), 'sponsorship') ||
                        str_contains(strtolower($program->nama), 'sinergi');
                @endphp

                <!-- Section 1: Data Identitas Standar -->
                <div>
                    <div class="border-b border-slate-100 pb-3.5 mb-6">
                        <div class="flex items-center">
                            <span class="w-6 h-6 rounded-full bg-teal-100 text-teal-800 text-xs font-bold inline-flex items-center justify-center mr-2.5 shrink-0">1</span>
                            <h3 class="text-xs sm:text-sm font-bold tracking-wider uppercase text-slate-900">
                                @if ($isSinergiSponsorship)
                                    Data Identitas Penanggung Jawab (Standar Portal)
                                @else
                                    Data Diri & Identitas Pemohon (Standar Portal)
                                @endif
                            </h3>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-6">
                        <div class="sm:col-span-2">
                            <label class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                                {{ $isSinergiSponsorship ? 'Nama Lengkap Penanggung Jawab' : 'Nama Lengkap Pemohon' }} <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" disabled placeholder="Contoh: Muhammad Yusuf" class="w-full rounded-2xl bg-slate-50/80 border border-slate-200/90 text-sm text-slate-800 placeholder:text-slate-400 py-3.5 px-4 cursor-not-allowed">
                        </div>
                        <div>
                            <label class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">NIK (Nomor Induk Kependudukan) <span class="text-rose-500">*</span></label>
                            <input type="text" disabled placeholder="16 digit angka KTP" class="w-full rounded-2xl bg-slate-50/80 border border-slate-200/90 text-sm text-slate-800 placeholder:text-slate-400 py-3.5 px-4 cursor-not-allowed">
                            <span class="text-xs text-slate-400 mt-1.5 block">Digunakan untuk melacak status pengajuan secara aman.</span>
                        </div>
                        <div>
                            <label class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">Nomor WhatsApp / Handphone <span class="text-rose-500">*</span></label>
                            <input type="text" disabled placeholder="Contoh: 081234567890" class="w-full rounded-2xl bg-slate-50/80 border border-slate-200/90 text-sm text-slate-800 placeholder:text-slate-400 py-3.5 px-4 cursor-not-allowed">
                            <span class="text-xs text-slate-400 mt-1.5 block">Digunakan untuk konfirmasi dan cek status permohonan.</span>
                        </div>
                        @if (! $isSinergiSponsorship)
                            <div>
                                <label class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">Nomor Kartu Keluarga (KK) <span class="text-xs font-normal text-slate-400 ml-1">(Opsional)</span></label>
                                <input type="text" disabled placeholder="16 digit angka KK" class="w-full rounded-2xl bg-slate-50/80 border border-slate-200/90 text-sm text-slate-800 placeholder:text-slate-400 py-3.5 px-4 cursor-not-allowed">
                            </div>
                            <div>
                                <label class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">Alamat Email <span class="text-xs font-normal text-slate-400 ml-1">(Opsional)</span></label>
                                <input type="text" disabled placeholder="nama@email.com" class="w-full rounded-2xl bg-slate-50/80 border border-slate-200/90 text-sm text-slate-800 placeholder:text-slate-400 py-3.5 px-4 cursor-not-allowed">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">Alamat Lengkap Domisili <span class="text-rose-500">*</span></label>
                                <input type="text" disabled placeholder="Jalan, RT/RW, Kelurahan, Kecamatan" class="w-full rounded-2xl bg-slate-50/80 border border-slate-200/90 text-sm text-slate-800 placeholder:text-slate-400 py-3.5 px-4 cursor-not-allowed">
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Section 2: Form Fields Dinamis Khusus Program -->
                <div>
                    <div class="border-b border-slate-100 pb-3.5 mb-6">
                        <div class="flex items-center">
                            <span class="w-6 h-6 rounded-full bg-teal-100 text-teal-800 text-xs font-bold inline-flex items-center justify-center mr-2.5 shrink-0">2</span>
                            <h3 class="text-xs sm:text-sm font-bold tracking-wider uppercase text-slate-900">
                                Data Kebutuhan Khusus Program (Hasil Form Builder)
                            </h3>
                        </div>
                        <p class="text-xs text-slate-400 mt-1 pl-8">Kolom yang berhasil dikonfigurasi melalui Form Builder.</p>
                    </div>

                    @if ($program->formFields->isNotEmpty())
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-6">
                            @foreach ($program->formFields as $field)
                                @php
                                    $isFullWidth = in_array($field->tipe, ['textarea', 'radio', 'checkbox']);
                                @endphp

                                <div class="{{ $isFullWidth ? 'sm:col-span-2' : '' }}">
                                    <label class="block text-xs sm:text-sm font-semibold text-slate-800 mb-1.5">
                                        {{ $field->label }}
                                        @if ($field->wajib)
                                            <span class="text-rose-500">*</span>
                                        @else
                                            <span class="text-xs font-normal text-slate-400 ml-1">(Opsional)</span>
                                        @endif
                                    </label>

                                    @if ($field->tipe === 'textarea')
                                        <textarea rows="3" disabled placeholder="Tuliskan keterangan secara rinci..." class="w-full rounded-2xl bg-slate-50/80 border border-slate-200/90 text-sm py-3 px-4 cursor-not-allowed"></textarea>
                                    @elseif ($field->tipe === 'select')
                                        <select disabled class="w-full rounded-2xl bg-slate-50/80 border border-slate-200/90 text-sm py-3.5 px-4 cursor-not-allowed">
                                            <option value="">-- Pilih {{ $field->label }} --</option>
                                            @if (is_array($field->opsi))
                                                @foreach ($field->opsi as $opt)
                                                    <option value="{{ $opt }}">{{ $opt }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    @elseif ($field->tipe === 'radio')
                                        <div class="flex flex-wrap gap-3 pt-1">
                                            @if (is_array($field->opsi))
                                                @foreach ($field->opsi as $opt)
                                                    <label class="inline-flex items-center text-sm text-slate-700 bg-slate-50/80 border border-slate-200/90 px-4 py-2.5 rounded-2xl">
                                                        <input type="radio" disabled name="preview_{{ $field->nama_field }}" value="{{ $opt }}" class="text-teal-600 rounded-full border-slate-300">
                                                        <span class="ml-2 font-medium">{{ $opt }}</span>
                                                    </label>
                                                @endforeach
                                            @endif
                                        </div>
                                    @elseif ($field->tipe === 'checkbox')
                                        <div class="flex flex-wrap gap-3 pt-1">
                                            @if (is_array($field->opsi))
                                                @foreach ($field->opsi as $opt)
                                                    <label class="inline-flex items-center text-sm text-slate-700 bg-slate-50/80 border border-slate-200/90 px-4 py-2.5 rounded-2xl">
                                                        <input type="checkbox" disabled name="preview_{{ $field->nama_field }}[]" value="{{ $opt }}" class="text-teal-600 rounded border-slate-300">
                                                        <span class="ml-2 font-medium">{{ $opt }}</span>
                                                    </label>
                                                @endforeach
                                            @endif
                                        </div>
                                    @elseif ($field->tipe === 'number')
                                        <input type="number" disabled placeholder="Masukkan nominal angka" class="w-full rounded-2xl bg-slate-50/80 border border-slate-200/90 text-sm py-3.5 px-4 cursor-not-allowed">
                                    @elseif ($field->tipe === 'date')
                                        <input type="date" disabled class="w-full rounded-2xl bg-slate-50/80 border border-slate-200/90 text-sm py-3.5 px-4 cursor-not-allowed">
                                    @else
                                        <input type="text" disabled placeholder="Contoh isian..." class="w-full rounded-2xl bg-slate-50/80 border border-slate-200/90 text-sm py-3.5 px-4 cursor-not-allowed">
                                    @endif

                                    @if ($field->bantuan_teks)
                                        <p class="text-xs text-slate-400 mt-1.5">{{ $field->bantuan_teks }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="p-6 rounded-2xl bg-slate-50 border border-dashed border-slate-200 text-center text-xs text-slate-500 italic">
                            Belum ada kolom kustom yang ditambahkan untuk program ini.
                        </div>
                    @endif
                </div>

                <!-- Section 3: Unggah Dokumen Persyaratan -->
                <div>
                    <div class="border-b border-slate-100 pb-3.5 mb-6">
                        <div class="flex items-center">
                            <span class="w-6 h-6 rounded-full bg-teal-100 text-teal-800 text-xs font-bold inline-flex items-center justify-center mr-2.5 shrink-0">3</span>
                            <h3 class="text-xs sm:text-sm font-bold tracking-wider uppercase text-slate-900">
                                Dokumen Persyaratan yang Harus Diunggah
                            </h3>
                        </div>
                        <p class="text-xs text-slate-400 mt-1 pl-8">Format berkas: JPG, PNG, atau PDF. Maksimal 5 MB per dokumen.</p>
                    </div>

                    <div class="space-y-4">
                        @forelse ($program->requirements as $req)
                            <div class="p-4 rounded-2xl border border-slate-200/90 bg-slate-50/60">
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
                                <input type="file" disabled class="block w-full text-xs text-slate-400 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-teal-100 file:text-teal-800 cursor-not-allowed">
                            </div>
                        @empty
                            <div class="p-6 rounded-2xl bg-slate-50 border border-dashed border-slate-200 text-center text-xs text-slate-500 italic">
                                Belum ada berkas persyaratan yang ditentukan.
                            </div>
                        @endforelse
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-200 flex items-center justify-end">
                    <button type="button" disabled class="inline-flex items-center px-6 py-3 rounded-2xl text-xs font-bold text-white bg-slate-400 cursor-not-allowed">
                        Kirim Permohonan Bantuan (Simulasi)
                    </button>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
