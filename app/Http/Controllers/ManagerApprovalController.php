<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Approval;
use App\Services\ApplicationWorkflow;
use App\Services\WhatsAppNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ManagerApprovalController extends Controller
{
    public function __construct(
        protected ApplicationWorkflow $workflow,
        protected WhatsAppNotificationService $whatsApp
    ) {}

    /**
     * List applications waiting for Manager approval or recently decided.
     */
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status', 'menunggu_keputusan');

        $query = Application::with(['program', 'inspector', 'approval.manager', 'survey.officer', 'documents'])
            ->latest('updated_at');

        if ($statusFilter === 'menunggu_keputusan') {
            $query->whereIn('status', ['menunggu_keputusan', 'terverifikasi', 'disurvei']);
        } elseif ($statusFilter === 'disetujui') {
            $query->whereIn('status', ['disetujui', 'menunggu_jadwal', 'dilaksanakan', 'selesai']);
        } elseif ($statusFilter === 'ditolak') {
            $query->where('status', 'ditolak');
        }

        $applications = $query->paginate(7)->withQueryString();

        return view('manager.approvals.index', compact('applications', 'statusFilter'));
    }

    /**
     * Show application review page for manager approval.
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
        ]);

        return view('manager.approvals.show', compact('application'));
    }

    /**
     * Manager approves application.
     */
    public function approve(Request $request, Application $application): RedirectResponse
    {
        Gate::authorize('approve', $application);

        $isBeasiswa = $application->program && (
            $application->program->slug === 'beasiswa-anak-asuh' ||
            $application->program->kode === 'BAA' ||
            str_contains(strtolower($application->program->nama), 'anak asuh')
        );

        $isSinergiSponsorship = $application->program && (
            $application->program->slug === 'sinergi-sponsorship' ||
            $application->program->kode === 'SSP' ||
            str_contains(strtolower($application->program->nama), 'sponsorship') ||
            str_contains(strtolower($application->program->nama), 'sinergi')
        );

        $rules = [
            'alasan' => 'required|string|min:5|max:1000',
            'nilai_disetujui' => 'nullable|numeric|min:0',
        ];

        if ($isBeasiswa) {
            $rules['skema_bantuan'] = 'required|in:lanjutan,insidental';
        } elseif ($isSinergiSponsorship) {
            $rules['skema_bantuan'] = 'required|in:sponsorship,sinergi,fasilitas';
            if ($request->input('skema_bantuan') === 'sponsorship') {
                $rules['nilai_disetujui'] = 'required|numeric|min:1';
            }
        } else {
            $rules['skema_bantuan'] = 'nullable|string|max:50';
        }

        $request->validate($rules, [
            'alasan.required' => 'Alasan persetujuan wajib diisi.',
            'alasan.min' => 'Alasan persetujuan minimal 5 karakter.',
            'nilai_disetujui.required' => 'Nominal nilai bantuan sponsorship wajib diisi.',
            'nilai_disetujui.min' => 'Nominal nilai bantuan sponsorship harus lebih dari 0.',
            'nilai_disetujui.numeric' => 'Nilai bantuan disetujui harus berupa nominal angka.',
            'skema_bantuan.required' => $isBeasiswa 
                ? 'Pilih skema anak asuh (Lanjutan atau Insidental) untuk program beasiswa ini.'
                : ($isSinergiSponsorship ? 'Tentukan bentuk keputusan kerjasama/sponsorship (Sponsorship, Sinergi Kolaborasi, atau Dukungan Fasilitas).' : 'Pilihan skema bantuan wajib diisi.'),
            'skema_bantuan.in' => 'Pilihan bentuk skema bantuan tidak valid.',
        ]);

        $approvedApplication = $this->workflow->approve(
            $application,
            Auth::user(),
            $request->alasan,
            $request->filled('nilai_disetujui') ? (float) $request->nilai_disetujui : null,
            $request->input('skema_bantuan')
        );

        if ($approvedApplication->status === 'selesai') {
            $this->whatsApp->sendApplicationCompleted($approvedApplication, $request->alasan);
        }

        $successMessage = $approvedApplication->status === 'selesai'
            ? "Permohonan {$application->nomor_pengajuan} berhasil DISETUJUI dan dinyatakan SELESAI diproses."
            : "Permohonan {$application->nomor_pengajuan} berhasil DISETUJUI dan dialihkan ke tahap penjadwalan pelaksanaan.";

        return redirect()->route('manager.approvals.index', ['status' => 'disetujui'])
            ->with('success', $successMessage);
    }

    /**
     * Manager rejects application.
     */
    public function reject(Request $request, Application $application): RedirectResponse
    {
        Gate::authorize('reject', $application);

        $request->validate([
            'alasan' => 'required|string|min:5|max:1000',
        ], [
            'alasan.required' => 'Alasan penolakan permohonan wajib diisi.',
            'alasan.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $this->workflow->reject(
            $application,
            Auth::user(),
            $request->alasan
        );

        return redirect()->route('manager.approvals.index', ['status' => 'ditolak'])
            ->with('success', "Permohonan {$application->nomor_pengajuan} telah DITOLAK dengan alasan tercatat.");
    }

    /**
     * Manager cancels application with mandatory reason.
     */
    public function cancel(Request $request, Application $application): RedirectResponse
    {
        Gate::authorize('cancel', $application);

        $request->validate([
            'alasan' => 'required|string|min:5|max:1000',
        ], [
            'alasan.required' => 'Alasan pembatalan permohonan wajib diisi.',
            'alasan.min' => 'Alasan pembatalan minimal 5 karakter.',
        ]);

        $this->workflow->cancel($application, Auth::user(), $request->alasan);

        return redirect()->route('manager.approvals.index')
            ->with('success', "Permohonan {$application->nomor_pengajuan} berhasil dibatalkan.");
    }
}
