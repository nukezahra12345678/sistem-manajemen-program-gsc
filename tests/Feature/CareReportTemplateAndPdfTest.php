<?php

namespace Tests\Feature;

use App\Models\AnakAsuh;
use App\Models\CareFormTemplate;
use App\Models\Donatur;
use App\Models\User;
use App\Services\CarePdfReportService;
use Database\Seeders\CareFormTemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CareReportTemplateAndPdfTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CareFormTemplateSeeder::class);

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);
    }

    public function test_care_form_templates_seeded_properly_with_sections_and_fields(): void
    {
        $templateA = CareFormTemplate::getActiveFor('A');
        $this->assertNotNull($templateA);
        $this->assertEquals('A', $templateA->tipe);
        $this->assertGreaterThanOrEqual(4, $templateA->sections()->count());

        $templateB = CareFormTemplate::getActiveFor('B');
        $this->assertNotNull($templateB);
        $this->assertEquals('B', $templateB->tipe);

        // Ensure internal family economics section is marked as tampil_ke_donatur = false
        $internalSection = $templateB->sections()->where('kode', 'kondisi_keluarga')->first();
        $this->assertNotNull($internalSection);
        $this->assertFalse($internalSection->tampil_ke_donatur);
    }

    public function test_admin_can_access_interactive_pdf_preview_for_both_types(): void
    {
        $anakA = AnakAsuh::create([
            'kode' => 'AA-2026-0001',
            'nama' => 'Santri Yusuf',
            'jenis_kelamin' => 'L',
            'tipe' => 'A',
            'status' => 'aktif',
        ]);

        $anakB = AnakAsuh::create([
            'kode' => 'AA-2026-0002',
            'nama' => 'Aisyah Siswi',
            'jenis_kelamin' => 'P',
            'tipe' => 'B',
            'status' => 'aktif',
        ]);

        $donatur = Donatur::create([
            'kode' => 'DNT-0001',
            'nama' => 'Bapak Donatur Setia',
            'sapaan' => 'Bapak',
            'no_wa' => '628123456789',
            'status' => 'aktif',
        ]);

        // Preview Tipe A
        $resA = $this->actingAs($this->admin)->get(route('admin.care-reports.preview', [
            'tipe' => 'A',
            'anak_asuh_id' => $anakA->id,
            'donatur_id' => $donatur->id,
        ]));
        $resA->assertOk();
        $resA->assertSee('LAPORAN BULANAN SANTRI ASRAMA');
        $resA->assertSee('Santri Yusuf');
        $resA->assertSee('Bapak Donatur Setia');

        // Preview Tipe B
        $resB = $this->actingAs($this->admin)->get(route('admin.care-reports.preview', [
            'tipe' => 'B',
            'anak_asuh_id' => $anakB->id,
            'donatur_id' => $donatur->id,
        ]));
        $resB->assertOk();
        $resB->assertSee('LAPORAN BULANAN ANAK ASUH KELUARGA');
        $resB->assertSee('Aisyah Siswi');
    }

    public function test_admin_can_stream_and_download_pdf_care_report(): void
    {
        $service = app(CarePdfReportService::class);
        $payload = $service->getReportPayload('A');

        $this->assertArrayHasKey('highlights', $payload);
        $this->assertArrayHasKey('jawaban', $payload);

        // Test stream endpoint
        $streamResponse = $this->actingAs($this->admin)->get(route('admin.care-reports.stream', ['tipe' => 'A']));
        $streamResponse->assertOk();
        $this->assertStringContainsString('application/pdf', $streamResponse->headers->get('content-type'));

        // Test download endpoint
        $downloadResponse = $this->actingAs($this->admin)->get(route('admin.care-reports.download', ['tipe' => 'A']));
        $downloadResponse->assertOk();
        $this->assertStringContainsString('attachment;', $downloadResponse->headers->get('content-disposition'));
    }

    public function test_sensitive_internal_fields_are_not_rendered_in_public_pdf_report(): void
    {
        $service = app(CarePdfReportService::class);
        $payloadB = $service->getReportPayload('B');

        $html = view('pdf.care_reports.tipe_b', $payloadB)->render();

        // Must include positive development info
        $this->assertStringContainsString('Pendidikan & Kehadiran di Sekolah', $html);
        $this->assertStringContainsString('Ibadah Harian & Pembiasaan Islami di Rumah', $html);

        // Must NOT leak sensitive family financial details
        $this->assertStringNotContainsString('Pekerjaan / Sumber Nafkah Orang Tua Terkini', $html);
        $this->assertStringNotContainsString('Kendala Finansial Rumah Tangga', $html);
        $this->assertStringNotContainsString('catatan_intervensi_gsc', $html);
    }
}
