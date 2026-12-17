<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <div class="flex items-center space-x-2 mb-0.5">
                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-800 uppercase">
                        Khusus Super Admin
                    </span>
                    <h2 class="font-bold text-xl text-slate-900 leading-tight">
                        Pengelolaan Akun Staf Lembaga
                    </h2>
                </div>
                <p class="text-xs text-slate-500">Kelola kredensial, hak akses, peran, dan status keaktifan akun internal LAZ GSC.</p>
            </div>
            <div>
                <a href="{{ route('admin.users.create') }}" class="inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold text-white bg-purple-700 hover:bg-purple-800 shadow-sm transition">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                    </svg>
                    Tambah Akun Staf Baru
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <!-- Flash Alerts -->
            @if (session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-2 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-2 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- Search & Filter Card -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-5" x-data="autoFilter('#table-container')">
                <form action="{{ route('admin.users.index') }}" method="GET" @submit.prevent="filter()" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                    <div class="lg:col-span-2">
                        <label for="q" class="block text-xs font-semibold text-slate-600 mb-1 flex items-center justify-between">
                            <span>Cari Staf</span>
                            <span x-show="loading" x-cloak class="text-[10px] text-purple-600 font-normal flex items-center">
                                <svg class="animate-spin -ml-1 mr-1 h-3 w-3 text-purple-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Memfilter...
                            </span>
                        </label>
                        <div class="relative">
                            <input type="text" id="q" name="q" value="{{ request('q') }}"
                                   @input.debounce.350ms="filter()"
                                   placeholder="Ketik nama atau email staf..."
                                   class="w-full text-xs rounded-xl border-slate-300 focus:border-purple-500 focus:ring-purple-500 py-2 pl-3 pr-8">
                            <div class="absolute inset-y-0 right-0 pr-2.5 flex items-center pointer-events-none text-slate-400">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="role" class="block text-xs font-semibold text-slate-600 mb-1">Peran (Role)</label>
                        <select id="role" name="role" @change="filter()" class="w-full text-xs rounded-xl border-slate-300 focus:border-purple-500 focus:ring-purple-500 py-2 px-3">
                            <option value="">-- Semua Peran --</option>
                            <option value="admin" {{ request('role') === 'admin' ? 'selected' : '' }}>Administrator</option>
                            <option value="manajer" {{ request('role') === 'manajer' ? 'selected' : '' }}>Manajer</option>
                        </select>
                    </div>

                    <div class="flex items-end space-x-2">
                        <div class="flex-1">
                            <label for="status" class="block text-xs font-semibold text-slate-600 mb-1">Status Keaktifan</label>
                            <select id="status" name="status" @change="filter()" class="w-full text-xs rounded-xl border-slate-300 focus:border-purple-500 focus:ring-purple-500 py-2 px-3">
                                <option value="">-- Semua Status --</option>
                                <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                            </select>
                        </div>
                        @if (request()->hasAny(['q', 'role', 'status']))
                            <a href="{{ route('admin.users.index') }}" title="Reset Filter" class="inline-flex items-center justify-center px-3 py-2 rounded-xl text-xs font-semibold text-slate-600 border border-slate-300 hover:bg-slate-50 transition">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <!-- Users Table Card -->
            <div id="table-container" class="bg-white rounded-2xl border border-slate-200/90 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs text-slate-600">
                        <thead class="bg-slate-50 border-b border-slate-200 text-slate-700 font-bold uppercase tracking-wider text-[11px]">
                            <tr>
                                <th class="px-5 py-3.5">Nama & Identitas Staf</th>
                                <th class="px-5 py-3.5">Alamat Email</th>
                                <th class="px-5 py-3.5 text-center">Peran (Role)</th>
                                <th class="px-5 py-3.5 text-center">Status</th>
                                <th class="px-5 py-3.5 text-right">Aksi & Reset Password</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium">
                            @forelse ($users as $u)
                                <tr class="hover:bg-slate-50/70 transition {{ ! $u->is_active ? 'bg-rose-50/20' : '' }}">
                                    <!-- Nama Staf -->
                                    <td class="px-5 py-4 whitespace-nowrap">
                                        <div class="flex items-center space-x-3">
                                            <div class="w-8 h-8 rounded-full bg-purple-100 text-purple-800 font-bold text-xs flex items-center justify-center shrink-0">
                                                {{ strtoupper(substr($u->name, 0, 2)) }}
                                            </div>
                                            <div>
                                                <span class="font-bold text-slate-900 text-sm block">
                                                    {{ $u->name }}
                                                </span>
                                                @if ($u->id === Auth::id())
                                                    <span class="text-[10px] font-semibold text-purple-700 bg-purple-50 px-1.5 py-0.5 rounded border border-purple-200">
                                                        Akun Anda Saat Ini
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Email -->
                                    <td class="px-5 py-4 whitespace-nowrap font-mono text-slate-700">
                                        {{ $u->email }}
                                    </td>

                                    <!-- Peran -->
                                    <td class="px-5 py-4 whitespace-nowrap text-center">
                                        @php
                                            $roleBadge = match($u->role) {
                                                'admin' => 'bg-emerald-100 text-emerald-900 border-emerald-300',
                                                'manajer' => 'bg-amber-100 text-amber-900 border-amber-300',
                                                default => 'bg-slate-100 text-slate-800 border-slate-300',
                                            };
                                            $roleName = match($u->role) {
                                                'admin' => 'Administrator',
                                                'manajer' => 'Manajer',
                                                default => $u->role,
                                            };
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $roleBadge }}">
                                            {{ $roleName }}
                                        </span>
                                    </td>

                                    <!-- Status Keaktifan (Toggle) -->
                                    <td class="px-5 py-4 whitespace-nowrap text-center">
                                        @if ($u->id === Auth::id())
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800 border border-emerald-300 cursor-not-allowed" title="Super Admin tidak dapat dinonaktifkan">
                                                <span class="w-2 h-2 rounded-full mr-1.5 bg-emerald-600"></span>
                                                Aktif (Permanen)
                                            </span>
                                        @else
                                            <form action="{{ route('admin.users.toggle_status', $u) }}" method="POST" class="inline-block">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" title="Klik untuk mengaktifkan/menonaktifkan akun" class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold transition {{ $u->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-rose-100 text-rose-800 hover:bg-rose-200' }}">
                                                    <span class="w-2 h-2 rounded-full mr-1.5 {{ $u->is_active ? 'bg-emerald-600' : 'bg-rose-600' }}"></span>
                                                    {{ $u->is_active ? 'Aktif' : 'Nonaktif' }}
                                                </button>
                                            </form>
                                        @endif
                                    </td>

                                    <!-- Action Buttons & Reset Modal -->
                                    <td class="px-5 py-4 whitespace-nowrap text-right">
                                        <div class="flex items-center justify-end space-x-2" x-data="{ resetModal: false }">
                                            <!-- Edit Button -->
                                            <a href="{{ route('admin.users.edit', $u) }}" class="p-1.5 rounded-lg text-slate-500 hover:text-purple-700 hover:bg-purple-50 transition" title="Ubah Profil / Peran">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </a>

                                            <!-- Reset Password Button -->
                                            <button @click="resetModal = true" type="button" class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 border border-slate-200 transition" title="Reset Kata Sandi">
                                                <svg class="w-3.5 h-3.5 mr-1 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                                                </svg>
                                                Reset Password
                                            </button>

                                            <!-- Reset Password Modal -->
                                            <div x-show="resetModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
                                                <div @click.away="resetModal = false" class="bg-white rounded-2xl shadow-xl border border-slate-200 max-w-md w-full p-6 text-left space-y-4">
                                                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                                        <h3 class="font-bold text-slate-900 text-sm">
                                                            Reset Password: {{ $u->name }}
                                                        </h3>
                                                        <button @click="resetModal = false" class="p-1 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                            </svg>
                                                        </button>
                                                    </div>

                                                    <form action="{{ route('admin.users.reset_password', $u) }}" method="POST" class="space-y-4">
                                                        @csrf
                                                        @method('PATCH')

                                                        <div>
                                                            <label class="block text-xs font-semibold text-slate-700 mb-1">Password Baru <span class="text-rose-500">*</span></label>
                                                            <input type="password" name="password" required minlength="8" placeholder="Minimal 8 karakter" class="w-full text-xs rounded-xl border-slate-300 focus:border-purple-500 focus:ring-purple-500 py-2 px-3">
                                                        </div>

                                                        <div>
                                                            <label class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Password Baru <span class="text-rose-500">*</span></label>
                                                            <input type="password" name="password_confirmation" required minlength="8" placeholder="Ulangi password baru" class="w-full text-xs rounded-xl border-slate-300 focus:border-purple-500 focus:ring-purple-500 py-2 px-3">
                                                        </div>

                                                        <div class="flex items-center justify-end space-x-2 pt-3 border-t border-slate-100">
                                                            <button type="button" @click="resetModal = false" class="px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition">
                                                                Batal
                                                            </button>
                                                            <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold text-white bg-purple-700 hover:bg-purple-800 shadow-sm transition">
                                                                Perbarui Password
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-12 text-center text-slate-400 italic">
                                        Tidak ada akun staf yang sesuai dengan filter pencarian.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($users->hasPages())
                    <div class="p-4 border-t border-slate-200 bg-slate-50">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
