<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-800 leading-tight">
                    {{ __('Daftar Tugas Survei Lapangan') }}
                </h2>
                <p class="text-sm text-slate-500 mt-1">
                    Kelola dan input hasil observasi faktual survei lapangan calon mustahik.
                </p>
            </div>
            <div class="flex items-center space-x-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                    Petugas: {{ Auth::user()->name }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Filter Status Tab -->
            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-4">
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div class="flex items-center space-x-2">
                        <a href="{{ route('tim.surveys.index') }}"
                           class="px-4 py-2 rounded-xl text-sm font-semibold transition {{ !request()->filled('status') ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                            Semua Tugas
                        </a>
                        <a href="{{ route('tim.surveys.index', ['status' => 'dijadwalkan']) }}"
                           class="px-4 py-2 rounded-xl text-sm font-semibold transition {{ request('status') === 'dijadwalkan' ? 'bg-amber-500 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                            Perlu Disurvei (Dijadwalkan)
                        </a>
                        <a href="{{ route('tim.surveys.index', ['status' => 'selesai']) }}"
                           class="px-4 py-2 rounded-xl text-sm font-semibold transition {{ request('status') === 'selesai' ? 'bg-emerald-600 text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                            Survei Selesai
                        </a>
                    </div>
                    <div class="text-xs text-slate-500 font-medium">
                        Total: {{ $surveys->total() }} penugasan
                    </div>
                </div>
            </div>

            <!-- List of Surveys -->
            @if ($surveys->isEmpty())
                <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center shadow-sm">
                    <div class="w-16 h-16 bg-slate-100 text-slate-400 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800 mb-1">Belum Ada Penugasan Survei</h3>
                    <p class="text-sm text-slate-500 max-w-md mx-auto">
                        Saat ini belum ada tugas survei lapangan yang ditugaskan kepada Anda sesuai filter yang dipilih.
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($surveys as $survey)
                        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition p-6 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between mb-3">
                                    <span class="text-xs font-mono font-bold px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 border border-slate-200">
                                        {{ $survey->application->nomor_pengajuan }}
                                    </span>
                                    @if ($survey->status === 'dijadwalkan')
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800 border border-amber-200">
                                            Dijadwalkan
                                        </span>
                                    @elseif ($survey->status === 'selesai')
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                                            Selesai
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-100 text-rose-800 border border-rose-200">
                                            {{ ucfirst($survey->status) }}
                                        </span>
                                    @endif
                                </div>

                                <h4 class="text-base font-bold text-slate-900 mb-1">
                                    {{ $survey->application->nama_pemohon }}
                                </h4>
                                <div class="text-xs font-medium text-emerald-700 mb-3">
                                    {{ $survey->application->program->nama }}
                                </div>

                                <div class="space-y-1.5 text-xs text-slate-600 mb-4 border-t border-slate-100 pt-3">
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 text-slate-400 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span>Jadwal: <strong>{{ $survey->jadwal_survei ? $survey->jadwal_survei->format('d/m/Y H:i') : '-' }}</strong></span>
                                    </div>
                                    <div class="flex items-start">
                                        <svg class="w-4 h-4 text-slate-400 mr-2 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <span class="line-clamp-2">{{ $survey->application->alamat }}, {{ $survey->application->kelurahan }}, {{ $survey->application->kecamatan }}</span>
                                    </div>
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 text-slate-400 mr-2 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                        <span>{{ $survey->application->no_hp }}</span>
                                    </div>
                                </div>

                                @if ($survey->status === 'selesai')
                                    <div class="bg-slate-50 rounded-xl p-3 text-xs border border-slate-100 mb-4">
                                        <div class="flex justify-between items-center mb-1">
                                            <span class="text-slate-500">Rekomendasi:</span>
                                            <span class="font-bold uppercase {{ $survey->rekomendasi === 'layak' ? 'text-emerald-700' : ($survey->rekomendasi === 'tidak_layak' ? 'text-rose-700' : 'text-amber-700') }}">
                                                {{ str_replace('_', ' ', $survey->rekomendasi) }}
                                            </span>
                                        </div>
                                        <div class="flex justify-between items-center">
                                            <span class="text-slate-500">Skor Kelayakan:</span>
                                            <span class="font-bold text-slate-800">{{ $survey->skor_kelayakan }}/100</span>
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="pt-3 border-t border-slate-100">
                                <a href="{{ route('tim.surveys.show', $survey->id) }}"
                                   class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-xl font-semibold text-xs {{ $survey->status === 'dijadwalkan' ? 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm' : 'bg-slate-100 hover:bg-slate-200 text-slate-800' }} transition">
                                    {{ $survey->status === 'dijadwalkan' ? 'Input Hasil Survei' : 'Lihat Hasil Survei' }}
                                    <svg class="w-4 h-4 ml-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    {{ $surveys->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
