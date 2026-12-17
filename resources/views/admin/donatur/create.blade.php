<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-slate-900 leading-tight flex items-center space-x-2">
                    <a href="{{ route('admin.donatur.index') }}" class="text-slate-400 hover:text-slate-600 transition">
                        &larr;
                    </a>
                    <span>Tambah Donatur (Orang Tua Asuh) Baru</span>
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Masukkan data mitra donatur penyokong beasiswa/anak asuh dan preferensi sapaan personal.
                </p>
            </div>
            <a href="{{ route('admin.donatur.index') }}"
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

            <form action="{{ route('admin.donatur.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5">
                                Kode Donatur <span class="text-teal-600">(Otomatis)</span>
                            </label>
                            <input type="text" value="{{ $suggestedKode }}" disabled
                                   class="w-full text-xs rounded-xl border-slate-200 bg-slate-50 text-slate-500 font-mono py-2.5">
                        </div>

                        <div>
                            <label for="sapaan" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Sapaan Personal <span class="text-rose-500">*</span>
                            </label>
                            <select id="sapaan" name="sapaan" required
                                    class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                                <option value="Bapak" {{ old('sapaan') === 'Bapak' ? 'selected' : '' }}>Bapak</option>
                                <option value="Ibu" {{ old('sapaan') === 'Ibu' ? 'selected' : '' }}>Ibu</option>
                                <option value="Kakak" {{ old('sapaan') === 'Kakak' ? 'selected' : '' }}>Kakak</option>
                                <option value="Sahabat" {{ old('sapaan') === 'Sahabat' ? 'selected' : '' }}>Sahabat</option>
                                <option value="Bapak/Ibu" {{ old('sapaan') === 'Bapak/Ibu' ? 'selected' : '' }}>Bapak/Ibu</option>
                            </select>
                            <p class="text-[11px] text-slate-400 mt-1">Dicetak di surat/PDF laporan personal.</p>
                        </div>

                        <div>
                            <label for="nama" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Nama Lengkap Donatur <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required
                                   placeholder="Contoh: Hendra Wijaya"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                        </div>

                        <div>
                            <label for="no_wa" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Nomor WhatsApp Aktif <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="no_wa" name="no_wa" value="{{ old('no_wa') }}" required
                                   placeholder="Contoh: 081234567890"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                            <p class="text-[11px] text-slate-400 mt-1">Otomatis dinormalisasi ke format internasional (628...).</p>
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Alamat Email (Opsional)
                            </label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                   placeholder="Contoh: donatur@email.com"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                        </div>

                        <div>
                            <label for="status" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Status Kepesertaan <span class="text-rose-500">*</span>
                            </label>
                            <select id="status" name="status" required
                                    class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                                <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ old('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>

                        <div class="md:col-span-3">
                            <label for="alamat" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Alamat Donatur (Opsional)
                            </label>
                            <textarea id="alamat" name="alamat" rows="2"
                                      placeholder="Alamat domisili atau instansi donatur..."
                                      class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">{{ old('alamat') }}</textarea>
                        </div>

                        <div class="md:col-span-3">
                            <label for="catatan" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Catatan Tambahan (Opsional)
                            </label>
                            <textarea id="catatan" name="catatan" rows="2"
                                      placeholder="Preferensi jadwal pengiriman laporan, informasi komunitas, atau catatan khusus..."
                                      class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">{{ old('catatan') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-3 pt-2">
                    <a href="{{ route('admin.donatur.index') }}"
                       class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 border border-slate-300 transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl text-xs font-bold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition">
                        Simpan Donatur
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>

