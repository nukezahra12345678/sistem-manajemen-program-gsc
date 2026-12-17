<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    /**
     * Display a listing of staff accounts.
     */
    public function index(Request $request): View
    {
        $query = User::query()->latest('created_at')->orderByDesc('id');

        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($sub) use ($keyword) {
                $sub->where('name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status')) {
            if ($request->status === 'aktif') {
                $query->where('is_active', true);
            } elseif ($request->status === 'nonaktif') {
                $query->where('is_active', false);
            }
        }

        $users = $query->paginate(7)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new staff account.
     */
    public function create(): View
    {
        return view('admin.users.create');
    }

    /**
     * Store a newly created staff account.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', Password::defaults()],
            'role' => ['required', Rule::in(['admin', 'manajer'])],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama lengkap staf wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar pada sistem.',
            'password.required' => 'Password wajib diisi.',
            'role.required' => 'Peran (role) staf wajib ditentukan.',
        ]);

        $user = User::create([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        $safeDataBaru = $user->toArray();
        unset($safeDataBaru['password']);

        ActivityLogger::log(
            aksi: 'tambah_akun_staf',
            subject: $user,
            deskripsi: "Membuat akun staf baru: {$user->name} ({$user->email}) dengan peran {$user->role}",
            dataLama: null,
            dataBaru: $safeDataBaru
        );

        return redirect()->route('admin.users.index')
            ->with('success', "Akun staf '{$user->name}' berhasil dibuat.");
    }

    /**
     * Show the form for editing the staff account.
     */
    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update the specified staff account.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $oldData = $user->toArray();
        unset($oldData['password']);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', Rule::in(['admin', 'manajer'])],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama staf wajib diisi.',
            'email.required' => 'Email staf wajib diisi.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'role.required' => 'Peran staf wajib ditentukan.',
        ]);

        $newActive = $request->boolean('is_active', false);
        $newRole = $validated['role'];

        // Strict Protection: Super admin cannot deactivate themselves
        if ($user->id === Auth::id() && ! $newActive) {
            return back()->withInput()->withErrors([
                'is_active' => 'Anda tidak dapat menonaktifkan akun Anda sendiri demi keamanan sistem.',
            ]);
        }

        // Strict Protection: Admin cannot demote themselves
        if ($user->id === Auth::id() && $newRole !== 'admin') {
            return back()->withInput()->withErrors([
                'role' => 'Anda tidak dapat menurunkan peran akun Anda sendiri.',
            ]);
        }

        $user->update([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'role' => $newRole,
            'is_active' => $newActive,
        ]);

        $newData = $user->fresh()->toArray();
        unset($newData['password']);

        ActivityLogger::log(
            aksi: 'ubah_akun_staf',
            subject: $user,
            deskripsi: "Memperbarui profil akun staf '{$user->name}'",
            dataLama: $oldData,
            dataBaru: $newData
        );

        return redirect()->route('admin.users.index')
            ->with('success', "Data akun staf '{$user->name}' berhasil diperbarui.");
    }

    /**
     * Toggle active status of a staff account.
     */
    public function toggleStatus(User $user): RedirectResponse
    {
        // Strict Protection: Cannot deactivate own account
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $oldData = $user->toArray();
        unset($oldData['password']);

        $newStatus = ! $user->is_active;
        $user->update(['is_active' => $newStatus]);

        $newData = $user->fresh()->toArray();
        unset($newData['password']);

        ActivityLogger::log(
            aksi: $newStatus ? 'aktifkan_akun_staf' : 'nonaktifkan_akun_staf',
            subject: $user,
            deskripsi: ($newStatus ? 'Mengaktifkan' : 'Menonaktifkan') . " akun staf '{$user->name}' ({$user->email})",
            dataLama: $oldData,
            dataBaru: $newData
        );

        $label = $newStatus ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Akun staf '{$user->name}' berhasil {$label}.");
    }

    /**
     * Reset password of a staff account.
     */
    public function resetPassword(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'string', 'confirmed', Password::defaults()],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        ActivityLogger::log(
            aksi: 'reset_password_staf',
            subject: $user,
            deskripsi: "Mereset password untuk akun staf '{$user->name}' ({$user->email})",
            dataLama: null,
            dataBaru: ['target_user_id' => $user->id, 'reset_by' => Auth::id()]
        );

        return back()->with('success', "Password akun staf '{$user->name}' berhasil direset.");
    }
}
