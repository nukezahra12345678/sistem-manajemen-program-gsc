<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\StatusHistory;
use App\Services\ActivityLogger;
use App\Services\ApplicationWorkflow;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PublicTrackingController extends Controller
{
    public function __construct(
        protected ApplicationWorkflow $workflow
    ) {}

    /**
     * Show search form for tracking application status.
     */
    public function index(): View
    {
        return view('public.tracking.index');
    }

    /**
     * Search application by NIK (Identity) OR Phone Number (or both), displaying applicant's history.
     */
    public function search(Request $request): View|RedirectResponse
    {
        // Backward compatibility for direct nomor_pengajuan API / test requests
        if ($request->filled('nomor_pengajuan') && ! $request->filled('nik')) {
            $request->validate([
                'nomor_pengajuan' => 'required|string',
                'no_hp' => 'required|string',
            ], [
                'nomor_pengajuan.required' => 'Nomor pengajuan wajib diisi.',
                'no_hp.required' => 'Nomor HP wajib diisi.',
            ]);

            $nomorPengajuan = strtoupper(trim($request->nomor_pengajuan));
            $normInputHp = $this->normalizePhone($request->no_hp);

            // Find application by nomor_pengajuan and matching sanitized no_hp
            $application = Application::with(['program', 'documents.requirement', 'statusHistories', 'approval'])
                ->where('nomor_pengajuan', $nomorPengajuan)
                ->first();

            if (! $application || $this->normalizePhone($application->no_hp) !== $normInputHp) {
                return back()->withInput()->with('error', 'Data pengajuan tidak ditemukan. Pastikan Nomor Pengajuan dan Nomor HP yang dimasukkan sudah sesuai saat pendaftaran.');
            }

            // Authorize session for private document access
            $request->session()->put('verified_tracking_application_id', $application->id);
            $request->session()->put('verified_tracking_application_ids', [$application->id]);

            return view('public.tracking.show', compact('application'));
        }

        $hasNik = $request->filled('nik');
        $hasHp = $request->filled('no_hp');

        if (! $hasNik && ! $hasHp) {
            return back()
                ->withInput()
                ->with('error', 'Silakan masukkan salah satu: NIK KTP (16 digit) atau Nomor Handphone / WhatsApp Anda.');
        }

        $rules = [];
        $messages = [];

        if ($hasNik) {
            $rules['nik'] = 'digits:16';
            $messages['nik.digits'] = 'NIK harus berjumlah 16 digit angka sesuai e-KTP.';
        }

        if ($hasHp) {
            $rules['no_hp'] = 'regex:/^[0-9+\-\s]{8,20}$/';
            $messages['no_hp.regex'] = 'Nomor Handphone / WhatsApp harus berupa angka yang valid (minimal 8 digit).';
        }

        $request->validate($rules, $messages);

        $nik = $hasNik ? preg_replace('/[^0-9]/', '', (string) $request->nik) : null;
        $normInputHp = $hasHp ? $this->normalizePhone($request->no_hp) : null;

        if ($hasNik && $hasHp) {
            $applications = Application::with(['program', 'documents.requirement', 'statusHistories', 'approval'])
                ->where('nik', $nik)
                ->latest('diajukan_at')
                ->get()
                ->filter(fn ($app) => $this->normalizePhone($app->no_hp) === $normInputHp)
                ->values();
            $notFoundMessage = 'Data pengajuan tidak ditemukan. Pastikan NIK dan Nomor HP yang dimasukkan sudah sesuai saat pendaftaran.';
        } elseif ($hasNik) {
            $applications = Application::with(['program', 'documents.requirement', 'statusHistories', 'approval'])
                ->where('nik', $nik)
                ->latest('diajukan_at')
                ->get();
            $notFoundMessage = 'Data pengajuan dengan NIK tersebut tidak ditemukan. Pastikan 16 digit NIK sudah sesuai saat pendaftaran.';
        } else {
            $applications = Application::with(['program', 'documents.requirement', 'statusHistories', 'approval'])
                ->whereNotNull('no_hp')
                ->latest('diajukan_at')
                ->get()
                ->filter(fn ($app) => $this->normalizePhone($app->no_hp) === $normInputHp)
                ->values();
            $notFoundMessage = 'Data pengajuan dengan Nomor Handphone / WhatsApp tersebut tidak ditemukan. Pastikan nomor sudah sesuai saat pendaftaran.';
        }

        if ($applications->isEmpty()) {
            return back()->withInput()->with('error', $notFoundMessage);
        }

        $applicant = $applications->first();

        // Authorize session for all matched applications
        $request->session()->put('verified_tracking_application_ids', $applications->pluck('id')->all());
        $request->session()->put('verified_tracking_application_id', $applicant->id);
        $request->session()->put('verified_tracking_nik', $applicant->nik);
        $request->session()->put('verified_tracking_phone', $applicant->no_hp);

        return view('public.tracking.history', compact('applications', 'applicant'));
    }

    /**
     * Show applicant history page based on active verified session.
     */
    public function history(Request $request): View|RedirectResponse
    {
        $ids = $request->session()->get('verified_tracking_application_ids', []);
        if (empty($ids)) {
            return redirect()->route('public.tracking.index')->with('error', 'Sesi pelacakan telah berakhir. Silakan masukkan NIK dan Nomor HP Anda kembali.');
        }

        $applications = Application::with(['program', 'documents.requirement', 'statusHistories', 'approval'])
            ->whereIn('id', $ids)
            ->latest('diajukan_at')
            ->get();

        if ($applications->isEmpty()) {
            return redirect()->route('public.tracking.index');
        }

        $applicant = $applications->first();

        return view('public.tracking.history', compact('applications', 'applicant'));
    }

    /**
     * Direct view of tracking page (e.g. after fresh submission or clicked from history list).
     */
    public function show(Request $request): View|RedirectResponse
    {
        $nomor = $request->query('nomor_pengajuan');
        $hp = $request->query('no_hp');

        if (! $nomor) {
            return redirect()->route('public.tracking.index');
        }

        $nomorPengajuan = strtoupper(trim($nomor));

        $application = Application::with(['program', 'documents.requirement', 'statusHistories', 'approval'])
            ->where('nomor_pengajuan', $nomorPengajuan)
            ->first();

        if (! $application) {
            return redirect()->route('public.tracking.index')->with('error', 'Pengajuan tidak ditemukan.');
        }

        $verifiedIds = $request->session()->get('verified_tracking_application_ids', []);
        $verifiedId = $request->session()->get('verified_tracking_application_id');
        if ($verifiedId) {
            $verifiedIds[] = (int) $verifiedId;
        }

        $isAuthorizedBySession = in_array((int) $application->id, $verifiedIds, true);

        if (! $isAuthorizedBySession) {
            if (! $hp) {
                return redirect()->route('public.tracking.index')->with('error', 'Silakan masukkan nomor HP Anda untuk melacak permohonan.');
            }

            if ($this->normalizePhone($application->no_hp) !== $this->normalizePhone($hp)) {
                return redirect()->route('public.tracking.index')->with('error', 'Nomor HP tidak cocok dengan data pendaftaran.');
            }

            $request->session()->put('verified_tracking_application_id', $application->id);
            $request->session()->put('verified_tracking_application_ids', [$application->id]);
        } else {
            $request->session()->put('verified_tracking_application_id', $application->id);
        }

        return view('public.tracking.show', compact('application'));
    }

    /**
     * Applicant re-uploads a document that was flagged as 'perlu_diperbaiki'.
     */
    public function reuploadDocument(Request $request, ApplicationDocument $document): RedirectResponse
    {
        $application = $document->application;

        // Security check: session must match
        $verifiedIds = $request->session()->get('verified_tracking_application_ids', []);
        $verifiedId = $request->session()->get('verified_tracking_application_id');
        if ($verifiedId) {
            $verifiedIds[] = (int) $verifiedId;
        }

        if (! in_array((int) $application->id, $verifiedIds, true)) {
            abort(403, 'Sesi pelacakan Anda tidak sah. Silakan cari ulang status permohonan.');
        }

        if ($document->status !== 'perlu_diperbaiki') {
            return back()->with('error', 'Dokumen ini tidak dalam status perlu perbaikan.');
        }

        if (in_array($application->status, ['selesai', 'dibatalkan'], true)) {
            return back()->with('error', 'Permohonan bantuan sudah ditutup sehingga berkas tidak dapat diperbarui.');
        }

        $request->validate([
            'file_dokumen' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'catatan_pemohon' => 'nullable|string|max:255',
        ], [
            'file_dokumen.required' => 'Pilih file dokumen pengganti.',
            'file_dokumen.mimes' => 'Format file harus berupa JPG, PNG, atau PDF.',
            'file_dokumen.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $file = $request->file('file_dokumen');

        // Delete old physical file if exists
        if (Storage::disk('local')->exists($document->file_path)) {
            Storage::disk('local')->delete($document->file_path);
        }

        $path = $file->store("private/documents/{$application->id}", 'local');

        $document->update([
            'file_path' => $path,
            'nama_asli' => $file->getClientOriginalName(),
            'mime_type' => $file->getClientMimeType() ?: 'application/octet-stream',
            'ukuran_kb' => (int) round($file->getSize() / 1024),
            'status' => 'menunggu', // Reset status to waiting inspection
            'catatan' => $request->catatan_pemohon ? "Catatan pemohon: {$request->catatan_pemohon}" : null,
            'diperiksa_oleh' => null,
            'diperiksa_at' => null,
        ]);

        // Audit log
        ActivityLogger::log(
            aksi: 'perbaikan_dokumen_diunggah',
            subject: $document,
            deskripsi: "Pemohon mengunggah ulang dokumen perbaikan: {$document->jenis_dokumen} pada {$application->nomor_pengajuan}"
        );

        // Check if there are still any other documents marked 'perlu_diperbaiki'
        $remainingRepairs = $application->documents()->where('status', 'perlu_diperbaiki')->count();

        if ($remainingRepairs === 0) {
            $application->update(['status' => 'diperiksa']);

            StatusHistory::create([
                'application_id' => $application->id,
                'dari_status' => 'perlu_perbaikan',
                'ke_status' => 'diperiksa',
                'aktor' => 'pemohon',
                'catatan' => $request->catatan_pemohon ? "Pemohon melengkapi berkas: {$request->catatan_pemohon}" : 'Pemohon telah mengunggah ulang seluruh dokumen perbaikan.',
            ]);

            return back()->with('success', 'Dokumen perbaikan berhasil diunggah. Seluruh berkas telah lengkap diunggah ulang dan kembali diproses oleh admin.');
        }

        return back()->with('success', "Dokumen {$document->jenis_dokumen} berhasil diperbarui. Silakan lengkapi sisa dokumen lain yang masih perlu perbaikan ({$remainingRepairs} berkas tersisa).");
    }

    /**
     * Normalize Indonesian phone numbers (strip spaces, symbols, leading +62/62 to 0).
     */
    protected function normalizePhone(?string $phone): string
    {
        $p = preg_replace('/[^0-9]/', '', (string) $phone);
        if (str_starts_with($p, '62')) {
            $p = '0' . substr($p, 2);
        }
        return $p;
    }
}
