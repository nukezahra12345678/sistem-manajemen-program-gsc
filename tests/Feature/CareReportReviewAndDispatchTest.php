<?php

namespace Tests\Feature;

use App\Models\AnakAsuh;
use App\Models\CareFormTemplate;
use App\Models\Donatur;
use App\Models\Laporan;
use App\Models\LaporanFoto;
use App\Models\LaporanSection;
use App\Models\ReportPeriod;
use App\Models\Sponsorship;
use App\Models\User;
use App\Services\CarePdfReportService;
use Database\Seeders\CareFormTemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CareReportReviewAndDispatchTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private AnakAsuh $anakA;
    private AnakAsuh $anakB;
    private Donatur $donatur;
    private ReportPeriod $period;
    private Laporan $laporanA;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CareFormTemplateSeeder::class);
        Storage::fake('public');

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->donatur = Donatur::create([
            'kode' => 'DON-2026-0001',
            'nama' => 'H. Bambang Pamungkas',
            'sapaan' => 'Bapak',
            'no_wa' => '081234567890',
            'status' => 'aktif',
        ]);

        $this->anakA = AnakAsuh::create([
            'kode' => 'AA-2026-0001',
            'nama' => 'Yusuf Mansur',
            'jenis_kelamin' => 'L',
            'tipe' => 'A',
            'status' => 'aktif',
            'sekolah' => 'Pesantren Tahfidz GSC',
            'kelas' => 'VII',
            'tgl_masuk' => '2026-01-01',
        ]);

        $this->anakB = AnakAsuh::create([
            'kode' => 'AA-2026-0002',
            'nama' => 'Aisyah Putri',
            'jenis_kelamin' => 'P',
            'tipe' => 'B',
            'status' => 'aktif',
            'sekolah' => 'SD Negeri 1 Cilacap',
            'kelas' => 'IV',
            'tgl_masuk' => '2026-01-01',
        ]);

        Sponsorship::create([
            'anak_asuh_id' => $this->anakA->id,
            'donatur_id' => $this->donatur->id,
            'nominal_bulanan' => 500000,
            'tgl_mulai' => '2026-01-01',
            'status' => 'aktif',
        ]);

        $this->period = ReportPeriod::create([
            'nama' => 'November 2026',
            'bulan' => 11,
            'tahun' => 2026,
            'tgl_buka' => '2026-11-01',
            'tgl_tutup' => '2026-11-30',
            'status' => 'buka',
        ]);

        $templateA = CareFormTemplate::getActiveFor('A');

        $this->laporanA = Laporan::create([
            'period_id' => $this->period->id,
            'anak_asuh_id' => $this->anakA->id,
            'template_id' => $templateA->id,
            'status' => 'diajukan',
            'pengisi_tipe' => 'pembina',
            'nama_pengisi' => 'Ust. Hamdan',
            'kontak_pengisi' => '081299998888',
            'submitted_at' => now(),
        ]);

        // Jawaban contoh
        $section = $templateA->sections->first();
        LaporanSection::create([
            'laporan_id' => $this->laporanA->id,
            'section_id' => $section->id,
            'jawaban' => [
                'total_hafalan' => '3 Juz',
                'ziyadah_bulan_ini' => 'Surah Al-Mulk ayat 1-30',
            ],
        ]);

        // Foto contoh (Gunakan create agar tidak memerlukan GD extension)
        $file = UploadedFile::fake()->create('foto_halaqah.jpg', 100, 'image/jpeg');
        $path = $file->store("care_reports/fotos/{$this->laporanA->id}", 'public');

        LaporanFoto::create([
            'laporan_id' => $this->laporanA->id,
            'path' => $path,
            'caption' => 'Setoran hafalan juz 29',
            'urutan' => 1,
            'tampil_ke_donatur' => true,
        ]);
    }

    public function test_admin_can_access_review_index_with_filters(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.care-reports.reviews.index', [
            'period_id' => $this->period->id,
            'status' => 'diajukan',
            'tipe' => 'A',
            'q' => 'Yusuf',
        ]));

        $response->assertOk();
        $response->assertSee('Yusuf Mansur');
        $response->assertSee('H. Bambang Pamungkas');
        $response->assertSee('Diajukan');
    }

    public function test_admin_can_view_detailed_review_show_page(): void
    {
        $response = $this->actingAs($this->admin)->get(route('admin.care-reports.reviews.show', $this->laporanA));

        $response->assertOk();
        $response->assertSee('Review Laporan: Yusuf Mansur');
        $response->assertSee('H. Bambang Pamungkas');
        $response->assertSee('Setoran hafalan juz 29');
        $response->assertSee('Kirim WA Donatur');
    }

    public function test_admin_can_approve_report(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.care-reports.approve', $this->laporanA), [
            'catatan_untuk_donatur' => 'Ananda sangat istiqomah belajar.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->laporanA->refresh();
        $this->assertEquals('disetujui', $this->laporanA->status);
        $this->assertEquals($this->admin->id, $this->laporanA->reviewed_by);
        $this->assertNotNull($this->laporanA->approved_at);
        $this->assertEquals('Ananda sangat istiqomah belajar.', $this->laporanA->catatan_untuk_donatur);
    }

    public function test_admin_can_request_revision_with_mandatory_notes(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.care-reports.revision', $this->laporanA), [
            'catatan_admin' => 'Mohon tambahkan nilai rapor semester ganjil.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->laporanA->refresh();
        $this->assertEquals('perlu_revisi', $this->laporanA->status);
        $this->assertEquals('Mohon tambahkan nilai rapor semester ganjil.', $this->laporanA->catatan_admin);
    }

    public function test_admin_can_revert_approval(): void
    {
        $this->laporanA->update([
            'status' => 'disetujui',
            'approved_at' => now(),
            'reviewed_by' => $this->admin->id,
        ]);

        $response = $this->actingAs($this->admin)->post(route('admin.care-reports.revert', $this->laporanA));

        $response->assertRedirect();
        $response->assertSessionHas('info');

        $this->laporanA->refresh();
        $this->assertEquals('diajukan', $this->laporanA->status);
        $this->assertNull($this->laporanA->approved_at);
    }

    public function test_admin_can_toggle_photo_visibility(): void
    {
        $foto = $this->laporanA->fotos->first();
        $this->assertTrue($foto->tampil_ke_donatur);

        $response = $this->actingAs($this->admin)->post(route('admin.care-reports.foto.toggle', $foto));

        $response->assertRedirect();
        $this->assertFalse($foto->fresh()->tampil_ke_donatur);

        // Toggle back
        $this->actingAs($this->admin)->post(route('admin.care-reports.foto.toggle', $foto));
        $this->assertTrue($foto->fresh()->tampil_ke_donatur);
    }

    public function test_admin_can_download_and_stream_individual_pdf(): void
    {
        $streamResponse = $this->actingAs($this->admin)->get(route('admin.care-reports.pdf.stream', $this->laporanA));
        $streamResponse->assertOk();
        $this->assertStringContainsString('application/pdf', $streamResponse->headers->get('content-type'));

        $downloadResponse = $this->actingAs($this->admin)->get(route('admin.care-reports.pdf.download', $this->laporanA));
        $downloadResponse->assertOk();
        $this->assertStringContainsString('application/pdf', $downloadResponse->headers->get('content-type'));
    }

    public function test_admin_can_batch_download_zip_of_approved_reports(): void
    {
        // Setujui laporan A
        $this->laporanA->update(['status' => 'disetujui', 'approved_at' => now(), 'reviewed_by' => $this->admin->id]);

        $response = $this->actingAs($this->admin)->get(route('admin.care-reports.batch_zip', $this->period));
        $response->assertOk();
        $this->assertStringContainsString('zip', $response->headers->get('content-type'));
    }

    public function test_whatsapp_text_generator_contains_all_key_information(): void
    {
        $controller = app(\App\Http\Controllers\AdminLaporanReviewController::class);
        $text = $controller->generateWhatsAppText($this->laporanA, $this->donatur);

        $this->assertStringContainsString('H. Bambang Pamungkas', $text);
        $this->assertStringContainsString('Yusuf Mansur', $text);
        $this->assertStringContainsString('November 2026', $text);
        $this->assertStringContainsString('LAZ Gerak Sedekah Cilacap', $text);
        $this->assertStringContainsString('http', $text);
    }
}

