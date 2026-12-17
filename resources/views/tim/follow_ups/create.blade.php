<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-slate-900 leading-tight">
                    Pencatatan Tindak Lanjut Pasca Bantuan
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Evaluasi efektivitas dan kesesuaian tujuan bantuan pada penerima: {{ $application->nama_pemohon }} ({{ $application->nomor_registrasi }})
                </p>
            </div>
            <a href="{{ route('tim.follow_ups.index') }}"
               class="inline-flex items-center px-3.5 py-1.5 rounded-lg text-xs font-semibold text-slate-700 bg-white hover:bg-slate-50 border border-slate-300 shadow-2xs transition">
                &larr; Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Error Validation Notification -->
            @if ($errors->any())
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                    <div class="font-bold mb-1">Terdapat kesalahan input:</div>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Ringkasan Bantuan Penerima -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5">
                <h2 class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">
                    Profil Penerima & Ringkasan Penyaluran
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4 text-xs">
                    <div>
                        <span class="text-slate-400 block text-[11px]">Nama Pemohon / NIK</span>
                        <span class="font-bold text-slate-900 text-sm">{{ $application->nama_pemohon }}</span>
                        <div class="text-slate-500 text-[11px]">{{ $application->nik }}</div>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Program Bantuan</span>
                        <span class="font-semibold text-slate-800">{{ $application->program->nama }}</span>
                        <div class="text-slate-500 text-[11px]">{{ $application->kategori_bantuan ?? 'Bantuan' }}</div>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Nilai Bantuan Tersalur</span>
                        <span class="font-bold text-emerald-700 text-sm">
                            Rp {{ number_format($application->implementation?->nilai_realisasi ?? $application->nilai_disetujui ?? $application->nilai_bantuan ?? 0, 0, ',', '.') }}
                        </span>
                        <div class="text-slate-500 text-[11px]">
                            Tgl Selesai: {{ $application->implementation?->tanggal_selesai ? \Carbon\Carbon::parse($application->implementation->tanggal_selesai)->format('d/m/Y') : '-' }}
                        </div>
                    </div>
                    <div>
                        <span class="text-slate-400 block text-[11px]">Kontak & Alamat</span>
                        <span class="font-medium text-slate-800">{{ $application->no_hp ?? '-' }}</span>
                        <div class="text-slate-500 text-[11px] line-clamp-1" title="{{ $application->alamat }}">
                            {{ $application->alamat ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Pencatatan Tindak Lanjut -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-6">
                <div class="border-b border-slate-100 pb-4 mb-5">
                    <h2 class="text-base font-bold text-slate-900">Form Evaluasi Monitoring Pasca Bantuan</h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Lakukan konfirmasi langsung ke lapangan atau komunikasi dengan penerima untuk memastikan bantuan digunakan sesuai peruntukan program.
                    </p>
                </div>

                <form method="POST" action="{{ route('tim.follow_ups.store', $application) }}" class="space-y-5">
                    @csrf

                    <!-- Tanggal Tindak Lanjut -->
                    <div>
                        <label for="tanggal" class="block text-xs font-semibold text-slate-700 mb-1">
                            Tanggal Evaluasi Lapangan <span class="text-rose-500">*</span>
                        </label>
                        <input type="date"
                               id="tanggal"
                               name="tanggal"
                               max="{{ date('Y-m-d') }}"
                               value="{{ old('tanggal', date('Y-m-d')) }}"
                               required
                               class="w-full sm:w-64 text-xs rounded-lg border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                    </div>

                    <!-- Kesesuaian Tujuan -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-2">
                            Apakah pemanfaatan bantuan SESUAI dengan tujuan program? <span class="text-rose-500">*</span>
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-w-xl">
                            <label class="relative flex items-start p-3.5 rounded-xl border cursor-pointer transition hover:bg-emerald-50/40 {{ old('sesuai_tujuan') === '1' ? 'border-emerald-500 bg-emerald-50/30 ring-1 ring-emerald-500' : 'border-slate-200' }}">
                                <div class="flex items-center h-5">
                                    <input type="radio"
                                           name="sesuai_tujuan"
                                           value="1"
                                           {{ old('sesuai_tujuan', '1') === '1' ? 'checked' : '' }}
                                           class="w-4 h-4 text-emerald-600 border-slate-300 focus:ring-emerald-500">
                                </div>
                                <div class="ml-3 text-xs">
                                    <span class="font-bold text-emerald-800 block">Sesuai Tujuan Program</span>
                                    <span class="text-slate-500 text-[11px]">Bantuan dimanfaatkan sebagaimana proposal/rencana dan memberikan dampak positif.</span>
                                </div>
                            </label>

                            <label class="relative flex items-start p-3.5 rounded-xl border cursor-pointer transition hover:bg-rose-50/40 {{ old('sesuai_tujuan') === '0' ? 'border-rose-500 bg-rose-50/30 ring-1 ring-rose-500' : 'border-slate-200' }}">
                                <div class="flex items-center h-5">
                                    <input type="radio"
                                           name="sesuai_tujuan"
                                           value="0"
                                           {{ old('sesuai_tujuan') === '0' ? 'checked' : '' }}
                                           class="w-4 h-4 text-rose-600 border-slate-300 focus:ring-rose-500">
                                </div>
                                <div class="ml-3 text-xs">
                                    <span class="font-bold text-rose-800 block">Tidak Sesuai Tujuan</span>
                                    <span class="text-slate-500 text-[11px]">Bantuan dialihkan, dijual, disalahgunakan, atau tidak difungsikan sesuai rencana.</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Hasil Evaluasi / Observasi -->
                    <div>
                        <label for="hasil" class="block text-xs font-semibold text-slate-700 mb-1">
                            Hasil Observasi & Kondisi Penerima Saat Ini <span class="text-rose-500">*</span>
                        </label>
                        <textarea id="hasil"
                                  name="hasil"
                                  rows="4"
                                  required
                                  placeholder="Jelaskan kondisi riil bantuan saat ini di tangan penerima (misal: barang bantuan masih digunakan, usaha penerima berjalan lancar, atau barang dipindahtangankan)..."
                                  class="w-full text-xs rounded-lg border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">{{ old('hasil') }}</textarea>
                    </div>

                    <!-- Catatan Tambahan / Rekomendasi Keberlanjutan -->
                    <div>
                        <label for="catatan" class="block text-xs font-semibold text-slate-700 mb-1">
                            Catatan Rekomendasi / Arahan Lanjutan (Opsional)
                        </label>
                        <textarea id="catatan"
                                  name="catatan"
                                  rows="3"
                                  placeholder="Catatan untuk manajer program atau tindak lanjut pendampingan berikutnya..."
                                  class="w-full text-xs rounded-lg border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">{{ old('catatan') }}</textarea>
                    </div>

                    <div class="pt-4 border-t border-slate-100 flex items-center justify-end space-x-3">
                        <a href="{{ route('tim.follow_ups.index') }}"
                           class="px-4 py-2 rounded-lg text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">
                            Batal
                        </a>
                        <button type="submit"
                                class="px-5 py-2 rounded-lg text-xs font-semibold text-white bg-emerald-600 hover:bg-emerald-700 shadow-2xs transition">
                            Simpan Evaluasi Tindak Lanjut
                        </button>
                    </div>
                </form>
            </div>

            <!-- Riwayat Tindak Lanjut Sebelumnya Jika Ada -->
            @if ($application->followUps->isNotEmpty())
                <div class="bg-white rounded-xl border border-slate-200 shadow-xs p-5">
                    <h3 class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-4">
                        Riwayat Evaluasi Tindak Lanjut Sebelumnya ({{ $application->followUps->count() }})
                    </h3>
                    <div class="space-y-3">
                        @foreach ($application->followUps->sortByDesc('tanggal') as $history)
                            <div class="p-3.5 rounded-lg border border-slate-200 bg-slate-50/50 text-xs">
                                <div class="flex items-center justify-between mb-1.5">
                                    <div class="flex items-center space-x-2">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold {{ $history->sesuai_tujuan ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                            {{ $history->sesuai_tujuan ? 'Sesuai Tujuan' : 'Tidak Sesuai Tujuan' }}
                                        </span>
                                        <span class="font-bold text-slate-800">
                                            {{ $history->tanggal->format('d/m/Y') }}
                                        </span>
                                    </div>
                                    <span class="text-[11px] text-slate-500">
                                        Petugas: {{ $history->officer->name ?? 'Tim Lapangan' }}
                                    </span>
                                </div>
                                <p class="text-slate-700 mt-2">
                                    <strong>Hasil:</strong> {{ $history->hasil }}
                                </p>
                                @if ($history->catatan)
                                    <p class="text-slate-500 mt-1 italic">
                                        <strong>Catatan:</strong> {{ $history->catatan }}
                                    </p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
