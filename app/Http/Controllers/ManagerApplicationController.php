<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Program;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ManagerApplicationController extends Controller
{
    /**
     * Display all applications list (Read-Only for Manager).
     */
    public function index(Request $request): View
    {
        $programs = Program::orderBy('urutan')->get();

        $query = Application::with(['program', 'inspector', 'approval', 'survey.officer'])
            ->latest('diajukan_at')
            ->orderByDesc('id');

        // Search text
        if ($request->filled('q')) {
            $q = trim($request->q);
            $query->where(function ($w) use ($q) {
                $w->where('nama_pemohon', 'like', "%{$q}%")
                  ->orWhere('nomor_pengajuan', 'like', "%{$q}%")
                  ->orWhere('nik', 'like', "%{$q}%")
                  ->orWhere('no_hp', 'like', "%{$q}%");
            });
        }

        // Filter Program
        if ($request->filled('program_id')) {
            $query->where('program_id', $request->program_id);
        }

        // Filter Status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter Duplicate Indicator
        if ($request->filled('duplikat') && $request->duplikat === '1') {
            $query->where('ada_indikasi_duplikat', true);
        }

        // Filter Date Range
        if ($request->filled('dari_tanggal') && $request->filled('sampai_tanggal')) {
            $query->whereBetween('diajukan_at', [
                Carbon::parse($request->dari_tanggal)->startOfDay(),
                Carbon::parse($request->sampai_tanggal)->endOfDay(),
            ]);
        }

        $applications = $query->paginate(7)->withQueryString();

        return view('manager.applications.index', compact('applications', 'programs'));
    }

    /**
     * Display single application detail (Strictly Read-Only for Manager).
     */
    public function show(Application $application): View
    {
        $application->load([
            'program.formFields',
            'program.requirements',
            'documents.requirement',
            'documents.inspector',
            'survey.officer',
            'survey.photos',
            'approval.manager',
            'implementation.officer',
            'implementation.documents',
            'statusHistories.user',
        ]);

        return view('manager.applications.show', compact('application'));
    }
}
