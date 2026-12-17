<?php

namespace App\Http\Controllers;

use App\Models\ApplicationDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class DocumentStreamController extends Controller
{
    /**
     * Securely download or view private application documents.
     */
    public function show(Request $request, ApplicationDocument $document): Response
    {
        $application = $document->application;
        $user = Auth::user();

        $canAccess = false;

        // Staff logged in
        if ($user && $user->is_active) {
            $canAccess = true;
        }

        // Public applicant with verified tracking session
        $verifiedAppId = $request->session()->get('verified_tracking_application_id');
        $verifiedAppIds = $request->session()->get('verified_tracking_application_ids', []);
        if (($verifiedAppId && (int) $verifiedAppId === (int) $application->id) || in_array((int) $application->id, $verifiedAppIds, true)) {
            $canAccess = true;
        }

        if (! $canAccess) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat dokumen privat ini.');
        }

        if (! Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'File dokumen tidak ditemukan di penyimpanan server.');
        }

        return Storage::disk('local')->response(
            $document->file_path,
            $document->nama_asli,
            [
                'Content-Type' => $document->mime_type,
            ]
        );
    }

    /**
     * Securely stream survey photos for active staff.
     */
    public function showSurveyPhoto(Request $request, \App\Models\SurveyPhoto $photo): Response
    {
        $user = Auth::user();
        if (! $user || ! $user->is_active) {
            abort(403, 'Akses tidak diizinkan.');
        }

        if (! Storage::disk('local')->exists($photo->file_path)) {
            abort(404, 'File foto survei tidak ditemukan.');
        }

        return Storage::disk('local')->response($photo->file_path);
    }

    /**
     * Securely stream implementation documents for active staff.
     */
    public function showImplementationDocument(Request $request, \App\Models\ImplementationDocument $document): Response
    {
        $user = Auth::user();
        if (! $user || ! $user->is_active) {
            abort(403, 'Akses tidak diizinkan.');
        }

        if (! Storage::disk('local')->exists($document->file_path)) {
            abort(404, 'File bukti pelaksanaan tidak ditemukan.');
        }

        return Storage::disk('local')->response($document->file_path);
    }
}
