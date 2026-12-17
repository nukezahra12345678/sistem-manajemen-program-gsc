<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Services\ActivityLogger;
use App\Services\MonitoringAlertService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ManagerAlertController extends Controller
{
    public function __construct(
        protected MonitoringAlertService $alertService
    ) {}

    /**
     * Display manager monitoring & anti-abuse alerts panel.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();
        if (! $user->isManajer() && ! $user->isSuperAdmin()) {
            abort(403, 'Hanya Manajer Program atau Super Admin yang dapat mengakses panel peringatan ini.');
        }

        $filterJenis = $request->query('jenis');
        $allAlerts = $this->alertService->getAllAlerts();
        $totalActiveAlerts = $this->alertService->getActiveAlertsCount();

        $selectedAlerts = $filterJenis && isset($allAlerts[$filterJenis])
            ? [$filterJenis => $allAlerts[$filterJenis]]
            : $allAlerts;

        return view('manager.alerts.index', compact('user', 'allAlerts', 'selectedAlerts', 'filterJenis', 'totalActiveAlerts'));
    }

    /**
     * Mark a specific alert rule as reviewed by the manager.
     */
    public function review(Request $request, Application $application): RedirectResponse
    {
        $user = Auth::user();
        if (! $user->isManajer() && ! $user->isSuperAdmin()) {
            abort(403, 'Hanya Manajer Program atau Super Admin yang dapat meninjau peringatan ini.');
        }

        $validated = $request->validate([
            'jenis' => 'required|string|in:duplikat,tertahan_status,lewat_jadwal,realisasi_melebihi_rencana,survei_tidak_layak,bantuan_ganda_12_bulan',
            'catatan' => 'required|string|min:3|max:1000',
        ], [
            'jenis.required' => 'Jenis peringatan wajib disertakan.',
            'jenis.in' => 'Jenis peringatan tidak valid.',
            'catatan.required' => 'Catatan peninjauan wajib diisi sebagai justifikasi manajer.',
            'catatan.min' => 'Catatan peninjauan minimal 3 karakter.',
        ]);

        $flag = $this->alertService->markAsReviewed(
            $application,
            $validated['jenis'],
            $user,
            $validated['catatan']
        );

        // Audit trail log
        ActivityLogger::log(
            aksi: 'tinjau_peringatan_monitoring',
            subject: $application,
            deskripsi: "Manajer meninjau peringatan '{$validated['jenis']}' pada permohonan {$application->nomor_pengajuan}",
            dataBaru: [
                'jenis_peringatan' => $validated['jenis'],
                'catatan_peninjauan' => $validated['catatan'],
                'ditinjau_oleh' => $user->name,
                'ditinjau_at' => now()->toDateTimeString(),
            ]
        );

        return back()->with('success', "Peringatan pada permohonan {$application->nomor_pengajuan} berhasil ditandai 'Sudah Ditinjau'. Catatan justifikasi telah disimpan.");
    }
}
