<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Formulir Laporan &mdash; {{ $laporan->period->nama ?? 'Care Report' }}</title>

    <!-- Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet" />

    <style>
        body, button, input, select, textarea {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        }
        .wizard-step {
            display: none;
        }
        .wizard-step.active {
            display: block;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface-alt text-slate-800 antialiased min-h-screen flex flex-col selection:bg-primary-600 selection:text-white pb-24">

    <!-- Top Sticky Bar -->
    <header class="bg-white border-b border-slate-200/90 sticky top-0 z-30 shadow-2xs">
        <div class="max-w-xl mx-auto px-4 h-14 flex items-center justify-between">
            <a href="{{ route('anak.portal') }}" class="flex items-center text-xs font-semibold text-slate-600 hover:text-slate-900 transition">
                <svg class="w-4 h-4 mr-1 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                <span>Kembali</span>
            </a>

            <!-- Autosave Indicator Badge -->
            <div id="autosave-status" class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-medium bg-slate-100 text-slate-500 transition">
                <span class="w-1.5 h-1.5 rounded-full bg-slate-400 mr-1.5" id="autosave-dot"></span>
                <span id="autosave-text">Draf tersimpan</span>
            </div>

            <div class="text-[11px] font-bold text-teal-800 truncate max-w-[120px]">
                {{ $laporan->period->nama ?? 'Laporan' }}
            </div>
        </div>

        <!-- Progress Bar -->
        <div class="w-full bg-slate-100 h-1">
            <div id="wizard-progress" class="bg-teal-600 h-1 transition-all duration-300" style="width: 10%;"></div>
        </div>
    </header>

    <!-- Main Container -->
    <main class="flex-1 max-w-xl w-full mx-auto px-4 py-5">

        <!-- Error Alert -->
        @if ($errors->any())
            <div class="mb-4 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
                <div class="font-bold flex items-center">
                    <svg class="w-4 h-4 mr-1.5 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    Mohon perbaiki hal berikut:
                </div>
                <ul class="list-disc list-inside text-[11px] space-y-0.5 ml-1">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Wizard -->
        <form id="wizard-form" action="{{ route('anak.laporan.submit', $laporan) }}" method="POST">
            @csrf

            <!-- STEP 0: Identitas Pengisi (Hybrid Approach) -->
            <div class="wizard-step active" data-step="0">
                <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs p-5 space-y-5">
                    <div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-teal-100 text-teal-800 uppercase tracking-wider">
                            Langkah 1 &bull; Identitas Pengisi
                        </span>
                        <h2 class="text-base font-bold text-slate-900 mt-1.5">Siapa yang mengisi formulir ini?</h2>
                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                            Pilihlah siapa yang sedang mendampingi atau mengisi laporan perkembangan santri saat ini.
                        </p>
                    </div>

                    <!-- 3 Hybrid Choices -->
                    <div class="space-y-2.5">
                        <label class="hybrid-card flex items-center p-3.5 rounded-2xl border-2 cursor-pointer transition {{ old('pengisi_tipe', $laporan->pengisi_tipe) === 'anak' ? 'border-teal-600 bg-teal-50/50' : 'border-slate-200 hover:border-slate-300' }}">
                            <input type="radio" name="pengisi_tipe" value="anak" class="sr-only" @checked(old('pengisi_tipe', $laporan->pengisi_tipe ?: 'anak') === 'anak')>
                            <span class="text-2xl mr-3">🧒</span>
                            <div class="flex-1">
                                <div class="text-xs font-bold text-slate-900">Anak Asuh Sendiri</div>
                                <div class="text-[11px] text-slate-500">Santri mengisi sendiri perkembangan belajarnya</div>
                            </div>
                        </label>

                        <label class="hybrid-card flex items-center p-3.5 rounded-2xl border-2 cursor-pointer transition {{ old('pengisi_tipe', $laporan->pengisi_tipe) === 'wali' ? 'border-teal-600 bg-teal-50/50' : 'border-slate-200 hover:border-slate-300' }}">
                            <input type="radio" name="pengisi_tipe" value="wali" class="sr-only" @checked(old('pengisi_tipe', $laporan->pengisi_tipe) === 'wali')>
                            <span class="text-2xl mr-3">👨‍👩‍👧</span>
                            <div class="flex-1">
                                <div class="text-xs font-bold text-slate-900">Orang Tua / Wali</div>
                                <div class="text-[11px] text-slate-500">Diisi oleh ibu, ayah, atau wali di rumah</div>
                            </div>
                        </label>

                        <label class="hybrid-card flex items-center p-3.5 rounded-2xl border-2 cursor-pointer transition {{ old('pengisi_tipe', $laporan->pengisi_tipe) === 'pembina' ? 'border-teal-600 bg-teal-50/50' : 'border-slate-200 hover:border-slate-300' }}">
                            <input type="radio" name="pengisi_tipe" value="pembina" class="sr-only" @checked(old('pengisi_tipe', $laporan->pengisi_tipe) === 'pembina')>
                            <span class="text-2xl mr-3">👳‍♂️</span>
                            <div class="flex-1">
                                <div class="text-xs font-bold text-slate-900">Pembina Asrama / Ustadz</div>
                                <div class="text-[11px] text-slate-500">Diisi oleh pengasuh asrama/pesantren santri</div>
                            </div>
                        </label>
                    </div>

                    <!-- Extra detail if wali or pembina -->
                    <div id="pengisi-details" class="space-y-3 pt-3 border-t border-slate-100 {{ in_array(old('pengisi_tipe', $laporan->pengisi_tipe), ['wali', 'pembina']) ? '' : 'hidden' }}">
                        <div>
                            <label for="nama_pengisi" class="block text-xs font-semibold text-slate-700 mb-1">
                                Nama Pendamping / Pengisi
                            </label>
                            <input type="text" name="nama_pengisi" id="nama_pengisi"
                                   value="{{ old('nama_pengisi', $laporan->nama_pengisi) }}"
                                   placeholder="Contoh: Ibu Siti Aminah / Ustadz Hasan"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">
                        </div>
                        <div>
                            <label for="kontak_pengisi" class="block text-xs font-semibold text-slate-700 mb-1">
                                No. WhatsApp Pengisi (Opsional)
                            </label>
                            <input type="text" name="kontak_pengisi" id="kontak_pengisi"
                                   value="{{ old('kontak_pengisi', $laporan->kontak_pengisi) }}"
                                   placeholder="Contoh: 08123456789"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">
                        </div>
                    </div>
                </div>
            </div>

            <!-- DYNAMIC STEPS (1 to N): Sections from CareFormTemplate -->
            @if ($laporan->template && $laporan->template->sections)
                @foreach ($laporan->template->sections as $secIndex => $section)
                    <div class="wizard-step" data-step="{{ $secIndex + 1 }}">
                        <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs p-5 space-y-5">
                            <div>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-teal-100 text-teal-800 uppercase tracking-wider">
                                    Langkah {{ $secIndex + 2 }} &bull; {{ $section->judul }}
                                </span>
                                <h2 class="text-base font-bold text-slate-900 mt-1.5">{{ $section->judul }}</h2>
                                @if ($section->deskripsi)
                                    <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">{{ $section->deskripsi }}</p>
                                @endif
                            </div>

                            <div class="space-y-4">
                                @forelse ($section->fields as $field)
                                    @php
                                        $savedVal = $answersBySection[$section->id][$field->nama_field] ?? $field->default_value;
                                        $inputName = "sections[{$section->id}][{$field->nama_field}]";
                                    @endphp

                                    <div class="space-y-1">
                                        <label class="block text-xs font-semibold text-slate-800">
                                            {{ $field->label }}
                                            @if ($field->is_required)
                                                <span class="text-rose-500">*</span>
                                            @endif
                                        </label>

                                        @if ($field->tipe_input === 'textarea')
                                            <textarea name="{{ $inputName }}" rows="3"
                                                      placeholder="{{ $field->placeholder ?: 'Tuliskan jawaban Anda...' }}"
                                                      class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">{{ old("sections.{$section->id}.{$field->nama_field}", $savedVal) }}</textarea>

                                        @elseif ($field->tipe_input === 'select')
                                            <select name="{{ $inputName }}"
                                                    class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">
                                                <option value="">-- Pilih Salah Satu --</option>
                                                @foreach ($field->pilihan_array as $opt)
                                                    <option value="{{ $opt }}" @selected(old("sections.{$section->id}.{$field->nama_field}", $savedVal) == $opt)>
                                                        {{ $opt }}
                                                    </option>
                                                @endforeach
                                            </select>

                                        @elseif ($field->tipe_input === 'radio')
                                            <div class="space-y-1.5 pt-1">
                                                @foreach ($field->pilihan_array as $opt)
                                                    <label class="flex items-center space-x-2 text-xs text-slate-700 cursor-pointer">
                                                        <input type="radio" name="{{ $inputName }}" value="{{ $opt }}"
                                                               @checked(old("sections.{$section->id}.{$field->nama_field}", $savedVal) == $opt)
                                                               class="text-teal-600 focus:ring-teal-500">
                                                        <span>{{ $opt }}</span>
                                                    </label>
                                                @endforeach
                                            </div>

                                        @elseif ($field->tipe_input === 'skala' || $field->tipe_input === 'rating')
                                            <div class="flex items-center space-x-2 pt-1">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    <label class="cursor-pointer">
                                                        <input type="radio" name="{{ $inputName }}" value="{{ $i }}" class="sr-only peer"
                                                               @checked(old("sections.{$section->id}.{$field->nama_field}", $savedVal) == $i)>
                                                        <span class="w-9 h-9 rounded-xl border border-slate-300 text-xs font-bold text-slate-600 flex items-center justify-center transition peer-checked:bg-teal-600 peer-checked:text-white peer-checked:border-teal-600 hover:border-teal-400">
                                                            {{ $i }}
                                                        </span>
                                                    </label>
                                                @endfor
                                                <span class="text-[10px] text-slate-400 ml-1">(1=Kurang, 5=Sangat Baik)</span>
                                            </div>

                                        @elseif ($field->tipe_input === 'checkbox')
                                            @php
                                                $arrVal = is_array($savedVal) ? $savedVal : [];
                                            @endphp
                                            <div class="space-y-1.5 pt-1">
                                                @foreach ($field->pilihan_array as $opt)
                                                    <label class="flex items-center space-x-2 text-xs text-slate-700 cursor-pointer">
                                                        <input type="checkbox" name="{{ $inputName }}[]" value="{{ $opt }}"
                                                               @checked(in_array($opt, $arrVal))
                                                               class="rounded text-teal-600 focus:ring-teal-500">
                                                        <span>{{ $opt }}</span>
                                                    </label>
                                                @endforeach
                                            </div>

                                        @elseif ($field->tipe_input === 'number')
                                            <input type="number" name="{{ $inputName }}"
                                                   value="{{ old("sections.{$section->id}.{$field->nama_field}", $savedVal) }}"
                                                   placeholder="{{ $field->placeholder ?: '0' }}"
                                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">

                                        @else
                                            <input type="text" name="{{ $inputName }}"
                                                   value="{{ old("sections.{$section->id}.{$field->nama_field}", $savedVal) }}"
                                                   placeholder="{{ $field->placeholder ?: 'Tuliskan jawaban Anda...' }}"
                                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">
                                        @endif
                                    </div>
                                @empty
                                    <p class="text-xs text-slate-400 italic">Bagian ini tidak memiliki kolom pertanyaan.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                @endforeach
            @endif

            <!-- STEP FOTO: Unggah Foto Dokumentasi Aktivitas -->
            @php
                $photoStepIndex = ($laporan->template ? $laporan->template->sections->count() : 0) + 1;
            @endphp
            <div class="wizard-step" data-step="{{ $photoStepIndex }}">
                <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs p-5 space-y-5">
                    <div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-teal-100 text-teal-800 uppercase tracking-wider">
                            Langkah {{ $photoStepIndex + 1 }} &bull; Dokumentasi Foto
                        </span>
                        <h2 class="text-base font-bold text-slate-900 mt-1.5">Foto Kegiatan Santri</h2>
                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                            Unggah minimal 1 foto kegiatan santri bulan ini (misal: saat belajar, mengaji, berprestasi, atau beraktivitas). Foto ini akan dicantumkan pada lembar laporan untuk Orang Tua Asuh.
                        </p>
                    </div>

                    <!-- Upload Box -->
                    <div class="border-2 border-dashed border-teal-300 bg-teal-50/40 rounded-2xl p-5 text-center">
                        <input type="file" id="foto-input" accept="image/jpeg,image/png,image/webp" class="hidden">
                        <div class="space-y-2">
                            <div class="w-12 h-12 mx-auto rounded-2xl bg-teal-100 text-teal-700 flex items-center justify-center">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div class="text-xs font-semibold text-slate-800">
                                Klik tombol di bawah untuk memilih foto dari galeri/kamera
                            </div>
                            <p class="text-[10px] text-slate-500">Maksimal 10 MB per foto (JPG, PNG, WebP)</p>
                            <button type="button" onclick="document.getElementById('foto-input').click()"
                                    class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition">
                                <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Pilih & Unggah Foto
                            </button>
                        </div>
                    </div>

                    <!-- Photo Uploading Progress Spinner -->
                    <div id="photo-upload-loading" class="hidden p-3 rounded-xl bg-teal-50 text-teal-800 text-xs flex items-center justify-center space-x-2">
                        <svg class="animate-spin h-4 w-4 text-teal-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span>Mengunggah foto... Mohon tunggu sebentar.</span>
                    </div>

                    <!-- Photo Gallery Preview -->
                    <div id="photos-container" class="grid grid-cols-2 gap-3">
                        @foreach ($laporan->fotos as $foto)
                            <div class="relative bg-slate-100 rounded-2xl overflow-hidden border border-slate-200 shadow-2xs group" data-photo-id="{{ $foto->id }}">
                                <img src="{{ $foto->url }}" alt="Dokumentasi" class="w-full h-32 object-cover">
                                <button type="button" onclick="deletePhoto({{ $foto->id }})"
                                        class="absolute top-2 right-2 p-1.5 rounded-full bg-rose-600 text-white shadow-md hover:bg-rose-700 transition"
                                        title="Hapus foto">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- STEP REVIEW & SUBMIT: Konfirmasi & Kirim -->
            @php
                $reviewStepIndex = $photoStepIndex + 1;
            @endphp
            <div class="wizard-step" data-step="{{ $reviewStepIndex }}">
                <div class="bg-white rounded-3xl border border-slate-200/90 shadow-2xs p-5 space-y-5">
                    <div>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-teal-100 text-teal-800 uppercase tracking-wider">
                            Langkah Terakhir &bull; Konfirmasi
                        </span>
                        <h2 class="text-base font-bold text-slate-900 mt-1.5">Siap Mengirimkan Laporan?</h2>
                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">
                            Pastikan data perkembangan santri sudah diisi dengan benar. Setelah dikirim, laporan akan diverifikasi oleh pengurus LAZ GSC sebelum dicetak untuk Orang Tua Asuh.
                        </p>
                    </div>

                    <div class="p-4 bg-teal-50/60 rounded-2xl border border-teal-200/80 space-y-2.5 text-xs">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-600">Santri:</span>
                            <strong class="text-slate-900">{{ $laporan->anakAsuh->nama_lengkap }}</strong>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-600">Periode:</span>
                            <strong class="text-teal-800">{{ $laporan->period->nama ?? 'Bulan Berjalan' }}</strong>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-600">Foto Terunggah:</span>
                            <strong id="review-photo-count" class="text-slate-900">{{ $laporan->fotos->count() }} Foto</strong>
                        </div>
                    </div>

                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 text-xs text-slate-600 space-y-1.5">
                        <div class="font-bold text-slate-800">Catatan Pengurus:</div>
                        <p class="text-[11px] leading-relaxed">
                            Jika terdapat bagian yang kurang lengkap, pengurus akan memberikan catatan revisi pada dashboard portal Anda.
                        </p>
                    </div>

                    <div class="pt-2">
                        <button type="submit" id="btn-final-submit"
                                class="w-full flex items-center justify-center px-5 py-3.5 rounded-2xl text-xs font-bold text-white bg-teal-600 hover:bg-teal-700 shadow-md shadow-teal-700/20 transition space-x-2">
                            <span>Kirim Laporan ke Pengurus LAZ GSC</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

        </form>

    </main>

    <!-- Bottom Sticky Navigation Bar -->
    <div class="fixed bottom-0 inset-x-0 bg-white/95 backdrop-blur-md border-t border-slate-200/90 py-3 px-4 z-40 shadow-lg">
        <div class="max-w-xl mx-auto flex items-center justify-between gap-3">
            <button type="button" id="btn-prev" onclick="changeStep(-1)"
                    class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 text-xs font-semibold transition disabled:opacity-40" disabled>
                &larr; Sebelumnya
            </button>

            <button type="button" id="btn-manual-save" onclick="triggerAutoSave(true)"
                    class="px-3 py-2.5 rounded-xl text-teal-700 hover:bg-teal-50 text-xs font-medium transition">
                Simpan Draf
            </button>

            <button type="button" id="btn-next" onclick="changeStep(1)"
                    class="px-5 py-2.5 rounded-xl bg-teal-600 hover:bg-teal-700 text-white text-xs font-bold shadow-sm transition">
                Lanjut &rarr;
            </button>
        </div>
    </div>

    <!-- Scripts for Wizard & AJAX AutoSave -->
    <script>
        const totalSteps = {{ $reviewStepIndex }};
        let currentStep = 0;
        const draftUrl = "{{ route('anak.laporan.draft', $laporan) }}";
        const photoUploadUrl = "{{ route('anak.laporan.foto.upload', $laporan) }}";
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Hybrid radio choice behavior
        document.querySelectorAll('input[name="pengisi_tipe"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.hybrid-card').forEach(c => {
                    c.classList.remove('border-teal-600', 'bg-teal-50/50');
                    c.classList.add('border-slate-200');
                });
                this.closest('.hybrid-card').classList.add('border-teal-600', 'bg-teal-50/50');

                const details = document.getElementById('pengisi-details');
                if (this.value === 'wali' || this.value === 'pembina') {
                    details.classList.remove('hidden');
                } else {
                    details.classList.add('hidden');
                }
                triggerAutoSave();
            });
        });

        // Step Navigation
        function updateStepUI() {
            document.querySelectorAll('.wizard-step').forEach(el => {
                el.classList.remove('active');
                if (parseInt(el.getAttribute('data-step')) === currentStep) {
                    el.classList.add('active');
                }
            });

            const progressPct = Math.round(((currentStep + 1) / (totalSteps + 1)) * 100);
            document.getElementById('wizard-progress').style.width = progressPct + '%';

            // Buttons state
            document.getElementById('btn-prev').disabled = (currentStep === 0);
            const btnNext = document.getElementById('btn-next');
            if (currentStep === totalSteps) {
                btnNext.style.display = 'none';
            } else {
                btnNext.style.display = 'inline-flex';
                btnNext.innerText = 'Lanjut \u2192';
            }

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function changeStep(delta) {
            const next = currentStep + delta;
            if (next >= 0 && next <= totalSteps) {
                triggerAutoSave();
                currentStep = next;
                updateStepUI();
            }
        }

        // Auto Save Draft (Debounced & On Navigation)
        let saveTimeout = null;
        function scheduleAutoSave() {
            clearTimeout(saveTimeout);
            saveTimeout = setTimeout(() => {
                triggerAutoSave();
            }, 1200);
        }

        function triggerAutoSave(manual = false) {
            const form = document.getElementById('wizard-form');
            const formData = new FormData(form);

            const statusText = document.getElementById('autosave-text');
            const statusDot = document.getElementById('autosave-dot');

            statusText.innerText = 'Menyimpan...';
            statusDot.className = 'w-1.5 h-1.5 rounded-full bg-amber-400 mr-1.5';

            fetch(draftUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    statusText.innerText = 'Draf tersimpan (' + (data.saved_at || '') + ')';
                    statusDot.className = 'w-1.5 h-1.5 rounded-full bg-emerald-500 mr-1.5';
                    if (manual) {
                        alert('Draf berhasil disimpan!');
                    }
                }
            })
            .catch(() => {
                statusText.innerText = 'Gagal menyimpan draf';
                statusDot.className = 'w-1.5 h-1.5 rounded-full bg-rose-500 mr-1.5';
            });
        }

        // Listen on all inputs for autosave
        document.querySelectorAll('#wizard-form input, #wizard-form textarea, #wizard-form select').forEach(inp => {
            inp.addEventListener('input', scheduleAutoSave);
            inp.addEventListener('change', scheduleAutoSave);
        });

        // Photo Upload via AJAX
        const fotoInput = document.getElementById('foto-input');
        if (fotoInput) {
            fotoInput.addEventListener('change', function() {
                if (!this.files || !this.files[0]) return;

                const file = this.files[0];
                const formData = new FormData();
                formData.append('foto', file);
                formData.append('_token', csrfToken);

                const loadingEl = document.getElementById('photo-upload-loading');
                loadingEl.classList.remove('hidden');

                fetch(photoUploadUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    loadingEl.classList.add('hidden');
                    fotoInput.value = '';
                    if (data.success && data.foto) {
                        appendPhotoThumbnail(data.foto);
                    } else {
                        alert(data.message || 'Gagal mengunggah foto.');
                    }
                })
                .catch(() => {
                    loadingEl.classList.add('hidden');
                    alert('Terjadi kesalahan koneksi saat mengunggah foto.');
                });
            });
        }

        function appendPhotoThumbnail(foto) {
            const container = document.getElementById('photos-container');
            const div = document.createElement('div');
            div.className = 'relative bg-slate-100 rounded-2xl overflow-hidden border border-slate-200 shadow-2xs group';
            div.setAttribute('data-photo-id', foto.id);
            div.innerHTML = `
                <img src="${foto.url}" alt="Dokumentasi" class="w-full h-32 object-cover">
                <button type="button" onclick="deletePhoto(${foto.id})"
                        class="absolute top-2 right-2 p-1.5 rounded-full bg-rose-600 text-white shadow-md hover:bg-rose-700 transition"
                        title="Hapus foto">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            `;
            container.appendChild(div);
            updatePhotoCount();
        }

        function deletePhoto(photoId) {
            if (!confirm('Hapus foto ini?')) return;

            const deleteUrl = "{{ url('portal-anak/laporan/' . $laporan->id . '/foto') }}/" + photoId;

            fetch(deleteUrl, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    const el = document.querySelector(`[data-photo-id="${photoId}"]`);
                    if (el) el.remove();
                    updatePhotoCount();
                } else {
                    alert(data.message || 'Gagal menghapus foto.');
                }
            })
            .catch(() => alert('Terjadi kesalahan saat menghapus foto.'));
        }

        function updatePhotoCount() {
            const count = document.querySelectorAll('#photos-container [data-photo-id]').length;
            const reviewEl = document.getElementById('review-photo-count');
            if (reviewEl) {
                reviewEl.innerText = count + ' Foto';
            }
        }

        // Initialize UI
        updateStepUI();
    </script>
</body>
</html>

