<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Approval;
use App\Models\Implementation;
use App\Models\Program;
use App\Models\User;
use Database\Seeders\ProgramSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ManagerAreaTest extends TestCase
{
    use RefreshDatabase;

    protected User $manager;
    protected User $admin;
    protected User $officer;
    protected Program $programBantuan;
    protected Program $programKegiatan;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');
        $this->seed(ProgramSeeder::class);

        $this->programBantuan = Program::where('kode', 'BNR')->first();
        $this->programBantuan->update(['survei_wajib' => true, 'jenis' => 'bantuan']);

        $this->programKegiatan = Program::create([
            'kode' => 'KGT',
            'nama' => 'Penyuluhan Gizi Balita Sehat',
            'slug' => 'penyuluhan-gizi-balita-sehat',
            'jenis' => 'kegiatan',
            'deskripsi' => 'Sosialisasi pencegahan stunting',
            'survei_wajib' => false,
            'is_active' => true,
            'urutan' => 99,
        ]);

        $this->manager = User::create([
            'name' => 'Bambang Sudarmono (Manajer)',
            'email' => 'manajer.gsc@test.id',
            'password' => Hash::make('password'),
            'role' => 'manajer',
            'is_active' => true,
        ]);

        $this->admin = User::create([
            'name' => 'Siti Admin Verifikasi',
            'email' => 'admin.verif@test.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->officer = User::create([
            'name' => 'Agus Tim Lapangan',
            'email' => 'agus.lapangan@test.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);
    }

    protected function makeApplication(Program $program, string $status = 'menunggu_keputusan', array $attributes = []): Application
    {
        return Application::create(array_merge([
            'nomor_pengajuan' => 'GSC-' . $program->kode . '-' . rand(1000, 9999),
            'program_id' => $program->id,
            'nama_pemohon' => 'Budi Santoso',
            'nik' => '330101' . rand(1000000000, 9999999999),
            'no_kk' => '330101' . rand(1000000000, 9999999999),
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Mawar No. 45',
            'kelurahan' => 'Sidanegara',
            'kecamatan' => 'Cilacap Tengah',
            'kota_kabupaten' => 'Cilacap',
            'status' => $status,
            'nominal_diajukan' => 3000000,
            'diajukan_at' => now(),
        ], $attributes));
    }

    /**
     * Test 1: Hanya manajer (dan super_admin) yang bisa menyetujui / menolak pengajuan.
     */
    public function test_only_manager_can_approve_or_reject_application(): void
    {
        $app = $this->makeApplication($this->programBantuan, 'menunggu_keputusan');

        // Unauthenticated access
        $resGuest = $this->post(route('manager.approvals.approve', $app->id), [
            'alasan' => 'Disetujui',
            'nilai_disetujui' => 2500000,
        ]);
        $resGuest->assertRedirect(route('login'));

        // Admin verifikasi cannot approve (403 Forbidden)
        $resAdmin = $this->actingAs($this->admin)->post(route('manager.approvals.approve', $app->id), [
            'alasan' => 'Disetujui admin',
            'nilai_disetujui' => 2500000,
        ]);
        $resAdmin->assertForbidden();

        // Tim Program cannot approve (403 Forbidden)
        $resOfficer = $this->actingAs($this->officer)->post(route('manager.approvals.approve', $app->id), [
            'alasan' => 'Disetujui tim program',
            'nilai_disetujui' => 2500000,
        ]);
        $resOfficer->assertForbidden();

        // Manager CAN approve
        $resManager = $this->actingAs($this->manager)->post(route('manager.approvals.approve', $app->id), [
            'alasan' => 'Disetujui oleh manajer program',
            'nilai_disetujui' => 2500000,
        ]);
        $resManager->assertRedirect(route('manager.approvals.index', ['status' => 'disetujui']));
        $resManager->assertSessionHas('success');

        $app->refresh();
        $this->assertContains($app->status, ['disetujui', 'menunggu_jadwal']);

        $this->assertDatabaseHas('approvals', [
            'application_id' => $app->id,
            'manajer_id' => $this->manager->id,
            'keputusan' => 'disetujui',
            'alasan' => 'Disetujui oleh manajer program',
            'nilai_disetujui' => 2500000,
        ]);
    }

    /**
     * Test 2: Alasan penolakan wajib saat menolak pengajuan (min 5 karakter).
     */
    public function test_rejection_requires_mandatory_alasan_reason(): void
    {
        $app = $this->makeApplication($this->programBantuan, 'menunggu_keputusan');

        // Missing alasan
        $resEmpty = $this->actingAs($this->manager)->post(route('manager.approvals.reject', $app->id), [
            'alasan' => '',
        ]);
        $resEmpty->assertSessionHasErrors('alasan');
        $this->assertEquals('menunggu_keputusan', $app->fresh()->status);

        // Alasan too short (< 5 characters)
        $resShort = $this->actingAs($this->manager)->post(route('manager.approvals.reject', $app->id), [
            'alasan' => 'tdk',
        ]);
        $resShort->assertSessionHasErrors('alasan');
        $this->assertEquals('menunggu_keputusan', $app->fresh()->status);

        // Valid rejection
        $resValid = $this->actingAs($this->manager)->post(route('manager.approvals.reject', $app->id), [
            'alasan' => 'Keluarga telah menerima bantuan serupa dari Dinas Sosial bulan lalu.',
        ]);
        $resValid->assertRedirect(route('manager.approvals.index', ['status' => 'ditolak']));
        $resValid->assertSessionHas('success');

        $this->assertEquals('ditolak', $app->fresh()->status);
        $this->assertDatabaseHas('approvals', [
            'application_id' => $app->id,
            'manajer_id' => $this->manager->id,
            'keputusan' => 'ditolak',
            'alasan' => 'Keluarga telah menerima bantuan serupa dari Dinas Sosial bulan lalu.',
        ]);
    }

    /**
     * Test 3: Angka dashboard cocok dengan data riil pada database.
     */
    public function test_dashboard_kpi_cards_match_actual_database_counts(): void
    {
        // 1. Belum diproses
        $this->makeApplication($this->programBantuan, 'diajukan');

        // 2. Menunggu keputusan
        $this->makeApplication($this->programBantuan, 'menunggu_keputusan');
        $this->makeApplication($this->programKegiatan, 'menunggu_keputusan');

        // 3. Disetujui
        $this->makeApplication($this->programBantuan, 'disetujui');

        // 4. Ditolak
        $this->makeApplication($this->programBantuan, 'ditolak');

        // 5. Sedang dilaksanakan
        $this->makeApplication($this->programKegiatan, 'dilaksanakan');

        // 6. Selesai
        $this->makeApplication($this->programKegiatan, 'selesai');

        // Total = 7
        $response = $this->actingAs($this->manager)->get(route('dashboard'));
        $response->assertOk();

        $stats = $response->viewData('stats');

        $this->assertEquals(7, $stats['total_pengajuan'], 'Total pengajuan harus 7');
        $this->assertEquals(1, $stats['belum_diproses'], 'Belum diproses harus 1');
        $this->assertEquals(2, $stats['menunggu_keputusan'], 'Menunggu keputusan harus 2');
        $this->assertEquals(1, $stats['disetujui'], 'Disetujui harus 1');
        $this->assertEquals(1, $stats['ditolak'], 'Ditolak harus 1');
        $this->assertEquals(1, $stats['sedang_dilaksanakan'], 'Sedang dilaksanakan harus 1');
        $this->assertEquals(1, $stats['selesai'], 'Selesai harus 1');
    }

    /**
     * Test 4: Filter dashboard berdasarkan program dan periode.
     */
    public function test_dashboard_filters_by_program_and_periode(): void
    {
        // Program Bantuan: 2 apps
        $app1 = $this->makeApplication($this->programBantuan, 'diajukan', [
            'diajukan_at' => '2026-05-10 10:00:00',
        ]);
        $app2 = $this->makeApplication($this->programBantuan, 'disetujui', [
            'diajukan_at' => '2026-05-15 11:00:00',
        ]);

        // Program Kegiatan: 1 app in different month
        $app3 = $this->makeApplication($this->programKegiatan, 'selesai', [
            'diajukan_at' => '2026-06-20 12:00:00',
        ]);

        // Filter by program Bantuan
        $resProgram = $this->actingAs($this->manager)->get(route('dashboard', [
            'program_id' => $this->programBantuan->id,
        ]));
        $resProgram->assertOk();
        $statsProgram = $resProgram->viewData('stats');
        $this->assertEquals(2, $statsProgram['total_pengajuan']);
        $this->assertEquals(1, $statsProgram['belum_diproses']);
        $this->assertEquals(1, $statsProgram['disetujui']);
        $this->assertEquals(0, $statsProgram['selesai']);

        // Filter by date range (Only May 2026)
        $resDate = $this->actingAs($this->manager)->get(route('dashboard', [
            'periode_tipe' => 'rentang',
            'dari_tanggal' => '2026-05-01',
            'sampai_tanggal' => '2026-05-31',
        ]));
        $resDate->assertOk();
        $statsDate = $resDate->viewData('stats');
        $this->assertEquals(2, $statsDate['total_pengajuan']);

        // Filter by month (June 2026)
        $resMonth = $this->actingAs($this->manager)->get(route('dashboard', [
            'periode_tipe' => 'bulan',
            'bulan' => 6,
            'tahun' => 2026,
        ]));
        $resMonth->assertOk();
        $statsMonth = $resMonth->viewData('stats');
        $this->assertEquals(1, $statsMonth['total_pengajuan']);
        $this->assertEquals(1, $statsMonth['selesai']);
    }

    /**
     * Test 5: Manajer tidak dapat mengedit data pemohon (halaman bersifat read-only).
     */
    public function test_manager_cannot_edit_applicant_data_and_sees_read_only_view(): void
    {
        $app = $this->makeApplication($this->programBantuan, 'terverifikasi', [
            'nama_pemohon' => 'Pramono Anung',
            'nik' => '3301019999990001',
        ]);

        // 1. Manajer dapat melihat antrean dan detail read-only
        $resIndex = $this->actingAs($this->manager)->get(route('manager.applications.index'));
        $resIndex->assertOk();
        $resIndex->assertSee('Pramono Anung');

        $resShow = $this->actingAs($this->manager)->get(route('manager.applications.show', $app->id));
        $resShow->assertOk();
        $resShow->assertSee('Pramono Anung');
        $resShow->assertSee('3301019999990001');

        // Detail halaman manajer tidak boleh memiliki form edit nama_pemohon atau input simpan
        $resShow->assertDontSee('<input name="nama_pemohon"', false);
        $resShow->assertDontSee('Simpan Perubahan Data Pemohon');

        // Pastikan tidak ada route PUT update untuk manajer
        $resPut = $this->actingAs($this->manager)->put("/manajer/pengajuan/{$app->id}", [
            'nama_pemohon' => 'Nama Diretas',
        ]);
        $this->assertTrue(in_array($resPut->status(), [404, 405]));
        $this->assertEquals('Pramono Anung', $app->fresh()->nama_pemohon);
    }

    /**
     * Test 6: Pemantauan Pelaksanaan oleh Manajer.
     */
    public function test_manager_can_monitor_implementations_with_financial_values(): void
    {
        $app = $this->makeApplication($this->programBantuan, 'dilaksanakan');

        $implementation = Implementation::create([
            'application_id' => $app->id,
            'petugas_id' => $this->officer->id,
            'status' => 'dilaksanakan',
            'jadwal_pelaksanaan' => now()->toDateString(),
            'nilai_rencana' => 5000000,
            'nilai_realisasi' => 4800000,
            'laporan' => 'Penyaluran sembako dan modal usaha telah diserahkan bertahap.',
        ]);

        $resList = $this->actingAs($this->manager)->get(route('manager.implementations.index'));
        $resList->assertOk();
        $resList->assertSee('Budi Santoso');
        $resList->assertSee('Agus Tim Lapangan');
        $resList->assertSee('Rp 5.000.000');

        $resDetail = $this->actingAs($this->manager)->get(route('manager.implementations.show', $implementation->id));
        $resDetail->assertOk();
        $resDetail->assertSee('Rp 4.800.000');
        $resDetail->assertSee('Penyaluran sembako dan modal usaha telah diserahkan bertahap.');
    }

    /**
     * Test 7: Laporan dan Ekspor (Excel & PDF) tanpa membocorkan data pribadi (PII).
     */
    public function test_manager_reports_and_exports_without_pii(): void
    {
        $app = $this->makeApplication($this->programBantuan, 'selesai', [
            'nama_pemohon' => 'Siti Rahmawati Rahasia',
            'nik' => '3301018888880002',
        ]);

        Approval::create([
            'application_id' => $app->id,
            'manajer_id' => $this->manager->id,
            'keputusan' => 'disetujui',
            'alasan' => 'Disetujui',
            'nilai_disetujui' => 2000000,
            'decided_at' => now(),
        ]);

        Implementation::create([
            'application_id' => $app->id,
            'petugas_id' => $this->officer->id,
            'status' => 'selesai',
            'nilai_rencana' => 2000000,
            'nilai_realisasi' => 2000000,
        ]);

        // 1. Tampilan Laporan Agregat
        $resReport = $this->actingAs($this->manager)->get(route('manager.reports.index'));
        $resReport->assertOk();
        $resReport->assertSee('Rekapitulasi Penyaluran Bantuan');
        $resReport->assertSee($this->programBantuan->nama);

        // Tidak boleh membocorkan NIK mustahik di laporan agregat
        $resReport->assertDontSee('3301018888880002');
        $resReport->assertDontSee('Siti Rahmawati Rahasia');

        // 2. Ekspor Excel (.xlsx)
        $resExcel = $this->actingAs($this->manager)->get(route('manager.reports.export_excel'));
        $resExcel->assertOk();
        $this->assertStringContainsString('spreadsheetml.sheet', $resExcel->headers->get('Content-Type'));

        // 3. Ekspor PDF (.pdf)
        $resPdf = $this->actingAs($this->manager)->get(route('manager.reports.export_pdf'));
        $resPdf->assertOk();
        $this->assertStringContainsString('application/pdf', $resPdf->headers->get('Content-Type'));
    }

    /**
     * Test 8: Filter program spesifik pada laporan menampilkan rekap by name tanpa NIK/No. HP.
     */
    public function test_manager_reports_and_exports_by_name_when_program_filtered(): void
    {
        $app = $this->makeApplication($this->programBantuan, 'selesai', [
            'nama_pemohon' => 'Ahmad Benah Rumah',
            'nik' => '3301017777770003',
            'no_hp' => '081299998888',
            'kelurahan' => 'Gunungsimping',
            'kecamatan' => 'Cilacap Tengah',
        ]);

        Approval::create([
            'application_id' => $app->id,
            'manajer_id' => $this->manager->id,
            'keputusan' => 'disetujui',
            'alasan' => 'Layak dibantu',
            'nilai_disetujui' => 15000000,
            'decided_at' => now(),
        ]);

        Implementation::create([
            'application_id' => $app->id,
            'petugas_id' => $this->officer->id,
            'status' => 'selesai',
            'nilai_rencana' => 15000000,
            'nilai_realisasi' => 15000000,
        ]);

        // 1. Tampilan Laporan By Name saat filter program dipilih
        $resReport = $this->actingAs($this->manager)->get(route('manager.reports.index', [
            'program_id' => $this->programBantuan->id,
        ]));
        $resReport->assertOk();
        $resReport->assertSee('Tabel Rekapitulasi By Name');
        $resReport->assertSee('Ahmad Benah Rumah');
        $resReport->assertSee('Gunungsimping, Cilacap Tengah');
        $resReport->assertSee('Rp 15.000.000');

        // NIK dan No. HP tetap tidak ditampilkan
        $resReport->assertDontSee('3301017777770003');
        $resReport->assertDontSee('081299998888');

        // 2. Ekspor Excel By Name
        $resExcel = $this->actingAs($this->manager)->get(route('manager.reports.export_excel', [
            'program_id' => $this->programBantuan->id,
        ]));
        $resExcel->assertOk();
        $this->assertStringContainsString('spreadsheetml.sheet', $resExcel->headers->get('Content-Type'));

        // 3. Ekspor PDF By Name
        $resPdf = $this->actingAs($this->manager)->get(route('manager.reports.export_pdf', [
            'program_id' => $this->programBantuan->id,
        ]));
        $resPdf->assertOk();
        $this->assertStringContainsString('application/pdf', $resPdf->headers->get('Content-Type'));
    }
}
