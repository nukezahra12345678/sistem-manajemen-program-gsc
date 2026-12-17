<?php

use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\AdminApplicationController;
use App\Http\Controllers\AdminFormFieldController;
use App\Http\Controllers\AdminLaporanReviewController;
use App\Http\Controllers\AdminProgramController;
use App\Http\Controllers\AdminProgramRequirementController;
use App\Http\Controllers\AdminReportPeriodController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AnakAsuhController;
use App\Http\Controllers\CareReportPreviewController;
use App\Http\Controllers\ChildReportPortalController;
use App\Http\Controllers\DocumentStreamController;
use App\Http\Controllers\DonaturController;
use App\Http\Controllers\ManagerAlertController;
use App\Http\Controllers\ManagerApplicationController;
use App\Http\Controllers\ManagerApprovalController;
use App\Http\Controllers\ManagerFollowUpController;
use App\Http\Controllers\ManagerImplementationController;
use App\Http\Controllers\ManagerReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicProgramController;
use App\Http\Controllers\ProgramSuggestionController;
use App\Http\Controllers\PublicTrackingController;
use App\Http\Controllers\SponsorshipController;
use App\Http\Controllers\StaffDashboardController;
use App\Http\Controllers\TimFollowUpController;
use App\Http\Controllers\TimImplementationController;
use App\Http\Controllers\TimSurveyController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Situs Publik - Tanpa Login)
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicProgramController::class, 'home'])->name('home');
Route::get('/tentang-kami', [PublicProgramController::class, 'about'])->name('public.about');
Route::get('/cara-pengajuan', [PublicProgramController::class, 'howToApply'])->name('public.how-to-apply');
Route::get('/program', [PublicProgramController::class, 'index'])->name('public.programs.index');
Route::get('/program/{program:slug}', [PublicProgramController::class, 'show'])->name('public.programs.show');
Route::get('/program/{program:slug}/ajukan', [PublicProgramController::class, 'apply'])->name('public.programs.apply');
Route::post('/program/{program:slug}/daftar', [PublicProgramController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('public.programs.store');

// Public Program Suggestions (Kotak Aspirasi & Saran Program)
Route::post('/saran-program', [ProgramSuggestionController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('public.suggestions.store');

// Public Application Tracking
Route::get('/cek-status', [PublicTrackingController::class, 'index'])->name('public.tracking.index');
Route::post('/cek-status/cari', [PublicTrackingController::class, 'search'])
    ->middleware('throttle:25,1')
    ->name('public.tracking.search');
Route::get('/cek-status/riwayat', [PublicTrackingController::class, 'history'])->name('public.tracking.history');
Route::get('/cek-status/detail', [PublicTrackingController::class, 'show'])->name('public.tracking.show');
Route::post('/cek-status/dokumen/{document}/perbaiki', [PublicTrackingController::class, 'reuploadDocument'])
    ->middleware('throttle:15,1')
    ->name('public.tracking.reupload');

// Secure private document streaming
Route::get('/dokumen-privat/{document}', [DocumentStreamController::class, 'show'])->name('documents.stream');
Route::get('/foto-survei/{photo}', [DocumentStreamController::class, 'showSurveyPhoto'])->name('surveys.photo.stream');
Route::get('/dokumen-pelaksanaan/{document}', [DocumentStreamController::class, 'showImplementationDocument'])->name('implementations.document.stream');

/*
|--------------------------------------------------------------------------
| Internal Staff Routes (Panel Login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');

    // Admin Application Management
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/pengajuan', [AdminApplicationController::class, 'index'])->name('applications.index');
        Route::get('/pengajuan/{application}', [AdminApplicationController::class, 'show'])->name('applications.show');
        Route::post('/pengajuan/{application}/mulai-periksa', [AdminApplicationController::class, 'startReview'])->name('applications.start_review');
        Route::post('/dokumen/{document}/verifikasi', [AdminApplicationController::class, 'reviewDocument'])->name('documents.review');
        Route::post('/pengajuan/{application}/minta-perbaikan', [AdminApplicationController::class, 'requestRepair'])->name('applications.request_repair');
        Route::post('/pengajuan/{application}/verifikasi', [AdminApplicationController::class, 'verify'])->name('applications.verify');
        Route::post('/pengajuan/{application}/jadwalkan-survei', [AdminApplicationController::class, 'scheduleSurvey'])->name('applications.schedule_survey');
        Route::post('/pengajuan/{application}/teruskan-keputusan', [AdminApplicationController::class, 'forwardDecision'])->name('applications.forward_decision');
        Route::post('/pengajuan/{application}/atur-pelaksanaan', [AdminApplicationController::class, 'setupImplementation'])->name('applications.setup_implementation');
        Route::post('/pengajuan/{application}/batalkan', [AdminApplicationController::class, 'cancel'])->name('applications.cancel');

        // Kelola Program, Persyaratan, dan Form Builder (Admin & Super Admin)
        Route::middleware(['admin_or_super'])->group(function () {
            Route::get('/program', [AdminProgramController::class, 'index'])->name('programs.index');
            Route::get('/program/tambah', [AdminProgramController::class, 'create'])->name('programs.create');
            Route::post('/program', [AdminProgramController::class, 'store'])->name('programs.store');
            Route::get('/program/{program}/ubah', [AdminProgramController::class, 'edit'])->name('programs.edit');
            Route::put('/program/{program}', [AdminProgramController::class, 'update'])->name('programs.update');
            Route::patch('/program/{program}/toggle-status', [AdminProgramController::class, 'toggleStatus'])->name('programs.toggle_status');
            Route::delete('/program/{program}', [AdminProgramController::class, 'destroy'])->name('programs.destroy');
            Route::post('/program/{id}/pulihkan', [AdminProgramController::class, 'restore'])->name('programs.restore');

            // Kelola Persyaratan Dokumen
            Route::get('/program/{program}/persyaratan', [AdminProgramRequirementController::class, 'index'])->name('programs.requirements.index');
            Route::post('/program/{program}/persyaratan', [AdminProgramRequirementController::class, 'store'])->name('programs.requirements.store');
            Route::put('/program/{program}/persyaratan/{requirement}', [AdminProgramRequirementController::class, 'update'])->name('programs.requirements.update');
            Route::delete('/program/{program}/persyaratan/{requirement}', [AdminProgramRequirementController::class, 'destroy'])->name('programs.requirements.destroy');

            // Form Builder & Pratinjau
            Route::get('/program/{program}/kolom-formulir', [AdminFormFieldController::class, 'index'])->name('programs.fields.index');
            Route::post('/program/{program}/kolom-formulir', [AdminFormFieldController::class, 'store'])->name('programs.fields.store');
            Route::post('/program/{program}/kolom-formulir/urutan', [AdminFormFieldController::class, 'reorder'])->name('programs.fields.reorder');
            Route::put('/program/{program}/kolom-formulir/{field}', [AdminFormFieldController::class, 'update'])->name('programs.fields.update');
            Route::delete('/program/{program}/kolom-formulir/{field}', [AdminFormFieldController::class, 'destroy'])->name('programs.fields.destroy');
            Route::get('/program/{program}/pratinjau', [AdminFormFieldController::class, 'preview'])->name('programs.fields.preview');

            // Kotak Aspirasi & Saran Program Masyarakat
            Route::get('/saran-program', [ProgramSuggestionController::class, 'adminIndex'])->name('suggestions.index');
            Route::patch('/saran-program/{suggestion}/status', [ProgramSuggestionController::class, 'updateStatus'])->name('suggestions.update_status');
            Route::delete('/saran-program/{suggestion}', [ProgramSuggestionController::class, 'destroy'])->name('suggestions.destroy');

            // Program Anak Asuh (Care Report)
            Route::resource('report-periods', AdminReportPeriodController::class);
            Route::post('/report-periods/{reportPeriod}/toggle', [AdminReportPeriodController::class, 'toggleStatus'])->name('report-periods.toggle');
            Route::post('/report-periods/{reportPeriod}/slots', [AdminReportPeriodController::class, 'generateSlots'])->name('report-periods.slots');

            Route::resource('anak-asuh', AnakAsuhController::class);
            Route::post('/anak-asuh/{anakAsuh}/akun', [AnakAsuhController::class, 'generateAccount'])->name('anak-asuh.account');
            Route::resource('donatur', DonaturController::class);
            Route::resource('sponsorship', SponsorshipController::class)->except(['show']);

            // Prototipe & Pratinjau PDF Laporan Donatur (Care Report)
            Route::get('/care-reports/pratinjau', [CareReportPreviewController::class, 'index'])->name('care-reports.preview');
            Route::get('/care-reports/unduh-pdf', [CareReportPreviewController::class, 'downloadPdf'])->name('care-reports.download');
            Route::get('/care-reports/stream-pdf', [CareReportPreviewController::class, 'streamPdf'])->name('care-reports.stream');

            // Verifikasi & Review Laporan (QC Panel)
            Route::get('/care-reports/verifikasi', [AdminLaporanReviewController::class, 'index'])->name('care-reports.reviews.index');
            Route::get('/care-reports/verifikasi/{laporan}', [AdminLaporanReviewController::class, 'show'])->name('care-reports.reviews.show');
            Route::post('/care-reports/{laporan}/setujui', [AdminLaporanReviewController::class, 'approve'])->name('care-reports.approve');
            Route::post('/care-reports/{laporan}/revisi', [AdminLaporanReviewController::class, 'requestRevision'])->name('care-reports.revision');
            Route::post('/care-reports/{laporan}/buka-kunci', [AdminLaporanReviewController::class, 'revertToDraft'])->name('care-reports.revert');
            Route::post('/care-reports/{laporan}/catatan', [AdminLaporanReviewController::class, 'updateNotes'])->name('care-reports.notes');
            Route::post('/care-reports/foto/{foto}/toggle', [AdminLaporanReviewController::class, 'toggleFoto'])->name('care-reports.foto.toggle');

            // Generator PDF Laporan Nyata & Batch ZIP
            Route::get('/care-reports/{laporan}/unduh-pdf/{donatur?}', [AdminLaporanReviewController::class, 'downloadPdf'])->name('care-reports.pdf.download');
            Route::get('/care-reports/{laporan}/stream-pdf/{donatur?}', [AdminLaporanReviewController::class, 'streamPdf'])->name('care-reports.pdf.stream');
            Route::get('/care-reports/periode/{reportPeriod}/batch-zip', [AdminLaporanReviewController::class, 'batchDownloadZip'])->name('care-reports.batch_zip');
        });

        // Kelola Akun Staf (Khusus Super Admin)
        Route::middleware(['super_admin'])->group(function () {
            Route::get('/staf', [AdminUserController::class, 'index'])->name('users.index');
            Route::get('/staf/tambah', [AdminUserController::class, 'create'])->name('users.create');
            Route::post('/staf', [AdminUserController::class, 'store'])->name('users.store');
            Route::get('/staf/{user}/ubah', [AdminUserController::class, 'edit'])->name('users.edit');
            Route::put('/staf/{user}', [AdminUserController::class, 'update'])->name('users.update');
            Route::patch('/staf/{user}/toggle-status', [AdminUserController::class, 'toggleStatus'])->name('users.toggle_status');
            Route::patch('/staf/{user}/reset-password', [AdminUserController::class, 'resetPassword'])->name('users.reset_password');
            Route::get('/log-aktivitas', [ActivityLogController::class, 'index'])->name('activity_logs.index');
        });
    });

    // Manager Area (Persetujuan, Peringatan Monitoring, Evaluasi Tindak Lanjut, Log Aktivitas)
    Route::prefix('manajer')->name('manager.')->group(function () {
        // Panel Peringatan Monitoring & Kepatuhan
        Route::get('/peringatan', [ManagerAlertController::class, 'index'])->name('alerts.index');
        Route::post('/peringatan/{application}/tinjau', [ManagerAlertController::class, 'review'])->name('alerts.review');

        // Antrean Persetujuan
        Route::get('/persetujuan', [ManagerApprovalController::class, 'index'])->name('approvals.index');
        Route::get('/persetujuan/{application}', [ManagerApprovalController::class, 'show'])->name('approvals.show');
        Route::post('/persetujuan/{application}/setujui', [ManagerApprovalController::class, 'approve'])->name('approvals.approve');
        Route::post('/persetujuan/{application}/tolak', [ManagerApprovalController::class, 'reject'])->name('approvals.reject');
        Route::post('/persetujuan/{application}/batalkan', [ManagerApprovalController::class, 'cancel'])->name('approvals.cancel');

        // Semua Pengajuan (Read-Only)
        Route::get('/pengajuan', [ManagerApplicationController::class, 'index'])->name('applications.index');
        Route::get('/pengajuan/{application}', [ManagerApplicationController::class, 'show'])->name('applications.show');

        // Pemantauan Pelaksanaan
        Route::get('/pelaksanaan', [ManagerImplementationController::class, 'index'])->name('implementations.index');
        Route::get('/pelaksanaan/{implementation}', [ManagerImplementationController::class, 'show'])->name('implementations.show');

        // Evaluasi Tindak Lanjut Pasca Bantuan
        Route::get('/tindak-lanjut', [ManagerFollowUpController::class, 'index'])->name('follow_ups.index');

        // Laporan & Rekapitulasi
        Route::get('/laporan', [ManagerReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/ekspor-excel', [ManagerReportController::class, 'exportExcel'])->name('reports.export_excel');
        Route::get('/laporan/ekspor-pdf', [ManagerReportController::class, 'exportPdf'])->name('reports.export_pdf');

        // Log Aktivitas Sistem (Read-Only Audit Trail)
        Route::get('/log-aktivitas', [ActivityLogController::class, 'index'])->name('activity_logs.index');
    });

    // Tim Program (Survei, Pelaksanaan, dan Tindak Lanjut Pasca Bantuan)
    Route::prefix('tim')->name('tim.')->group(function () {
        // Survei
        Route::get('/survei', [TimSurveyController::class, 'index'])->name('surveys.index');
        Route::get('/survei/{survey}', [TimSurveyController::class, 'show'])->name('surveys.show');
        Route::post('/survei/{survey}/simpan', [TimSurveyController::class, 'submit'])->name('surveys.submit');

        // Pelaksanaan
        Route::get('/pelaksanaan', [TimImplementationController::class, 'index'])->name('implementations.index');
        Route::get('/pelaksanaan/{implementation}', [TimImplementationController::class, 'show'])->name('implementations.show');
        Route::post('/pelaksanaan/{implementation}/mulai', [TimImplementationController::class, 'start'])->name('implementations.start');
        Route::post('/pelaksanaan/{implementation}/unggah-bukti', [TimImplementationController::class, 'uploadDocument'])->name('implementations.upload_document');
        Route::delete('/pelaksanaan/dokumen/{document}', [TimImplementationController::class, 'deleteDocument'])->name('implementations.delete_document');
        Route::post('/pelaksanaan/{implementation}/selesai', [TimImplementationController::class, 'finish'])->name('implementations.finish');

        // Tindak Lanjut Pasca Bantuan
        Route::get('/tindak-lanjut', [TimFollowUpController::class, 'index'])->name('follow_ups.index');
        Route::get('/tindak-lanjut/{application}', [TimFollowUpController::class, 'create'])->name('follow_ups.create');
        Route::post('/tindak-lanjut/{application}', [TimFollowUpController::class, 'store'])->name('follow_ups.store');
    });

    // Portal Santri / Anak Asuh & Wali (Mobile-First)
    Route::middleware(['anak_asuh'])->prefix('portal-anak')->name('anak.')->group(function () {
        Route::get('/', [ChildReportPortalController::class, 'dashboard'])->name('portal');
        Route::get('/laporan/{laporan}', [ChildReportPortalController::class, 'wizard'])->name('laporan.wizard');
        Route::post('/laporan/{laporan}/draft', [ChildReportPortalController::class, 'saveDraft'])->name('laporan.draft');
        Route::post('/laporan/{laporan}/foto', [ChildReportPortalController::class, 'uploadPhoto'])->name('laporan.foto.upload');
        Route::delete('/laporan/{laporan}/foto/{foto}', [ChildReportPortalController::class, 'deletePhoto'])->name('laporan.foto.delete');
        Route::post('/laporan/{laporan}/kirim', [ChildReportPortalController::class, 'submit'])->name('laporan.submit');
    });

    // Profile Settings
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
