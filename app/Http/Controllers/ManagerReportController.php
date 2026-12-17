<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Program;
use App\Services\ReportExportService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class ManagerReportController extends Controller
{
    public function __construct(
        protected ReportExportService $exportService
    ) {}

    /**
     * Display aggregated manager report page.
     */
    public function index(Request $request): View
    {
        $programs = Program::orderBy('urutan')->get();
        $reportData = $this->calculateReportData($request);

        return view('manager.reports.index', array_merge($reportData, [
            'programs' => $programs,
            'filters' => $this->getFilterData($request),
        ]));
    }

    /**
     * Export aggregated report to Native Excel (.xlsx).
     */
    public function exportExcel(Request $request): BinaryFileResponse
    {
        $reportData = $this->calculateReportData($request);
        $filterData = $this->getFilterData($request);

        if ($reportData['isByName']) {
            $headers = [
                'No',
                'Nomor Pengajuan',
                'Nama Pemohon / Mustahik',
                'Wilayah',
                'Tanggal Pengajuan',
                'Status',
                'Nilai Disetujui (Rp)',
                'Nilai Realisasi (Rp)',
            ];

            $rows = [];
            foreach ($reportData['detailRows'] as $idx => $item) {
                $rows[] = [
                    $idx + 1,
                    $item['nomor_pengajuan'],
                    $item['nama_pemohon'],
                    $item['wilayah'],
                    $item['tanggal'],
                    $item['status_label'],
                    $item['nilai_disetujui'],
                    $item['nilai_realisasi'],
                ];
            }

            $rows[] = [
                'TOTAL',
                '',
                count($reportData['detailRows']) . ' Pengajuan',
                '',
                '',
                '',
                $reportData['totals']['total_nilai_disetujui'],
                $reportData['totals']['total_nilai_realisasi'],
            ];

            $meta = [
                'title' => 'Rekapitulasi By Name — ' . $filterData['program_label'],
                'periode' => $filterData['periode_label'],
                'program' => $filterData['program_label'],
                'is_by_name' => true,
            ];
        } else {
            $headers = [
                'Nama Program Bantuan',
                'Total Pengajuan',
                'Sedang Diproses',
                'Disetujui',
                'Ditolak',
                'Selesai Dilaksanakan',
                'Total Nilai Disetujui (Rp)',
                'Total Nilai Realisasi (Rp)',
            ];

            $rows = [];
            foreach ($reportData['rows'] as $r) {
                $rows[] = [
                    $r['program_nama'],
                    $r['total_pengajuan'],
                    $r['total_diproses'],
                    $r['total_disetujui'],
                    $r['total_ditolak'],
                    $r['total_selesai'],
                    $r['total_nilai_disetujui'],
                    $r['total_nilai_realisasi'],
                ];
            }

            // Summary total row
            $rows[] = [
                'TOTAL KESELURUHAN',
                $reportData['totals']['total_pengajuan'],
                $reportData['totals']['total_diproses'],
                $reportData['totals']['total_disetujui'],
                $reportData['totals']['total_ditolak'],
                $reportData['totals']['total_selesai'],
                $reportData['totals']['total_nilai_disetujui'],
                $reportData['totals']['total_nilai_realisasi'],
            ];

            $meta = [
                'title' => 'Rekapitulasi Penyaluran Bantuan Program LAZ GSC',
                'periode' => $filterData['periode_label'],
                'program' => $filterData['program_label'],
                'is_by_name' => false,
            ];
        }

        $filePath = $this->exportService->generateExcel($headers, $rows, $meta);
        $fileName = 'Laporan_Penyaluran_GSC_' . date('Ymd_His') . '.xlsx';

        return response()->download($filePath, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Export aggregated report to PDF.
     */
    public function exportPdf(Request $request): Response
    {
        $reportData = $this->calculateReportData($request);
        $filterData = $this->getFilterData($request);

        if ($reportData['isByName']) {
            $headers = [
                'No',
                'No. Pengajuan',
                'Nama Pemohon / Mustahik',
                'Wilayah',
                'Tanggal',
                'Status',
                'Nilai Disetujui',
                'Nilai Realisasi',
            ];

            $rows = [];
            foreach ($reportData['detailRows'] as $idx => $item) {
                $rows[] = [
                    $idx + 1,
                    $item['nomor_pengajuan'],
                    $item['nama_pemohon'],
                    $item['wilayah'],
                    $item['tanggal'],
                    $item['status_label'],
                    $item['nilai_disetujui'],
                    $item['nilai_realisasi'],
                ];
            }

            $meta = [
                'title' => 'REKAPITULASI BY NAME — ' . strtoupper($filterData['program_label']),
                'periode' => $filterData['periode_label'],
                'program' => $filterData['program_label'],
                'is_by_name' => true,
            ];
        } else {
            $headers = [
                'Nama Program',
                'Pengajuan',
                'Diproses',
                'Disetujui',
                'Ditolak',
                'Selesai',
                'Nilai Disetujui',
                'Nilai Realisasi',
            ];

            $rows = [];
            foreach ($reportData['rows'] as $r) {
                $rows[] = [
                    $r['program_nama'],
                    $r['total_pengajuan'],
                    $r['total_diproses'],
                    $r['total_disetujui'],
                    $r['total_ditolak'],
                    $r['total_selesai'],
                    $r['total_nilai_disetujui'],
                    $r['total_nilai_realisasi'],
                ];
            }

            $meta = [
                'title' => 'REKAPITULASI PENYALURAN BANTUAN PROGRAM LAZ GSC',
                'periode' => $filterData['periode_label'],
                'program' => $filterData['program_label'],
                'is_by_name' => false,
            ];
        }

        $pdf = $this->exportService->generatePdf($headers, $rows, $meta, $reportData['totals']);
        $fileName = 'Laporan_Penyaluran_GSC_' . date('Ymd_His') . '.pdf';

        return $pdf->stream($fileName);
    }

    /**
     * Calculate aggregate report rows and totals based on request filters.
     */
    protected function calculateReportData(Request $request): array
    {
        $isByName = $request->filled('program_id');
        $programQuery = Program::orderBy('urutan');
        if ($isByName) {
            $programQuery->where('id', $request->program_id);
        }
        $programs = $programQuery->get();

        $rows = [];
        $detailRows = [];
        $totals = [
            'total_pengajuan' => 0,
            'total_diproses' => 0,
            'total_disetujui' => 0,
            'total_ditolak' => 0,
            'total_selesai' => 0,
            'total_nilai_disetujui' => 0,
            'total_nilai_realisasi' => 0,
        ];

        $statusLabels = [
            'diajukan' => 'Diajukan',
            'diperiksa' => 'Diperiksa',
            'perlu_perbaikan' => 'Perlu Perbaikan',
            'terverifikasi' => 'Terverifikasi',
            'disurvei' => 'Disurvei',
            'menunggu_keputusan' => 'Menunggu Keputusan',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
            'menunggu_jadwal' => 'Menunggu Jadwal',
            'dilaksanakan' => 'Dilaksanakan',
            'selesai' => 'Selesai',
        ];

        foreach ($programs as $prog) {
            $appQuery = Application::where('program_id', $prog->id);
            $this->applyDateFilters($appQuery, $request);

            $apps = $appQuery->with(['approval', 'implementation'])
                ->orderByDesc('diajukan_at')
                ->get();

            $totalPengajuan = $apps->count();
            $totalDiproses = $apps->whereIn('status', ['diajukan', 'diperiksa', 'perlu_perbaikan', 'terverifikasi', 'disurvei', 'menunggu_keputusan'])->count();
            $totalDisetujui = $apps->whereIn('status', ['disetujui', 'menunggu_jadwal', 'dilaksanakan', 'selesai'])->count();
            $totalDitolak = $apps->where('status', 'ditolak')->count();
            $totalSelesai = $apps->where('status', 'selesai')->count();

            // Sum nilai disetujui from approvals & nilai realisasi from implementations
            $nilaiDisetujui = 0;
            $nilaiRealisasi = 0;
            foreach ($apps as $app) {
                $appNilaiDisetujui = ($app->approval && $app->approval->keputusan === 'disetujui' && $app->approval->nilai_disetujui)
                    ? (float) $app->approval->nilai_disetujui
                    : 0;
                $appNilaiRealisasi = ($app->implementation && $app->implementation->status === 'selesai' && $app->implementation->nilai_realisasi)
                    ? (float) $app->implementation->nilai_realisasi
                    : 0;

                $nilaiDisetujui += $appNilaiDisetujui;
                $nilaiRealisasi += $appNilaiRealisasi;

                if ($isByName) {
                    $wilayah = collect([$app->kelurahan, $app->kecamatan])
                        ->filter()
                        ->implode(', ');

                    $detailRows[] = [
                        'id' => $app->id,
                        'nomor_pengajuan' => $app->nomor_pengajuan,
                        'nama_pemohon' => $app->nama_pemohon,
                        'wilayah' => $wilayah !== '' ? $wilayah : ($app->kota_kabupaten ?: '-'),
                        'tanggal' => $app->diajukan_at ? $app->diajukan_at->timezone('Asia/Jakarta')->format('d/m/Y') : '-',
                        'status' => $app->status,
                        'status_label' => $statusLabels[$app->status] ?? ucfirst(str_replace('_', ' ', (string) $app->status)),
                        'nilai_disetujui' => $appNilaiDisetujui,
                        'nilai_realisasi' => $appNilaiRealisasi,
                    ];
                }
            }

            $rows[] = [
                'program_id' => $prog->id,
                'program_nama' => $prog->nama,
                'program_jenis' => $prog->jenis,
                'total_pengajuan' => $totalPengajuan,
                'total_diproses' => $totalDiproses,
                'total_disetujui' => $totalDisetujui,
                'total_ditolak' => $totalDitolak,
                'total_selesai' => $totalSelesai,
                'total_nilai_disetujui' => $nilaiDisetujui,
                'total_nilai_realisasi' => $nilaiRealisasi,
            ];

            $totals['total_pengajuan'] += $totalPengajuan;
            $totals['total_diproses'] += $totalDiproses;
            $totals['total_disetujui'] += $totalDisetujui;
            $totals['total_ditolak'] += $totalDitolak;
            $totals['total_selesai'] += $totalSelesai;
            $totals['total_nilai_disetujui'] += $nilaiDisetujui;
            $totals['total_nilai_realisasi'] += $nilaiRealisasi;
        }

        return [
            'isByName' => $isByName,
            'rows' => $rows,
            'detailRows' => $detailRows,
            'totals' => $totals,
        ];
    }

    /**
     * Apply date range or month/year filters to an Application query.
     */
    protected function applyDateFilters($query, Request $request): void
    {
        if ($request->filled('dari_tanggal') && $request->filled('sampai_tanggal')) {
            $query->whereBetween('diajukan_at', [
                Carbon::parse($request->dari_tanggal)->startOfDay(),
                Carbon::parse($request->sampai_tanggal)->endOfDay(),
            ]);
        } elseif ($request->filled('bulan') && $request->filled('tahun')) {
            $query->whereYear('diajukan_at', $request->tahun)
                  ->whereMonth('diajukan_at', $request->bulan);
        } elseif ($request->filled('tahun')) {
            $query->whereYear('diajukan_at', $request->tahun);
        }
    }

    /**
     * Format filter labels for display and export.
     */
    protected function getFilterData(Request $request): array
    {
        $periodeLabel = 'Semua Periode';
        if ($request->filled('dari_tanggal') && $request->filled('sampai_tanggal')) {
            $periodeLabel = date('d/m/Y', strtotime($request->dari_tanggal)) . ' s/d ' . date('d/m/Y', strtotime($request->sampai_tanggal));
        } elseif ($request->filled('bulan') && $request->filled('tahun')) {
            $dt = Carbon::createFromDate($request->tahun, $request->bulan, 1);
            $periodeLabel = $dt->translatedFormat('F Y');
        } elseif ($request->filled('tahun')) {
            $periodeLabel = 'Tahun ' . $request->tahun;
        }

        $programLabel = 'Semua Program';
        if ($request->filled('program_id')) {
            $p = Program::find($request->program_id);
            if ($p) {
                $programLabel = $p->nama;
            }
        }

        return [
            'program_id' => $request->query('program_id'),
            'periode_tipe' => $request->query('periode_tipe', 'bulan'),
            'bulan' => $request->query('bulan', now()->month),
            'tahun' => $request->query('tahun', now()->year),
            'dari_tanggal' => $request->query('dari_tanggal'),
            'sampai_tanggal' => $request->query('sampai_tanggal'),
            'periode_label' => $periodeLabel,
            'program_label' => $programLabel,
        ];
    }
}
