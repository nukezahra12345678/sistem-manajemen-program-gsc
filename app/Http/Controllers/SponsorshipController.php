<?php

namespace App\Http\Controllers;

use App\Models\AnakAsuh;
use App\Models\Donatur;
use App\Models\Sponsorship;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SponsorshipController extends Controller
{
    /**
     * Display a listing of sponsorships (mapping asuh).
     */
    public function index(Request $request): View
    {
        $query = Sponsorship::with(['donatur', 'anakAsuh'])->latest('id');

        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($sub) use ($keyword) {
                $sub->whereHas('donatur', function ($d) use ($keyword) {
                    $d->where('nama', 'like', "%{$keyword}%")
                        ->orWhere('kode', 'like', "%{$keyword}%");
                })->orWhereHas('anakAsuh', function ($a) use ($keyword) {
                    $a->where('nama', 'like', "%{$keyword}%")
                        ->orWhere('kode', 'like', "%{$keyword}%");
                });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('donatur_id')) {
            $query->where('donatur_id', $request->donatur_id);
        }

        if ($request->filled('anak_asuh_id')) {
            $query->where('anak_asuh_id', $request->anak_asuh_id);
        }

        $sponsorships = $query->paginate(7)->withQueryString();

        $stats = [
            'total_aktif' => Sponsorship::where('status', 'aktif')->count(),
            'total_komitmen' => Sponsorship::where('status', 'aktif')->sum('nominal_bulanan'),
            'total_anak_terpetakan' => AnakAsuh::whereHas('activeSponsorships')->count(),
            'total_donatur_aktif' => Donatur::whereHas('activeSponsorships')->count(),
        ];

        return view('admin.sponsorship.index', compact('sponsorships', 'stats'));
    }

    /**
     * Show the form for creating a new sponsorship mapping.
     */
    public function create(Request $request): View
    {
        $donaturs = Donatur::where('status', 'aktif')->orderBy('nama')->get();
        $anakAsuhList = AnakAsuh::where('status', 'aktif')->orderBy('nama')->get();

        $selectedDonaturId = $request->query('donatur_id');
        $selectedAnakAsuhId = $request->query('anak_asuh_id');

        return view('admin.sponsorship.create', compact('donaturs', 'anakAsuhList', 'selectedDonaturId', 'selectedAnakAsuhId'));
    }

    /**
     * Store a newly created sponsorship mapping in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'donatur_id' => ['required', 'exists:donaturs,id'],
            'anak_asuh_id' => ['required', 'exists:anak_asuhs,id'],
            'nominal_bulanan' => ['required', 'numeric', 'min:0'],
            'tgl_mulai' => ['required', 'date'],
            'tgl_selesai' => ['nullable', 'date', 'after_or_equal:tgl_mulai'],
            'status' => ['required', 'in:aktif,selesai,nonaktif'],
            'catatan' => ['nullable', 'string'],
        ]);

        // Check if an active mapping between these two already exists
        $existing = Sponsorship::where('donatur_id', $validated['donatur_id'])
            ->where('anak_asuh_id', $validated['anak_asuh_id'])
            ->where('status', 'aktif')
            ->first();

        if ($existing && $validated['status'] === 'aktif') {
            return back()->withInput()->withErrors([
                'anak_asuh_id' => 'Hubungan asuh aktif antara donatur dan anak ini sudah ada sebelumnya.',
            ]);
        }

        $sponsorship = Sponsorship::create($validated);
        $sponsorship->load(['donatur', 'anakAsuh']);

        ActivityLogger::log(
            'buat_mapping_asuh',
            $sponsorship,
            "Menghubungkan donatur {$sponsorship->donatur->sapaan_nama} dengan anak asuh {$sponsorship->anakAsuh->nama} (Rp " . number_format($sponsorship->nominal_bulanan, 0, ',', '.') . "/bln)"
        );

        return redirect()->route('admin.sponsorship.index')
            ->with('success', "Berhasil memetakan donatur {$sponsorship->donatur->sapaan_nama} ke anak asuh {$sponsorship->anakAsuh->nama}.");
    }

    /**
     * Show the form for editing the specified sponsorship mapping.
     */
    public function edit(Sponsorship $sponsorship): View
    {
        $sponsorship->load(['donatur', 'anakAsuh']);
        $donaturs = Donatur::orderBy('nama')->get();
        $anakAsuhList = AnakAsuh::orderBy('nama')->get();

        return view('admin.sponsorship.edit', compact('sponsorship', 'donaturs', 'anakAsuhList'));
    }

    /**
     * Update the specified sponsorship mapping in storage.
     */
    public function update(Request $request, Sponsorship $sponsorship): RedirectResponse
    {
        $validated = $request->validate([
            'nominal_bulanan' => ['required', 'numeric', 'min:0'],
            'tgl_mulai' => ['required', 'date'],
            'tgl_selesai' => ['nullable', 'date', 'after_or_equal:tgl_mulai'],
            'status' => ['required', 'in:aktif,selesai,nonaktif'],
            'catatan' => ['nullable', 'string'],
        ]);

        $sponsorship->update($validated);
        $sponsorship->load(['donatur', 'anakAsuh']);

        ActivityLogger::log(
            'ubah_mapping_asuh',
            $sponsorship,
            "Memperbarui mapping asuh: {$sponsorship->donatur->sapaan_nama} -> {$sponsorship->anakAsuh->nama} (Status: {$sponsorship->status})"
        );

        return redirect()->route('admin.sponsorship.index')
            ->with('success', "Data mapping asuh berhasil diperbarui.");
    }

    /**
     * Remove the specified sponsorship mapping.
     */
    public function destroy(Sponsorship $sponsorship): RedirectResponse
    {
        $sponsorship->load(['donatur', 'anakAsuh']);
        $donaturName = $sponsorship->donatur->sapaan_nama ?? 'Donatur';
        $anakName = $sponsorship->anakAsuh->nama ?? 'Anak Asuh';

        $sponsorship->delete();

        ActivityLogger::log('hapus_mapping_asuh', null, "Menghapus mapping asuh antara {$donaturName} dan {$anakName}");

        return redirect()->route('admin.sponsorship.index')
            ->with('success', "Mapping asuh berhasil dihapus.");
    }
}

