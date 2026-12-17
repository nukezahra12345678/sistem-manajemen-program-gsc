<?php

namespace App\Http\Controllers;

use App\Models\Implementation;
use App\Models\Program;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManagerImplementationController extends Controller
{
    /**
     * Display list of implementations for monitoring by Manager.
     */
    public function index(Request $request): View
    {
        $programs = Program::orderBy('urutan')->get();
        $officers = User::where('role', 'admin')->where('is_active', true)->orderBy('name')->get();

        $query = Implementation::with(['application.program', 'officer', 'documents'])
            ->orderByRaw("CASE
                WHEN status = 'menunggu_jadwal' THEN 1
                WHEN status IN ('berjalan', 'dilaksanakan') THEN 2
                WHEN status = 'selesai' THEN 3
                ELSE 4
            END ASC")
            ->latest('updated_at')
            ->orderByDesc('id');

        // Search
        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->whereHas('application', function ($w) use ($q) {
                $w->where('nama_pemohon', 'like', "%{$q}%")
                  ->orWhere('nomor_pengajuan', 'like', "%{$q}%");
            });
        }

        // Status Filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Program Filter
        if ($request->filled('program_id')) {
            $query->whereHas('application', function ($w) use ($request) {
                $w->where('program_id', $request->program_id);
            });
        }

        // Officer Filter
        if ($request->filled('petugas_id')) {
            $query->where('petugas_id', $request->petugas_id);
        }

        $implementations = $query->paginate(7)->withQueryString();

        // Metrics for implementation
        $stats = [
            'total' => Implementation::count(),
            'menunggu_jadwal' => Implementation::where('status', 'menunggu_jadwal')->count(),
            'dilaksanakan' => Implementation::where('status', 'dilaksanakan')->count(),
            'selesai' => Implementation::where('status', 'selesai')->count(),
            'total_realisasi' => Implementation::where('status', 'selesai')->sum('nilai_realisasi'),
        ];

        return view('manager.implementations.index', compact('implementations', 'programs', 'officers', 'stats'));
    }

    /**
     * Display detail of an implementation for monitoring.
     */
    public function show(Implementation $implementation): View
    {
        $implementation->load([
            'application.program',
            'application.approval.manager',
            'officer',
            'documents',
        ]);

        return view('manager.implementations.show', compact('implementation'));
    }
}
