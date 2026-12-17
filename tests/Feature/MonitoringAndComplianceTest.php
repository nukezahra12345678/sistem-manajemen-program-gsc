<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Approval;
use App\Models\FollowUp;
use App\Models\Implementation;
use App\Models\Program;
use App\Models\ReviewFlag;
use App\Models\Survey;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\DuplicateDetectionService;
use App\Services\MonitoringAlertService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MonitoringAndComplianceTest extends TestCase
{
    use RefreshDatabase;

    protected User $manager;
    protected User $superAdmin;
    protected User $admin;
    protected User $timProgram;
    protected Program $programA;
    protected Program $programB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->manager = User::create([
            'name' => 'Bambang Sudarmono (Manajer)',
            'email' => 'manajer.test@gsc.id',
            'password' => Hash::make('password'),
            'role' => 'manajer',
            'is_active' => true,
        ]);

        $this->superAdmin = User::create([
            'name' => 'Super Admin GSC',
            'email' => 'superadmin.test@gsc.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->admin = User::create([
            'name' => 'Siti Admin Verifikasi',
            'email' => 'admin.test@gsc.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->timProgram = User::create([
            'name' => 'Agus Tim Lapangan',
            'email' => 'agus.test@gsc.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->programA = Program::create([
            'kode' => 'PDK',
            'nama' => 'Program Bantuan Pendidikan',
            'slug' => 'program-bantuan-pendidikan',
            'deskripsi' => 'Bantuan biaya operasional pendidikan siswa dhuafa.',
            'jenis' => 'bantuan',
            'survei_wajib' => true,
            'is_active' => true,
            'urutan' => 1,
        ]);

        $this->programB = Program::create([
            'kode' => 'KST',
            'nama' => 'Program Bantuan Kesehatan',
            'slug' => 'program-bantuan-kesehatan',
            'deskripsi' => 'Bantuan pengobatan dan alat kesehatan.',
            'jenis' => 'bantuan',
            'survei_wajib' => true,
            'is_active' => true,
            'urutan' => 2,
        ]);
    }

    protected function makeApplication(Program $program, array $attributes = []): Application
    {
        static $counter = 1000;
        $counter++;

        return Application::create(array_merge([
            'nomor_pengajuan' => 'GSC-' . $program->kode . '-' . $counter,
            'program_id' => $program->id,
            'nama_pemohon' => 'Budi Santoso',
            'nik' => '320112345678' . rand(1000, 9999),
            'no_kk' => '320112345678' . rand(1000, 9999),
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Merdeka No. 10 RT 01 RW 02 Bandung',
            'kelurahan' => 'Coblong',
            'kecamatan' => 'Dago',
            'kota_kabupaten' => 'Bandung',
            'status' => 'diajukan',
            'diajukan_at' => now(),
            'ada_indikasi_duplikat' => false,
        ], $attributes));
    }

    /**
     * Test 1: Duplicate Detection across programs (NIK, KK, HP, Address similarity).
     */
    public function test_duplicate_detection_matches_cross_program_and_stores_reasons(): void
    {
        $existing = $this->makeApplication($this->programA, [
            'nama_pemohon' => 'Budi Santoso',
            'nik' => '3201123456780001',
            'no_kk' => '3201123456780002',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Merdeka No. 10 RT 01 RW 02 Bandung',
        ]);

        $detector = app(DuplicateDetectionService::class);

        // Submitting to different program with same NIK & phone with different format
        $incomingData = [
            'nama_pemohon' => 'Budi S.',
            'nik' => '3201123456780001',
            'no_kk' => '3201123456780002',
            'no_hp' => '+62 812-3456-7890',
            'alamat' => 'Jl. Merdeka No. 10, RT 01/RW 02, Bandung',
        ];

        $result = $detector->check($incomingData, $this->programB->id);

        $this->assertTrue($result['is_duplicate']);
        $this->assertStringContainsString('NIK', $result['keterangan']);
        $this->assertStringContainsString('KK', $result['keterangan']);
        $this->assertStringContainsString('HP', $result['keterangan']);
        $this->assertNotEmpty($result['matches']);

        // Check related applications helper on Application model
        $newApp = $this->makeApplication($this->programB, [
            'nama_pemohon' => 'Budi S.',
            'nik' => '3201123456780001',
            'no_kk' => '3201123456780002',
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Merdeka No. 10 Bandung',
            'ada_indikasi_duplikat' => true,
            'keterangan_duplikat' => $result['keterangan'],
        ]);

        $related = $newApp->getRelatedApplications();
        $this->assertTrue($related->contains('id', $existing->id));
    }

    /**
     * Test 2: Rule 1 - Duplicate Alert.
     */
    public function test_monitoring_alert_rule_duplicate(): void
    {
        $this->makeApplication($this->programA, [
            'ada_indikasi_duplikat' => true,
            'keterangan_duplikat' => 'NIK sama dengan pengajuan lain',
        ]);

        $alertService = app(MonitoringAlertService::class);
        $alerts = $alertService->getAllAlerts();

        $this->assertGreaterThanOrEqual(1, $alerts['duplikat']['count_active']);
    }

    /**
     * Test 3: Rule 2 - Stale Status Alert (> 7 days config).
     */
    public function test_monitoring_alert_rule_stale_status(): void
    {
        config(['monitoring.status_stale_days' => 7]);

        // Application updated 10 days ago and not in finished/rejected state
        $staleApp = $this->makeApplication($this->programA, [
            'status' => 'diperiksa',
            'updated_at' => Carbon::now()->subDays(10),
        ]);
        // Avoid auto updated_at override on save
        $staleApp->timestamps = false;
        $staleApp->updated_at = Carbon::now()->subDays(10);
        $staleApp->save();

        // Fresh application updated yesterday
        $this->makeApplication($this->programA, [
            'status' => 'diperiksa',
            'updated_at' => Carbon::now()->subDays(1),
        ]);

        $alertService = app(MonitoringAlertService::class);
        $alerts = $alertService->getAllAlerts();

        $this->assertEquals(1, $alerts['tertahan_status']['count_active']);
        $this->assertEquals($staleApp->id, $alerts['tertahan_status']['items']->first()['application']->id);
    }

    /**
     * Test 4: Rule 3 - Overdue Implementation Alert.
     */
    public function test_monitoring_alert_rule_overdue_implementation(): void
    {
        $app = $this->makeApplication($this->programA, [
            'status' => 'dilaksanakan',
        ]);

        Implementation::create([
            'application_id' => $app->id,
            'petugas_id' => $this->timProgram->id,
            'status' => 'dilaksanakan',
            'jadwal_pelaksanaan' => Carbon::yesterday(),
        ]);

        $alertService = app(MonitoringAlertService::class);
        $alerts = $alertService->getAllAlerts();

        $this->assertGreaterThanOrEqual(1, $alerts['lewat_jadwal']['count_active']);
        $this->assertEquals($app->id, $alerts['lewat_jadwal']['items']->first()['application']->id);
    }

    /**
     * Test 5: Rule 4 - Realization Exceeds Plan Alert.
     */
    public function test_monitoring_alert_rule_realization_exceeds_plan(): void
    {
        $app = $this->makeApplication($this->programA, [
            'status' => 'dilaksanakan',
        ]);

        Implementation::create([
            'application_id' => $app->id,
            'petugas_id' => $this->timProgram->id,
            'status' => 'dilaksanakan',
            'nilai_rencana' => 5000000,
            'nilai_realisasi' => 7500000, // exceeds plan
        ]);

        $alertService = app(MonitoringAlertService::class);
        $alerts = $alertService->getAllAlerts();

        $this->assertGreaterThanOrEqual(1, $alerts['realisasi_melebihi_rencana']['count_active']);
        $this->assertEquals($app->id, $alerts['realisasi_melebihi_rencana']['items']->first()['application']->id);
    }

    /**
     * Test 6: Rule 5 - Approved Application with Unfavorable Survey Recommendation.
     */
    public function test_monitoring_alert_rule_unfavorable_survey_approved(): void
    {
        $app = $this->makeApplication($this->programA, [
            'status' => 'disetujui',
        ]);

        Survey::create([
            'application_id' => $app->id,
            'petugas_id' => $this->timProgram->id,
            'status' => 'selesai',
            'rekomendasi' => 'tidak_layak', // unfavorable survey
        ]);

        $alertService = app(MonitoringAlertService::class);
        $alerts = $alertService->getAllAlerts();

        $this->assertGreaterThanOrEqual(1, $alerts['survei_tidak_layak']['count_active']);
        $this->assertEquals($app->id, $alerts['survei_tidak_layak']['items']->first()['application']->id);
    }

    /**
     * Test 7: Rule 6 - Multiple Assistance Received within 12 Months.
     */
    public function test_monitoring_alert_rule_multiple_assistance_in_12_months(): void
    {
        $sameNik = '3201098765430005';

        // 1st assistance approved 3 months ago
        $this->makeApplication($this->programA, [
            'nik' => $sameNik,
            'status' => 'selesai',
            'diajukan_at' => Carbon::now()->subMonths(3),
        ]);

        // 2nd assistance approved this month
        $this->makeApplication($this->programB, [
            'nik' => $sameNik,
            'status' => 'disetujui',
            'diajukan_at' => Carbon::now()->subWeeks(1),
        ]);

        $alertService = app(MonitoringAlertService::class);
        $alerts = $alertService->getAllAlerts();

        $this->assertGreaterThanOrEqual(1, $alerts['bantuan_ganda_12_bulan']['count_active']);
    }

    /**
     * Test 8: Manager marking alert as reviewed with required notes (review_flags table).
     */
    public function test_manager_can_review_and_mark_alert_with_notes(): void
    {
        $app = $this->makeApplication($this->programA, [
            'ada_indikasi_duplikat' => true,
            'keterangan_duplikat' => 'Indikasi duplikat lintas program',
        ]);

        $alertService = app(MonitoringAlertService::class);
        $this->assertEquals(1, $alertService->getAllAlerts('duplikat')['duplikat']['count_active']);

        $response = $this->actingAs($this->manager)->post(route('manager.alerts.review', $app), [
            'jenis' => 'duplikat',
            'catatan' => 'Sudah diverifikasi langsung, pemohon adalah kembar serumah dan program berbeda.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('review_flags', [
            'application_id' => $app->id,
            'jenis' => 'duplikat',
            'ditinjau_oleh' => $this->manager->id,
            'catatan' => 'Sudah diverifikasi langsung, pemohon adalah kembar serumah dan program berbeda.',
        ]);

        // Active unreviewed count should now be 0 for this item
        $this->assertEquals(0, $alertService->getAllAlerts('duplikat')['duplikat']['count_active']);
    }

    /**
     * Test 9: Completed applications automatically enter follow-up queue after 30 days.
     */
    public function test_completed_applications_queue_for_follow_up_after_30_days(): void
    {
        config(['monitoring.follow_up_days' => 30]);

        // Application completed 35 days ago (should enter follow-up queue)
        $needFollowUpApp = $this->makeApplication($this->programA, [
            'status' => 'selesai',
            'updated_at' => Carbon::now()->subDays(35),
        ]);
        Implementation::create([
            'application_id' => $needFollowUpApp->id,
            'petugas_id' => $this->timProgram->id,
            'status' => 'selesai',
            'tanggal_selesai' => Carbon::now()->subDays(35)->toDateString(),
        ]);

        // Application completed only 5 days ago (should NOT enter pending queue yet)
        $recentCompletedApp = $this->makeApplication($this->programA, [
            'status' => 'selesai',
            'updated_at' => Carbon::now()->subDays(5),
        ]);
        Implementation::create([
            'application_id' => $recentCompletedApp->id,
            'petugas_id' => $this->timProgram->id,
            'status' => 'selesai',
            'tanggal_selesai' => Carbon::now()->subDays(5)->toDateString(),
        ]);

        $response = $this->actingAs($this->timProgram)->get(route('tim.follow_ups.index', ['tab' => 'perlu']));
        $response->assertStatus(200);
        $response->assertSee($needFollowUpApp->nomor_pengajuan);
        $response->assertDontSee($recentCompletedApp->nomor_pengajuan);
    }

    /**
     * Test 10: Tim program can record follow-up and manager sees the summary.
     */
    public function test_tim_program_records_follow_up_and_manager_views_summary(): void
    {
        $app = $this->makeApplication($this->programA, [
            'status' => 'selesai',
            'updated_at' => Carbon::now()->subDays(40),
        ]);

        $response = $this->actingAs($this->timProgram)->post(route('tim.follow_ups.store', $app), [
            'tanggal' => Carbon::today()->toDateString(),
            'sesuai_tujuan' => '1',
            'hasil' => 'Peralatan usaha warung telah beroperasi dan penerima bertambah omzetnya.',
            'catatan' => 'Bisa dipertimbangkan untuk program pembinaan UMKM lanjutan.',
        ]);

        $response->assertRedirect(route('tim.follow_ups.index'));
        $this->assertDatabaseHas('follow_ups', [
            'application_id' => $app->id,
            'petugas_id' => $this->timProgram->id,
            'sesuai_tujuan' => true,
        ]);

        // Manager views the follow up evaluation dashboard
        $managerResponse = $this->actingAs($this->manager)->get(route('manager.follow_ups.index'));
        $managerResponse->assertStatus(200);
        $managerResponse->assertSee('Sesuai Tujuan');
        $managerResponse->assertSee($app->nama_pemohon);
    }

    /**
     * Test 11: Activity Log access and immutability (strictly no edit/delete endpoints).
     */
    public function test_activity_log_authorization_and_immutability(): void
    {
        // Record test activity
        ActivityLogger::log('uji_coba_audit', $this->programA, 'Uji coba log aktivitas', ['lama' => 'A'], ['baru' => 'B'], $this->manager);

        // Manager and Super Admin have read access
        $this->actingAs($this->manager)->get(route('manager.activity_logs.index'))->assertStatus(200)->assertSee('Uji coba log aktivitas');
        $this->actingAs($this->superAdmin)->get(route('admin.activity_logs.index'))->assertStatus(200)->assertSee('Uji coba log aktivitas');

        // Normal admin and field staff cannot access activity logs (403 Forbidden)
        $this->actingAs($this->admin)->get(route('manager.activity_logs.index'))->assertStatus(403);
        $this->actingAs($this->timProgram)->get(route('manager.activity_logs.index'))->assertStatus(403);

        // Immutability: STRICTLY NO edit or delete routes exist
        $this->actingAs($this->manager)->put('/manajer/log-aktivitas/1')->assertStatus(404);
        $this->actingAs($this->manager)->delete('/manajer/log-aktivitas/1')->assertStatus(404);
        $this->actingAs($this->superAdmin)->delete('/admin/log-aktivitas/1')->assertStatus(404);
    }
}
