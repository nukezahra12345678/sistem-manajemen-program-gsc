<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <nav class="flex items-center space-x-2 text-xs text-slate-500 mb-1">
                    <a href="{{ route('admin.users.index') }}" class="hover:text-purple-600 transition">Kelola Akun Staf</a>
                    <span>/</span>
                    <span class="text-slate-800 font-semibold">Ubah Profil {{ $user->name }}</span>
                </nav>
                <h2 class="font-bold text-xl text-slate-900 leading-tight">
                    Ubah Akun Staf: {{ $user->name }}
                </h2>
            </div>
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center shadow-sm">
                    <svg class="w-5 h-5 mr-2 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8">
                <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Nama Lengkap Staf <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required class="w-full text-sm rounded-xl border-slate-300 focus:border-purple-500 focus:ring-purple-500 py-2.5 px-3">
                        @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Alamat Email Staf <span class="text-rose-500">*</span>
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full text-sm rounded-xl border-slate-300 focus:border-purple-500 focus:ring-purple-500 py-2.5 px-3">
                        @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="role" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Peran / Hak Akses (Role) <span class="text-rose-500">*</span>
                        </label>
                        <select id="role" name="role" required class="w-full text-sm rounded-xl border-slate-300 focus:border-purple-500 focus:ring-purple-500 py-2.5 px-3">
                            <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrator (Operasional & Sistem)</option>
                            <option value="manajer" {{ old('role', $user->role) === 'manajer' ? 'selected' : '' }}>Manajer (Persetujuan & Monitoring)</option>
                        </select>
                        @if ($user->id === Auth::id())
                            <p class="text-[11px] text-amber-600 mt-1">Catatan: Anda tidak dapat menurunkan peran Administrator akun Anda sendiri.</p>
                        @endif
                        @error('role') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="pt-2">
                        <label class="flex items-start space-x-3 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }} {{ $user->id === Auth::id() ? 'disabled' : '' }} class="rounded border-slate-300 text-purple-600 focus:ring-purple-500 mt-0.5">
                            <div>
                                <span class="text-xs font-bold text-slate-800 block">Status Akun Aktif</span>
                                <span class="text-xs text-slate-500">Jika dinonaktifkan, akun ini tidak akan bisa login ke seluruh sistem portal.</span>
                                @if ($user->id === Auth::id())
                                    <span class="text-[11px] text-amber-600 font-semibold block mt-0.5">Demi keamanan, Anda tidak dapat menonaktifkan akun Anda sendiri.</span>
                                @endif
                            </div>
                        </label>
                        @error('is_active') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="border-t border-slate-200 pt-5 flex items-center justify-end space-x-3">
                        <a href="{{ route('admin.users.index') }}" class="px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center px-6 py-2.5 rounded-xl text-xs font-bold text-white bg-purple-700 hover:bg-purple-800 shadow-sm transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Reset Password Separate Card -->
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8 space-y-4">
                <div class="border-b border-slate-100 pb-3">
                    <h3 class="font-bold text-sm text-slate-900">Reset Kata Sandi Pengguna</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Atur kata sandi baru untuk akun staf ini.</p>
                </div>

                <form action="{{ route('admin.users.reset_password', $user) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="new_password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Password Baru <span class="text-rose-500">*</span>
                            </label>
                            <input type="password" id="new_password" name="password" required minlength="8" placeholder="Minimal 8 karakter" class="w-full text-xs rounded-xl border-slate-300 focus:border-purple-500 focus:ring-purple-500 py-2.5 px-3">
                            @error('password') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                                Konfirmasi Password Baru <span class="text-rose-500">*</span>
                            </label>
                            <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8" placeholder="Ulangi password baru" class="w-full text-xs rounded-xl border-slate-300 focus:border-purple-500 focus:ring-purple-500 py-2.5 px-3">
                        </div>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit" class="inline-flex items-center px-5 py-2.5 rounded-xl text-xs font-bold text-white bg-slate-800 hover:bg-slate-900 shadow-sm transition">
                            Perbarui Kata Sandi
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
