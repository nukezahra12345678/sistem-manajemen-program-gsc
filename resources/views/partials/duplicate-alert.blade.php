@if ($application->ada_indikasi_duplikat)
    @php
        $relatedApps = $application->getRelatedApplications();
        $isManager = Auth::check() && Auth::user()->isManajer();
    @endphp
    <div class="p-5 rounded-2xl bg-amber-50/90 border-2 border-amber-300 text-amber-950 shadow-xs space-y-3">
        <div class="flex items-start space-x-3">
            <div class="w-8 h-8 rounded-xl bg-amber-200/70 text-amber-800 flex items-center justify-center shrink-0 mt-0.5">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
            </div>
            <div class="flex-1">
                <span class="font-bold text-sm block text-amber-900">Peringatan: Terindikasi Memiliki Kesamaan Data (Duplikat)</span>
                <p class="text-xs mt-1 text-amber-900/90 leading-relaxed font-medium">
                    {{ $application->keterangan_duplikat ?: 'NIK, No. KK, No. HP, atau Alamat pemohon terindikasi sama atau serupa dengan permohonan lain di sistem.' }}
                </p>
                <span class="text-[11px] text-amber-800/80 mt-1 block italic">
                    *Peringatan ini bersifat informasi kehati-hatian bagi verifikator & manajer, bukan penolakan otomatis.
                </span>
            </div>
        </div>

        @if ($relatedApps->isNotEmpty())
            <div class="pt-3 border-t border-amber-200/80">
                <span class="text-xs font-bold text-amber-900 uppercase tracking-wider block mb-2">
                    Daftar Pengajuan Terkait ({{ $relatedApps->count() }} Ditemukan):
                </span>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-2.5">
                    @foreach ($relatedApps as $rel)
                        @php
                            $targetRoute = $isManager
                                ? route('manager.applications.show', $rel->id)
                                : route('admin.applications.show', $rel->id);

                            $statusBadge = match($rel->status) {
                                'disetujui' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                                'selesai' => 'bg-teal-100 text-teal-800 border-teal-200 font-bold',
                                'ditolak' => 'bg-rose-100 text-rose-800 border-rose-200',
                                default => 'bg-slate-100 text-slate-700 border-slate-200',
                            };
                        @endphp
                        <a href="{{ $targetRoute }}" target="_blank"
                           class="p-3 rounded-xl bg-white border border-amber-200/90 hover:border-amber-400 hover:shadow-sm transition flex items-center justify-between group">
                            <div class="min-w-0 pr-2">
                                <div class="flex items-center space-x-2">
                                    <span class="font-mono font-bold text-xs text-emerald-700 group-hover:underline">
                                        {{ $rel->nomor_pengajuan }}
                                    </span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold border {{ $statusBadge }}">
                                        {{ ucfirst($rel->status) }}
                                    </span>
                                </div>
                                <p class="text-xs font-semibold text-slate-800 mt-0.5 truncate">
                                    {{ $rel->nama_pemohon }} &bull; <span class="text-slate-500 font-normal">{{ $rel->program->nama }}</span>
                                </p>
                                <p class="text-[11px] text-slate-400 mt-0.5">
                                    Diajukan: {{ $rel->diajukan_at ? $rel->diajukan_at->format('d/m/Y') : '-' }} &bull; NIK: {{ $rel->nik }}
                                </p>
                            </div>
                            <svg class="w-4 h-4 text-amber-500 group-hover:translate-x-0.5 transition shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endif
