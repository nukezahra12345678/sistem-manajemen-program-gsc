<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <nav class="flex items-center space-x-2 text-xs text-slate-500 mb-1">
                    <a href="{{ route('admin.programs.index') }}" class="hover:text-emerald-600 transition">Kelola Program</a>
                    <span>/</span>
                    <a href="{{ route('admin.programs.edit', $program) }}" class="hover:text-emerald-600 transition">{{ $program->nama }}</a>
                    <span>/</span>
                    <span class="text-slate-800 font-semibold">Dokumen Persyaratan</span>
                </nav>
                <h2 class="font-bold text-xl text-slate-900 leading-tight">
                    Kelola Persyaratan Berkas: {{ $program->nama }} ({{ $program->kode }})
                </h2>
            </div>
            <div class="flex items-center space-x-2">
                <a href="{{ route('admin.programs.fields.index', $program) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 hover:text-slate-900 transition shadow-2xs">
                    <svg class="w-3.5 h-3.5 mr-1.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                    Form Builder
                </a>
                <a href="{{ route('admin.programs.fields.preview', $program) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 hover:text-slate-900 transition shadow-2xs">
                    <svg class="w-3.5 h-3.5 mr-1.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                
                <!-- Left: List of Requirements -->
                <div class="lg:col-span-7 space-y-4">
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                            <div>
                                <h3 class="font-bold text-sm text-slate-900">Daftar Dokumen Persyaratan</h3>
                                <p class="text-xs text-slate-500 mt-0.5">Dokumen yang wajib atau opsional diunggah pemohon saat mendaftar.</p>
                            </div>
                            <span class="text-xs font-bold text-teal-800 bg-teal-50 px-2.5 py-1 rounded-lg border border-teal-200">
                                Total: {{ $requirements->count() }} Dokumen
                            </span>
                        </div>

                        <div class="divide-y divide-slate-100">
                            @forelse ($requirements as $req)
                                <div x-data="{ editing: false }" class="p-5 hover:bg-slate-50/70 transition">
                                    <!-- Read Mode -->
                                    <div x-show="!editing" class="flex items-start justify-between gap-4">
                                        <div class="flex items-start space-x-3">
                                            <span class="w-7 h-7 rounded-lg bg-slate-100 text-slate-600 text-xs font-bold flex items-center justify-center shrink-0 mt-0.5">
                                                #{{ $req->urutan }}
                                            </span>
                                            <div>
                                                <div class="flex items-center space-x-2">
                                                    <span class="font-bold text-slate-900 text-sm">{{ $req->nama_dokumen }}</span>
                                                    @if ($req->wajib)
                                                        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-rose-50 text-rose-700 border border-rose-200">Wajib</span>
                                                    @else
                                                        <span class="text-[10px] font-semibold px-2 py-0.5 rounded-full bg-slate-100 text-slate-600">Opsional</span>
                                                    @endif
                                                </div>
                                                @if ($req->keterangan)
                                                    <p class="text-xs text-slate-500 mt-1 leading-relaxed">{{ $req->keterangan }}</p>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="flex items-center space-x-2 shrink-0">
                                            <button @click="editing = true" class="p-1.5 rounded-lg text-slate-400 hover:text-emerald-600 hover:bg-emerald-50 transition" title="Ubah Dokumen">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </button>

                                            <form action="{{ route('admin.programs.requirements.destroy', [$program, $req]) }}" method="POST" onsubmit="return confirm('Hapus persyaratan dokumen ini?');" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition" title="Hapus Dokumen">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </div>

                                    <!-- Edit Inline Form -->
                                    <div x-show="editing" x-cloak class="pt-2">
                                        <form action="{{ route('admin.programs.requirements.update', [$program, $req]) }}" method="POST" class="space-y-3 bg-slate-50 p-4 rounded-xl border border-slate-200">
                                            @csrf
                                            @method('PUT')
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Dokumen</label>
                                                <input type="text" name="nama_dokumen" value="{{ $req->nama_dokumen }}" required class="w-full text-xs rounded-lg border-slate-300 focus:border-emerald-500 py-1.5 px-2.5">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-semibold text-slate-700 mb-1">Keterangan / Panduan</label>
                                                <input type="text" name="keterangan" value="{{ $req->keterangan }}" placeholder="Contoh: Foto berwarna tampak depan" class="w-full text-xs rounded-lg border-slate-300 focus:border-emerald-500 py-1.5 px-2.5">
                                            </div>
                                            <div class="flex items-center space-x-4">
                                                <div class="w-24">
                                                    <label class="block text-xs font-semibold text-slate-700 mb-1">Urutan</label>
                                                    <input type="number" name="urutan" value="{{ $req->urutan }}" class="w-full text-xs rounded-lg border-slate-300 focus:border-emerald-500 py-1.5 px-2.5">
                                                </div>
                                                <div class="pt-5">
                                                    <label class="inline-flex items-center cursor-pointer">
                                                        <input type="checkbox" name="wajib" value="1" {{ $req->wajib ? 'checked' : '' }} class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                                        <span class="ml-2 text-xs font-bold text-slate-700">Wajib Diunggah</span>
                                                    </label>
                                                </div>
                                            </div>
                                            <div class="flex items-center justify-end space-x-2 pt-2 border-t border-slate-200">
                                                <button type="button" @click="editing = false" class="px-3 py-1.5 rounded-lg text-xs font-semibold text-slate-600 hover:bg-slate-200 transition">
                                                    Batal
                                                </button>
                                                <button type="submit" class="px-4 py-1.5 rounded-lg text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 transition">
                                                    Simpan Perubahan
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <div class="p-8 text-center text-slate-400 italic text-xs">
                                    Belum ada berkas persyaratan yang ditentukan untuk program ini.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Right: Form Tambah Persyaratan Baru -->
                <div class="lg:col-span-5">
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sticky top-24">
                        <div class="border-b border-slate-100 pb-3 mb-4">
                            <h3 class="font-bold text-sm text-slate-900">Tambah Dokumen Persyaratan Baru</h3>
                            <p class="text-xs text-slate-500 mt-0.5">Tentukan berkas yang harus disiapkan oleh pemohon bantuan.</p>
                        </div>

                        <form action="{{ route('admin.programs.requirements.store', $program) }}" method="POST" class="space-y-4">
                            @csrf

                            <div>
                                <label for="nama_dokumen" class="block text-xs font-bold text-slate-700 mb-1">
                                    Nama Dokumen Persyaratan <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" id="nama_dokumen" name="nama_dokumen" value="{{ old('nama_dokumen') }}" required placeholder="Contoh: Foto Kondisi Rumah Tampak Depan" class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2 px-3">
                                @error('nama_dokumen') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="keterangan" class="block text-xs font-semibold text-slate-700 mb-1">
                                    Keterangan / Panduan Tambahan (Opsional)
                                </label>
                                <textarea id="keterangan" name="keterangan" rows="2" placeholder="Contoh: Pastikan nomor NIK dan foto terlihat jelas tanpa blur." class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2 px-3">{{ old('keterangan') }}</textarea>
                                @error('keterangan') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label for="req_urutan" class="block text-xs font-semibold text-slate-700 mb-1">
                                        Urutan Tampil
                                    </label>
                                    <input type="number" id="req_urutan" name="urutan" value="{{ old('urutan', $requirements->count() + 1) }}" min="0" class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 py-2 px-3">
                                </div>

                                <div class="flex items-center pt-5">
                                    <label class="inline-flex items-center cursor-pointer">
                                        <input type="checkbox" name="wajib" value="1" {{ old('wajib', true) ? 'checked' : '' }} class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                                        <span class="ml-2 text-xs font-bold text-slate-800">Wajib Diunggah</span>
                                    </label>
                                </div>
                            </div>

                            <div class="pt-3 border-t border-slate-100">
                                <button type="submit" class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm transition">
                                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                    </svg>
                                    Tambahkan Dokumen
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
