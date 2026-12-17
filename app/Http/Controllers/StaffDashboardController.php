<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Application;
use App\Models\Program;
use App\Models\User;
use App\Services\MonitoringAlertService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class StaffDashboardController extends Controller
{
    /**
     * Display role-tailored dashboard with filters and visual charts.
     */
    public function index(Request $request, MonitoringAlertService $alertService): View|\Illuminate\Http\RedirectResponse
    {
        $user = Auth::user();

        if ($user->isAnakAsuh()) {
            return redirect()->route('anak.portal');
        }

        $programs = Program::orderBy('urutan')->get();

        // Monitoring alerts for manager & super_admin
        $monitoringAlerts = null;
        $activeAlertsCount = 0;
        if ($user->isManajer() || $user->isSuperAdmin()) {
            $monitoringAlerts = $alertService->getAllAlerts();
            $activeAlertsCount = $alertService->getActiveAlertsCount();
        }

        // Base query with filters applied
        $filteredQuery = Application::query();

        // Filter Program
        if ($request->filled('program_id')) {
            $filteredQuery->where('program_id', $request->program_id);
        }

        // Filter Periode
        $periodeTipe = $request->input('periode_tipe', 'semua');
        if ($periodeTipe === 'rentang' || ($request->filled('dari_tanggal') && $request->filled('sampai_tanggal'))) {
            if ($request->filled('dari_tanggal') && $request->filled('sampai_tanggal')) {
                $filteredQuery->whereBetween('diajukan_at', [
                    Carbon::parse($request->dari_tanggal)->startOfDay(),
                    Carbon::parse($request->sampai_tanggal)->endOfDay(),
                ]);
            }
        } elseif ($periodeTipe === 'bulan' || ($request->filled('bulan') && $request->filled('tahun'))) {
            if ($request->filled('tahun')) {
                $filteredQuery->whereYear('diajukan_at', $request->tahun);
            }
            if ($request->filled('bulan')) {
                $filteredQuery->whereMonth('diajukan_at', $request->bulan);
            }
        } elseif ($request->filled('tahun')) {
            $filteredQuery->whereYear('diajukan_at', $request->tahun);
        }

        // 7 Manager KPI Cards + auxiliary indicators
        $stats = [
            'total_pengajuan' => (clone $filteredQuery)->count(),
            'belum_diproses' => (clone $filteredQuery)->where('status', 'diajukan')->count(),
            'menunggu_keputusan' => (clone $filteredQuery)->where('status', 'menunggu_keputusan')->count(),
            'disetujui' => (clone $filteredQuery)->whereIn('status', ['disetujui', 'menunggu_jadwal'])->count(),
            'ditolak' => (clone $filteredQuery)->where('status', 'ditolak')->count(),
            'sedang_dilaksanakan' => (clone $filteredQuery)->where('status', 'dilaksanakan')->count(),
            'selesai' => (clone $filteredQuery)->where('status', 'selesai')->count(),

            // Auxiliary stats for other roles
            'total_applications' => (clone $filteredQuery)->count(),
            'diajukan' => (clone $filteredQuery)->where('status', 'diajukan')->count(),
            'diperiksa' => (clone $filteredQuery)->where('status', 'diperiksa')->count(),
            'perlu_perbaikan' => (clone $filteredQuery)->where('status', 'perlu_perbaikan')->count(),
            'terverifikasi' => (clone $filteredQuery)->where('status', 'terverifikasi')->count(),
            'disurvei' => (clone $filteredQuery)->where('status', 'disurvei')->count(),
            'duplikat_terindikasi' => (clone $filteredQuery)->where('ada_indikasi_duplikat', true)->count(),
        ];

        // Chart 1: Jumlah Pengajuan per Program
        $chartProgramLabels = [];
        $chartProgramValues = [];
        foreach ($programs as $prog) {
            $chartProgramLabels[] = $prog->nama;
            $appProgQuery = (clone $filteredQuery)->where('program_id', $prog->id);
            $chartProgramValues[] = $appProgQuery->count();
        }

        $chartProgram = [
            'labels' => $chartProgramLabels,
            'values' => $chartProgramValues,
        ];

        // Chart 2: Jumlah Pengajuan per Status
        $statusLabelsMap = [
            'diajukan' => 'Belum Diproses',
            'diperiksa' => 'Sedang Diperiksa',
            'perlu_perbaikan' => 'Perlu Perbaikan',
            'terverifikasi' => 'Terverifikasi',
            'disurvei' => 'Sedang Disurvei',
            'menunggu_keputusan' => 'Menunggu Keputusan',
            'disetujui' => 'Disetujui',
            'menunggu_jadwal' => 'Menunggu Jadwal',
            'dilaksanakan' => 'Sedang Dilaksanakan',
            'selesai' => 'Selesai',
            'ditolak' => 'Ditolak',
        ];

        $chartStatusLabels = [];
        $chartStatusValues = [];
        $chartStatusColors = [
            '#3b82f6', // blue
            '#0ea5e9', // sky
            '#f59e0b', // amber
            '#6366f1', // indigo
            '#8b5cf6', // purple
            '#eab308', // yellow
            '#10b981', // emerald
            '#14b8a6', // teal
            '#0284c7', // light blue
            '#059669', // dark green
            '#ef4444', // red
        ];

        $colorIdx = 0;
        $chartColors = [];
        foreach ($statusLabelsMap as $statusKey => $label) {
            $cnt = (clone $filteredQuery)->where('status', $statusKey)->count();
            if ($cnt > 0 || ! $request->filled('status')) {
                $chartStatusLabels[] = $label;
                $chartStatusValues[] = $cnt;
                $chartColors[] = $chartStatusColors[$colorIdx % count($chartStatusColors)];
            }
            $colorIdx++;
        }

        $chartStatus = [
            'labels' => $chartStatusLabels,
            'values' => $chartStatusValues,
            'colors' => $chartColors,
        ];

        // Filter state data for view
        $filters = [
            'program_id' => $request->input('program_id'),
            'periode_tipe' => $periodeTipe,
            'bulan' => $request->input('bulan', now()->month),
            'tahun' => $request->input('tahun', now()->year),
            'dari_tanggal' => $request->input('dari_tanggal'),
            'sampai_tanggal' => $request->input('sampai_tanggal'),
        ];

        // Recent applications (filtered if requested, or latest)
        $recentApplications = (clone $filteredQuery)->with('program')
            ->latest('diajukan_at')
            ->take(8)
            ->get();

        $recentActivities = ActivityLog::with('user')
            ->latest('created_at')
            ->take(10)
            ->get();

        return view('dashboard', compact(
            'user',
            'stats',
            'programs',
            'filters',
            'chartProgram',
            'chartStatus',
            'recentApplications',
            'recentActivities',
            'monitoringAlerts',
            'activeAlertsCount'
        ));
    }
}
