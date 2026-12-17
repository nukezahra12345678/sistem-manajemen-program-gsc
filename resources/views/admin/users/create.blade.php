<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <nav class="flex items-center space-x-2 text-xs text-slate-500 mb-1">
                    <a href="{{ route('admin.users.index') }}" class="hover:text-purple-600 transition">Kelola Akun Staf</a>
                    <span>/</span>
                    <span class="text-slate-800 font-semibold">Tambah Staf Baru</span>
                </nav>
                <h2 class="font-bold text-xl text-slate-900 leading-tight">
                    Tambah Akun Staf Baru
                </h2>
            </div>
            <a href="{{ route('admin.users.index') }}" class="inline-flex items-center px-3.5 py-2 rounded-xl text-xs font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition">
                &larr; Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-2xl border border-slate-200/90 shadow-sm p-6 sm:p-8">
                <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Nama Lengkap Staf <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required placeholder="Contoh: Ahmad Fauzi, S.Sos" class="w-full text-sm rounded-xl border-slate-300 focus:border-purple-500 focus:ring-purple-500 py-2.5 px-3">
                        @error('name') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Alamat Email Staf <span class="text-rose-500">*</span>
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="ahmad@gsc.org" class="w-full text-sm rounded-xl border-slate-300 focus:border-purple-500 focus:ring-purple-500 py-2.5 px-3">
                        <p class="text-[11px] text-slate-400 mt-1">Digunakan sebagai username saat login.</p>
                        @error('email') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Kata Sandi Awal <span class="text-rose-500">*</span>
                        </label>
                        <input type="password" id="password" name="password" required minlength="8" placeholder="Minimal 8 karakter" class="w-full text-sm rounded-xl border-slate-300 focus:border-purple-500 focus:ring-purple-500 py-2.5 px-3">
                        @error('password') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="role" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                            Peran / Hak Akses (Role) <span class="text-rose-500">*</span>
                        </label>
                        <select id="role" name="role" required class="w-full text-sm rounded-xl border-slate-300 focus:border-purple-500 focus:ring-purple-500 py-2.5 px-3">
                            <option value="">-- Pilih Peran Staf --</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrator (Operasional, Survei, & Kelola Sistem)</option>
                            <option value="manajer" {{ old('role') === 'manajer' ? 'selected' : '' }}>Manajer (Persetujuan Bantuan, Monitoring, & Laporan)</option>
                        </select>
                        @error('role') <p class="text-xs text-rose-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="pt-2">
                        <label class="flex items-start space-x-3 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded border-slate-300 text-purple-600 focus:ring-purple-500 mt-0.5">
                            <div>
                                <span class="text-xs font-bold text-slate-800 block">Akun Langsung Aktif</span>
                                <span class="text-xs text-slate-500">Staf dapat langsung login ke portal internal dengan email dan password di atas.</span>
                            </div>
                        </label>
                    </div>

                    <div class="border-t border-slate-200 pt-5 flex items-center justify-end space-x-3">
                        <a href="{{ route('admin.users.index') }}" class="px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100 transition">
                            Batal
                        </a>
                        <button type="submit" class="inline-flex items-center px-6 py-2.5 rounded-xl text-xs font-bold text-white bg-purple-700 hover:bg-purple-800 shadow-sm transition">
                            Simpan Akun Staf
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
