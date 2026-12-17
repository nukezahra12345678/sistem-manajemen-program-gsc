<?php

namespace Tests\Feature;

use App\Models\AnakAsuh;
use App\Models\CareFormTemplate;
use App\Models\Donatur;
use App\Models\Laporan;
use App\Models\ReportPeriod;
use App\Models\Sponsorship;
use App\Models\User;
use Database\Seeders\CareFormTemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ChildReportPortalTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $childUser;
    private AnakAsuh $anakAsuh;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CareFormTemplateSeeder::class);
        Storage::fake('public');

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->childUser = User::factory()->create([
            'role' => 'anak_asuh',
            'is_active' => true,
        ]);

        $this->anakAsuh = AnakAsuh::create([
            'user_id' => $this->childUser->id,
            'kode' => 'AA-2026-0001',
            'nama' => 'Muhammad Fatih Al-Ayyubi',
            'jenis_kelamin' => 'L',
            'tipe' => 'A',
            'status' => 'aktif',
            'sekolah' => 'Pesantren Tahfidz GSC',
            'kelas' => '8',
            'tgl_masuk' => '2026-01-01',
        ]);
    }

    public function test_admin_can_create_period_and_active_children_slots_are_generated(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.report-periods.store'), [
            'nama' => 'November 2026',
            'bulan' => 11,
            'tahun' => 2026,
            'tgl_buka' => '2026-11-01',
            'tgl_tutup' => '2026-11-30',
            'status' => 'buka',
            'catatan' => 'Periode UTS semester ganjil',
        ]);

        $response->assertRedirect(route('admin.report-periods.index'));
        $this->assertDatabaseHas('report_periods', [
            'nama' => 'November 2026',
            'bulan' => 11,
            'tahun' => 2026,
            'status' => 'buka',
        ]);

        // Slot laporan anak asuh harus otomatis digenerate
        $period = ReportPeriod::where('bulan', 11)->where('tahun', 2026)->first();
        $this->assertNotNull($period);

        $this->assertDatabaseHas('laporans', [
            'period_id' => $period->id,
            'anak_asuh_id' => $this->anakAsuh->id,
            'status' => 'belum_diisi',
        ]);
    }

    public function test_admin_can_toggle_period_status_and_sync_slots(): void
    {
        $period = ReportPeriod::create([
            'nama' => 'Desember 2026',
            'bulan' => 12,
            'tahun' => 2026,
            'tgl_buka' => '2026-12-01',
            'tgl_tutup' => '2026-12-31',
            'status' => 'buka',
        ]);

        // Toggle to tutup
        $this->actingAs($this->admin)->post(route('admin.report-periods.toggle', $period));
        $this->assertEquals('tutup', $period->fresh()->status);

        // Toggle back to buka
        $this->actingAs($this->admin)->post(route('admin.report-periods.toggle', $period));
        $this->assertEquals('buka', $period->fresh()->status);

        // Sync slots
        $this->actingAs($this->admin)->post(route('admin.report-periods.slots', $period));
        $this->assertDatabaseHas('laporans', [
            'period_id' => $period->id,
            'anak_asuh_id' => $this->anakAsuh->id,
        ]);
    }

    public function test_anak_asuh_user_is_redirected_from_dashboard_to_portal(): void
    {
        $response = $this->actingAs($this->childUser)->get(route('dashboard'));
        $response->assertRedirect(route('anak.portal'));
    }

    public function test_child_can_view_portal_dashboard_with_sponsors_and_active_period(): void
    {
        $period = ReportPeriod::create([
            'nama' => 'November 2026',
            'bulan' => 11,
            'tahun' => 2026,
            'tgl_buka' => now()->subDay()->format('Y-m-d'),
            'tgl_tutup' => now()->addDays(5)->format('Y-m-d'),
            'status' => 'buka',
        ]);

        $donatur = Donatur::create([
            'kode' => 'DON-2026-0001',
            'nama' => 'H. Ahmad Syarifuddin',
            'no_wa' => '081234567890',
            'status' => 'aktif',
        ]);

        Sponsorship::create([
            'anak_asuh_id' => $this->anakAsuh->id,
            'donatur_id' => $donatur->id,
            'nominal_bulanan' => 500000,
            'tgl_mulai' => '2026-01-01',
            'status' => 'aktif',
        ]);

        $response = $this->actingAs($this->childUser)->get(route('anak.portal'));
        $response->assertOk();
        $response->assertSee('Muhammad Fatih Al-Ayyubi');
        $response->assertSee('H. Ahmad Syarifuddin');
        $response->assertSee('November 2026');
        $response->assertSee('Mulai Isi Laporan');
    }

    public function test_unauthorized_user_cannot_access_child_wizard(): void
    {
        $period = ReportPeriod::create([
            'nama' => 'November 2026',
            'bulan' => 11,
            'tahun' => 2026,
            'tgl_buka' => '2026-11-01',
            'tgl_tutup' => '2026-11-30',
            'status' => 'buka',
        ]);

        $laporan = Laporan::create([
            'period_id' => $period->id,
            'anak_asuh_id' => $this->anakAsuh->id,
            'status' => 'belum_diisi',
        ]);

        $otherUser = User::factory()->create([
            'role' => 'anak_asuh',
            'is_active' => true,
        ]);

        // Other user cannot open child's wizard
        $response = $this->actingAs($otherUser)->get(route('anak.laporan.wizard', $laporan));
        $response->assertForbidden();
    }

    public function test_child_can_save_draft_with_hybrid_choice_and_answers(): void
    {
        $period = ReportPeriod::create([
            'nama' => 'November 2026',
            'bulan' => 11,
            'tahun' => 2026,
            'tgl_buka' => '2026-11-01',
            'tgl_tutup' => '2026-11-30',
            'status' => 'buka',
        ]);

        $template = CareFormTemplate::getActiveFor('A');
        $section = $template->sections->first();

        $laporan = Laporan::create([
            'period_id' => $period->id,
            'anak_asuh_id' => $this->anakAsuh->id,
            'template_id' => $template->id,
            'status' => 'belum_diisi',
        ]);

        $payload = [
            'pengisi_tipe' => 'wali',
            'nama_pengisi' => 'Ibu Fatimah (Ibu Kandung)',
            'kontak_pengisi' => '081234567890',
            'sections' => [
                $section->id => [
                    'catatan_wali' => 'Alhamdulillah Fatih sangat rajin mengaji bulan ini.',
                ],
            ],
        ];

        $response = $this->actingAs($this->childUser)
            ->postJson(route('anak.laporan.draft', $laporan), $payload);

        $response->assertOk();
        $response->assertJson([
            'success' => true,
            'status' => 'draft',
        ]);

        $laporan->refresh();
        $this->assertEquals('draft', $laporan->status);
        $this->assertEquals('wali', $laporan->pengisi_tipe);
        $this->assertEquals('Ibu Fatimah (Ibu Kandung)', $laporan->nama_pengisi);

        $this->assertDatabaseHas('laporan_sections', [
            'laporan_id' => $laporan->id,
            'section_id' => $section->id,
        ]);
    }

    public function test_child_can_upload_and_delete_photos(): void
    {
        $period = ReportPeriod::create([
            'nama' => 'November 2026',
            'bulan' => 11,
            'tahun' => 2026,
            'tgl_buka' => '2026-11-01',
            'tgl_tutup' => '2026-11-30',
            'status' => 'buka',
        ]);

        $laporan = Laporan::create([
            'period_id' => $period->id,
            'anak_asuh_id' => $this->anakAsuh->id,
            'status' => 'draft',
        ]);

        // Gunakan UploadedFile::fake()->create() agar tidak membutuhkan GD extension
        $file = UploadedFile::fake()->create('kegiatan.jpg', 150, 'image/jpeg');

        $uploadResponse = $this->actingAs($this->childUser)->postJson(
            route('anak.laporan.foto.upload', $laporan),
            [
                'foto' => $file,
                'caption' => 'Kegiatan halaqah tahfidz',
            ]
        );

        $uploadResponse->assertOk();
        $uploadResponse->assertJson(['success' => true]);

        $this->assertEquals(1, $laporan->fotos()->count());
        $foto = $laporan->fotos()->first();
        $this->assertEquals('Kegiatan halaqah tahfidz', $foto->caption);

        // Delete photo
        $deleteResponse = $this->actingAs($this->childUser)->deleteJson(
            route('anak.laporan.foto.delete', [$laporan, $foto])
        );

        $deleteResponse->assertOk();
        $this->assertEquals(0, $laporan->fotos()->count());
    }

    public function test_child_cannot_submit_without_photo(): void
    {
        $period = ReportPeriod::create([
            'nama' => 'November 2026',
            'bulan' => 11,
            'tahun' => 2026,
            'tgl_buka' => '2026-11-01',
            'tgl_tutup' => '2026-11-30',
            'status' => 'buka',
        ]);

        $laporan = Laporan::create([
            'period_id' => $period->id,
            'anak_asuh_id' => $this->anakAsuh->id,
            'status' => 'draft',
        ]);

        $response = $this->actingAs($this->childUser)->post(
            route('anak.laporan.submit', $laporan),
            [
                'pengisi_tipe' => 'anak',
            ]
        );

        $response->assertSessionHasErrors(['foto']);
        $this->assertEquals('draft', $laporan->fresh()->status);
    }

    public function test_child_can_submit_report_and_status_changes_to_diajukan(): void
    {
        $period = ReportPeriod::create([
            'nama' => 'November 2026',
            'bulan' => 11,
            'tahun' => 2026,
            'tgl_buka' => '2026-11-01',
            'tgl_tutup' => '2026-11-30',
            'status' => 'buka',
        ]);

        $laporan = Laporan::create([
            'period_id' => $period->id,
            'anak_asuh_id' => $this->anakAsuh->id,
            'status' => 'draft',
        ]);

        // Upload minimal 1 foto
        $file = UploadedFile::fake()->create('mengaji.jpg', 150, 'image/jpeg');
        $this->actingAs($this->childUser)->postJson(
            route('anak.laporan.foto.upload', $laporan),
            ['foto' => $file, 'caption' => 'Belajar Al-Quran']
        );

        // Submit form
        $response = $this->actingAs($this->childUser)->post(
            route('anak.laporan.submit', $laporan),
            [
                'pengisi_tipe' => 'anak',
                'kontak_pengisi' => '08987654321',
            ]
        );

        $response->assertRedirect(route('anak.portal'));
        $response->assertSessionHas('success');

        $laporan->refresh();
        $this->assertEquals('diajukan', $laporan->status);
        $this->assertNotNull($laporan->submitted_at);
        $this->assertEquals('anak', $laporan->pengisi_tipe);
        $this->assertEquals('Muhammad Fatih Al-Ayyubi', $laporan->nama_pengisi);
    }
}
