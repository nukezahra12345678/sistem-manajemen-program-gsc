<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-slate-900 leading-tight">
                    Log Aktivitas Sistem (Audit Trail)
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Rekam jejak seluruh aktivitas pengguna, perubahan data, dan keputusan operasional program.
                </p>
            </div>
            <div class="flex items-center space-x-2">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                    <svg class="w-3.5 h-3.5 mr-1 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    Immutable Log (Read-Only)
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-6" x-data="{ selectedLog: null, diffModalOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Filter Panel -->
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs" x-data="autoFilter('#table-container')">
                <form method="GET" action="{{ url()->current() }}" @submit.prevent="filter()" class="space-y-3">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        <!-- Filter Pengguna -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Pengguna</label>
                            <select name="user_id" @change="filter()" class="w-full text-xs rounded-lg border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                                <option value="">Semua Pengguna</option>
                                @foreach ($users as $u)
                                    <option value="{{ $u->id }}" {{ request('user_id') == $u->id ? 'selected' : '' }}>
                                        {{ $u->name }} ({{ ucfirst($u->role) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Filter Aksi -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Jenis Aksi</label>
                            <select name="aksi" @change="filter()" class="w-full text-xs rounded-lg border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                                <option value="">Semua Aksi</option>
                                @foreach ($availableActions as $action)
                                    <option value="{{ $action }}" {{ request('aksi') === $action ? 'selected' : '' }}>
                                        {{ ucwords(str_replace('_', ' ', $action)) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Dari Tanggal -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Dari Tanggal</label>
                            <input type="date"
                                   name="dari_tanggal"
                                   value="{{ request('dari_tanggal') }}"
                                   @change="filter()"
                                   class="w-full text-xs rounded-lg border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                        </div>

                        <!-- Sampai Tanggal -->
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 mb-1">Sampai Tanggal</label>
                            <input type="date"
                                   name="sampai_tanggal"
                                   value="{{ request('sampai_tanggal') }}"
                                   @change="filter()"
                                   class="w-full text-xs rounded-lg border-slate-300 focus:border-emerald-500 focus:ring-emerald-500">
                        </div>
                    </div>

                    <!-- Search Input & Reset -->
                    <div class="flex flex-col sm:flex-row gap-3 pt-2 border-t border-slate-100 items-center">
                        <div class="flex-1 relative w-full">
                            <input type="text"
                                   name="q"
                                   value="{{ request('q') }}"
                                   @input.debounce.350ms="filter()"
                                   placeholder="Ketik kata kunci deskripsi, IP address, atau modul subjek..."
                                   class="w-full text-xs rounded-lg border-slate-300 focus:border-emerald-500 focus:ring-emerald-500 pr-24">
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <span x-show="loading" x-cloak class="text-[10px] text-emerald-600 font-normal flex items-center mr-1">
                                    <svg class="animate-spin mr-1 h-3 w-3 text-emerald-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Memfilter...
                                </span>
                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                        </div>
                        @if (request()->hasAny(['user_id', 'aksi', 'dari_tanggal', 'sampai_tanggal', 'q']))
                            <div class="flex items-center">
                                <a href="{{ url()->current() }}"
                                   class="px-3 py-2 rounded-lg text-xs font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 transition">
                                    Reset
                                </a>
                            </div>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Tabel Log Aktivitas -->
            <div id="table-container" class="bg-white rounded-xl border border-slate-200 shadow-xs overflow-hidden">
                <div class="p-4 border-b border-slate-100 flex items-center justify-between">
                    <h2 class="text-xs font-bold text-slate-700 uppercase tracking-wider">
                        Daftar Catatan Audit ({{ $logs->total() }})
                    </h2>
                    <span class="text-[11px] text-slate-500">
                        Halaman {{ $logs->currentPage() }} dari {{ $logs->lastPage() }}
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-700">
                        <thead class="bg-slate-50 text-[11px] font-semibold text-slate-600 uppercase border-b border-slate-200">
                            <tr>
                                <th class="px-4 py-3">Waktu & IP</th>
                                <th class="px-4 py-3">Pengguna & Role</th>
                                <th class="px-4 py-3">Aksi</th>
                                <th class="px-4 py-3">Deskripsi Aktivitas</th>
                                <th class="px-4 py-3">Subjek / Modul</th>
                                <th class="px-4 py-3 text-center">Perbandingan Data</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-mono text-[11px]">
                            @forelse ($logs as $log)
                                @php
                                    $hasDiff = !empty($log->data_lama) || !empty($log->data_baru);
                                @endphp
                                <tr class="hover:bg-slate-50/70 transition font-sans">
                                    <!-- Waktu & IP -->
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <div class="font-bold text-slate-900">
                                            {{ $log->created_at ? $log->created_at->format('d/m/Y H:i:s') : '-' }}
                                        </div>
                                        <div class="text-[10px] text-slate-400 font-mono mt-0.5">
                                            {{ $log->ip_address ?? '127.0.0.1' }}
                                        </div>
                                    </td>

                                    <!-- Pengguna & Role -->
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        @if ($log->user)
                                            <div class="font-semibold text-slate-800">{{ $log->user->name }}</div>
                                            <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-medium bg-slate-100 text-slate-700 mt-0.5">
                                                {{ ucfirst($log->user->role) }}
                                            </span>
                                        @else
                                            <span class="text-slate-400 italic">Sistem / Tamu</span>
                                        @endif
                                    </td>

                                    <!-- Aksi -->
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        @php
                                            $aksi = $log->aksi;
                                            $badgeClass = 'bg-slate-100 text-slate-700 border-slate-200';
                                            if (str_contains($aksi, 'setujui') || str_contains($aksi, 'selesai') || str_contains($aksi, 'buat')) {
                                                $badgeClass = 'bg-emerald-50 text-emerald-800 border-emerald-200';
                                            } elseif (str_contains($aksi, 'tolak') || str_contains($aksi, 'hapus')) {
                                                $badgeClass = 'bg-rose-50 text-rose-800 border-rose-200';
                                            } elseif (str_contains($aksi, 'ubah') || str_contains($aksi, 'update') || str_contains($aksi, 'tinjau')) {
                                                $badgeClass = 'bg-blue-50 text-blue-800 border-blue-200';
                                            } elseif (str_contains($aksi, 'login') || str_contains($aksi, 'logout')) {
                                                $badgeClass = 'bg-purple-50 text-purple-800 border-purple-200';
                                            }
                                        @endphp
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold border {{ $badgeClass }}">
                                            {{ ucwords(str_replace('_', ' ', $aksi)) }}
                                        </span>
                                    </td>

                                    <!-- Deskripsi -->
                                    <td class="px-4 py-3.5 max-w-sm">
                                        <p class="text-xs text-slate-800 leading-snug">
                                            {{ $log->deskripsi ?? '-' }}
                                        </p>
                                    </td>

                                    <!-- Subjek / Modul -->
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        @if ($log->subject_type)
                                            <div class="font-mono text-[11px] text-slate-700">
                                                {{ class_basename($log->subject_type) }} #{{ $log->subject_id }}
                                            </div>
                                        @else
                                            <span class="text-slate-400 text-[11px]">-</span>
                                        @endif
                                    </td>

                                    <!-- Perbandingan Data -->
                                    <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                        @if ($hasDiff)
                                            <button type="button"
                                                    @click="selectedLog = {{ json_encode([
                                                        'id' => $log->id,
                                                        'aksi' => $log->aksi,
                                                        'waktu' => $log->created_at?->format('d/m/Y H:i:s'),
                                                        'user' => $log->user?->name ?? 'Sistem',
                                                        'deskripsi' => $log->deskripsi,
                                                        'data_lama' => $log->data_lama,
                                                        'data_baru' => $log->data_baru,
                                                    ]) }}; diffModalOpen = true"
                                                    class="inline-flex items-center px-2.5 py-1 rounded text-xs font-semibold text-emerald-700 bg-emerald-50 hover:bg-emerald-100 border border-emerald-200 transition">
                                                <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                                </svg>
                                                Lihat Diff
                                            </button>
                                        @else
                                            <span class="text-slate-300 text-[11px]">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-slate-500 font-sans">
                                        Tidak ada catatan log aktivitas yang cocok dengan filter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($logs->hasPages())
                    <div class="p-4 border-t border-slate-100">
                        {{ $logs->links() }}
                    </div>
                @endif
            </div>

        </div>

        <!-- Modal Visual Diff (Perbandingan Data Lama vs Data Baru) -->
        <div x-show="diffModalOpen"
             x-cloak
             class="fixed inset-0 z-50 overflow-y-auto"
             aria-labelledby="modal-title"
             role="dialog"
             aria-modal="true">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div x-show="diffModalOpen"
                     x-transition:enter="ease-out duration-200"
                     x-transition:enter-start="opacity-0"
                     x-transition:enter-end="opacity-100"
                     x-transition:leave="ease-in duration-150"
                     x-transition:leave-start="opacity-100"
                     x-transition:leave-end="opacity-0"
                     @click="diffModalOpen = false"
                     class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs transition-opacity"></div>

                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

                <div x-show="diffModalOpen"
                     x-transition:enter="ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave="ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                     x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                     class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full border border-slate-200">
                    
                    <div class="p-5 border-b border-slate-200 bg-slate-50 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900" id="modal-title">
                                Perbandingan Perubahan Data (Log #<span x-text="selectedLog?.id"></span>)
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5">
                                Aksi: <span class="font-bold text-slate-800" x-text="selectedLog?.aksi"></span> |
                                Oleh: <span class="font-medium text-slate-700" x-text="selectedLog?.user"></span> |
                                Waktu: <span x-text="selectedLog?.waktu"></span>
                            </p>
                        </div>
                        <button type="button"
                                @click="diffModalOpen = false"
                                class="text-slate-400 hover:text-slate-600 p-1.5 rounded-lg hover:bg-slate-200/50 transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <div class="p-6 space-y-4">
                        <div x-show="selectedLog?.deskripsi" class="p-3 rounded-lg bg-slate-100 text-xs text-slate-700">
                            <strong>Deskripsi:</strong> <span x-text="selectedLog?.deskripsi"></span>
                        </div>

                        <!-- Side-by-side comparison -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Data Lama (Sebelum) -->
                            <div class="rounded-xl border border-rose-200 bg-rose-50/20 overflow-hidden">
                                <div class="px-4 py-2.5 bg-rose-100/70 border-b border-rose-200 flex items-center justify-between">
                                    <span class="text-xs font-bold text-rose-900 flex items-center">
                                        <svg class="w-3.5 h-3.5 mr-1.5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/>
                                        </svg>
                                        Data Lama (Sebelumnya)
                                    </span>
                                </div>
                                <div class="p-4 font-mono text-[11px] text-slate-800 overflow-x-auto max-h-96">
                                    <template x-if="selectedLog?.data_lama">
                                        <pre class="whitespace-pre-wrap font-mono text-rose-900" x-text="JSON.stringify(selectedLog?.data_lama, null, 2)"></pre>
                                    </template>
                                    <template x-if="!selectedLog?.data_lama">
                                        <span class="text-slate-400 italic">Tidak ada data sebelumnya (rekam baru)</span>
                                    </template>
                                </div>
                            </div>

                            <!-- Data Baru (Sesudah) -->
                            <div class="rounded-xl border border-emerald-200 bg-emerald-50/20 overflow-hidden">
                                <div class="px-4 py-2.5 bg-emerald-100/70 border-b border-emerald-200 flex items-center justify-between">
                                    <span class="text-xs font-bold text-emerald-900 flex items-center">
                                        <svg class="w-3.5 h-3.5 mr-1.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        Data Baru (Setelah Perubahan)
                                    </span>
                                </div>
                                <div class="p-4 font-mono text-[11px] text-slate-800 overflow-x-auto max-h-96">
                                    <template x-if="selectedLog?.data_baru">
                                        <pre class="whitespace-pre-wrap font-mono text-emerald-900" x-text="JSON.stringify(selectedLog?.data_baru, null, 2)"></pre>
                                    </template>
                                    <template x-if="!selectedLog?.data_baru">
                                        <span class="text-slate-400 italic">Tidak ada data baru (penghapusan)</span>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="p-4 bg-slate-50 border-t border-slate-200 flex justify-end">
                        <button type="button"
                                @click="diffModalOpen = false"
                                class="px-4 py-2 rounded-lg text-xs font-semibold text-slate-700 bg-white hover:bg-slate-100 border border-slate-300 shadow-2xs transition">
                            Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>
