<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Approval;
use App\Models\Implementation;
use App\Models\ImplementationDocument;
use App\Models\StatusHistory;
use App\Models\Survey;
use App\Models\SurveyPhoto;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ApplicationWorkflow
{
    /**
     * Allowed status transitions map.
     */
    protected array $allowedTransitions = [
        'diajukan' => ['diperiksa', 'dibatalkan'],
        'diperiksa' => ['perlu_perbaikan', 'terverifikasi', 'dibatalkan'],
        'perlu_perbaikan' => ['perlu_perbaikan', 'diperiksa', 'terverifikasi', 'dibatalkan'],
        'terverifikasi' => ['disurvei', 'menunggu_keputusan', 'disetujui', 'ditolak', 'dibatalkan'],
        'disurvei' => ['menunggu_keputusan', 'disetujui', 'ditolak', 'dibatalkan'],
        'menunggu_keputusan' => ['disetujui', 'ditolak', 'dibatalkan'],
        'disetujui' => ['menunggu_jadwal', 'selesai', 'dibatalkan'],
        'ditolak' => [],
        'menunggu_jadwal' => ['dilaksanakan', 'dibatalkan'],
        'dilaksanakan' => ['selesai', 'dibatalkan'],
        'selesai' => [],
        'dibatalkan' => [],
    ];

    /**
     * Program layanan/kegiatan langsung yang selesai begitu disetujui Manajer (tanpa tahap jadwal pelaksanaan).
     */
    public function isDirectCompletionProgram(Application $application): bool
    {
        $application->loadMissing('program');

        return $application->program && (
            in_array($application->program->slug, ['rumah-singgah', 'rumah-sholeh'], true) ||
            in_array($application->program->kode, ['RSG', 'RSH'], true) ||
            str_contains(strtolower($application->program->nama), 'rumah singgah') ||
            str_contains(strtolower($application->program->nama), 'rumah sholeh')
        );
    }

    /**
     * Check if transition is valid based on status, program rules, and user role.
     */
    public function canTransition(
        Application $application,
        string $targetStatus,
        ?User $user = null,
        string $actor = 'staf'
    ): array {
        $currentStatus = $application->status;

        if ($currentStatus === $targetStatus) {
            return [false, "Status pengajuan sudah '{$targetStatus}'."];
        }

        $allowed = $this->allowedTransitions[$currentStatus] ?? [];
        if (! in_array($targetStatus, $allowed, true)) {
            return [false, "Transisi status dari '{$currentStatus}' ke '{$targetStatus}' tidak diizinkan."];
        }

        // Program survey requirement check
        if ($targetStatus === 'disurvei' && ! $application->program->survei_wajib) {
            return [false, "Program {$application->program->nama} tidak mewajibkan survei lapangan."];
        }

        // Survei wajib rule: cannot enter menunggu_keputusan without a completed survey
        if ($targetStatus === 'menunggu_keputusan' && $application->program->survei_wajib) {
            $hasCompletedSurvey = $application->surveys()->where('status', 'selesai')->exists();
            if (! $hasCompletedSurvey) {
                return [false, "Program {$application->program->nama} mewajibkan survei lapangan yang telah selesai sebelum pengajuan dapat diteruskan ke tahap menunggu keputusan."];
            }
        }

        // Cannot approve directly from disurvei if survey is not completed
        if ($currentStatus === 'disurvei' && $targetStatus === 'disetujui' && $application->program->survei_wajib) {
            $hasCompletedSurvey = $application->surveys()->where('status', 'selesai')->exists();
            if (! $hasCompletedSurvey) {
                return [false, "Program {$application->program->nama} mewajibkan survei lapangan yang telah selesai sebelum pengajuan dapat disetujui."];
            }
        }


        // Evidence check for bantuan programs before entering selesai (skip for direct-completion services like Rumah Singgah)
        if ($targetStatus === 'selesai' && $application->program->jenis !== 'kegiatan' && ! $this->isDirectCompletionProgram($application)) {
            $implementation = $application->implementation;
            if (! $implementation) {
                return [false, 'Pelaksanaan bantuan belum dibuat untuk pengajuan ini.'];
            }
            $hasFotoSesudah = $implementation->documents()->where('jenis', 'foto_sesudah')->exists();
            $hasTandaTerima = $implementation->documents()->where('jenis', 'tanda_terima')->exists();
            if (! $hasFotoSesudah || ! $hasTandaTerima) {
                return [false, 'Pelaksanaan bantuan tidak bisa diselesaikan sebelum terdapat minimal satu foto sesudah dan satu tanda terima.'];
            }
        }

        if ($actor === 'pemohon') {
            // Applicant can only move from perlu_perbaikan -> diperiksa or cancel before selesai
            if (! in_array($targetStatus, ['diperiksa', 'dibatalkan'], true)) {
                return [false, 'Pemohon hanya diizinkan melengkapi berkas atau membatalkan pengajuan.'];
            }

            return [true, ''];
        }

        if ($actor === 'staf' && $user) {
            // Role restrictions
            if ($targetStatus === 'diperiksa' || $targetStatus === 'perlu_perbaikan' || $targetStatus === 'terverifikasi') {
                if (! $user->isAdmin()) {
                    return [false, 'Hanya Administrator yang dapat memeriksa dan memverifikasi berkas pengajuan.'];
                }
            }

            if ($targetStatus === 'disurvei') {
                if (! $user->isAdmin()) {
                    return [false, 'Hanya Administrator yang dapat memproses tahap survei.'];
                }
            }

            if ($targetStatus === 'disetujui' || $targetStatus === 'ditolak') {
                if (! $user->isManajer()) {
                    return [false, 'HANYA Manajer yang memiliki hak untuk menyetujui atau menolak permohonan bantuan.'];
                }

                // Segregation of duties: Manajer cannot be the user who examined/verified the application
                if ($application->diperiksa_oleh && $application->diperiksa_oleh === $user->id) {
                    return [false, 'Pemisahan tugas (Segregation of Duties): Pengguna yang sama dilarang memeriksa berkas sekaligus mengambil keputusan persetujuan.'];
                }
            }

            if ($targetStatus === 'dilaksanakan' || $targetStatus === 'selesai') {
                $isManagerDirectCompletion = $targetStatus === 'selesai'
                    && $currentStatus === 'disetujui'
                    && $this->isDirectCompletionProgram($application)
                    && $user->isManajer();

                if (! $user->isAdmin() && ! $isManagerDirectCompletion) {
                    return [false, 'Hanya Administrator yang dapat melaksanakan penyaluran bantuan.'];
                }
            }

            if ($targetStatus === 'dibatalkan') {
                if (! $user->isAdmin() && ! $user->isManajer()) {
                    return [false, 'Hanya Administrator atau Manajer yang berwenang membatalkan pengajuan.'];
                }
            }
        }

        return [true, ''];
    }

    /**
     * Execute status transition atomically, recording history and activity log.
     */
    public function transition(
        Application $application,
        string $targetStatus,
        array $params = [],
        ?User $user = null,
        string $actor = 'staf'
    ): Application {
        [$can, $reason] = $this->canTransition($application, $targetStatus, $user, $actor);
        if (! $can) {
            throw new InvalidArgumentException($reason);
        }

        return DB::transaction(function () use ($application, $targetStatus, $params, $user, $actor) {
            $oldStatus = $application->status;
            $oldData = ['status' => $oldStatus];

            $application->status = $targetStatus;

            if ($targetStatus === 'selesai' && ! $application->tanggal_selesai) {
                $application->tanggal_selesai = now()->toDateString();
            }

            if (isset($params['catatan_publik'])) {
                $application->catatan_publik = $params['catatan_publik'];
            }
            if (isset($params['catatan_internal'])) {
                $application->catatan_internal = $params['catatan_internal'];
            }
            if (isset($params['diperiksa_oleh'])) {
                $application->diperiksa_oleh = $params['diperiksa_oleh'];
            }

            $application->save();

            // Record status history (immutable)
            StatusHistory::create([
                'application_id' => $application->id,
                'dari_status' => $oldStatus,
                'ke_status' => $targetStatus,
                'aktor' => $actor,
                'user_id' => $user?->id,
                'catatan' => $params['catatan_history'] ?? $params['catatan_publik'] ?? $params['catatan_internal'] ?? "Status berubah menjadi {$targetStatus}",
                'created_at' => now(),
            ]);

            // Audit log
            ActivityLogger::log(
                aksi: "transisi_status_{$targetStatus}",
                subject: $application,
                deskripsi: "Perubahan status pengajuan {$application->nomor_pengajuan} dari {$oldStatus} ke {$targetStatus}",
                dataLama: $oldData,
                dataBaru: ['status' => $targetStatus, 'catatan' => $params['catatan_history'] ?? null],
                user: $user
            );

            return $application;
        });
    }

    /**
     * Admin starts inspecting an application.
     */
    public function startInspection(Application $application, User $user, ?string $notes = null): Application
    {
        return $this->transition($application, 'diperiksa', [
            'diperiksa_oleh' => $user->id,
            'catatan_internal' => $notes,
            'catatan_history' => 'Pemeriksaan berkas dimulai oleh staf.',
        ], $user, 'staf');
    }

    /**
     * Admin requests repair for incomplete/invalid documents.
     */
    public function requestRepair(Application $application, User $user, string $publicNotes, ?string $internalNotes = null): Application
    {
        if ($application->status === 'perlu_perbaikan') {
            $application->update([
                'catatan_publik' => $publicNotes,
                'catatan_internal' => $internalNotes ?? $application->catatan_internal,
                'diperiksa_oleh' => $user->id,
            ]);

            StatusHistory::create([
                'application_id' => $application->id,
                'dari_status' => 'perlu_perbaikan',
                'ke_status' => 'perlu_perbaikan',
                'user_id' => $user->id,
                'aktor' => 'staf',
                'catatan' => "Pembaruan instruksi perbaikan: {$publicNotes}",
            ]);

            return $application;
        }

        return $this->transition($application, 'perlu_perbaikan', [
            'catatan_publik' => $publicNotes,
            'catatan_internal' => $internalNotes ?? $application->catatan_internal,
            'catatan_history' => "Permintaan perbaikan berkas: {$publicNotes}",
            'diperiksa_oleh' => $user->id,
        ], $user, 'staf');
    }

    /**
     * Applicant completes repair / re-upload.
     */
    public function submitRepair(Application $application, ?string $applicantNotes = null): Application
    {
        return $this->transition($application, 'diperiksa', [
            'catatan_history' => $applicantNotes ? "Pemohon melengkapi berkas: {$applicantNotes}" : 'Pemohon telah mengunggah ulang dokumen perbaikan.',
        ], null, 'pemohon');
    }

    /**
     * Admin marks application as verified.
     */
    public function verify(Application $application, User $user, ?string $notes = null): Application
    {
        return $this->transition($application, 'terverifikasi', [
            'diperiksa_oleh' => $user->id,
            'catatan_internal' => $notes ?? $application->catatan_internal,
            'catatan_history' => 'Seluruh data dan berkas persyaratan telah diverifikasi lengkap.',
        ], $user, 'staf');
    }

    /**
     * Admin schedules field survey.
     */
    public function scheduleSurvey(
        Application $application,
        User $officer,
        string $jadwalSurvei,
        User $admin,
        ?string $catatan = null
    ): Survey {
        if (! $admin->isAdmin()) {
            throw new InvalidArgumentException('Hanya Admin yang dapat menjadwalkan survei.');
        }

        if (! $officer->isAdmin()) {
            throw new InvalidArgumentException('Petugas yang dipilih harus merupakan Administrator.');
        }

        if ($application->status !== 'terverifikasi') {
            throw new InvalidArgumentException("Penjadwalan survei hanya dapat dilakukan dari status terverifikasi (status saat ini: {$application->status}).");
        }

        return DB::transaction(function () use ($application, $officer, $jadwalSurvei, $admin, $catatan) {
            $survey = Survey::create([
                'application_id' => $application->id,
                'petugas_id' => $officer->id,
                'jadwal_survei' => $jadwalSurvei,
                'status' => 'dijadwalkan',
                'catatan' => $catatan,
            ]);

            // Transition application to disurvei
            $this->transition($application, 'disurvei', [
                'catatan_history' => 'Survei lapangan dijadwalkan pada ' . date('d/m/Y H:i', strtotime($jadwalSurvei)) . " dengan petugas {$officer->name}.",
            ], $admin, 'staf');

            ActivityLogger::log(
                aksi: 'jadwalkan_survei',
                subject: $survey,
                deskripsi: "Penjadwalan survei lapangan untuk pengajuan {$application->nomor_pengajuan} kepada {$officer->name}",
                dataBaru: $survey->toArray(),
                user: $admin
            );

            return $survey;
        });
    }

    /**
     * Admin forwards verified application directly to decision without survey (only when survei_wajib is false).
     */
    public function forwardToDecisionWithoutSurvey(
        Application $application,
        User $admin,
        ?string $catatan = null
    ): Application {
        if ($application->program->survei_wajib) {
            throw new InvalidArgumentException("Program {$application->program->nama} mewajibkan survei lapangan sebelum dapat diajukan ke komite keputusan.");
        }

        return $this->transition($application, 'menunggu_keputusan', [
            'catatan_internal' => $catatan ?? $application->catatan_internal,
            'catatan_history' => 'Pengajuan terverifikasi diteruskan langsung ke komite manajer untuk keputusan (tanpa survei lapangan).',
        ], $admin, 'staf');
    }

    /**
     * Officer completes field survey with observations, recommendation, score, notes, and photos.
     */
    public function completeSurvey(
        Survey $survey,
        User $officer,
        array $data,
        array $photos = []
    ): Survey {
        if ($survey->status !== 'dijadwalkan') {
            throw new InvalidArgumentException('Survei ini sudah tidak dalam status dijadwalkan.');
        }

        if ($survey->petugas_id !== $officer->id) {
            throw new InvalidArgumentException('Petugas hanya dapat mengisi survei yang ditugaskan kepadanya.');
        }

        if (! in_array($data['rekomendasi'] ?? '', ['layak', 'tidak_layak', 'perlu_pertimbangan'], true)) {
            throw new InvalidArgumentException('Rekomendasi survei harus bernilai layak, tidak_layak, atau perlu_pertimbangan.');
        }

        $skor = (int) ($data['skor_kelayakan'] ?? 0);
        if ($skor < 1 || $skor > 100) {
            throw new InvalidArgumentException('Skor kelayakan harus bernilai antara 1 hingga 100.');
        }

        return DB::transaction(function () use ($survey, $officer, $data, $photos, $skor) {
            $survey->update([
                'tanggal_survei' => $data['tanggal_survei'] ?? now()->toDateString(),
                'hasil' => $data['hasil'],
                'rekomendasi' => $data['rekomendasi'],
                'skor_kelayakan' => $skor,
                'catatan' => $data['catatan'] ?? null,
                'status' => 'selesai',
            ]);

            foreach ($photos as $photoData) {
                SurveyPhoto::create([
                    'survey_id' => $survey->id,
                    'file_path' => $photoData['file_path'],
                    'keterangan' => $photoData['keterangan'] ?? null,
                ]);
            }

            ActivityLogger::log(
                aksi: 'survei_selesai',
                subject: $survey,
                deskripsi: "Hasil survei lapangan diinput oleh {$officer->name} dengan rekomendasi {$survey->rekomendasi} (skor {$survey->skor_kelayakan})",
                dataBaru: $survey->toArray(),
                user: $officer
            );

            // Automatically transition application to menunggu_keputusan
            $this->transition($survey->application, 'menunggu_keputusan', [
                'catatan_history' => "Survei lapangan selesai dilakukan oleh {$officer->name}. Rekomendasi: {$survey->rekomendasi} (Skor: {$survey->skor_kelayakan}). Siap diputuskan manajer.",
            ], $officer, 'staf');

            return $survey;
        });
    }

    /**
     * Manager approves application.
     */
    public function approve(
        Application $application,
        User $manager,
        string $alasan,
        ?float $nilaiDisetujui = null,
        ?string $skemaBantuan = null
    ): Application {
        if (! $manager->isManajer()) {
            throw new InvalidArgumentException('Hanya Manajer yang berwenang menyetujui permohonan.');
        }

        if (empty(trim($alasan))) {
            throw new InvalidArgumentException('Alasan persetujuan wajib diisi.');
        }

        $isDirectCompletion = $this->isDirectCompletionProgram($application);

        return DB::transaction(function () use ($application, $manager, $alasan, $nilaiDisetujui, $skemaBantuan, $isDirectCompletion) {
            Approval::create([
                'application_id' => $application->id,
                'manajer_id' => $manager->id,
                'keputusan' => 'disetujui',
                'skema_bantuan' => $skemaBantuan,
                'alasan' => $alasan,
                'nilai_disetujui' => $isDirectCompletion ? null : $nilaiDisetujui,
                'decided_at' => now(),
            ]);

            $skemaLabel = match ($skemaBantuan) {
                'lanjutan' => 'Anak Asuh Lanjutan',
                'insidental' => 'Anak Asuh Insidental',
                'sponsorship' => 'Sponsorship (Dukungan Dana)',
                'sinergi' => 'Sinergi Kolaborasi Program',
                'fasilitas' => 'Dukungan Fasilitas / Non-Dana',
                default => $skemaBantuan,
            };

            $skemaNote = $skemaBantuan ? " [Bentuk Kerjasama/Skema: {$skemaLabel}]" : '';

            if ($isDirectCompletion) {
                $programNama = $application->program?->nama ?? 'Layanan';

                $this->transition($application, 'disetujui', [
                    'catatan_publik' => "Pengajuan {$programNama} disetujui. {$alasan}",
                    'catatan_history' => "Disetujui oleh Manajer: {$alasan}",
                ], $manager, 'staf');

                return $this->transition($application, 'selesai', [
                    'catatan_publik' => "Permohonan {$programNama} telah disetujui dan selesai diproses. {$alasan}",
                    'catatan_history' => "Permohonan {$programNama} selesai diproses setelah persetujuan Manajer (tanpa tahap penjadwalan pelaksanaan).",
                ], $manager, 'staf');
            }

            // Auto initialize implementation record for programs that require execution stage
            Implementation::updateOrCreate(
                ['application_id' => $application->id],
                [
                    'status' => 'menunggu_jadwal',
                    'nilai_rencana' => $nilaiDisetujui,
                ]
            );

            // Move to disetujui then automatically to menunggu_jadwal for execution
            $this->transition($application, 'disetujui', [
                'catatan_publik' => "Pengajuan disetujui." . ($skemaBantuan ? " ({$skemaLabel})." : '') . " {$alasan}",
                'catatan_history' => "Disetujui oleh Manajer: {$alasan}" . $skemaNote . ($nilaiDisetujui ? ' (Nilai: Rp ' . number_format($nilaiDisetujui, 0, ',', '.') . ')' : ''),
            ], $manager, 'staf');

            return $this->transition($application, 'menunggu_jadwal', [
                'catatan_history' => 'Bantuan siap dijadwalkan untuk pelaksanaan.',
            ], $manager, 'staf');
        });
    }

    /**
     * Manager rejects application.
     */
    public function reject(
        Application $application,
        User $manager,
        string $alasan
    ): Application {
        if (! $manager->isManajer()) {
            throw new InvalidArgumentException('Hanya Manajer yang berwenang menolak permohonan.');
        }

        if (empty(trim($alasan))) {
            throw new InvalidArgumentException('Alasan penolakan wajib diisi.');
        }

        return DB::transaction(function () use ($application, $manager, $alasan) {
            // Cancel active surveys if any
            foreach ($application->surveys()->where('status', 'dijadwalkan')->get() as $activeSurvey) {
                $activeSurvey->update([
                    'status' => 'dibatalkan',
                    'catatan' => trim(($activeSurvey->catatan ?? '') . " [Dibatalkan karena permohonan ditolak: {$alasan}]"),
                ]);
            }

            Approval::create([
                'application_id' => $application->id,
                'manajer_id' => $manager->id,
                'keputusan' => 'ditolak',
                'alasan' => $alasan,
                'nilai_disetujui' => null,
                'decided_at' => now(),
            ]);

            return $this->transition($application, 'ditolak', [
                'catatan_publik' => "Pengajuan tidak dapat disetujui. Alasan: {$alasan}",
                'catatan_history' => "Ditolak oleh Manajer: {$alasan}",
            ], $manager, 'staf');
        });
    }

    /**
     * Admin configures or updates implementation schedule, officer, and plan value.
     */
    public function setupImplementation(
        Application $application,
        User $admin,
        User $officer,
        string $jadwal,
        ?float $nilaiRencana = null,
        ?string $catatan = null
    ): Implementation {
        if (! $admin->isAdmin()) {
            throw new InvalidArgumentException('Hanya Admin yang berwenang mengatur pelaksanaan bantuan.');
        }

        if (! $officer->isAdmin()) {
            throw new InvalidArgumentException('Petugas pelaksanaan harus memiliki peran Administrator.');
        }

        return DB::transaction(function () use ($application, $admin, $officer, $jadwal, $nilaiRencana, $catatan) {
            $implementation = Implementation::updateOrCreate(
                ['application_id' => $application->id],
                [
                    'petugas_id' => $officer->id,
                    'jadwal_pelaksanaan' => $jadwal,
                    'nilai_rencana' => $nilaiRencana ?? $application->approval?->nilai_disetujui,
                    'catatan' => $catatan,
                    'status' => 'menunggu_jadwal',
                ]
            );

            ActivityLogger::log(
                aksi: 'atur_pelaksanaan',
                subject: $implementation,
                deskripsi: "Jadwal dan petugas pelaksanaan ditentukan untuk pengajuan {$application->nomor_pengajuan} ({$officer->name})",
                dataBaru: $implementation->toArray(),
                user: $admin
            );

            return $implementation;
        });
    }

    /**
     * Tim Program starts implementation.
     */
    public function startImplementation(
        Implementation $implementation,
        User $officer
    ): Implementation {
        if ($implementation->petugas_id !== $officer->id) {
            throw new InvalidArgumentException('Petugas hanya dapat memulai pelaksanaan yang ditugaskan kepadanya.');
        }

        if ($implementation->status !== 'menunggu_jadwal') {
            throw new InvalidArgumentException('Pelaksanaan sudah dimulai atau tidak dalam status menunggu jadwal.');
        }

        return DB::transaction(function () use ($implementation, $officer) {
            $implementation->update([
                'status' => 'dilaksanakan',
                'tanggal_mulai' => now()->toDateString(),
            ]);

            $this->transition($implementation->application, 'dilaksanakan', [
                'catatan_history' => "Pelaksanaan bantuan dimulai oleh {$officer->name}.",
            ], $officer, 'staf');

            ActivityLogger::log(
                aksi: 'mulai_pelaksanaan',
                subject: $implementation,
                deskripsi: "Pelaksanaan bantuan pengajuan {$implementation->application->nomor_pengajuan} dimulai oleh {$officer->name}",
                dataBaru: $implementation->toArray(),
                user: $officer
            );

            return $implementation;
        });
    }

    /**
     * Add an evidence document to an implementation.
     */
    public function addImplementationDocument(
        Implementation $implementation,
        User $officer,
        string $jenis,
        string $filePath,
        ?string $keterangan = null
    ): ImplementationDocument {
        if ($implementation->petugas_id !== $officer->id) {
            throw new InvalidArgumentException('Petugas hanya dapat mengunggah bukti pada pelaksanaan yang ditugaskan kepadanya.');
        }

        $validTypes = ['foto_sebelum', 'foto_sesudah', 'tanda_terima', 'laporan', 'lainnya'];
        if (! in_array($jenis, $validTypes, true)) {
            throw new InvalidArgumentException("Jenis dokumen '{$jenis}' tidak valid.");
        }

        return ImplementationDocument::create([
            'implementation_id' => $implementation->id,
            'jenis' => $jenis,
            'file_path' => $filePath,
            'keterangan' => $keterangan,
            'diunggah_oleh' => $officer->id,
        ]);
    }

    /**
     * Finish implementation with validation for evidence documents.
     */
    public function finishImplementation(
        Implementation $implementation,
        User $officer,
        ?string $laporan = null,
        ?float $nilaiRealisasi = null
    ): Implementation {
        if ($implementation->petugas_id !== $officer->id) {
            throw new InvalidArgumentException('Petugas hanya dapat menyelesaikan pelaksanaan yang ditugaskan kepadanya.');
        }

        if ($implementation->status !== 'dilaksanakan') {
            throw new InvalidArgumentException('Pelaksanaan harus berstatus sedang dilaksanakan untuk dapat diselesaikan.');
        }

        $program = $implementation->application->program;
        if ($program->jenis !== 'kegiatan') {
            $hasFotoSesudah = $implementation->documents()->where('jenis', 'foto_sesudah')->exists();
            $hasTandaTerima = $implementation->documents()->where('jenis', 'tanda_terima')->exists();

            if (! $hasFotoSesudah || ! $hasTandaTerima) {
                throw new InvalidArgumentException('Pelaksanaan tidak bisa ditandai selesai jika belum ada minimal satu foto sesudah dan satu tanda terima.');
            }
        }

        return DB::transaction(function () use ($implementation, $officer, $laporan, $nilaiRealisasi) {
            $implementation->update([
                'status' => 'selesai',
                'tanggal_selesai' => now()->toDateString(),
                'laporan' => $laporan ?? $implementation->laporan,
                'nilai_realisasi' => $nilaiRealisasi ?? $implementation->nilai_realisasi,
            ]);

            $application = $implementation->application;
            $application->tanggal_selesai = now()->toDateString();
            $application->save();

            $this->transition($application, 'selesai', [
                'catatan_publik' => 'Penyaluran bantuan telah selesai dilaksanakan.',
                'catatan_history' => "Pelaksanaan telah selesai dilaksanakan oleh {$officer->name} pada " . now()->format('d/m/Y') . '.',
            ], $officer, 'staf');

            ActivityLogger::log(
                aksi: 'selesaikan_pelaksanaan',
                subject: $implementation,
                deskripsi: "Pelaksanaan bantuan pengajuan {$application->nomor_pengajuan} selesai ditunaikan",
                dataBaru: $implementation->toArray(),
                user: $officer
            );

            return $implementation;
        });
    }

    /**
     * Cancel application with mandatory reason.
     */
    public function cancel(
        Application $application,
        User $user,
        string $alasan,
        string $actor = 'staf'
    ): Application {
        if (empty(trim($alasan))) {
            throw new InvalidArgumentException('Alasan pembatalan wajib diisi.');
        }

        return DB::transaction(function () use ($application, $user, $alasan, $actor) {
            // Cancel active surveys
            foreach ($application->surveys()->where('status', 'dijadwalkan')->get() as $activeSurvey) {
                $activeSurvey->update([
                    'status' => 'dibatalkan',
                    'catatan' => trim(($activeSurvey->catatan ?? '') . " [Dibatalkan: {$alasan}]"),
                ]);
            }

            // Cancel active implementation
            if ($application->implementation && in_array($application->implementation->status, ['menunggu_jadwal', 'dilaksanakan'], true)) {
                $application->implementation->update([
                    'status' => 'dibatalkan',
                    'catatan' => trim(($application->implementation->catatan ?? '') . " [Dibatalkan: {$alasan}]"),
                ]);
            }

            return $this->transition($application, 'dibatalkan', [
                'catatan_publik' => "Pengajuan dibatalkan: {$alasan}",
                'catatan_history' => "Dibatalkan oleh {$user->name}: {$alasan}",
            ], $user, $actor);
        });
    }
}
