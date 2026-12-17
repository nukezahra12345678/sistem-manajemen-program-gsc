<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\Program;
use App\Models\StatusHistory;
use App\Services\ActivityLogger;
use App\Services\ApplicationNumberGenerator;
use App\Services\DuplicateDetectionService;
use App\Services\WhatsAppNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PublicProgramController extends Controller
{
    public function __construct(
        protected ApplicationNumberGenerator $numberGenerator,
        protected DuplicateDetectionService $duplicateDetector,
        protected WhatsAppNotificationService $whatsApp
    ) {}

    /**
     * Show the main public landing page.
     */
    public function home(): View
    {
        $featuredPrograms = Program::where('status_buka', true)
            ->withCount(['requirements', 'formFields'])
            ->orderBy('urutan')
            ->take(3)
            ->get();

        return view('public.home', compact('featuredPrograms'));
    }

    /**
     * Redirect standalone about route to unified landing page section.
     */
    public function about(): RedirectResponse
    {
        return redirect()->to(route('home') . '#tentang');
    }

    /**
     * Show dedicated How to Apply (Alur & Tata Cara Pengajuan) guide page.
     */
    public function howToApply(): View
    {
        return view('public.how-to-apply');
    }

    /**
     * Show public catalog of assistance programs with search & category filters.
     */
    public function index(Request $request): View
    {
        $query = Program::where('status_buka', true)
            ->withCount(['requirements', 'formFields'])
            ->orderBy('urutan');

        if ($request->filled('q')) {
            $keyword = trim($request->q);
            $query->where(function ($sub) use ($keyword) {
                $sub->where('nama', 'like', "%{$keyword}%")
                    ->orWhere('deskripsi', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('kategori') && in_array($request->kategori, ['bantuan', 'kegiatan'])) {
            $query->where('jenis', $request->kategori);
        }

        $programs = $query->get();

        return view('public.programs.index', compact('programs'));
    }

    /**
     * Show rich detail page for a specific program.
     */
    public function show(Program $program): View
    {
        $program->load(['requirements', 'formFields']);

        $otherPrograms = Program::where('status_buka', true)
            ->where('id', '!=', $program->id)
            ->orderBy('urutan')
            ->take(3)
            ->get();

        return view('public.programs.show', compact('program', 'otherPrograms'));
    }

    /**
     * Show program application form with dynamic fields & requirements.
     */
    public function apply(Program $program): View|RedirectResponse
    {
        if (! $program->isOpen()) {
            return redirect()->route('public.programs.show', $program->slug)
                ->with('error', $program->getStatusMessage());
        }

        $program->load(['requirements', 'formFields']);

        return view('public.programs.apply', compact('program'));
    }

    /**
     * Handle public application submission.
     */
    public function store(Request $request, Program $program): RedirectResponse
    {
        if (! $program->isOpen()) {
            return back()->with('error', $program->getStatusMessage() ?? 'Program ini sedang ditutup atau di luar periode pendaftaran.');
        }

        $isSinergiSponsorship = $program->slug === 'sinergi-sponsorship' ||
            $program->kode === 'SSP' ||
            str_contains(strtolower($program->nama), 'sponsorship') ||
            str_contains(strtolower($program->nama), 'sinergi');

        // Base applicant validation rules
        $rules = [
            'nama_pemohon' => 'required|string|max:150',
            'nik' => 'required|digits:16',
            'no_kk' => 'nullable|digits:16',
            'no_hp' => 'required|string|min:9|max:20',
            'email' => 'nullable|email|max:150',
            'alamat' => $isSinergiSponsorship ? 'nullable|string|max:1000' : 'required|string|max:1000',
            'kelurahan' => 'nullable|string|max:100',
            'kecamatan' => 'nullable|string|max:100',
            'kota_kabupaten' => 'nullable|string|max:100',
        ];

        $customAttributes = [
            'nama_pemohon' => 'Nama Pemohon',
            'nik' => 'NIK Pemohon',
            'no_kk' => 'Nomor KK',
            'no_hp' => 'Nomor Handphone / WA',
            'alamat' => 'Alamat Lengkap',
            'kelurahan' => 'Kelurahan / Desa',
            'kecamatan' => 'Kecamatan',
            'kota_kabupaten' => 'Kota / Kabupaten',
        ];

        // Dynamic form fields validation
        $program->load(['formFields', 'requirements']);
        foreach ($program->formFields as $field) {
            $fieldKey = 'jawaban.' . $field->nama_field;
            $customAttributes[$fieldKey] = $field->label;
            $fieldRules = [];

            if ($field->wajib) {
                $fieldRules[] = 'required';
            } else {
                $fieldRules[] = 'nullable';
            }

            if ($field->tipe === 'number') {
                $fieldRules[] = 'numeric';
            } elseif ($field->tipe === 'date') {
                $fieldRules[] = 'date';
            } elseif ($field->tipe === 'select' || $field->tipe === 'radio') {
                $fieldRules[] = 'string';
            } elseif ($field->tipe === 'checkbox') {
                $fieldRules[] = 'array';
            } else {
                $fieldRules[] = 'string';
            }

            $rules[$fieldKey] = implode('|', $fieldRules);
        }

        // Dynamic requirements document upload validation
        foreach ($program->requirements as $req) {
            $docKey = 'dokumen.' . $req->id;
            $rules[$docKey] = ($req->wajib ? 'required' : 'nullable') . '|file|mimes:jpg,jpeg,png,pdf|max:5120';
            $customAttributes[$docKey] = $req->nama_dokumen;
        }

        $validated = $request->validate($rules, [
            'required' => ':attribute wajib diisi.',
            'numeric' => ':attribute harus berupa angka.',
            'nik.digits' => 'NIK harus berjumlah 16 digit angka.',
            'no_kk.digits' => 'Nomor Kartu Keluarga (KK) harus berjumlah 16 digit angka.',
            'dokumen.*.required' => ':attribute wajib diunggah.',
            'dokumen.*.mimes' => 'Format file dokumen harus berupa JPG, PNG, atau PDF.',
            'dokumen.*.max' => 'Ukuran file dokumen maksimal 5 MB.',
        ], $customAttributes);

        $alamatValue = $request->filled('alamat')
            ? $request->alamat
            : ($request->input('jawaban.lokasi_kegiatan') ?? $request->input('jawaban.nama_lembaga') ?? '-');

        // Duplicate check
        $dupCheck = $this->duplicateDetector->detect([
            'nik' => $request->nik,
            'no_kk' => $request->no_kk,
            'no_hp' => $request->no_hp,
            'alamat' => $alamatValue,
        ]);

        $application = DB::transaction(function () use ($program, $request, $dupCheck, $alamatValue) {
            $nomorPengajuan = $this->numberGenerator->generate($program);

            $application = Application::create([
                'nomor_pengajuan' => $nomorPengajuan,
                'program_id' => $program->id,
                'nama_pemohon' => $request->nama_pemohon,
                'nik' => $request->nik,
                'no_kk' => $request->no_kk,
                'no_hp' => $request->no_hp,
                'email' => $request->email,
                'alamat' => $alamatValue,
                'kelurahan' => $request->kelurahan,
                'kecamatan' => $request->kecamatan,
                'kota_kabupaten' => $request->kota_kabupaten,
                'jawaban_form' => $request->input('jawaban', []),
                'status' => 'diajukan',
                'ada_indikasi_duplikat' => $dupCheck['has_duplicate'],
                'keterangan_duplikat' => $dupCheck['notes'],
                'diajukan_at' => now(),
            ]);

            // Save uploaded documents to private storage
            if ($request->hasFile('dokumen')) {
                foreach ($request->file('dokumen') as $reqId => $file) {
                    if (! $file || ! $file->isValid()) {
                        continue;
                    }

                    $requirement = $program->requirements->firstWhere('id', $reqId);
                    $originalName = $file->getClientOriginalName();
                    $mime = $file->getClientMimeType() ?: 'application/octet-stream';
                    $sizeKb = (int) round($file->getSize() / 1024);

                    // Private storage path: private/documents/{app_id}/{uuid}.ext
                    $path = $file->store("private/documents/{$application->id}", 'local');

                    ApplicationDocument::create([
                        'application_id' => $application->id,
                        'requirement_id' => $requirement?->id,
                        'jenis_dokumen' => $requirement?->nama_dokumen ?? 'Dokumen Pendukung',
                        'file_path' => $path,
                        'nama_asli' => $originalName,
                        'mime_type' => $mime,
                        'ukuran_kb' => $sizeKb,
                        'status' => 'menunggu',
                    ]);
                }
            }

            // Record initial history
            StatusHistory::create([
                'application_id' => $application->id,
                'dari_status' => null,
                'ke_status' => 'diajukan',
                'aktor' => 'pemohon',
                'catatan' => 'Permohonan bantuan baru berhasil diajukan oleh pemohon.',
                'created_at' => now(),
            ]);

            // Audit log
            ActivityLogger::log(
                aksi: 'pengajuan_baru',
                subject: $application,
                deskripsi: "Pengajuan baru {$application->nomor_pengajuan} untuk program {$program->nama}",
                dataBaru: ['nomor_pengajuan' => $application->nomor_pengajuan, 'nama_pemohon' => $application->nama_pemohon]
            );

            // Store in session for immediate tracking access
            session()->put('verified_tracking_application_id', $application->id);

            return $application;
        });

        // Kirim notifikasi WhatsApp otomatis ucapan terima kasih ke pemohon
        $this->whatsApp->sendApplicationReceived($application);

        return redirect()->route('public.tracking.show', [
            'nomor_pengajuan' => $application->nomor_pengajuan,
            'no_hp' => $application->no_hp,
        ])->with('success', "Permohonan Anda berhasil dikirim dengan Nomor Pengajuan: {$application->nomor_pengajuan}. Simpan nomor pengajuan dan nomor HP ini untuk memeriksa status.");
    }
}
