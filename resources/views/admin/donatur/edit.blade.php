<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-slate-900 leading-tight flex items-center space-x-2">
                    <a href="{{ route('admin.donatur.show', $donatur->id) }}" class="text-slate-400 hover:text-slate-600 transition">
                        &larr;
                    </a>
                    <span>Ubah Data Donatur: {{ $donatur->sapaan_nama }}</span>
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Perbarui kontak WhatsApp, email, preferensi sapaan, dan status kepesertaan.
                </p>
            </div>
            <a href="{{ route('admin.donatur.show', $donatur->id) }}"
               class="px-3.5 py-1.5 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 shadow-2xs transition">
                Batal
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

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

            <form action="{{ route('admin.donatur.update', $donatur->id) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                Kode Donatur
                            </label>
                            <input type="text" value="{{ $donatur->kode }}" disabled
                                   class="w-full text-xs rounded-xl border-slate-200 bg-slate-50 text-slate-500 font-mono py-2.5">
                        </div>

                        <div>
                            <label for="sapaan" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Sapaan Personal <span class="text-rose-500">*</span>
                            </label>
                            <select id="sapaan" name="sapaan" required
                                    class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                                <option value="Bapak" {{ old('sapaan', $donatur->sapaan) === 'Bapak' ? 'selected' : '' }}>Bapak</option>
                                <option value="Ibu" {{ old('sapaan', $donatur->sapaan) === 'Ibu' ? 'selected' : '' }}>Ibu</option>
                                <option value="Kakak" {{ old('sapaan', $donatur->sapaan) === 'Kakak' ? 'selected' : '' }}>Kakak</option>
                                <option value="Sahabat" {{ old('sapaan', $donatur->sapaan) === 'Sahabat' ? 'selected' : '' }}>Sahabat</option>
                                <option value="Bapak/Ibu" {{ old('sapaan', $donatur->sapaan) === 'Bapak/Ibu' ? 'selected' : '' }}>Bapak/Ibu</option>
                            </select>
                        </div>

                        <div>
                            <label for="nama" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Nama Lengkap Donatur <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama', $donatur->nama) }}" required
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                        </div>

                        <div>
                            <label for="no_wa" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Nomor WhatsApp Aktif <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="no_wa" name="no_wa" value="{{ old('no_wa', $donatur->no_wa) }}" required
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Alamat Email (Opsional)
                            </label>
                            <input type="email" id="email" name="email" value="{{ old('email', $donatur->email) }}"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                        </div>

                        <div>
                            <label for="status" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Status Kepesertaan <span class="text-rose-500">*</span>
                            </label>
                            <select id="status" name="status" required
                                    class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                                <option value="aktif" {{ old('status', $donatur->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ old('status', $donatur->status) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>

                        <div class="md:col-span-3">
                            <label for="alamat" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Alamat Donatur (Opsional)
                            </label>
                            <textarea id="alamat" name="alamat" rows="2"
                                      class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">{{ old('alamat', $donatur->alamat) }}</textarea>
                        </div>

                        <div class="md:col-span-3">
                            <label for="catatan" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Catatan Tambahan (Opsional)
                            </label>
                            <textarea id="catatan" name="catatan" rows="2"
                                      class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">{{ old('catatan', $donatur->catatan) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-2">
                    <button type="button"
                            onclick="if(confirm('Apakah Anda yakin ingin menghapus/menonaktifkan donatur ini?')) document.getElementById('delete-donatur-form').submit();"
                            class="px-4 py-2.5 rounded-xl text-xs font-semibold text-rose-600 hover:bg-rose-50 transition">
                        Hapus / Nonaktifkan
                    </button>
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('admin.donatur.show', $donatur->id) }}"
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

            <form id="delete-donatur-form" action="{{ route('admin.donatur.destroy', $donatur->id) }}" method="POST" class="hidden">
                @csrf
                @method('DELETE')
            </form>

        </div>
    </div>
</x-app-layout>

