<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Application;
use App\Models\FollowUp;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class TimFollowUpController extends Controller
{
    /**
     * Display list of completed applications needing post-assistance follow-up.
     */
    public function index(Request $request): View
    {
        $daysConfig = config('monitoring.follow_up_days', 30);
        $thresholdDate = now()->subDays($daysConfig);

        $query = Application::with(['program', 'implementation.officer', 'followUps.officer'])
            ->where('status', 'selesai');

        // Filter Program
        if ($request->filled('program_id')) {
            $query->where('program_id', $request->program_id);
        }

        // Status tab: 'perlu' (default), 'sudah', 'semua'
        $tab = $request->input('tab', 'perlu');

        if ($tab === 'perlu') {
            // Selesai >= 30 hari dan belum ada follow up
            $query->whereDoesntHave('followUps')
                ->where(function ($q) use ($thresholdDate) {
                    $q->whereHas('implementation', function ($sq) use ($thresholdDate) {
                        $sq->whereNotNull('tanggal_selesai')
                            ->where('tanggal_selesai', '<=', $thresholdDate->toDateString());
                    })->orWhere(function ($sq) use ($thresholdDate) {
                        $sq->whereNull('updated_at')
                            ->orWhere('updated_at', '<=', $thresholdDate);
                    });
                });
        } elseif ($tab === 'sudah') {
            $query->whereHas('followUps');
        }

        // Search
        if ($request->filled('q')) {
            $keyword = $request->q;
            $query->where(function ($q) use ($keyword) {
                $q->where('nomor_registrasi', 'like', "%{$keyword}%")
                    ->orWhere('nama_pemohon', 'like', "%{$keyword}%")
                    ->orWhere('nik', 'like', "%{$keyword}%");
            });
        }

        $applications = $query->latest('updated_at')->paginate(7)->withQueryString();

        // Counter stats
        $countPerlu = Application::where('status', 'selesai')
            ->whereDoesntHave('followUps')
            ->where(function ($q) use ($thresholdDate) {
                $q->whereHas('implementation', function ($sq) use ($thresholdDate) {
                    $sq->whereNotNull('tanggal_selesai')
                        ->where('tanggal_selesai', '<=', $thresholdDate->toDateString());
                })->orWhere('updated_at', '<=', $thresholdDate);
            })->count();

        $countSudah = Application::where('status', 'selesai')
            ->whereHas('followUps')
            ->count();

        $countTotalSelesai = Application::where('status', 'selesai')->count();

        return view('tim.follow_ups.index', compact(
            'applications',
            'tab',
            'countPerlu',
            'countSudah',
            'countTotalSelesai',
            'daysConfig'
        ));
    }

    /**
     * Show form to record follow-up for a completed application.
     */
    public function create(Application $application): View
    {
        abort_unless($application->status === 'selesai', 400, 'Pengajuan belum selesai.');

        $application->load(['program', 'implementation.officer', 'followUps.officer', 'survey']);

        return view('tim.follow_ups.create', compact('application'));
    }

    /**
     * Store new follow-up evaluation.
     */
    public function store(Request $request, Application $application): RedirectResponse
    {
        abort_unless($application->status === 'selesai', 400, 'Pengajuan belum selesai.');

        $validated = $request->validate([
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'sesuai_tujuan' => ['required', 'boolean'],
            'hasil' => ['required', 'string', 'min:5'],
            'catatan' => ['nullable', 'string'],
        ], [
            'tanggal.required' => 'Tanggal tindak lanjut wajib diisi.',
            'tanggal.before_or_equal' => 'Tanggal tindak lanjut tidak boleh melebihi hari ini.',
            'sesuai_tujuan.required' => 'Evaluasi kesesuaian pemanfaatan bantuan wajib dipilih.',
            'hasil.required' => 'Hasil observasi tindak lanjut wajib diisi.',
            'hasil.min' => 'Hasil observasi minimal 5 karakter.',
        ]);

        $user = Auth::user();

        $followUp = FollowUp::create([
            'application_id' => $application->id,
            'petugas_id' => $user->id,
            'tanggal' => $validated['tanggal'],
            'sesuai_tujuan' => (bool) $validated['sesuai_tujuan'],
            'hasil' => $validated['hasil'],
            'catatan' => $validated['catatan'] ?? null,
        ]);

        ActivityLog::record(
            'follow_up_dicatat',
            $application,
            'Pencatatan tindak lanjut pasca bantuan: ' . ($followUp->sesuai_tujuan ? 'Sesuai Tujuan' : 'Tidak Sesuai Tujuan') . ' oleh ' . $user->name,
            [],
            [
                'follow_up_id' => $followUp->id,
                'tanggal' => $followUp->tanggal->format('Y-m-d'),
                'sesuai_tujuan' => $followUp->sesuai_tujuan,
                'hasil' => $followUp->hasil,
            ]
        );

        return redirect()->route('tim.follow_ups.index')
            ->with('success', "Tindak lanjut untuk pengajuan {$application->nomor_registrasi} ({$application->nama_pemohon}) berhasil dicatat.");
    }
}
