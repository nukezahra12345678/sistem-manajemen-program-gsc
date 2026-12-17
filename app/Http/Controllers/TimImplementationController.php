<?php

namespace App\Http\Controllers;

use App\Models\Implementation;
use App\Models\ImplementationDocument;
use App\Services\ApplicationWorkflow;
use App\Services\WhatsAppNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TimImplementationController extends Controller
{
    public function __construct(
        protected ApplicationWorkflow $workflow,
        protected WhatsAppNotificationService $whatsApp
    ) {}

    /**
     * Display a listing of implementations assigned to the logged-in officer.
     */
    public function index(Request $request): View
    {
        $user = Auth::user();

        $query = Implementation::with(['application.program', 'officer'])
            ->orderByRaw("CASE
                WHEN status = 'menunggu_jadwal' THEN 1
                WHEN status IN ('berjalan', 'dilaksanakan') THEN 2
                WHEN status = 'selesai' THEN 3
                ELSE 4
            END ASC")
            ->latest('created_at')
            ->orderByDesc('id');

        // Isolation: if admin (officer), only see own implementations
        if ($user->isAdmin()) {
            $query->where('petugas_id', $user->id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $implementations = $query->paginate(7)->withQueryString();

        return view('tim.implementations.index', compact('implementations'));
    }

    /**
     * Show implementation details, evidence files, and report form.
     */
    public function show(Implementation $implementation): View
    {
        Gate::authorize('view', $implementation);

        $implementation->load([
            'application.program',
            'application.approval.manager',
            'documents.uploader',
            'officer',
        ]);

        return view('tim.implementations.show', compact('implementation'));
    }

    /**
     * Tim Program starts implementation.
     */
    public function start(Implementation $implementation): RedirectResponse
    {
        Gate::authorize('update', $implementation);

        $this->workflow->startImplementation($implementation, Auth::user());

        return back()->with('success', 'Pelaksanaan bantuan resmi dimulai. Status pengajuan kini menjadi "Dilaksanakan".');
    }

    /**
     * Upload an evidence document (foto_sebelum, foto_sesudah, tanda_terima, laporan, lainnya).
     */
    public function uploadDocument(Request $request, Implementation $implementation): RedirectResponse
    {
        Gate::authorize('update', $implementation);

        $request->validate([
            'jenis' => 'required|in:foto_sebelum,foto_sesudah,tanda_terima,laporan,lainnya',
            'file_dokumen' => 'required|file|max:10240',
            'keterangan' => 'nullable|string|max:255',
        ], [
            'jenis.required' => 'Jenis bukti dokumen wajib dipilih.',
            'file_dokumen.required' => 'File bukti dokumen wajib diunggah.',
            'file_dokumen.max' => 'Ukuran file dokumen maksimal 10MB.',
        ]);

        $path = $request->file('file_dokumen')->store("private/implementation_docs/{$implementation->id}", 'local');

        $this->workflow->addImplementationDocument(
            $implementation,
            Auth::user(),
            $request->jenis,
            $path,
            $request->keterangan
        );

        return back()->with('success', 'Dokumen bukti penyaluran berhasil diunggah.');
    }

    /**
     * Delete an uploaded evidence document.
     */
    public function deleteDocument(ImplementationDocument $document): RedirectResponse
    {
        $implementation = $document->implementation;
        Gate::authorize('update', $implementation);

        if (Storage::disk('local')->exists($document->file_path)) {
            Storage::disk('local')->delete($document->file_path);
        }

        $document->delete();

        return back()->with('success', 'Dokumen bukti berhasil dihapus.');
    }

    /**
     * Mark implementation as completed.
     */
    public function finish(Request $request, Implementation $implementation): RedirectResponse
    {
        Gate::authorize('update', $implementation);

        $request->validate([
            'laporan' => 'required|string|min:10|max:5000',
            'nilai_realisasi' => 'nullable|numeric|min:0',
        ], [
            'laporan.required' => 'Laporan pelaksanaan bantuan wajib diisi.',
            'laporan.min' => 'Laporan pelaksanaan minimal 10 karakter.',
        ]);

        try {
            $this->workflow->finishImplementation(
                $implementation,
                Auth::user(),
                $request->laporan,
                $request->filled('nilai_realisasi') ? (float) $request->nilai_realisasi : null
            );
        } catch (\InvalidArgumentException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        $implementation->loadMissing('application.program');
        if ($implementation->application) {
            $this->whatsApp->sendApplicationCompleted($implementation->application);
        }

        return redirect()->route('tim.implementations.show', $implementation->id)
            ->with('success', 'Pelaksanaan bantuan telah berhasil ditandai SELESAI. Pengajuan kini berstatus selesai.');
    }
}
