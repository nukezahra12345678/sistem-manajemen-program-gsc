<?php

namespace App\Http\Controllers;

use App\Models\Donatur;
use App\Models\Laporan;
use App\Models\LaporanFoto;
use App\Models\ReportPeriod;
use App\Services\CarePdfReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use ZipArchive;

class AdminLaporanReviewController extends Controller
{
    /**
     * Tampilkan antrean dan rekapitulasi laporan anak asuh per periode.
     */
    public function index(Request $request): View
    {
        $periods = ReportPeriod::orderBy('tahun', 'desc')->orderBy('bulan', 'desc')->get();
        $activePeriod = ReportPeriod::getActivePeriod() ?? $periods->first();

        $selectedPeriodId = $request->input('period_id', $activePeriod?->id);

        $query = Laporan::with(['anakAsuh.activeDonaturs', 'period', 'fotos', 'reviewer']);

        if ($selectedPeriodId) {
            $query->where('period_id', $selectedPeriodId);
        }

        // Filter status
        if ($request->filled('status') && $request->input('status') !== 'semua') {
            $query->where('status', $request->input('status'));
        }

        // Filter tipe santri (A / B)
        if ($request->filled('tipe') && in_array($request->input('tipe'), ['A', 'B'])) {
            $query->whereHas('anakAsuh', fn ($q) => $q->where('tipe', $request->input('tipe')));
        }

        // Search nama anak atau kode
        if ($request->filled('q')) {
            $search = $request->input('q');
            $query->whereHas('anakAsuh', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('kode', 'like', "%{$search}%")
                    ->orWhere('sekolah', 'like', "%{$search}%");
            });
        }

        $laporans = $query->latest('updated_at')->orderByDesc('id')->paginate(7)->withQueryString();

        // Hitung statistik status pada periode terpilih
        $baseStatQuery = Laporan::query();
        if ($selectedPeriodId) {
            $baseStatQuery->where('period_id', $selectedPeriodId);
        }

        $stats = [
            'total' => (clone $baseStatQuery)->count(),
            'diajukan' => (clone $baseStatQuery)->where('status', 'diajukan')->count(),
            'perlu_revisi' => (clone $baseStatQuery)->where('status', 'perlu_revisi')->count(),
            'disetujui' => (clone $baseStatQuery)->where('status', 'disetujui')->count(),
            'draft' => (clone $baseStatQuery)->where('status', 'draft')->count(),
            'belum_diisi' => (clone $baseStatQuery)->where('status', 'belum_diisi')->count(),
        ];

