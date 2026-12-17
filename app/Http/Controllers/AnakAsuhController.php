<?php

namespace App\Http\Controllers;

use App\Models\AnakAsuh;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AnakAsuhController extends Controller
{
    /**
     * Display a listing of anak asuh.
     */
    public function index(Request $request): View
    {
        $query = AnakAsuh::with(['user', 'activeDonaturs'])
            ->withCount('activeSponsorships')
            ->latest('id');

        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($sub) use ($keyword) {
                $sub->where('nama', 'like', "%{$keyword}%")
                    ->orWhere('kode', 'like', "%{$keyword}%")
                    ->orWhere('sekolah', 'like', "%{$keyword}%")
                    ->orWhere('wali_nama', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('tipe') && in_array($request->tipe, ['A', 'B'])) {
            $query->where('tipe', $request->tipe);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $anakAsuhList = $query->paginate(7)->withQueryString();

        $stats = [
            'total' => AnakAsuh::count(),
            'aktif' => AnakAsuh::where('status', 'aktif')->count(),
            'tipe_a' => AnakAsuh::where('tipe', 'A')->where('status', 'aktif')->count(),
            'tipe_b' => AnakAsuh::where('tipe', 'B')->where('status', 'aktif')->count(),
            'terpetakan' => AnakAsuh::whereHas('activeSponsorships')->count(),
        ];

        return view('admin.anak_asuh.index', compact('anakAsuhList', 'stats'));
    }

    /**
     * Show the form for creating a new anak asuh.
     */
    public function create(): View
    {
        $suggestedKode = AnakAsuh::generateKode();

        return view('admin.anak_asuh.create', compact('suggestedKode'));
    }

    /**
     * Store a newly created anak asuh in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tipe' => ['required', 'in:A,B'],
            'tgl_lahir' => ['nullable', 'date'],
            'sekolah' => ['nullable', 'string', 'max:255'],
            'kelas' => ['nullable', 'string', 'max:100'],
            'wali_nama' => ['nullable', 'string', 'max:255'],
            'wali_hp' => ['nullable', 'string', 'max:30'],
            'wali_hubungan' => ['nullable', 'string', 'max:100'],
            'alamat' => ['nullable', 'string'],
            'tgl_masuk' => ['nullable', 'date'],
            'consent_foto' => ['nullable', 'boolean'],
            'catatan_internal' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
            'buat_akun' => ['nullable', 'boolean'],
            'password_akun' => ['nullable', 'string', 'min:6'],
        ]);

        $kode = AnakAsuh::generateKode();

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('anak_asuh', 'public');
        }

        $userId = null;
        $plainPassword = null;
        if ($request->boolean('buat_akun', true)) {
            $email = strtolower(str_replace('-', '', $kode)) . '@anak.gsc.test';
            $plainPassword = $request->filled('password_akun') ? $request->password_akun : 'anak12345';

            $user = User::create([
                'name' => $validated['nama'],
                'email' => $email,
                'password' => Hash::make($plainPassword),
                'role' => 'anak_asuh',
                'is_active' => true,
            ]);
            $userId = $user->id;
        }

        $anak = AnakAsuh::create([
            'user_id' => $userId,
            'kode' => $kode,
            'nama' => $validated['nama'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'tipe' => $validated['tipe'],
            'tgl_lahir' => $validated['tgl_lahir'] ?? null,
            'sekolah' => $validated['sekolah'] ?? null,
            'kelas' => $validated['kelas'] ?? null,
            'wali_nama' => $validated['wali_nama'] ?? null,
            'wali_hp' => $validated['wali_hp'] ?? null,
            'wali_hubungan' => $validated['wali_hubungan'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
            'tgl_masuk' => $validated['tgl_masuk'] ?? now()->toDateString(),
            'consent_foto' => $request->boolean('consent_foto', false),
            'catatan_internal' => $validated['catatan_internal'] ?? null,
            'foto' => $fotoPath,
            'status' => 'aktif',
        ]);

        ActivityLogger::log(
            'buat_anak_asuh',
            $anak,
            "Menambahkan data anak asuh baru: {$anak->nama} ({$anak->kode}, Tipe {$anak->tipe})"
        );

        $msg = "Data anak asuh {$anak->nama} ({$anak->kode}) berhasil ditambahkan.";
        if ($userId) {
            $msg .= " Akun login dibuat: {$user->email} (Password default: {$plainPassword})";
        }

        return redirect()->route('admin.anak-asuh.show', $anak->id)->with('success', $msg);
    }

    /**
     * Display the specified anak asuh.
     */
    public function show(AnakAsuh $anakAsuh): View
    {
        $anakAsuh->load(['user', 'sponsorships.donatur']);

        return view('admin.anak_asuh.show', compact('anakAsuh'));
    }

    /**
     * Show the form for editing the specified anak asuh.
     */
    public function edit(AnakAsuh $anakAsuh): View
    {
        return view('admin.anak_asuh.edit', compact('anakAsuh'));
    }

    /**
     * Update the specified anak asuh in storage.
     */
    public function update(Request $request, AnakAsuh $anakAsuh): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tipe' => ['required', 'in:A,B'],
            'status' => ['required', 'in:aktif,lulus,nonaktif'],
            'tgl_lahir' => ['nullable', 'date'],
            'sekolah' => ['nullable', 'string', 'max:255'],
            'kelas' => ['nullable', 'string', 'max:100'],
            'wali_nama' => ['nullable', 'string', 'max:255'],
            'wali_hp' => ['nullable', 'string', 'max:30'],
            'wali_hubungan' => ['nullable', 'string', 'max:100'],
            'alamat' => ['nullable', 'string'],
            'tgl_masuk' => ['nullable', 'date'],
            'consent_foto' => ['nullable', 'boolean'],
            'catatan_internal' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ]);

        $dataLama = $anakAsuh->only(['nama', 'tipe', 'status', 'sekolah', 'wali_nama']);

        if ($request->hasFile('foto')) {
            if ($anakAsuh->foto && Storage::disk('public')->exists($anakAsuh->foto)) {
                Storage::disk('public')->delete($anakAsuh->foto);
            }
            $anakAsuh->foto = $request->file('foto')->store('anak_asuh', 'public');
        }

        $anakAsuh->fill([
            'nama' => $validated['nama'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'tipe' => $validated['tipe'],
            'status' => $validated['status'],
            'tgl_lahir' => $validated['tgl_lahir'] ?? null,
            'sekolah' => $validated['sekolah'] ?? null,
            'kelas' => $validated['kelas'] ?? null,
            'wali_nama' => $validated['wali_nama'] ?? null,
            'wali_hp' => $validated['wali_hp'] ?? null,
            'wali_hubungan' => $validated['wali_hubungan'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
            'tgl_masuk' => $validated['tgl_masuk'] ?? null,
            'consent_foto' => $request->boolean('consent_foto', false),
            'catatan_internal' => $validated['catatan_internal'] ?? null,
        ]);
        $anakAsuh->save();

        // Update user account name if exists
        if ($anakAsuh->user) {
            $anakAsuh->user->update(['name' => $validated['nama']]);
        }

        ActivityLogger::log(
            'ubah_anak_asuh',
            $anakAsuh,
            "Memperbarui profil anak asuh: {$anakAsuh->nama} ({$anakAsuh->kode})",
            $dataLama,
            $anakAsuh->only(['nama', 'tipe', 'status', 'sekolah', 'wali_nama'])
        );

        return redirect()->route('admin.anak-asuh.show', $anakAsuh->id)
            ->with('success', "Data anak asuh {$anakAsuh->nama} berhasil diperbarui.");
    }

    /**
     * Remove or deactivate the specified anak asuh.
     */
    public function destroy(AnakAsuh $anakAsuh): RedirectResponse
    {
        $nama = $anakAsuh->nama;
        $kode = $anakAsuh->kode;

        // If has sponsorships or relations, mark as nonaktif instead of hard delete
        if ($anakAsuh->sponsorships()->exists()) {
            $anakAsuh->update(['status' => 'nonaktif']);
            if ($anakAsuh->user) {
                $anakAsuh->user->update(['is_active' => false]);
            }
            $msg = "Anak asuh {$nama} ({$kode}) memiliki riwayat asuh, status diubah menjadi nonaktif.";
        } else {
            if ($anakAsuh->foto && Storage::disk('public')->exists($anakAsuh->foto)) {
                Storage::disk('public')->delete($anakAsuh->foto);
            }
            if ($anakAsuh->user) {
                $anakAsuh->user->delete();
            }
            $anakAsuh->delete();
            $msg = "Data anak asuh {$nama} ({$kode}) berhasil dihapus.";
        }

        ActivityLogger::log('hapus_anak_asuh', null, "Menghapus/menonaktifkan anak asuh: {$nama} ({$kode})");

        return redirect()->route('admin.anak-asuh.index')->with('success', $msg);
    }

    /**
     * Buat akun login baru atau reset password untuk anak asuh.
     */
    public function generateAccount(Request $request, AnakAsuh $anakAsuh): RedirectResponse
    {
        $request->validate([
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $plainPassword = $request->filled('password') ? $request->password : 'anak12345';

        if ($anakAsuh->user) {
            $anakAsuh->user->update([
                'password' => Hash::make($plainPassword),
                'is_active' => true,
            ]);
            $msg = "Password akun login anak asuh {$anakAsuh->nama} berhasil direset: {$plainPassword}";
        } else {
            $email = strtolower(str_replace('-', '', $anakAsuh->kode)) . '@anak.gsc.test';
            $user = User::create([
                'name' => $anakAsuh->nama,
                'email' => $email,
                'password' => Hash::make($plainPassword),
                'role' => 'anak_asuh',
                'is_active' => true,
            ]);
            $anakAsuh->update(['user_id' => $user->id]);
            $msg = "Akun login anak asuh berhasil dibuat: {$email} (Password: {$plainPassword})";
        }

        ActivityLogger::log('kelola_akun_anak_asuh', $anakAsuh, "Mengelola/mereset akun login anak asuh: {$anakAsuh->nama}");

        return back()->with('success', $msg);
    }
}

