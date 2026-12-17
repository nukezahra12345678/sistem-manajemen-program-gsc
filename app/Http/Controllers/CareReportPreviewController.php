<?php

namespace App\Http\Controllers;

use App\Models\AnakAsuh;
use App\Models\Donatur;
use App\Services\CarePdfReportService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class CareReportPreviewController extends Controller
{
    protected CarePdfReportService $pdfService;

    public function __construct(CarePdfReportService $pdfService)
    {
        $this->pdfService = $pdfService;
    }

    /**
     * Tampilan pratinjau interaktif di panel admin.
     */
    public function index(Request $request): View
    {
        $tipe = strtoupper($request->query('tipe', 'A'));
        if (!in_array($tipe, ['A', 'B'])) {
            $tipe = 'A';
        }

        $anakAsuhId = $request->query('anak_asuh_id');
        $donaturId = $request->query('donatur_id');

        $anakAsuh = $anakAsuhId ? AnakAsuh::find($anakAsuhId) : null;
        if ($anakAsuh && !$request->has('tipe')) {
            $tipe = $anakAsuh->tipe;
        }

        $donatur = $donaturId ? Donatur::find($donaturId) : null;
        if (!$donatur && $anakAsuh && $anakAsuh->activeDonaturs()->exists()) {
            $donatur = $anakAsuh->activeDonaturs()->first();
        }

        $payload = $this->pdfService->getReportPayload($tipe, $anakAsuh, $donatur);

        $anakAsuhList = AnakAsuh::where('status', 'aktif')->orderBy('nama')->get();
        $donaturList = Donatur::where('status', 'aktif')->orderBy('nama')->get();

        return view('admin.care_reports.preview', compact(
            'payload',
            'tipe',
            'anakAsuh',
            'donatur',
            'anakAsuhList',
            'donaturList'
        ));
    }

    /**
     * Unduh berkas PDF fisik hasil render DomPDF.
     */
    public function downloadPdf(Request $request): Response
    {
        $tipe = strtoupper($request->query('tipe', 'A'));
        $anakAsuh = $request->filled('anak_asuh_id') ? AnakAsuh::find($request->anak_asuh_id) : null;
        $donatur = $request->filled('donatur_id') ? Donatur::find($request->donatur_id) : null;

        $payload = $this->pdfService->getReportPayload($tipe, $anakAsuh, $donatur);
        $pdf = $this->pdfService->makePdf($tipe, $payload);

        $anakName = str_replace(' ', '_', $payload['anakAsuh']->nama ?? 'AnakAsuh');
        $donaturName = str_replace(' ', '_', $payload['donatur']->nama ?? 'Donatur');
        $filename = "GSC-CareReport_{$payload['refCode']}_{$anakName}_{$donaturName}.pdf";

        return $pdf->download($filename);
    }

    /**
     * Buka PDF langsung di tab browser (stream).
     */
    public function streamPdf(Request $request): Response
    {
        $tipe = strtoupper($request->query('tipe', 'A'));
        $anakAsuh = $request->filled('anak_asuh_id') ? AnakAsuh::find($request->anak_asuh_id) : null;
        $donatur = $request->filled('donatur_id') ? Donatur::find($request->donatur_id) : null;

        $payload = $this->pdfService->getReportPayload($tipe, $anakAsuh, $donatur);
        $pdf = $this->pdfService->makePdf($tipe, $payload);

        return $pdf->stream('pratinjau-laporan.pdf');
    }
}

