<?php

namespace Tests\Feature;

use App\Models\Program;
use Database\Seeders\ProgramSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicNavigationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ProgramSeeder::class);
    }

    /**
     * Test Landing Page opens with introduction and featured programs without direct apply button.
     */
    public function test_landing_page_renders_with_featured_programs(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200);
        $response->assertSee('Bersama GSC, Hadirkan');
        $response->assertSee('Jelajahi Program');
        $response->assertSee('Cek Status');
        $response->assertSee(route('public.tracking.index'));
        $response->assertSee('Melayani dengan Kepedulian, Bertumbuh Bersama Masyarakat');
        $response->assertSee('Program Bantuan untuk Masyarakat');
        $response->assertSee('Benah Rumah');
        $response->assertSee('Layanan Ambulans');
        $response->assertSee(route('public.programs.show', 'benah-rumah'));
    }

    /**
     * Test Catalog page displays all active programs and supports filtering.
     */
    public function test_catalog_page_renders_and_supports_filtering(): void
    {
        $response = $this->get(route('public.programs.index'));

        $response->assertStatus(200);
        $response->assertSee('Katalog Pelayanan Umat');
        $response->assertSee('Benah Rumah');
        $response->assertSee(route('public.programs.show', 'benah-rumah'));

        // Test category filter
        $filterResponse = $this->get(route('public.programs.index', ['kategori' => 'kegiatan']));
        $filterResponse->assertStatus(200);
        $filterResponse->assertSee('Rumah Sholeh');
    }

    /**
     * Test Program Detail page displays rich details and primary "Ajukan Permohonan" button.
     */
    public function test_program_detail_page_renders_with_apply_button(): void
    {
        $program = Program::where('slug', 'benah-rumah')->firstOrFail();

        $response = $this->get(route('public.programs.show', $program->slug));

        $response->assertStatus(200);
        $response->assertSee($program->nama);
        $response->assertSee('Latar Belakang & Tujuan Program', false);
        $response->assertSee('Sasaran & Calon Penerima Manfaat', false);
        $response->assertSee('Manfaat & Bentuk Bantuan', false);
        $response->assertSee('Persyaratan Dokumen yang Wajib Disiapkan', false);
        $response->assertSee('Ajukan Permohonan');
        $response->assertSee(route('public.programs.apply', $program->slug));
    }

    /**
     * Test Program Apply page opens the form with dynamic fields and requirements.
     */
    public function test_program_apply_page_renders_form(): void
    {
        $program = Program::where('slug', 'benah-rumah')->firstOrFail();

        $response = $this->get(route('public.programs.apply', $program->slug));

        $response->assertStatus(200);
        $response->assertSee("Pengajuan: {$program->nama}");
        $response->assertSee('Data Diri & Identitas Pemohon', false);
        $response->assertSee('Data Kebutuhan Program');
        $response->assertSee('Unggah Dokumen & Berkas Persyaratan', false);
        $response->assertSee(route('public.programs.store', $program->slug));
    }

    /**
     * Test About page redirects to unified landing section and renders history and vision mission.
     */
    public function test_about_page_renders_history_and_vision_mission(): void
    {
        $response = $this->get(route('public.about'));
        $response->assertRedirect(route('home') . '#tentang');

        $landingResponse = $this->get(route('home'));
        $landingResponse->assertStatus(200);
        $landingResponse->assertSee('Sejarah Lembaga');
        $landingResponse->assertSee('Perjalanan kami dalam mensejahterakan masyarakat Cilacap');
        $landingResponse->assertSee('Visi & Misi', false);
        $landingResponse->assertSee('Menjadi lembaga filantropi profesional dalam mensejahterakan masyarakat di Kabupaten Cilacap');
        $landingResponse->assertSee('Tiga Pilar Misi Utama');
        $landingResponse->assertSee('Kesejahteraan Mustahik');
        $landingResponse->assertDontSee('Linimasa Perjalanan Lembaga');
        $landingResponse->assertDontSee('Struktur Organisasi');
    }
}