        return view('admin.care_reports.review_index', compact(
            'periods',
            'activePeriod',
            'selectedPeriodId',
            'laporans',
            'stats'
        ));
    }

    /**
     * Halaman detail review dan kendali mutu laporan santri.
     */
    public function show(Laporan $laporan): View
    {
        $laporan->load([
            'anakAsuh.activeDonaturs',
            'period',
            'template.sections.fields',
            'sections.section.fields',
            'fotos',
            'reviewer',
        ]);

        $anak = $laporan->anakAsuh;
        $activeDonaturs = $anak->activeDonaturs;

        // Siapkan template pesan WhatsApp untuk tiap donatur
        $waMessages = [];
        foreach ($activeDonaturs as $dnt) {
            $waMessages[$dnt->id] = $this->generateWhatsAppText($laporan, $dnt);
        }

        return view('admin.care_reports.review_show', compact(
            'laporan',
            'anak',
            'activeDonaturs',
            'waMessages'
        ));
    }

    /**
     * Setujui laporan santri dan kunci data.
     */
    public function approve(Request $request, Laporan $laporan): RedirectResponse
    {
        $laporan->status = 'disetujui';
        $laporan->reviewed_by = Auth::id();
        $laporan->approved_at = now();

        if ($request->filled('catatan_untuk_donatur')) {
            $laporan->catatan_untuk_donatur = $request->input('catatan_untuk_donatur');
        }

        $laporan->save();

        return back()->with('success', "Laporan perkembangan {$laporan->anakAsuh->nama} berhasil disetujui & terkunci. Dokumen PDF siap diteruskan ke Orang Tua Asuh.");
    }

    /**
     * Minta perbaikan / revisi kepada santri/wali.
     */
    public function requestRevision(Request $request, Laporan $laporan): RedirectResponse
    {
        $request->validate([
            'catatan_admin' => ['required', 'string', 'max:1000'],
        ]);

        $laporan->status = 'perlu_revisi';
        $laporan->catatan_admin = $request->input('catatan_admin');
        $laporan->save();

        return back()->with('success', "Catatan perbaikan berhasil dikirimkan. Notifikasi revisi kini tampil di portal santri/wali.");
    }

    /**
     * Buka kunci / kembalikan status ke draft/diajukan jika diperlukan perbaikan administratif.
     */
    public function revertToDraft(Laporan $laporan): RedirectResponse
    {
        $laporan->status = 'diajukan';
        $laporan->approved_at = null;
        $laporan->save();

        return back()->with('info', "Kunci persetujuan laporan {$laporan->anakAsuh->nama} telah dibuka kembali.");
    }

    /**
     * Simpan catatan pengurus untuk donatur / catatan internal.
     */
    public function updateNotes(Request $request, Laporan $laporan): RedirectResponse
    {
        $request->validate([
            'catatan_untuk_donatur' => ['nullable', 'string', 'max:1000'],
            'catatan_admin' => ['nullable', 'string', 'max:1000'],
        ]);

        $laporan->update([
            'catatan_untuk_donatur' => $request->input('catatan_untuk_donatur'),
            'catatan_admin' => $request->input('catatan_admin'),
        ]);

        return back()->with('success', 'Catatan laporan berhasil diperbarui.');
    }

    /**
     * Toggle status foto (tampil / sembunyikan dari lembar donatur).
     */
    public function toggleFoto(LaporanFoto $foto): RedirectResponse
    {
        $foto->tampil_ke_donatur = ! $foto->tampil_ke_donatur;
        $foto->save();

        $status = $foto->tampil_ke_donatur ? 'ditampilkan ke donatur' : 'disembunyikan dari lembar donatur';
        return back()->with('success', "Foto berhasil diatur: {$status}.");
    }

    /**
     * Unduh PDF laporan individual resmi.
     */
    public function downloadPdf(Laporan $laporan, ?Donatur $donatur = null, CarePdfReportService $pdfService = null): Response
    {
        $pdfService = $pdfService ?: app(CarePdfReportService::class);
        $pdf = $pdfService->generateForLaporan($laporan, $donatur);

        $filename = 'Care-Report-' . Str::slug($laporan->anakAsuh->kode . '-' . $laporan->anakAsuh->nama) . '-' . Str::slug($laporan->period->nama) . '.pdf';

        return $pdf->download($filename);
    }

    /**
     * Stream / Pratinjau langsung PDF di tab peramban.
     */
    public function streamPdf(Laporan $laporan, ?Donatur $donatur = null, CarePdfReportService $pdfService = null): Response
    {
        $pdfService = $pdfService ?: app(CarePdfReportService::class);
        $pdf = $pdfService->generateForLaporan($laporan, $donatur);

        $filename = 'Care-Report-' . Str::slug($laporan->anakAsuh->kode . '-' . $laporan->anakAsuh->nama) . '.pdf';

        return $pdf->stream($filename);
    }

    /**
     * Ekspor Batch ZIP seluruh laporan yang sudah disetujui dalam 1 periode.
     */
    public function batchDownloadZip(ReportPeriod $reportPeriod, CarePdfReportService $pdfService = null): BinaryFileResponse|RedirectResponse
    {
        $pdfService = $pdfService ?: app(CarePdfReportService::class);

        $laporans = $reportPeriod->laporans()
            ->where('status', 'disetujui')
            ->with(['anakAsuh', 'period', 'fotos', 'reviewer'])
            ->get();

        if ($laporans->isEmpty()) {
            return back()->with('error', "Belum ada laporan yang berstatus 'Disetujui' pada periode {$reportPeriod->nama}.");
        }

        $zipFileName = 'Care-Reports-' . Str::slug($reportPeriod->nama) . '-' . time() . '.zip';
        $zipPath = storage_path('app/' . $zipFileName);

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return back()->with('error', 'Gagal membuat arsip ZIP pada server.');
        }

        foreach ($laporans as $lap) {
            $donatur = $lap->anakAsuh->activeDonaturs()->first();
            $pdf = $pdfService->generateForLaporan($lap, $donatur);
            $entryName = 'Care-Report-' . Str::slug($lap->anakAsuh->kode . '-' . $lap->anakAsuh->nama) . '.pdf';
            $zip->addFromString($entryName, $pdf->output());
        }

        $zip->close();

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }

    /**
     * Helper pembuat teks WhatsApp personal untuk donatur.
     */
    public function generateWhatsAppText(Laporan $laporan, Donatur $donatur): string
    {
        $anak = $laporan->anakAsuh;
        $periode = $laporan->period->nama ?? 'Bulan Berjalan';
        $sapaan = $donatur->sapaan ? $donatur->sapaan . ' ' : 'Bapak/Ibu ';

        $downloadUrl = route('admin.care-reports.pdf.download', ['laporan' => $laporan->id, 'donatur' => $donatur->id]);

        $pesan = "Assalamu'alaikum Warahmatullahi Wabarakatuh.\n\n";
        $pesan .= "Yth. {$sapaan}{$donatur->nama},\n\n";
        $pesan .= "Semoga Bapak/Ibu senantiasa dalam limpahan kesehatan, keberkahan, dan lindungan Allah SWT.\n\n";
        $pesan .= "Alhamdulillah, kami dari Tim LAZ Gerak Sedekah Cilacap (LAZ GSC) bermaksud menyampaikan Laporan Perkembangan Rutin (*Care Report*) ananda *{$anak->nama}* ({$anak->tipe_label}) untuk periode *{$periode}*.\n\n";

        if ($laporan->catatan_untuk_donatur) {
            $pesan .= "📌 *Catatan Pengurus:*\n_{$laporan->catatan_untuk_donatur}_\n\n";
        }

        $pesan .= "📄 Lembar laporan lengkap 3 halaman beserta dokumentasi foto aktivitas ananda dapat Bapak/Ibu unduh melalui tautan resmi berikut:\n";
        $pesan .= "{$downloadUrl}\n\n";
        $pesan .= "Jazakumullah khairan katsiran atas amanah, ketulusan, dan doa Bapak/Ibu dalam mendampingi tumbuh kembang ananda. Semoga menjadi amal jariyah yang terus mengalir pahalanya.\n\n";
        $pesan .= "Salam hangat,\n*LAZ Gerak Sedekah Cilacap*\n_Layanan Orang Tua Asuh & Beasiswa Pendidikan_";

        return $pesan;
    }
}

