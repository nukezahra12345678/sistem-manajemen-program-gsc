<?php

namespace App\Services;

use App\Models\Application;
use App\Models\Implementation;
use App\Models\ReviewFlag;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class MonitoringAlertService
{
    /**
     * Get all monitoring alerts categorized by rule.
     *
     * @return array<string, array{key: string, title: string, deskripsi: string, badge_color: string, count_active: int, count_total: int, items: Collection}>
     */
    public function getAllAlerts(?string $filterJenis = null, bool $onlyActive = false): array
    {
        $rules = [
            'duplikat' => $this->getDuplicateAlerts(),
            'tertahan_status' => $this->getStaleStatusAlerts(),
            'lewat_jadwal' => $this->getOverdueImplementationAlerts(),
            'realisasi_melebihi_rencana' => $this->getExcessRealizationAlerts(),
            'survei_tidak_layak' => $this->getUnfavorableSurveyApprovedAlerts(),
            'bantuan_ganda_12_bulan' => $this->getMultipleAssistanceAlerts(),
        ];

        if ($filterJenis && isset($rules[$filterJenis])) {
            return [$filterJenis => $rules[$filterJenis]];
        }

        return $rules;
    }

    /**
     * Get total active unreviewed alert count across all rules.
     */
    public function getActiveAlertsCount(): int
    {
        $all = $this->getAllAlerts();
        $total = 0;
        foreach ($all as $rule) {
            $total += $rule['count_active'];
        }

        return $total;
    }

    /**
     * 1. Pengajuan terindikasi duplikat.
     */
    protected function getDuplicateAlerts(): array
    {
        $apps = Application::with(['program', 'reviewFlags' => fn ($q) => $q->where('jenis', 'duplikat')->with('reviewer')])
            ->where('ada_indikasi_duplikat', true)
            ->latest('diajukan_at')
            ->get();

        $items = $apps->map(function (Application $app) {
            $flag = $app->reviewFlags->first();

            return [
                'application' => $app,
                'jenis' => 'duplikat',
                'judul' => 'Indikasi Duplikasi Data Pemohon',
                'alasan' => $app->keterangan_duplikat ?: 'NIK, No. KK, No. HP, atau Alamat terindikasi sama dengan berkas lain.',
                'is_reviewed' => $flag !== null,
                'review_flag' => $flag,
            ];
        });

        $activeCount = $items->where('is_reviewed', false)->count();

        return [
            'key' => 'duplikat',
            'title' => 'Indikasi Duplikasi',
            'deskripsi' => 'Pengajuan terindikasi memiliki kesamaan NIK, KK, No HP, atau Alamat dengan permohonan lain.',
            'badge_color' => 'bg-amber-100 text-amber-800 border-amber-300',
            'count_active' => $activeCount,
            'count_total' => $items->count(),
            'items' => $items,
        ];
    }

    /**
     * 2. Pengajuan yang tertahan di satu status lebih dari konfigurasi hari (default 7 hari).
     */
    protected function getStaleStatusAlerts(): array
    {
        $staleDays = config('monitoring.status_stale_days', 7);
        $thresholdDate = now()->subDays($staleDays);

        $apps = Application::with(['program', 'reviewFlags' => fn ($q) => $q->where('jenis', 'tertahan_status')->with('reviewer')])
            ->whereNotIn('status', ['selesai', 'ditolak', 'dibatalkan'])
            ->where('updated_at', '<=', $thresholdDate)
            ->oldest('updated_at')
            ->get();

        $items = $apps->map(function (Application $app) use ($staleDays) {
            $flag = $app->reviewFlags->first();
            $daysDiff = Carbon::parse($app->updated_at)->diffInDays(now());

            return [
                'application' => $app,
                'jenis' => 'tertahan_status',
                'judul' => "Tertahan di Status '{$app->status}' ({$daysDiff} Hari)",
                'alasan' => "Pengajuan tidak mengalami pembaruan status selama {$daysDiff} hari (ambang batas: {$staleDays} hari). Perlu perhatian agar berkas segera diproses.",
                'is_reviewed' => $flag !== null,
                'review_flag' => $flag,
            ];
        });

        $activeCount = $items->where('is_reviewed', false)->count();

        return [
            'key' => 'tertahan_status',
            'title' => "Tertahan di Status > {$staleDays} Hari",
            'deskripsi' => "Pengajuan aktif yang belum mengalami pembaruan lebih dari {$staleDays} hari.",
            'badge_color' => 'bg-purple-100 text-purple-800 border-purple-300',
            'count_active' => $activeCount,
            'count_total' => $items->count(),
            'items' => $items,
        ];
    }

    /**
     * 3. Pelaksanaan yang melewati jadwal_pelaksanaan tanpa selesai.
     */
    protected function getOverdueImplementationAlerts(): array
    {
        $impls = Implementation::with(['application.program', 'officer', 'application.reviewFlags' => fn ($q) => $q->where('jenis', 'lewat_jadwal')->with('reviewer')])
            ->where('status', '!=', 'selesai')
            ->whereNotNull('jadwal_pelaksanaan')
            ->whereDate('jadwal_pelaksanaan', '<', today())
            ->oldest('jadwal_pelaksanaan')
            ->get();

        $items = $impls->map(function (Implementation $impl) {
            $flag = $impl->application->reviewFlags->first();
            $jadwalStr = Carbon::parse($impl->jadwal_pelaksanaan)->format('d/m/Y');
            $daysOverdue = Carbon::parse($impl->jadwal_pelaksanaan)->diffInDays(now());

            return [
                'application' => $impl->application,
                'implementation' => $impl,
                'jenis' => 'lewat_jadwal',
                'judul' => "Jadwal Pelaksanaan Terlewat ({$daysOverdue} Hari)",
                'alasan' => "Jadwal penyaluran lapangan adalah {$jadwalStr}, namun pelaksanaan belum berstatus selesai (saat ini: {$impl->status}). Petugas: " . ($impl->officer->name ?? 'Belum ditentukan') . '.',
                'is_reviewed' => $flag !== null,
                'review_flag' => $flag,
            ];
        });

        $activeCount = $items->where('is_reviewed', false)->count();

        return [
            'key' => 'lewat_jadwal',
            'title' => 'Pelaksanaan Melewati Jadwal',
            'deskripsi' => 'Program bantuan yang tanggal jadwal penyalurannya telah lewat namun belum tuntas/selesai.',
            'badge_color' => 'bg-rose-100 text-rose-800 border-rose-300',
            'count_active' => $activeCount,
            'count_total' => $items->count(),
            'items' => $items,
        ];
    }

    /**
     * 4. Nilai realisasi lebih besar dari nilai rencana.
     */
    protected function getExcessRealizationAlerts(): array
    {
        $impls = Implementation::with(['application.program', 'officer', 'application.reviewFlags' => fn ($q) => $q->where('jenis', 'realisasi_melebihi_rencana')->with('reviewer')])
            ->whereNotNull('nilai_realisasi')
            ->whereNotNull('nilai_rencana')
            ->whereColumn('nilai_realisasi', '>', 'nilai_rencana')
            ->latest('updated_at')
            ->get();

        $items = $impls->map(function (Implementation $impl) {
            $flag = $impl->application->reviewFlags->first();
            $rencana = number_format($impl->nilai_rencana, 0, ',', '.');
            $realisasi = number_format($impl->nilai_realisasi, 0, ',', '.');
            $selisih = number_format($impl->nilai_realisasi - $impl->nilai_rencana, 0, ',', '.');

            return [
                'application' => $impl->application,
                'implementation' => $impl,
                'jenis' => 'realisasi_melebihi_rencana',
                'judul' => 'Realisasi Dana Melebihi Anggaran Rencana',
                'alasan' => "Nilai realisasi lapangan (Rp {$realisasi}) melebihi anggaran disetujui (Rp {$rencana}) dengan selisih lebih sebesar Rp {$selisih}.",
                'is_reviewed' => $flag !== null,
                'review_flag' => $flag,
            ];
        });

        $activeCount = $items->where('is_reviewed', false)->count();

        return [
            'key' => 'realisasi_melebihi_rencana',
            'title' => 'Realisasi > Nilai Rencana',
            'deskripsi' => 'Pengeluaran/penyerapan dana lapangan tercatat melampaui plafon yang telah disetujui manajer.',
            'badge_color' => 'bg-red-100 text-red-900 border-red-300',
            'count_active' => $activeCount,
            'count_total' => $items->count(),
            'items' => $items,
        ];
    }

    /**
     * 5. Pengajuan disetujui yang rekomendasi surveinya tidak layak.
     */
    protected function getUnfavorableSurveyApprovedAlerts(): array
    {
        $apps = Application::with(['program', 'survey.officer', 'approval.manager', 'reviewFlags' => fn ($q) => $q->where('jenis', 'survei_tidak_layak')->with('reviewer')])
            ->whereIn('status', ['disetujui', 'menunggu_jadwal', 'dilaksanakan', 'selesai'])
            ->whereHas('survey', fn ($q) => $q->where('rekomendasi', 'tidak_layak'))
            ->latest('diajukan_at')
            ->get();

        $items = $apps->map(function (Application $app) {
            $flag = $app->reviewFlags->first();
            $skor = $app->survey->skor_kelayakan ?? '-';

            return [
                'application' => $app,
                'jenis' => 'survei_tidak_layak',
                'judul' => 'Disetujui Meski Survei Tidak Layak',
                'alasan' => "Permohonan ini berstatus '{$app->status}' padahal hasil survei lapangan merekomendasikan 'tidak_layak' (skor: {$skor}/100). Harap pastikan ada pertimbangan khusus yang tercatat.",
                'is_reviewed' => $flag !== null,
                'review_flag' => $flag,
            ];
        });

        $activeCount = $items->where('is_reviewed', false)->count();

        return [
            'key' => 'survei_tidak_layak',
            'title' => 'Disetujui Padahal Tidak Layak',
            'deskripsi' => 'Pengajuan yang disetujui kendati tim lapangan memberikan rekomendasi hasil survei tidak layak.',
            'badge_color' => 'bg-orange-100 text-orange-900 border-orange-300',
            'count_active' => $activeCount,
            'count_total' => $items->count(),
            'items' => $items,
        ];
    }

    /**
     * 6. Penerima yang sama menerima bantuan lebih dari satu kali dalam 12 bulan.
     */
    protected function getMultipleAssistanceAlerts(): array
    {
        $oneYearAgo = now()->subMonths(12);

        // Find NIKs that have received assistance >= 2 times in the last 12 months
        $duplicateNiks = Application::whereIn('status', ['disetujui', 'menunggu_jadwal', 'dilaksanakan', 'selesai'])
            ->where('diajukan_at', '>=', $oneYearAgo)
            ->whereNotNull('nik')
            ->select('nik', DB::raw('count(*) as total'))
            ->groupBy('nik')
            ->having('total', '>', 1)
            ->pluck('nik');

        $apps = Application::with(['program', 'reviewFlags' => fn ($q) => $q->where('jenis', 'bantuan_ganda_12_bulan')->with('reviewer')])
            ->whereIn('nik', $duplicateNiks)
            ->whereIn('status', ['disetujui', 'menunggu_jadwal', 'dilaksanakan', 'selesai'])
            ->where('diajukan_at', '>=', $oneYearAgo)
            ->latest('diajukan_at')
            ->get();

        $items = $apps->map(function (Application $app) {
            $flag = $app->reviewFlags->first();

            return [
                'application' => $app,
                'jenis' => 'bantuan_ganda_12_bulan',
                'judul' => 'Menerima Bantuan > 1x dalam 12 Bulan',
                'alasan' => "Penerima dengan NIK {$app->nik} tercatat telah menerima persetujuan bantuan lebih dari satu kali dalam kurun waktu 12 bulan terakhir. Perlu ditinjau kesesuaian kuota mustahik.",
                'is_reviewed' => $flag !== null,
                'review_flag' => $flag,
            ];
        });

        $activeCount = $items->where('is_reviewed', false)->count();

        return [
            'key' => 'bantuan_ganda_12_bulan',
            'title' => 'Bantuan Ganda dalam 12 Bulan',
            'deskripsi' => 'Penerima manfaat dengan NIK yang sama disetujui menerima bantuan lebih dari 1 kali dalam 1 tahun.',
            'badge_color' => 'bg-blue-100 text-blue-900 border-blue-300',
            'count_active' => $activeCount,
            'count_total' => $items->count(),
            'items' => $items,
        ];
    }

    /**
     * Mark an alert as reviewed by the manager.
     */
    public function markAsReviewed(Application $application, string $jenis, User $manager, ?string $catatan = null): ReviewFlag
    {
        return ReviewFlag::updateOrCreate(
            [
                'application_id' => $application->id,
                'jenis' => $jenis,
            ],
            [
                'ditinjau_oleh' => $manager->id,
                'catatan' => $catatan,
                'ditinjau_at' => now(),
            ]
        );
    }
}
