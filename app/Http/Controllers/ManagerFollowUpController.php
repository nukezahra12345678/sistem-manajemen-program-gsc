<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\FollowUp;
use App\Models\Program;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManagerFollowUpController extends Controller
{
    /**
     * Display manager summary of post-assistance follow-ups.
     */
    public function index(Request $request): View
    {
        $programs = Program::orderBy('urutan')->get();
        $daysConfig = config('monitoring.follow_up_days', 30);
        $thresholdDate = now()->subDays($daysConfig);

        // Base follow up query
        $followUpQuery = FollowUp::with(['application.program', 'officer']);

        if ($request->filled('program_id')) {
            $followUpQuery->whereHas('application', function ($q) use ($request) {
                $q->where('program_id', $request->program_id);
            });
        }

        if ($request->filled('sesuai_tujuan')) {
            $val = $request->sesuai_tujuan === '1' ? true : false;
            $followUpQuery->where('sesuai_tujuan', $val);
        }

        if ($request->filled('dari_tanggal') && $request->filled('sampai_tanggal')) {
            $followUpQuery->whereBetween('tanggal', [
                Carbon::parse($request->dari_tanggal)->startOfDay(),
                Carbon::parse($request->sampai_tanggal)->endOfDay(),
            ]);
        }

        // Summary metrics across all follow-ups (unfiltered by status if evaluating overall)
        $totalEvaluasi = FollowUp::count();
        $totalSesuai = FollowUp::where('sesuai_tujuan', true)->count();
        $totalTidakSesuai = FollowUp::where('sesuai_tujuan', false)->count();

        $persenSesuai = $totalEvaluasi > 0 ? round(($totalSesuai / $totalEvaluasi) * 100, 1) : 0;
        $persenTidakSesuai = $totalEvaluasi > 0 ? round(($totalTidakSesuai / $totalEvaluasi) * 100, 1) : 0;

        // Pending follow up count (> 30 days completed without follow up)
        $totalPerluTindakLanjut = Application::where('status', 'selesai')
            ->whereDoesntHave('followUps')
            ->where(function ($q) use ($thresholdDate) {
                $q->whereHas('implementation', function ($sq) use ($thresholdDate) {
                    $sq->whereNotNull('tanggal_selesai')
                        ->where('tanggal_selesai', '<=', $thresholdDate->toDateString());
                })->orWhere('updated_at', '<=', $thresholdDate);
            })->count();

        $totalSelesaiSemua = Application::where('status', 'selesai')->count();

        $followUps = $followUpQuery->latest('tanggal')->orderByDesc('id')->paginate(7)->withQueryString();

        return view('manager.follow_ups.index', compact(
            'followUps',
            'programs',
            'totalEvaluasi',
            'totalSesuai',
            'totalTidakSesuai',
            'persenSesuai',
            'persenTidakSesuai',
            'totalPerluTindakLanjut',
            'totalSelesaiSemua',
            'daysConfig'
        ));
    }
}
