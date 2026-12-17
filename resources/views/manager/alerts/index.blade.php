<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-slate-900 leading-tight flex items-center space-x-2">
                    <span class="w-7 h-7 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center shrink-0">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                    </span>
                    <span>Panel Peringatan Monitoring & Kepatuhan</span>
                </h1>
                <p class="text-xs text-slate-500 mt-1">
                    Sistem deteksi dini pencegahan penyalahgunaan bantuan dan kendala operasional. Bersifat peringatan bagi manajer, bukan penolakan otomatis.
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Flash alerts -->
            @if (session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs flex items-center space-x-2">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
                    @foreach ($errors->all() as $err)
                        <div>&bull; {{ $err }}</div>
                    @endforeach
                </div>
            @endif

            <!-- 6 Rules KPI Grid Summary -->
            <div>
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-xs font-bold text-slate-500 uppercase tracking-wider">
                        6 Indikator Peringatan Monitoring
                    </h2>
                    <span class="text-xs font-bold text-slate-700 bg-slate-100 px-2.5 py-1 rounded-full border border-slate-200">
                        Total Peringatan Aktif: <strong class="text-rose-600">{{ $totalActiveAlerts }}</strong> berkas
                    </span>
                </div>

                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
                    @foreach ($allAlerts as $ruleKey => $rule)
                        @php
                            $isActiveTab = $filterJenis === $ruleKey;
                        @endphp
                        <a href="{{ $isActiveTab ? route('manager.alerts.index') : route('manager.alerts.index', ['jenis' => $ruleKey]) }}"
                           class="p-3.5 rounded-xl border transition flex flex-col justify-between {{ $isActiveTab ? 'bg-emerald-50/70 border-emerald-500 shadow-sm ring-2 ring-emerald-500/20' : 'bg-white border-slate-200 hover:border-slate-300 shadow-xs' }}">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Aturan</span>
                                    @if ($rule['count_active'] > 0)
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-extrabold bg-rose-100 text-rose-800">
                                            {{ $rule['count_active'] }} Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-semibold bg-emerald-100 text-emerald-800">
                                            Aman
                                        </span>
                                    @endif
                                </div>
                                <h3 class="text-xs font-bold text-slate-900 mt-1.5 line-clamp-2">
                                    {{ $rule['title'] }}
                                </h3>
                            </div>
                            <div class="mt-3 pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                                <span>Total: <strong>{{ $rule['count_total'] }}</strong></span>
                                <span class="text-emerald-700 font-semibold">{{ $isActiveTab ? 'Batal Filter &times;' : 'Filter &rarr;' }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>

            <!-- List of Alert Items -->
            <div class="space-y-6">
                @foreach ($selectedAlerts as $ruleKey => $rule)
                    <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
                        <!-- Rule Header Bar -->
                        <div class="px-6 py-4 bg-slate-50/80 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                            <div>
                                <div class="flex items-center space-x-2">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase tracking-wider border {{ $rule['badge_color'] }}">
                                        {{ $rule['title'] }}
                                    </span>
                                    <span class="text-xs text-slate-500">
                                        ({{ $rule['count_active'] }} perlu ditinjau dari {{ $rule['count_total'] }} total temuan)
                                    </span>
                                </div>
                                <p class="text-xs text-slate-600 mt-1">
                                    {{ $rule['deskripsi'] }}
                                </p>
                            </div>
                        </div>

                        <!-- Rule Items Table / Cards -->
                        <div class="divide-y divide-slate-100">
                            @forelse ($rule['items'] as $item)
                                @php
                                    $app = $item['application'];
                                    $isReviewed = $item['is_reviewed'];
                                    $flag = $item['review_flag'];
                                @endphp
                                <div class="p-6 transition hover:bg-slate-50/50" x-data="{ openReviewModal: false }">
                                    <div class="flex flex-col lg:flex-row lg:items-start justify-between gap-4">
                                        <!-- Left Info -->
                                        <div class="flex-1 space-y-2">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <a href="{{ route('manager.applications.show', $app->id) }}" target="_blank"
                                                   class="font-mono font-bold text-sm text-emerald-700 hover:text-emerald-800 hover:underline">
                                                    {{ $app->nomor_pengajuan }}
                                                </a>
                                                <span class="text-slate-300">&bull;</span>
                                                <span class="text-xs font-bold text-slate-800">{{ $app->nama_pemohon }}</span>
                                                <span class="text-slate-300">&bull;</span>
                                                <span class="text-xs text-slate-500 font-medium">{{ $app->program->nama }}</span>
                                                <span class="text-slate-300">&bull;</span>
                                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold bg-slate-100 text-slate-700 uppercase border border-slate-200">
                                                    Status: {{ str_replace('_', ' ', $app->status) }}
                                                </span>
                                            </div>

                                            <!-- Alert Reason Box -->
                                            <div class="p-3.5 rounded-xl bg-amber-50/70 border border-amber-200 text-amber-950 text-xs">
                                                <div class="flex items-start space-x-2">
                                                    <svg class="w-4 h-4 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                                    </svg>
                                                    <div class="leading-relaxed">
                                                        <strong class="font-bold text-amber-900">{{ $item['judul'] }}:</strong>
                                                        <span class="mt-0.5 block text-slate-800">{{ $item['alasan'] }}</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Review Note if already reviewed -->
                                            @if ($isReviewed && $flag)
                                                <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900">
                                                    <div class="flex items-center justify-between font-bold mb-1">
                                                        <span>Sudah Ditinjau oleh: {{ $flag->reviewer->name ?? 'Manajer' }}</span>
                                                        <span class="text-[11px] font-normal text-emerald-700">{{ $flag->ditinjau_at ? $flag->ditinjau_at->format('d/m/Y H:i') : '' }} WIB</span>
                                                    </div>
                                                    <p class="italic text-emerald-950">"{{ $flag->catatan }}"</p>
                                                </div>
                                            @endif
                                        </div>

                                        <!-- Right Action Buttons -->
                                        <div class="flex flex-col sm:flex-row items-end sm:items-center gap-2 shrink-0">
                                            @if ($isReviewed)
                                                <span class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                                    <svg class="w-3.5 h-3.5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                    </svg>
                                                    Sudah Ditinjau
                                                </span>
                                                <button type="button" @click="openReviewModal = true"
                                                        class="text-xs text-slate-500 hover:text-slate-800 underline">
                                                    Ubah Catatan
                                                </button>
                                            @else
                                                <span class="inline-flex items-center px-3 py-1.5 rounded-xl text-xs font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                                    Belum Ditinjau
                                                </span>
                                                <button type="button" @click="openReviewModal = true"
                                                        class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-xs transition">
                                                    Tandai Sudah Ditinjau
                                                </button>
                                            @endif

                                            <a href="{{ route('manager.applications.show', $app->id) }}" target="_blank"
                                               class="p-2 text-slate-400 hover:text-slate-700 rounded-lg hover:bg-slate-100 transition" title="Buka Detail Permohonan">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Modal Review Catatan Manajer -->
                                    <div x-show="openReviewModal" style="display: none;"
                                         class="fixed inset-0 z-50 overflow-y-auto flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
                                         x-transition>
                                        <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-xl border border-slate-200 space-y-4"
                                             @click.away="openReviewModal = false">
                                            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                                <div>
                                                    <h3 class="text-sm font-bold text-slate-900">
                                                        Tinjau Peringatan Monitoring
                                                    </h3>
                                                    <p class="text-xs text-slate-500 font-mono mt-0.5">
                                                        {{ $app->nomor_pengajuan }} &bull; {{ $app->nama_pemohon }}
                                                    </p>
                                                </div>
                                                <button type="button" @click="openReviewModal = false" class="text-slate-400 hover:text-slate-600 text-lg font-bold">
                                                    &times;
                                                </button>
                                            </div>

                                            <form method="POST" action="{{ route('manager.alerts.review', $app->id) }}" class="space-y-4">
                                                @csrf
                                                <input type="hidden" name="jenis" value="{{ $item['jenis'] }}">

                                                <div>
                                                    <label class="block text-xs font-bold text-slate-700 mb-1">
                                                        Jenis Peringatan:
                                                    </label>
                                                    <p class="text-xs font-semibold text-amber-800 bg-amber-50 p-2.5 rounded-lg border border-amber-200">
                                                        {{ $item['judul'] }}
                                                    </p>
                                                </div>

                                                <div>
                                                    <label for="catatan_{{ $app->id }}_{{ $item['jenis'] }}" class="block text-xs font-bold text-slate-700 mb-1">
                                                        Catatan Peninjauan / Justifikasi Manajer <span class="text-rose-500">*</span>
                                                    </label>
                                                    <textarea id="catatan_{{ $app->id }}_{{ $item['jenis'] }}"
                                                              name="catatan" rows="4" required minlength="3"
                                                              class="w-full text-xs rounded-xl border-slate-300 focus:border-emerald-500 focus:ring-emerald-500"
                                                              placeholder="Tuliskan catatan hasil penelaahan manajer, misal: 'Data telah divalidasi via telepon dengan mustahik dan dipastikan layak', 'Alamat kembar karena rumah petak beda KK', dll.">{{ $flag->catatan ?? '' }}</textarea>
                                                    <p class="text-[11px] text-slate-400 mt-1">
                                                        Catatan ini akan tersimpan permanen di sistem sebagai rekam jejak kepatuhan (*compliance review*).
                                                    </p>
                                                </div>

                                                <div class="flex items-center justify-end space-x-2 pt-2 border-t border-slate-100">
                                                    <button type="button" @click="openReviewModal = false"
                                                            class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold transition">
                                                        Batal
                                                    </button>
                                                    <button type="submit"
                                                            class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-xs transition">
                                                        Simpan Hasil Peninjauan
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="p-8 text-center text-slate-400 text-xs">
                                    <svg class="w-8 h-8 mx-auto text-emerald-500 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Tidak ada permohonan yang memicu peringatan untuk indikator ini. Seluruh berkas berjalan normal.
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </div>
</x-app-layout>
