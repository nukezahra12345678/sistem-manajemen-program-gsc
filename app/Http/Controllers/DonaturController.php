<?php

namespace App\Http\Controllers;

use App\Models\Donatur;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonaturController extends Controller
{
    /**
     * Display a listing of donatur.
     */
    public function index(Request $request): View
    {
        $query = Donatur::with(['activeAnakAsuhs'])
            ->withCount('activeSponsorships')
            ->latest('id');

        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($sub) use ($keyword) {
                $sub->where('nama', 'like', "%{$keyword}%")
                    ->orWhere('kode', 'like', "%{$keyword}%")
                    ->orWhere('no_wa', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $donaturList = $query->paginate(7)->withQueryString();

        $stats = [
            'total' => Donatur::count(),
            'aktif' => Donatur::where('status', 'aktif')->count(),
            'mengasuh' => Donatur::whereHas('activeSponsorships')->count(),
            'total_komitmen' => \App\Models\Sponsorship::where('status', 'aktif')->sum('nominal_bulanan'),
        ];

        return view('admin.donatur.index', compact('donaturList', 'stats'));
    }

    /**
     * Show the form for creating a new donatur.
     */
    public function create(): View
    {
        $suggestedKode = Donatur::generateKode();

        return view('admin.donatur.create', compact('suggestedKode'));
    }

    /**
     * Store a newly created donatur in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'sapaan' => ['required', 'string', 'max:50'],
            'no_wa' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'status' => ['required', 'in:aktif,nonaktif'],
            'catatan' => ['nullable', 'string'],
        ]);

        $kode = Donatur::generateKode();
        $noWa = Donatur::normalizePhone($validated['no_wa']);

        $donatur = Donatur::create([
            'kode' => $kode,
            'nama' => $validated['nama'],
            'sapaan' => $validated['sapaan'],
            'no_wa' => $noWa,
            'email' => $validated['email'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
            'status' => $validated['status'],
            'catatan' => $validated['catatan'] ?? null,
        ]);

        ActivityLogger::log('buat_donatur', $donatur, "Menambahkan donatur baru: {$donatur->sapaan_nama} ({$donatur->kode})");

        return redirect()->route('admin.donatur.show', $donatur->id)
            ->with('success', "Data donatur {$donatur->sapaan_nama} ({$donatur->kode}) berhasil disimpan.");
    }

    /**
     * Display the specified donatur.
     */
    public function show(Donatur $donatur): View
    {
        $donatur->load(['sponsorships.anakAsuh']);

        $totalKomitmen = $donatur->activeSponsorships()->sum('nominal_bulanan');

        return view('admin.donatur.show', compact('donatur', 'totalKomitmen'));
    }

    /**
     * Show the form for editing the specified donatur.
     */
    public function edit(Donatur $donatur): View
    {
        return view('admin.donatur.edit', compact('donatur'));
    }

    /**
     * Update the specified donatur in storage.
     */
    public function update(Request $request, Donatur $donatur): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'sapaan' => ['required', 'string', 'max:50'],
            'no_wa' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'status' => ['required', 'in:aktif,nonaktif'],
            'catatan' => ['nullable', 'string'],
        ]);

        $dataLama = $donatur->only(['nama', 'sapaan', 'no_wa', 'status']);

        $donatur->update([
            'nama' => $validated['nama'],
            'sapaan' => $validated['sapaan'],
            'no_wa' => Donatur::normalizePhone($validated['no_wa']),
            'email' => $validated['email'] ?? null,
            'alamat' => $validated['alamat'] ?? null,
            'status' => $validated['status'],
            'catatan' => $validated['catatan'] ?? null,
        ]);

        ActivityLogger::log(
            'ubah_donatur',
            $donatur,
            "Memperbarui data donatur: {$donatur->sapaan_nama} ({$donatur->kode})",
            $dataLama,
            $donatur->only(['nama', 'sapaan', 'no_wa', 'status'])
        );

        return redirect()->route('admin.donatur.show', $donatur->id)
            ->with('success', "Data donatur {$donatur->sapaan_nama} berhasil diperbarui.");
    }

    /**
     * Remove or deactivate the specified donatur.
     */
    public function destroy(Donatur $donatur): RedirectResponse
    {
        $nama = $donatur->sapaan_nama;
        $kode = $donatur->kode;

        if ($donatur->sponsorships()->exists()) {
            $donatur->update(['status' => 'nonaktif']);
            $msg = "Donatur {$nama} ({$kode}) memiliki riwayat asuh, status diubah menjadi nonaktif.";
        } else {
            $donatur->delete();
            $msg = "Data donatur {$nama} ({$kode}) berhasil dihapus.";
        }

        ActivityLogger::log('hapus_donatur', null, "Menghapus/menonaktifkan donatur: {$nama} ({$kode})");

        return redirect()->route('admin.donatur.index')->with('success', $msg);
    }
}

