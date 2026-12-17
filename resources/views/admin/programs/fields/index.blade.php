<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <nav class="flex items-center space-x-2 text-xs text-slate-500 mb-1">
                    <a href="{{ route('admin.programs.index') }}" class="hover:text-emerald-600 transition">Kelola Program</a>
                    <span>/</span>
                    <a href="{{ route('admin.programs.edit', $program) }}" class="hover:text-emerald-600 transition">{{ $program->nama }}</a>
                    <span>/</span>
                    <span class="text-slate-800 font-semibold">Form Builder</span>
                </nav>
                <h2 class="font-bold text-xl text-slate-900 leading-tight">
                    Form Builder: {{ $program->nama }} ({{ $program->kode }})
                </h2>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('admin.programs.requirements.index', $program) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 hover:text-slate-900 transition shadow-2xs">
                    <svg class="w-3.5 h-3.5 mr-1.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                    Dokumen Persyaratan
                </a>
                <a href="{{ route('admin.programs.fields.preview', $program) }}" class="inline-flex items-center px-3.5 py-1.5 rounded-lg text-xs font-semibold text-white bg-teal-700 hover:bg-teal-800 shadow-sm transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    Pratinjau Formulir
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Flash Alerts -->
            @if (session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-2 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                <!-- Left: List of Custom Form Fields -->
                <div class="lg:col-span-7 space-y-4">
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden"
                         x-data="{
                            isSaving: false,
                            saveMessage: '',
                            init() {
                                this.$nextTick(() => {
                                    const listEl = document.getElementById('form-fields-list');
                                    if (!listEl) return;
                                    
                                    if (window.Sortable) {
                                        new window.Sortable(listEl, {
                                            animation: 200,
                                            handle: '.drag-handle',
                                            ghostClass: 'bg-indigo-50/70',
                                            chosenClass: 'bg-indigo-100/50',
                                            dragClass: 'shadow-md',
                                            onEnd: () => {
                                                this.updateOrderNumbers();
                                                this.saveOrder();
                                            }
                                        });
                                    }
                                });
                            },
                            updateOrderNumbers() {
                                const items = document.querySelectorAll('#form-fields-list .field-item');
                                items.forEach((item, idx) => {
                                    const badge = item.querySelector('.field-order-badge');
                                    if (badge) {
                                        badge.textContent = '#' + (idx + 1);
                                    }
                                });
                            },
                            async saveOrder() {
                                this.isSaving = true;
                                this.saveMessage = 'Menyimpan...';

                                const items = Array.from(document.querySelectorAll('#form-fields-list .field-item'));
                                const order = items.map(item => item.dataset.id).filter(Boolean);

                                try {
                                    const res = await fetch('{{ route('admin.programs.fields.reorder', $program) }}', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                            'Accept': 'application/json',
                                        },
                                        body: JSON.stringify({ order })
                                    });

                                    const data = await res.json();
                                    if (res.ok) {
                                        this.saveMessage = 'Urutan berhasil disimpan!';
                                        setTimeout(() => {
                                            this.saveMessage = '';
                                        }, 2500);
                                    } else {
                                        this.saveMessage = 'Gagal menyimpan urutan';
                                    }
                                } catch (err) {
                                    console.error(err);
                                    this.saveMessage = 'Kesalahan jaringan';
                                } finally {
                                    this.isSaving = false;
                                }
                            }
                         }">
                        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                            <div>
                                <h3 class="font-bold text-sm text-slate-900">Struktur Kolom Formulir Program</h3>
                                <p class="text-xs text-slate-500 mt-0.5">Tekan dan geser ikon untuk memindahkan urutan kolom secara langsung.</p>
                            </div>
                            <div class="flex items-center space-x-2">
                                <span x-show="saveMessage" x-cloak x-transition class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-lg border border-emerald-200" x-text="saveMessage"></span>
                                <span class="text-xs font-bold text-indigo-800 bg-indigo-50 px-2.5 py-1 rounded-lg border border-indigo-200">
                                    Total: {{ $fields->count() }} Kolom
                                </span>
                            </div>
                        </div>

                        <div id="form-fields-list" class="divide-y divide-slate-100">
                            @forelse ($fields as $field)
                                <div data-id="{{ $field->id }}" x-data="{ editing: false, tipe: '{{ $field->tipe }}' }" class="field-item p-5 hover:bg-slate-50/70 transition">
                                    <!-- Read Mode -->
                                    <div x-show="!editing" class="flex items-start justify-between gap-4">
                                        <div class="flex items-start space-x-2.5">
                                            <!-- Drag Handle -->
                                            <div class="drag-handle cursor-grab active:cursor-grabbing p-1.5 text-slate-300 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition shrink-0 mt-0.5" title="Tekan dan geser untuk menukar urutan">
                                                <svg class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M7 4a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0zM7 16a2 2 0 11-4 0 2 2 0 014 0zM17 4a2 2 0 11-4 0 2 2 0 014 0zM17 10a2 2 0 11-4 0 2 2 0 014 0zM17 16a2 2 0 11-4 0 2 2 0 014 0z"/>
                                                </svg>
                                            </div>
                                            <span class="field-order-badge w-7 h-7 rounded-lg bg-slate-100 text-slate-600 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">
                                                #{{ $field->urutan }}
                                            </span>
                                            <div class="space-y-1">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <span class="font-bold text-slate-900 text-sm">{{ $field->label }}</span>
                                                    <code class="text-[11px] font-mono bg-slate-100 text-slate-600 px-1.5 py-0.5 rounded">{{ $field->nama_field }}</code>
                                                    
                                                    @php
                                                        $badgeColors = match($field->tipe) {
                                                            'select' => 'bg-amber-50 text-amber-800 border-amber-200',
                                                            'radio' => 'bg-purple-50 text-purple-800 border-purple-200',
                                                            'checkbox' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
                                                            'number' => 'bg-blue-50 text-blue-800 border-blue-200',
                                                            'date' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                                            'textarea' => 'bg-teal-50 text-teal-800 border-teal-200',
                                                            default => 'bg-slate-50 text-slate-700 border-slate-200',
                                                        };
                                                    @endphp
                                                    <span class="text-[10px] uppercase font-bold px-2 py-0.5 rounded border {{ $badgeColors }}">
                                                        {{ $field->tipe }}
                                                    </span>

                                                    @if ($field->wajib)
                                                        <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-rose-50 text-rose-700 border border-rose-200">Wajib</span>
                                                    @else
                                                        <span class="text-[10px] font-medium px-1.5 py-0.5 rounded bg-slate-100 text-slate-500">Opsional</span>
                                                    @endif
                                                </div>

                                                @if ($field->bantuan_teks)
                                                    <p class="text-xs text-slate-500 italic">{{ $field->bantuan_teks }}</p>
                                                @endif

                                                @if (is_array($field->opsi) && count($field->opsi) > 0)
                                                    <div class="pt-1.5 flex flex-wrap gap-1.5">
                                                        <span class="text-[10px] text-slate-400 font-semibold">Pilihan:</span>
                                                        @foreach ($field->opsi as $opt)
                                                            <span class="text-[10px] bg-white border border-slate-200 px-2 py-0.5 rounded-full text-slate-700">
                                                                {{ $opt }}
                                                            </span>
                                                        @endforeach
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="flex items-center space-x-1.5 shrink-0">
                                            <button @click="editing = true" class="p-1.5 rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 transition" title="Ubah Kolom">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </button>

                                            <form action="{{ route('admin.programs.fields.destroy', [$program, $field]) }}" method="POST" onsubmit="return confirm('Hapus kolom isian \'{{ $field->label }}\'?');" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" title="Hapus Kolom">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    <!-- Edit Inline Form -->
                                    <div x-show="editing" x-cloak class="pt-2">
                                        <form action="{{ route('admin.programs.fields.update', [$program, $field]) }}" method="POST" class="space-y-3 bg-slate-50 p-4 rounded-xl border border-slate-200">
                                            @csrf
                                            @method('PUT')
                                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Identifier (snake_case)</label>
                                                    <input type="text" name="nama_field" value="{{ $field->nama_field }}" required class="w-full text-xs font-mono rounded-lg border-slate-300 focus:border-indigo-500 py-1.5 px-2.5">
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Label Tampilan</label>
                                                    <input type="text" name="label" value="{{ $field->label }}" required class="w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 py-1.5 px-2.5">
                                                </div>
                                            </div>

                                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Tipe Input</label>
                                                    <select name="tipe" x-model="tipe" class="w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 py-1.5 px-2.5">
                                                        <option value="text">Teks Pendek (text)</option>
                                                        <option value="textarea">Teks Panjang (textarea)</option>
                                                        <option value="number">Angka (number)</option>
                                                        <option value="date">Tanggal (date)</option>
                                                        <option value="select">Pilihan Menu (select)</option>
                                                        <option value="radio">Pilihan Tunggal (radio)</option>
                                                        <option value="checkbox">Pilihan Jamak (checkbox)</option>
                                                    </select>
                                                </div>
                                                <div>
                                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Urutan</label>
                                                    <input type="number" name="urutan" value="{{ $field->urutan }}" class="w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 py-1.5 px-2.5">
                                                </div>
                                                <div class="pt-5">
                                                    <label class="inline-flex items-center cursor-pointer">
                                                        <input type="checkbox" name="wajib" value="1" {{ $field->wajib ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                                        <span class="ml-2 text-xs font-bold text-slate-700">Wajib Diisi</span>
                                                    </label>
                                                </div>
                                            </div>

                                            <div x-show="['select', 'radio', 'checkbox'].includes(tipe)">
                                                <label class="block text-xs font-semibold text-slate-700 mb-1">Daftar Pilihan (Pisahkan dengan baris baru atau koma)</label>
                                                <textarea name="opsi" rows="2" class="w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 py-1.5 px-2.5">{{ is_array($field->opsi) ? implode("\n", $field->opsi) : '' }}</textarea>
                                            </div>

                                            <div>
                                                <label class="block text-xs font-semibold text-slate-700 mb-1">Teks Panduan / Bantuan (Opsional)</label>
                                                <input type="text" name="bantuan_teks" value="{{ $field->bantuan_teks }}" class="w-full text-xs rounded-lg border-slate-300 focus:border-indigo-500 py-1.5 px-2.5">
                                            </div>

                                            <div class="flex items-center justify-end space-x-2 pt-2 border-t border-slate-200">
                                                <button type="button" @click="editing = false" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:bg-slate-200 transition">
                                                    Batal
                                                </button>
                                                <button type="submit" class="px-4 py-1.5 rounded-lg text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 transition">
                                                    Simpan Perubahan
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <div class="p-8 text-center text-slate-400 italic text-xs">
                                    Belum ada kolom isian kustom untuk program ini.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Right: Form Tambah Kolom Baru -->
                <div class="lg:col-span-5">
                    <div x-data="{ tipe: 'text' }" class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sticky top-24">
                        <div class="border-b border-slate-100 pb-3 mb-4">
                            <h3 class="font-bold text-sm text-slate-900">Tambah Kolom Formulir Baru</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Definisikan pertanyaan atau isian data khusus program.</p>
                        </div>

                        <form action="{{ route('admin.programs.fields.store', $program) }}" method="POST" class="space-y-4">
                            @csrf

                            <div>
                                <label for="nama_field" class="block text-xs font-bold text-slate-700 mb-1">
                                    Nama Field Identifier <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" id="nama_field" name="nama_field" value="{{ old('nama_field') }}" required placeholder="Contoh: kondisi_atap_rumah" class="w-full text-xs font-mono rounded-xl border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 py-2 px-3">
                                <p class="text-[11px] text-slate-400 mt-1">Gunakan format snake_case tanpa spasi.</p>
                                @error('nama_field') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="label" class="block text-xs font-bold text-slate-700 mb-1">
                                    Label Pertanyaan / Judul Isian <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" id="label" name="label" value="{{ old('label') }}" required placeholder="Contoh: Kondisi Kerusakan Atap Rumah Saat Ini" class="w-full text-xs rounded-xl border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 py-2 px-3">
                                @error('label') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="tipe" class="block text-xs font-bold text-slate-700 mb-1">
                                        Tipe Input <span class="text-rose-500">*</span>
                                    </label>
                                    <select id="tipe" name="tipe" x-model="tipe" class="w-full text-xs rounded-xl border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 py-2 px-3">
                                        <option value="text">Teks Pendek (text)</option>
                                        <option value="textarea">Teks Panjang (textarea)</option>
                                        <option value="number">Angka (number)</option>
                                        <option value="date">Tanggal (date)</option>
                                        <option value="select">Dropdown Menu (select)</option>
                                        <option value="radio">Pilihan Radio (radio)</option>
                                        <option value="checkbox">Pilihan Checkbox (checkbox)</option>
                                    </select>
                                    @error('tipe') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label for="urutan" class="block text-xs font-semibold text-slate-700 mb-1">
                                        Urutan Tampil
                                    </label>
                                    <input type="number" id="urutan" name="urutan" value="{{ old('urutan', $fields->count() + 1) }}" min="0" class="w-full text-xs rounded-xl border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 py-2 px-3">
                                </div>
                            </div>

                            <!-- Opsi Khusus Select / Radio / Checkbox -->
                            <div x-show="['select', 'radio', 'checkbox'].includes(tipe)" x-cloak class="p-3.5 bg-indigo-50/60 rounded-xl border border-indigo-100 space-y-1.5">
                                <label for="opsi" class="block text-xs font-bold text-indigo-900">
                                    Daftar Opsi Pilihan
                                </label>
                                <p class="text-[11px] text-indigo-700">Tuliskan tiap pilihan di baris baru atau pisahkan dengan tanda koma.</p>
                                <textarea id="opsi" name="opsi" rows="3" placeholder="Contoh:
Rusak Berat
Rusak Sedang
Rusak Ringan" class="w-full text-xs rounded-lg border-indigo-200 focus:border-indigo-500 focus:ring-indigo-500 py-1.5 px-2.5">{{ old('opsi') }}</textarea>
                                @error('opsi') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="bantuan_teks" class="block text-xs font-semibold text-slate-700 mb-1">
                                    Teks Petunjuk / Keterangan Pembantu (Opsional)
                                </label>
                                <input type="text" id="bantuan_teks" name="bantuan_teks" value="{{ old('bantuan_teks') }}" placeholder="Contoh: Jelaskan material atap saat ini (genteng/asbes/seng)" class="w-full text-xs rounded-xl border-slate-300 focus:border-indigo-500 focus:ring-indigo-500 py-2 px-3">
                            </div>

                            <div class="pt-1">
                                <label class="inline-flex items-center cursor-pointer">
                                    <input type="checkbox" name="wajib" value="1" {{ old('wajib') ? 'checked' : '' }} class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                    <span class="ml-2 text-xs font-bold text-slate-800">Kolom Ini Wajib Diisi Pemohon</span>
                                </label>
                            </div>

                            <div class="pt-3 border-t border-slate-100">
                                <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Tambahkan Kolom Formulir
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
