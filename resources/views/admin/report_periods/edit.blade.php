<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-xl font-bold text-slate-900 leading-tight flex items-center space-x-2">
                    <a href="{{ route('admin.report-periods.index') }}" class="text-slate-400 hover:text-slate-600 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                    </a>
                    <span>Ubah Periode Pelaporan: {{ $reportPeriod->nama }}</span>
                </h1>
                <p class="text-xs text-slate-500 mt-0.5 ml-7">
                    Perbarui nama, tanggal buka/tutup, atau status periode pengisian laporan.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-6">
                <form action="{{ route('admin.report-periods.update', $reportPeriod) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="nama" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                            Nama Periode <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="nama" id="nama" value="{{ old('nama', $reportPeriod->nama) }}" required
                               class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">
                        @error('nama')
                            <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="bulan" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                                Bulan <span class="text-rose-500">*</span>
                            </label>
                            <select name="bulan" id="bulan" required
                                    class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">
                                @for ($m = 1; $m <= 12; $m++)
                                    <option value="{{ $m }}" @selected(old('bulan', $reportPeriod->bulan) == $m)>
                                        {{ \Carbon\Carbon::create(2026, $m, 1)->translatedFormat('F') }} ({{ $m }})
                                    </option>
                                @endfor
                            </select>
                            @error('bulan')
                                <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="tahun" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                                Tahun <span class="text-rose-500">*</span>
                            </label>
                            <input type="number" name="tahun" id="tahun" value="{{ old('tahun', $reportPeriod->tahun) }}" required min="2020" max="2050"
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">
                            @error('tahun')
                                <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="tgl_buka" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                                Tanggal Buka Pengisian <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" name="tgl_buka" id="tgl_buka" value="{{ old('tgl_buka', $reportPeriod->tgl_buka->format('Y-m-d')) }}" required
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">
                            @error('tgl_buka')
                                <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="tgl_tutup" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                                Tanggal Tutup Pengisian <span class="text-rose-500">*</span>
                            </label>
                            <input type="date" name="tgl_tutup" id="tgl_tutup" value="{{ old('tgl_tutup', $reportPeriod->tgl_tutup->format('Y-m-d')) }}" required
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">
                            @error('tgl_tutup')
                                <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="status" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                            Status Periode <span class="text-rose-500">*</span>
                        </label>
                        <select name="status" id="status" required
                                class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">
                            <option value="buka" @selected(old('status', $reportPeriod->status) === 'buka')>Buka (Santri dapat mengisi laporan)</option>
                            <option value="tutup" @selected(old('status', $reportPeriod->status) === 'tutup')>Tutup (Pengisian dihentikan/selesai)</option>
                            <option value="draft" @selected(old('status', $reportPeriod->status) === 'draft')>Draft</option>
                        </select>
                        @error('status')
                            <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="catatan" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                            Catatan / Instruksi Pengurus (Opsional)
                        </label>
                        <textarea name="catatan" id="catatan" rows="3"
                                  class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">{{ old('catatan', $reportPeriod->catatan) }}</textarea>
                        @error('catatan')
                            <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end space-x-3 pt-3 border-t border-slate-100">
                        <a href="{{ route('admin.report-periods.index') }}"
                           class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-100 transition">
                            Batal
                        </a>
                        <button type="submit"
                                class="px-5 py-2 rounded-xl text-xs font-semibold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition">
                            Perbarui Periode
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>

