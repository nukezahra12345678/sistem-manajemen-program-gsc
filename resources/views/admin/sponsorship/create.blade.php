<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-slate-900 leading-tight flex items-center space-x-2">
                    <a href="{{ route('admin.sponsorship.index') }}" class="text-slate-400 hover:text-slate-600 transition">
                        &larr;
                    </a>
                    <span>Tambah Pemetaan Orang Tua Asuh (Sponsorship)</span>
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Hubungkan donatur mitra ke anak asuh binaan dan atur komitmen nominal donasi bulanan.
                </p>
            </div>
            <a href="{{ route('admin.sponsorship.index') }}"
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

            <form action="{{ route('admin.sponsorship.store') }}" method="POST" class="space-y-6">
                @csrf

                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs p-6 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="donatur_id" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Pilih Donatur (Orang Tua Asuh) <span class="text-rose-500">*</span>
                            </label>
                            <select id="donatur_id" name="donatur_id" required
                                    class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                                <option value="">-- Pilih Donatur --</option>
                                @foreach ($donaturs as $d)
                                    <option value="{{ $d->id }}" {{ (string) old('donatur_id', $selectedDonaturId) === (string) $d->id ? 'selected' : '' }}>
                                        {{ $d->sapaan_nama }} ({{ $d->kode }}) - WA: {{ $d->no_wa }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="anak_asuh_id" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Pilih Anak Asuh <span class="text-rose-500">*</span>
                            </label>
                            <select id="anak_asuh_id" name="anak_asuh_id" required
                                    class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                                <option value="">-- Pilih Anak Asuh --</option>
                                @foreach ($anakAsuhList as $a)
                                    <option value="{{ $a->id }}" {{ (string) old('anak_asuh_id', $selectedAnakAsuhId) === (string) $a->id ? 'selected' : '' }}>
                                        {{ $a->nama }} ({{ $a->kode }} - {{ $a->tipe_label }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="nominal_bulanan" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Komitmen Nominal Bulanan (Rp) <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" id="nominal_bulanan" name="nominal_bulanan" min="0" step="10000"
                                   value="{{ old('nominal_bulanan', 250000) }}" required
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                            <p class="text-[11px] text-slate-400 mt-1">Misal: 250.000 / 500.000 per bulan.</p>
                        </div>

                        <div>
                            <label for="status" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Status Hubungan Asuh <span class="text-rose-500">*</span>
                            </label>
                            <select id="status" name="status" required
                                    class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                                <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif Berjalan</option>
                                <option value="selesai" {{ old('status') === 'selesai' ? 'selected' : '' }}>Selesai / Purna</option>
                                <option value="nonaktif" {{ old('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif / Batal</option>
                            </select>
                        </div>

                        <div>
                            <label for="tgl_mulai" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Tanggal Mulai Asuh <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" id="tgl_mulai" name="tgl_mulai" value="{{ old('tgl_mulai', now()->toDateString()) }}" required
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                        </div>

                        <div>
                            <label for="tgl_selesai" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Tanggal Selesai (Opsional)
                            </label>
                            <input type="date" id="tgl_selesai" name="tgl_selesai" value="{{ old('tgl_selesai') }}"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">
                            <p class="text-[11px] text-slate-400 mt-1">Biarkan kosong jika masa asuh berjalan terus (aktif).</p>
                        </div>

                        <div class="md:col-span-2">
                            <label for="catatan" class="block text-xs font-bold text-slate-700 mb-1.5">
                                Catatan Khusus Mapping (Opsional)
                            </label>
                            <textarea id="catatan" name="catatan" rows="2"
                                      placeholder="Misal: sponsorship patungan dengan yayasan, request laporan per tanggal 20, dll..."
                                      class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 py-2.5">{{ old('catatan') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end space-x-3 pt-2">
                    <a href="{{ route('admin.sponsorship.index') }}"
                       class="px-5 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 border border-slate-300 transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl text-xs font-bold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition">
                        Simpan Hubungan Asuh
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>

