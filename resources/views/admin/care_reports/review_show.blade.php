<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.care-reports.reviews.index', ['period_id' => $laporan->period_id]) }}"
                   class="p-2 rounded-xl text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                </a>
                <div>
                    <div class="flex items-center space-x-2">
                        <h1 class="text-lg font-bold text-slate-900 leading-tight">
                            Review Laporan: {{ $anak->nama }}
                        </h1>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-teal-100 text-teal-800">
                            {{ $anak->tipe_label }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Periode: <strong class="text-slate-700">{{ $laporan->period->nama ?? 'Periode' }}</strong> &bull;
                        Status: <strong class="text-teal-700">{{ $laporan->status_label }}</strong>
                    </p>
                </div>
            </div>

            <!-- PDF Quick Actions -->
            <div class="flex items-center space-x-2">
                <a href="{{ route('admin.care-reports.pdf.stream', $laporan) }}" target="_blank"
                   class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-200 hover:bg-slate-50 transition shadow-2xs">
                    <svg class="w-4 h-4 mr-1.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    Pratinjau PDF
                </a>

                <a href="{{ route('admin.care-reports.pdf.download', $laporan) }}"
                   class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold text-white bg-teal-600 hover:bg-teal-700 transition shadow-sm">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Unduh PDF
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Flash Messages -->
            @if (session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center space-x-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('info'))
                <div class="p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 text-xs flex items-center space-x-2">
                    <svg class="w-4 h-4 text-blue-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('info') }}</span>
                </div>
            @endif

            <!-- 3 Column Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <!-- Left Column (4 cols): Profil & Donatur WhatsApp -->
                <div class="lg:col-span-4 space-y-5">

                    <!-- Kartu Profil Santri -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-5 space-y-4">
                        <div class="flex items-center space-x-3.5">
                            <div class="w-14 h-14 rounded-2xl bg-slate-100 border border-slate-200 overflow-hidden shrink-0">
                                @if ($anak->foto_url)
                                    <img src="{{ $anak->foto_url }}" alt="{{ $anak->nama }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center font-bold text-slate-400 text-lg">
                                        {{ strtoupper(substr($anak->nama, 0, 2)) }}
                                    </div>
                                @endif
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-900 text-sm leading-tight">{{ $anak->nama }}</h3>
                                <p class="text-[11px] text-slate-400 font-mono mt-0.5">{{ $anak->kode }}</p>
                                <span class="inline-block mt-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-teal-50 text-teal-700">
                                    {{ $anak->tipe_label }}
                                </span>
                            </div>
                        </div>

                        <div class="border-t border-slate-100 pt-3 space-y-2 text-xs">
                            <div class="flex justify-between text-slate-600">
                                <span>Pendidikan:</span>
                                <strong class="text-slate-900">{{ $anak->sekolah ?: '-' }} {{ $anak->kelas ? '(' . $anak->kelas . ')' : '' }}</strong>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Wali / Kontak:</span>
                                <span class="text-slate-800">{{ $anak->wali_nama ?: '-' }} ({{ $anak->wali_hubungan ?: 'Wali' }})</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Pengisi Laporan:</span>
                                <strong class="text-teal-700">{{ $laporan->pengisi_label }}</strong>
                            </div>
                            @if ($laporan->nama_pengisi)
                                <div class="flex justify-between text-slate-600">
                                    <span>Nama Pendamping:</span>
                                    <span class="text-slate-800">{{ $laporan->nama_pengisi }}</span>
                                </div>
                            @endif
                            <div class="flex justify-between text-slate-600">
                                <span>Waktu Kirim:</span>
                                <span class="text-slate-800">{{ $laporan->submitted_at ? $laporan->submitted_at->isoFormat('D MMM Y, HH:mm') : 'Belum submit' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Kartu Donatur & Fitur Kirim WhatsApp -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-5 space-y-4">
                        <div class="flex items-center space-x-2 text-slate-800">
                            <span class="w-6 h-6 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd"/>
                                </svg>
                            </span>
                            <h3 class="text-xs font-bold uppercase tracking-wider">Donatur & WhatsApp Dispatch</h3>
                        </div>

                        @forelse ($activeDonaturs as $donatur)
                            @php
                                $rawWa = preg_replace('/[^0-9]/', '', $donatur->no_wa ?? '');
                                if (str_starts_with($rawWa, '0')) {
                                    $rawWa = '62' . substr($rawWa, 1);
                                }
                                $waText = $waMessages[$donatur->id] ?? '';
                                $waUrl = "https://api.whatsapp.com/send?phone={$rawWa}&text=" . urlencode($waText);
                            @endphp

                            <div class="p-3.5 bg-slate-50 rounded-xl border border-slate-100 space-y-2.5">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="font-bold text-xs text-slate-900">{{ $donatur->nama }}</div>
                                        <div class="text-[10px] text-slate-400">WA: {{ $donatur->no_wa ?: 'Belum ada nomor' }}</div>
                                    </div>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-100 text-emerald-800">
                                        Aktif
                                    </span>
                                </div>

                                <div class="pt-2 border-t border-slate-200/60 flex items-center space-x-2">
                                    <a href="{{ $waUrl }}" target="_blank"
                                       class="flex-1 inline-flex items-center justify-center px-3 py-2 rounded-xl text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm transition space-x-1.5">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.981z"/>
                                        </svg>
                                        <span>Kirim WA Donatur</span>
                                    </a>

                                    <button type="button" onclick="navigator.clipboard.writeText(`{{ addslashes($waText) }}`); alert('Teks WhatsApp berhasil disalin!');"
                                            class="p-2 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-100 transition"
                                            title="Salin Teks Pesan">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 italic">
                                Belum ada orang tua asuh / donatur yang dipetakan untuk santri ini.
                            </p>
                        @endforelse
                    </div>

                </div>

                <!-- Middle Column (5 cols): Jawaban Form & Foto Kegiatan -->
                <div class="lg:col-span-5 space-y-5">

                    <!-- Kartu Jawaban Seksi -->
                    @if ($laporan->template && $laporan->template->sections)
                        @foreach ($laporan->template->sections as $sec)
                            @php
                                $secJawaban = $laporan->sections->where('section_id', $sec->id)->first()?->jawaban ?? [];
                            @endphp

                            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs overflow-hidden">
                                <div class="p-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                                    <div>
                                        <h4 class="font-bold text-xs text-slate-900">{{ $sec->judul }}</h4>
                                        <p class="text-[10px] text-slate-400">{{ $sec->deskripsi }}</p>
                                    </div>
                                    @if (!$sec->tampil_ke_donatur)
                                        <span class="px-2 py-0.5 rounded text-[9px] font-bold uppercase tracking-wider bg-rose-100 text-rose-700" title="Data ini rahasia dan tidak dicetak pada PDF Donatur">
                                            Internal (Privasi)
                                        </span>
                                    @endif
                                </div>

                                <div class="p-4 space-y-3">
                                    @forelse ($sec->fields as $field)
                                        @php
                                            $val = $secJawaban[$field->nama_field] ?? null;
                                        @endphp
                                        <div class="text-xs border-b border-slate-50 pb-2 last:border-0 last:pb-0">
                                            <div class="text-[11px] font-medium text-slate-500">{{ $field->label }}</div>
                                            <div class="font-semibold text-slate-800 mt-0.5">
                                                @if (is_array($val))
                                                    {{ implode(', ', $val) }}
                                                @elseif ($val)
                                                    {{ $val }}
                                                @else
                                                    <span class="text-slate-300 italic">-</span>
                                                @endif
                                            </div>
                                        </div>
                                    @empty
                                        <p class="text-xs text-slate-400 italic">Tidak ada pertanyaan pada seksi ini.</p>
                                    @endforelse
                                </div>
                            </div>
                        @endforeach
                    @endif

                    <!-- Galeri Foto Dokumentasi -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-5 space-y-4">
                        <div class="flex items-center justify-between">
                            <h4 class="font-bold text-xs text-slate-900">Dokumentasi Foto Kegiatan Santri</h4>
                            <span class="text-[11px] text-slate-400">{{ $laporan->fotos->count() }} Foto</span>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            @forelse ($laporan->fotos as $foto)
                                <div class="bg-slate-50 rounded-xl overflow-hidden border border-slate-200 shadow-2xs">
                                    <img src="{{ $foto->url }}" alt="Dokumentasi" class="w-full h-28 object-cover">
                                    <div class="p-2 space-y-1.5">
                                        <p class="text-[10px] text-slate-600 line-clamp-2">
                                            {{ $foto->caption ?: 'Tanpa keterangan' }}
                                        </p>
                                        <form action="{{ route('admin.care-reports.foto.toggle', $foto) }}" method="POST">
                                            @csrf
                                            <button type="submit"
                                                    class="w-full py-1 rounded text-[10px] font-bold text-center transition {{ $foto->tampil_ke_donatur ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-slate-200 text-slate-600 hover:bg-slate-300' }}">
                                                {{ $foto->tampil_ke_donatur ? '✓ Tampil di PDF' : '✕ Disembunyikan' }}
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-2 py-6 text-center text-xs text-slate-400">
                                    Belum ada foto yang diunggah untuk laporan ini.
                                </div>
                            @endforelse
                        </div>
                    </div>

                </div>

                <!-- Right Column (3 cols): Review & Quality Control Action Panel -->
                <div class="lg:col-span-3 space-y-5">

                    <!-- Panel Tindakan Persetujuan & Revisi -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-5 space-y-4">
                        <h4 class="font-bold text-xs uppercase tracking-wider text-slate-800">Tindakan Evaluasi (QC)</h4>

                        @if ($laporan->status === 'disetujui')
                            <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs space-y-1">
                                <div class="font-bold flex items-center">
                                    <svg class="w-4 h-4 mr-1 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Laporan Telah Disetujui
                                </div>
                                <p class="text-[11px] text-emerald-700">
                                    Diverifikasi oleh <strong>{{ $laporan->reviewer->name ?? 'Admin' }}</strong> pada {{ $laporan->approved_at ? $laporan->approved_at->isoFormat('D MMM Y, HH:mm') : '-' }}.
                                </p>
                            </div>

                            <form action="{{ route('admin.care-reports.revert', $laporan) }}" method="POST"
                                  onsubmit="return confirm('Buka kembali persetujuan laporan ini?')">
                                @csrf
                                <button type="submit" class="w-full py-2 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">
                                    Buka Kunci Persetujuan
                                </button>
                            </form>
                        @else
                            <!-- Tombol Setujui Laporan -->
                            <form action="{{ route('admin.care-reports.approve', $laporan) }}" method="POST">
                                @csrf
                                <button type="submit"
                                        class="w-full py-3 rounded-xl text-xs font-bold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition flex items-center justify-center space-x-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span>Setujui Laporan (ACC)</span>
                                </button>
                            </form>

                            <!-- Form Minta Revisi ke Santri -->
                            <div class="pt-3 border-t border-slate-100 space-y-2">
                                <label class="block text-xs font-semibold text-rose-800">Minta Perbaikan / Revisi</label>
                                <form action="{{ route('admin.care-reports.revision', $laporan) }}" method="POST" class="space-y-2">
                                    @csrf
                                    <textarea name="catatan_admin" rows="3" required
                                              placeholder="Tuliskan catatan bagian mana yang perlu diperbaiki oleh santri/wali..."
                                              class="w-full text-xs rounded-xl border-slate-300 focus:border-rose-500 focus:ring-rose-500 shadow-2xs">{{ $laporan->catatan_admin }}</textarea>
                                    <button type="submit"
                                            class="w-full py-2 rounded-xl text-xs font-bold text-white bg-rose-600 hover:bg-rose-700 shadow-sm transition">
                                        Kirim Permintaan Revisi
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>

                    <!-- Catatan Tambahan untuk Donatur -->
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-2xs p-5 space-y-3">
                        <h4 class="font-bold text-xs uppercase tracking-wider text-slate-800">Catatan untuk Donatur</h4>
                        <p class="text-[11px] text-slate-500">
                            Catatan ini akan dicantumkan pada pesan pengantar WhatsApp dan lembar PDF laporan donatur.
                        </p>
                        <form action="{{ route('admin.care-reports.notes', $laporan) }}" method="POST" class="space-y-2">
                            @csrf
                            <textarea name="catatan_untuk_donatur" rows="3"
                                      placeholder="Contoh: Ananda bulan ini sangat rajin dan aktif di kegiatan asrama..."
                                      class="w-full text-xs rounded-xl border-slate-300 focus:border-teal-500 focus:ring-teal-500 shadow-2xs">{{ $laporan->catatan_untuk_donatur }}</textarea>
                            <button type="submit"
                                    class="w-full py-2 rounded-xl text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 transition">
                                Simpan Catatan Donatur
                            </button>
                        </form>
                    </div>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>

