<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\Program;
use App\Models\StatusHistory;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\ApplicationWorkflow;
use App\Services\WhatsAppNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class AdminApplicationController extends Controller
{
    public function __construct(
        protected ApplicationWorkflow $workflow,
        protected WhatsAppNotificationService $whatsApp
    ) {}

    /**
     * Display a listing of applications for Admin inspection.
     */
    public function index(Request $request): View
    {
        $programs = Program::orderBy('nama')->get();

        $query = Application::with(['program', 'inspector'])
            ->orderByRaw("CASE
                WHEN status = 'diajukan' THEN 1
                WHEN status = 'diperiksa' THEN 2
                WHEN status IN ('perlu_perbaikan', 'terverifikasi', 'disurvei', 'menunggu_keputusan', 'disetujui', 'menunggu_jadwal', 'dilaksanakan') THEN 3
                ELSE 4
            END ASC")
            ->orderByDesc('diajukan_at')
            ->orderByDesc('id');

        if ($request->filled('program_id')) {
            $query->where('program_id', $request->program_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('duplikat')) {
            $query->where('ada_indikasi_duplikat', true);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nomor_pengajuan', 'LIKE', "%{$search}%")
                    ->orWhere('nama_pemohon', 'LIKE', "%{$search}%")
                    ->orWhere('nik', 'LIKE', "%{$search}%")
                    ->orWhere('no_hp', 'LIKE', "%{$search}%");
            });
        }

        $applications = $query->paginate(7)->withQueryString();

        return view('admin.applications.index', compact('applications', 'programs'));
    }

    /**
     * Show detailed application data, documents, and action controls.
     */
    public function show(Application $application): View
    {
        $application->load([
            'program.formFields',
            'program.requirements',
            'documents.requirement',
            'documents.inspector',
            'statusHistories.user',
            'survey.officer',
            'survey.photos',
            'approval.manager',
            'implementation.officer',
            'implementation.documents.uploader',
        ]);

        $programOfficers = User::where('role', 'admin')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.applications.show', compact('application', 'programOfficers'));
    }

    /**
     * Admin begins formal inspection of the application.
     */
    public function startReview(Request $request, Application $application): RedirectResponse
    {
        Gate::authorize('inspect', $application);

        if ($application->status !== 'diajukan') {
            return back()->with('error', "Pengajuan sudah berada pada status {$application->status}.");
        }

        $this->workflow->startInspection($application, Auth::user(), $request->catatan_internal);

        return back()->with('success', 'Status pengajuan berhasil diubah menjadi "Diperiksa".');
    }

    /**
     * Admin reviews an individual document (mark as 'lengkap' or 'perlu_diperbaiki').
     */
    public function reviewDocument(Request $request, ApplicationDocument $document): RedirectResponse
    {
        $application = $document->application;
        Gate::authorize('inspect', $application);

        $request->validate([
            'status' => 'required|in:lengkap,perlu_diperbaiki,menunggu',
            'catatan' => 'nullable|string|max:255',
        ]);

        $document->update([
            'status' => $request->status,
            'catatan' => $request->catatan,
            'diperiksa_oleh' => Auth::id(),
            'diperiksa_at' => now(),
        ]);

        // Jika dokumen ditandai perlu diperbaiki, otomatis perbarui status pengajuan ke 'perlu_perbaikan'
        // sehingga pemohon langsung dapat mengunggah perbaikan dari halaman cek status
        if ($request->status === 'perlu_diperbaiki') {
            $catatanPublik = $request->catatan ?: "Dokumen {$document->jenis_dokumen} memerlukan perbaikan. Silakan unggah ulang berkas yang sesuai.";
            $oldStatus = $application->status;
            
            $application->update([
                'status' => 'perlu_perbaikan',
                'catatan_publik' => $catatanPublik,
                'diperiksa_oleh' => Auth::id(),
            ]);

            StatusHistory::create([
                'application_id' => $application->id,
                'dari_status' => $oldStatus,
                'ke_status' => 'perlu_perbaikan',
                'user_id' => Auth::id(),
                'aktor' => 'staf',
                'catatan' => "Dokumen {$document->jenis_dokumen} ditandai perlu perbaikan: {$catatanPublik}",
            ]);

            // Kirim notifikasi WhatsApp otomatis ke pemohon terkait dokumen yang perlu diperbaiki
            $this->whatsApp->sendRepairRequested($application, $catatanPublik, $document->jenis_dokumen);
        }

        ActivityLogger::log(
            aksi: "verifikasi_dokumen_{$request->status}",
            subject: $document,
            deskripsi: "Dokumen {$document->jenis_dokumen} ditandai '{$request->status}' pada pengajuan {$application->nomor_pengajuan}"
        );

        return back()->with('success', "Status dokumen '{$document->jenis_dokumen}' berhasil diperbarui menjadi '{$request->status}'.");
    }

    /**
     * Admin requests repair from applicant with public instructions.
     */
    public function requestRepair(Request $request, Application $application): RedirectResponse
    {
        Gate::authorize('inspect', $application);

        $request->validate([
            'catatan_publik' => 'required|string|min:5|max:1000',
            'catatan_internal' => 'nullable|string|max:1000',
        ], [
            'catatan_publik.required' => 'Catatan publik untuk pemohon wajib diisi.',
            'catatan_publik.min' => 'Catatan publik minimal 5 karakter.',
        ]);

        $this->workflow->requestRepair(
            $application,
            Auth::user(),
            $request->catatan_publik,
            $request->catatan_internal
        );

        // Kirim notifikasi WhatsApp otomatis ke pemohon terkait instruksi perbaikan berkas
        $this->whatsApp->sendRepairRequested($application, $request->catatan_publik);

        return back()->with('success', 'Pengajuan berhasil ditandai "Perlu Perbaikan". Catatan telah dikirimkan ke halaman pelacakan dan WhatsApp pemohon.');
    }

    /**
     * Admin marks application as verified.
     */
    public function verify(Request $request, Application $application): RedirectResponse
    {
        Gate::authorize('verify', $application);

        // Check if there are any documents still needing repair
        $unresolvedDocs = $application->documents()
            ->whereIn('status', ['perlu_diperbaiki', 'menunggu'])
            ->count();

        if ($unresolvedDocs > 0) {
            return back()->with('error', "Masih terdapat {$unresolvedDocs} dokumen yang belum ditandai 'Lengkap'. Periksa kembali seluruh berkas.");
        }

        $this->workflow->verify($application, Auth::user(), $request->catatan_internal);

        return back()->with('success', 'Pengajuan berhasil diverifikasi lengkap. Silakan jadwalkan survei lapangan atau teruskan ke keputusan manajer.');
    }

    /**
     * Admin schedules field survey.
     */
    public function scheduleSurvey(Request $request, Application $application): RedirectResponse
    {
        Gate::authorize('inspect', $application);

        $request->validate([
            'petugas_id' => 'required|exists:users,id',
            'jadwal_survei' => 'required|date',
            'catatan' => 'nullable|string|max:500',
        ], [
            'petugas_id.required' => 'Petugas tim program wajib dipilih.',
            'jadwal_survei.required' => 'Jadwal survei wajib diisi.',
        ]);

        $officer = User::findOrFail($request->petugas_id);

        $this->workflow->scheduleSurvey(
            $application,
            $officer,
            $request->jadwal_survei,
            Auth::user(),
            $request->catatan
        );

        return back()->with('success', "Survei lapangan berhasil dijadwalkan kepada {$officer->name}.");
    }

    /**
     * Admin forwards verified application directly to decision without survey (survei_wajib == false).
     */
    public function forwardDecision(Request $request, Application $application): RedirectResponse
    {
        Gate::authorize('inspect', $application);

        $this->workflow->forwardToDecisionWithoutSurvey(
            $application,
            Auth::user(),
            $request->catatan_internal
        );

        return back()->with('success', 'Pengajuan berhasil diteruskan ke komite manajer untuk keputusan.');
    }

    /**
     * Admin assigns/updates implementation officer and schedule.
     */
    public function setupImplementation(Request $request, Application $application): RedirectResponse
    {
        Gate::authorize('inspect', $application);

        $request->validate([
            'petugas_id' => 'required|exists:users,id',
            'jadwal_pelaksanaan' => 'required|date',
            'nilai_rencana' => 'nullable|numeric|min:0',
            'catatan' => 'nullable|string|max:500',
        ], [
            'petugas_id.required' => 'Petugas pelaksanaan wajib dipilih.',
            'jadwal_pelaksanaan.required' => 'Jadwal pelaksanaan wajib diisi.',
        ]);

        $officer = User::findOrFail($request->petugas_id);

        $this->workflow->setupImplementation(
            $application,
            Auth::user(),
            $officer,
            $request->jadwal_pelaksanaan,
            $request->filled('nilai_rencana') ? (float) $request->nilai_rencana : null,
            $request->catatan
        );

        return back()->with('success', "Penugasan pelaksanaan berhasil diatur untuk petugas {$officer->name}.");
    }

    /**
     * Admin cancels application with mandatory reason.
     */
    public function cancel(Request $request, Application $application): RedirectResponse
    {
        Gate::authorize('cancel', $application);

        $request->validate([
            'alasan' => 'required|string|min:5|max:1000',
        ], [
            'alasan.required' => 'Alasan pembatalan wajib diisi.',
            'alasan.min' => 'Alasan pembatalan minimal 5 karakter.',
        ]);

        $this->workflow->cancel($application, Auth::user(), $request->alasan);

        return back()->with('success', "Pengajuan {$application->nomor_pengajuan} berhasil dibatalkan.");
    }
}
