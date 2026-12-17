<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-bold text-xl text-slate-900 leading-tight">
                    Persetujuan Bantuan (Panel Manajer)
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Otoritas tunggal pengambilan keputusan persetujuan dan penolakan bantuan GSC.</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Flash Message Alerts -->
            @if (session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center space-x-2">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center space-x-2">
                    <svg class="w-5 h-5 text-rose-600 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Status Tabs -->
            <div class="flex border-b border-slate-200 space-x-4">
                <a href="{{ route('manager.approvals.index', ['status' => 'menunggu_keputusan']) }}" class="py-3 px-4 text-xs font-bold border-b-2 {{ $statusFilter === 'menunggu_keputusan' ? 'border-emerald-600 text-emerald-700' : 'border-transparent text-slate-500 hover:text-slate-700' }} transition">
                    Menunggu Keputusan
                </a>
                <a href="{{ route('manager.approvals.index', ['status' => 'disetujui']) }}" class="py-3 px-4 text-xs font-bold border-b-2 {{ $statusFilter === 'disetujui' ? 'border-emerald-600 text-emerald-700' : 'border-transparent text-slate-500 hover:text-slate-700' }} transition">
                    Disetujui
                </a>
                <a href="{{ route('manager.approvals.index', ['status' => 'ditolak']) }}" class="py-3 px-4 text-xs font-bold border-b-2 {{ $statusFilter === 'ditolak' ? 'border-emerald-600 text-emerald-700' : 'border-transparent text-slate-500 hover:text-slate-700' }} transition">
                    Ditolak
                </a>
            </div>

            <!-- Approvals Table -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 text-slate-700 uppercase font-bold text-[11px] border-b border-slate-200 tracking-wider">
                            <tr>
                                <th class="py-3 px-4">No. Pengajuan</th>
                                <th class="py-3 px-4">Pemohon</th>
                                <th class="py-3 px-4">Program</th>
                                <th class="py-3 px-4 text-center">Status</th>
                                <th class="py-3 px-4 text-center">Hasil Survei</th>
                                <th class="py-3 px-4 text-center">Dokumen</th>
                                <th class="py-3 px-4 text-right">Nilai Disetujui</th>
                                <th class="py-3 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @forelse ($applications as $app)
                                <tr class="hover:bg-slate-50/70 transition">
                                    <td class="py-3.5 px-4 font-mono font-bold text-slate-900">
                                        <a href="{{ route('manager.approvals.show', $app->id) }}" class="hover:text-emerald-700 transition">
                                            {{ $app->nomor_pengajuan }}
                                        </a>
                                        <span class="text-[10px] text-slate-400 block font-normal">{{ $app->diajukan_at->translatedFormat('d M Y') }}</span>
                                        @if ($app->ada_indikasi_duplikat)
                                            <span class="inline-flex items-center mt-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-rose-100 text-rose-800" title="{{ $app->alasan_indikasi_duplikat }}">
                                                Duplikat!
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <span class="font-bold text-slate-900 block">{{ $app->nama_pemohon }}</span>
                                        <span class="text-slate-500 text-[11px] font-mono">NIK: {{ $app->nik }}</span>
                                    </td>
                                    <td class="py-3.5 px-4 font-semibold text-slate-800">
                                        {{ $app->program->nama }}
                                    </td>
                                    <td class="py-3.5 px-4 text-center">
                                        @php
                                            $badgeClasses = match($app->status) {
                                                'menunggu_keputusan' => 'bg-amber-100 text-amber-900 border-amber-300 font-bold',
                                                'disetujui' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
                                                'ditolak' => 'bg-rose-100 text-rose-800 border-rose-300',
                                                'terverifikasi' => 'bg-indigo-100 text-indigo-800 border-indigo-200',
                                                'disurvei' => 'bg-purple-100 text-purple-800 border-purple-200',
                                                default => 'bg-slate-100 text-slate-700 border-slate-200',
                                            };
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $badgeClasses }}">
                                            {{ str_replace('_', ' ', ucfirst($app->status)) }}
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-center">
                                        @if ($app->survey && $app->survey->status === 'selesai')
                                            <div>
                                                @php
                                                    $rekClass = match($app->survey->rekomendasi) {
                                                        'layak' => 'text-emerald-700 font-bold',
                                                        'tidak_layak' => 'text-rose-700 font-bold',
                                                        'perlu_pertimbangan' => 'text-amber-700 font-bold',
                                                        default => 'text-slate-700',
                                                    };
                                                @endphp
                                                <span class="capitalize text-[11px] {{ $rekClass }}">
                                                    {{ str_replace('_', ' ', $app->survey->rekomendasi) }}
                                                </span>
                                                <span class="block text-[10px] text-slate-500 font-mono">
                                                    Skor: <strong>{{ $app->survey->skor_kelayakan }}</strong>/100
                                                </span>
                                            </div>
                                        @elseif ($app->survey)
                                            <span class="text-amber-700 text-[11px] font-medium">
                                                Survei {{ ucfirst($app->survey->status) }}
                                            </span>
                                        @else
                                            <span class="text-slate-400 text-[11px]">&mdash;</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-4 text-center text-slate-700">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] bg-slate-100 border border-slate-200">
                                            {{ $app->documents->count() }} Dokumen
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-right font-bold text-slate-900">
                                        {{ $app->approval?->nilai_disetujui ? 'Rp ' . number_format($app->approval->nilai_disetujui, 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="py-3.5 px-4 text-center">
                                        <a href="{{ route('manager.approvals.show', $app->id) }}" class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 shadow-xs transition">
                                            {{ in_array($app->status, ['disetujui', 'ditolak']) ? 'Lihat Rincian' : 'Review & Putuskan' }}
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-12 text-center text-slate-400">
                                        Tidak ada berkas pengajuan pada tab ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>


                @if ($applications->hasPages())
                    <div class="p-4 border-t border-slate-200">
                        {{ $applications->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
