<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Implementation;
use App\Models\ImplementationDocument;
use App\Models\Program;
use App\Models\Survey;
use App\Models\User;
use Database\Seeders\ProgramSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SurveysAndImplementationTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $manager;
    protected User $officerA;
    protected User $officerB;
    protected Program $programBantuan;
    protected Program $programKegiatan;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        $this->seed(ProgramSeeder::class);

        // Program bantuan (survei wajib)
        $this->programBantuan = Program::where('kode', 'BNR')->first();
        $this->programBantuan->update(['survei_wajib' => true, 'jenis' => 'bantuan']);

        // Program kegiatan (survei tidak wajib)
        $this->programKegiatan = Program::create([
            'kode' => 'KGT',
            'nama' => 'Penyuluhan Kesehatan Lansia',
            'slug' => 'penyuluhan-kesehatan-lansia',
            'jenis' => 'kegiatan',
            'deskripsi' => 'Program kegiatan sosial kesehatan',
            'survei_wajib' => false,
            'is_active' => true,
            'urutan' => 99,
        ]);

        $this->admin = User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@gsc.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->manager = User::create([
            'name' => 'Manajer Program',
            'email' => 'manajer@gsc.test',
            'password' => Hash::make('password'),
            'role' => 'manajer',
            'is_active' => true,
        ]);

        $this->officerA = User::create([
            'name' => 'Petugas Lapangan A',
            'email' => 'petugas.a@gsc.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->officerB = User::create([
            'name' => 'Petugas Lapangan B',
            'email' => 'petugas.b@gsc.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);
    }

    /**
     * Helper to create a verified application.
     */
    protected function createVerifiedApplication(Program $program): Application
    {
        return Application::create([
            'nomor_pengajuan' => 'GSC-' . $program->kode . '-2026-' . rand(1000, 9999),
            'program_id' => $program->id,
            'nama_pemohon' => 'Ahmad Subagyo',
            'nik' => '330101' . rand(1000000000, 9999999999),
            'no_hp' => '081234567890',
            'alamat' => 'Jl. Kenanga No. 10',
            'kelurahan' => 'Cilacap Tengah',
            'kecamatan' => 'Cilacap',
            'kota_kabupaten' => 'Cilacap',
            'status' => 'terverifikasi',
            'diajukan_at' => now(),
        ]);
    }

    /**
     * 1. Penjadwalan survei oleh Admin.
     */
    public function test_admin_can_schedule_survey_for_verified_application(): void
    {
        $app = $this->createVerifiedApplication($this->programBantuan);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.applications.schedule_survey', $app->id), [
                'petugas_id' => $this->officerA->id,
                'jadwal_survei' => now()->addDays(2)->format('Y-m-d H:i:s'),
                'catatan' => 'Periksa kondisi fisik rumah dan aset keluarga',
            ]);

        $response->assertRedirect();
        $this->assertEquals('disurvei', $app->fresh()->status);

        $this->assertDatabaseHas('surveys', [
            'application_id' => $app->id,
            'petugas_id' => $this->officerA->id,
            'status' => 'dijadwalkan',
            'catatan' => 'Periksa kondisi fisik rumah dan aset keluarga',
        ]);
    }

    /**
     * 2. Program survei wajib MENGHALANGI lanjut ke menunggu_keputusan sebelum survei selesai.
     */
    public function test_mandatory_survey_blocks_advancing_to_decision_without_completed_survey(): void
    {
        $app = $this->createVerifiedApplication($this->programBantuan);
        $workflow = app(\App\Services\ApplicationWorkflow::class);

        // Try direct transition when survei_wajib is true -> must fail
        [$can, $reason] = $workflow->canTransition($app, 'menunggu_keputusan', $this->admin, 'staf');
        $this->assertFalse($can);
        $this->assertStringContainsString('mewajibkan survei lapangan yang telah selesai', $reason);

        // Even with a scheduled survey that is NOT yet 'selesai'
        Survey::create([
            'application_id' => $app->id,
            'petugas_id' => $this->officerA->id,
            'jadwal_survei' => now(),
            'status' => 'dijadwalkan',
        ]);

        [$can2, $reason2] = $workflow->canTransition($app, 'menunggu_keputusan', $this->admin, 'staf');
        $this->assertFalse($can2);
        $this->assertStringContainsString('mewajibkan survei lapangan yang telah selesai', $reason2);
    }

    /**
     * 3. Program survei TIDAK wajib: Admin bisa langsung meneruskan dari terverifikasi ke menunggu_keputusan.
     */
    public function test_optional_survey_allows_admin_to_forward_directly_to_decision(): void
    {
        $app = $this->createVerifiedApplication($this->programKegiatan);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.applications.forward_decision', $app->id), [
                'catatan_internal' => 'Diteruskan langsung karena program kegiatan tanpa survei fisik.',
            ]);

        $response->assertRedirect();
        $this->assertEquals('menunggu_keputusan', $app->fresh()->status);
    }

    /**
     * 4. Petugas Tim Program mengisi hasil survei: survei selesai dan pengajuan menjadi menunggu_keputusan.
     */
    public function test_tim_program_can_submit_survey_and_advances_application_to_decision(): void
    {
        $app = $this->createVerifiedApplication($this->programBantuan);
        $app->update(['status' => 'disurvei']);

        $survey = Survey::create([
            'application_id' => $app->id,
            'petugas_id' => $this->officerA->id,
            'jadwal_survei' => now(),
            'status' => 'dijadwalkan',
        ]);

        $photoFile1 = UploadedFile::fake()->create('survei_atap.jpg', 300, 'image/jpeg');
        $photoFile2 = UploadedFile::fake()->create('survei_dinding.jpg', 300, 'image/jpeg');

        $response = $this->actingAs($this->officerA)
            ->post(route('tim.surveys.submit', $survey->id), [
                'tanggal_survei' => now()->toDateString(),
                'hasil' => 'Hasil survei menunjukkan atap rumah rapuh dan rawan ambruk. Keluarga berpenghasilan rendah.',
                'rekomendasi' => 'layak',
                'skor_kelayakan' => 88,
                'catatan' => 'Diprioritaskan untuk renovasi atap segera.',
                'foto' => [$photoFile1, $photoFile2],
                'keterangan_foto' => ['Kondisi atap rapuh', 'Dinding retak'],
            ]);

        $response->assertRedirect();

        $survey->refresh();
        $this->assertEquals('selesai', $survey->status);
        $this->assertEquals('layak', $survey->rekomendasi);
        $this->assertEquals(88, $survey->skor_kelayakan);
        $this->assertEquals(2, $survey->photos()->count());

        // Application automatically transitioned to menunggu_keputusan
        $this->assertEquals('menunggu_keputusan', $app->fresh()->status);
    }

    /**
     * 5. Isolasi hak akses: Petugas lain TIDAK BISA mengakses atau mengisi survei yang bukan miliknya (403).
     */
    public function test_officer_cannot_access_or_submit_survey_assigned_to_another_officer(): void
    {
        $app = $this->createVerifiedApplication($this->programBantuan);

        $survey = Survey::create([
            'application_id' => $app->id,
            'petugas_id' => $this->officerA->id, // Assigned to Officer A
            'jadwal_survei' => now(),
            'status' => 'dijadwalkan',
        ]);

        // Officer B tries to view survey of Officer A
        $this->actingAs($this->officerB)
            ->get(route('tim.surveys.show', $survey->id))
            ->assertStatus(403);

        // Officer B tries to submit survey of Officer A
        $this->actingAs($this->officerB)
            ->post(route('tim.surveys.submit', $survey->id), [
                'tanggal_survei' => now()->toDateString(),
                'hasil' => 'Percobaan sabotase oleh petugas lain',
                'rekomendasi' => 'tidak_layak',
                'skor_kelayakan' => 10,
            ])
            ->assertStatus(403);

        $this->assertEquals('dijadwalkan', $survey->fresh()->status);
    }

    /**
     * 6. Pelaksanaan: Admin mengatur penugasan pelaksanaan setelah disetujui manajer.
     */
    public function test_admin_can_setup_implementation_after_manager_approval(): void
    {
        $app = $this->createVerifiedApplication($this->programBantuan);
        $app->update(['status' => 'menunggu_jadwal']);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.applications.setup_implementation', $app->id), [
                'petugas_id' => $this->officerA->id,
                'jadwal_pelaksanaan' => now()->addDays(5)->toDateString(),
                'nilai_rencana' => 15000000,
                'catatan' => 'Penyaluran bertahap material bahan bangunan',
            ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('implementations', [
            'application_id' => $app->id,
            'petugas_id' => $this->officerA->id,
            'nilai_rencana' => 15000000,
            'status' => 'menunggu_jadwal',
        ]);
    }

    /**
     * 7. Tim Program memulai pelaksanaan dan mengunggah dokumen bukti.
     */
    public function test_tim_program_can_start_implementation_and_upload_documents(): void
    {
        $app = $this->createVerifiedApplication($this->programBantuan);
        $app->update(['status' => 'menunggu_jadwal']);

        $impl = Implementation::create([
            'application_id' => $app->id,
            'petugas_id' => $this->officerA->id,
            'jadwal_pelaksanaan' => now()->toDateString(),
            'nilai_rencana' => 10000000,
            'status' => 'menunggu_jadwal',
        ]);

        // Start implementation
        $this->actingAs($this->officerA)
            ->post(route('tim.implementations.start', $impl->id))
            ->assertRedirect();

        $this->assertEquals('dilaksanakan', $impl->fresh()->status);
        $this->assertEquals('dilaksanakan', $app->fresh()->status);

        // Upload evidence documents
        $fakeDoc = UploadedFile::fake()->create('foto_sebelum.jpg', 300, 'image/jpeg');

        $this->actingAs($this->officerA)
            ->post(route('tim.implementations.upload_document', $impl->id), [
                'jenis' => 'foto_sebelum',
                'file_dokumen' => $fakeDoc,
                'keterangan' => 'Kondisi awal sebelum renovasi',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('implementation_documents', [
            'implementation_id' => $impl->id,
            'jenis' => 'foto_sebelum',
            'keterangan' => 'Kondisi awal sebelum renovasi',
        ]);
    }

    /**
     * 8. Program Bantuan: DITOLAK SELESAI jika belum ada minimal satu foto_sesudah dan satu tanda_terima.
     */
    public function test_bantuan_program_cannot_be_completed_without_foto_sesudah_and_tanda_terima(): void
    {
        $app = $this->createVerifiedApplication($this->programBantuan);
        $app->update(['status' => 'dilaksanakan']);

        $impl = Implementation::create([
            'application_id' => $app->id,
            'petugas_id' => $this->officerA->id,
            'status' => 'dilaksanakan',
            'tanggal_mulai' => now()->toDateString(),
            'nilai_rencana' => 10000000,
        ]);

        // Only upload foto_sebelum (no foto_sesudah, no tanda_terima)
        ImplementationDocument::create([
            'implementation_id' => $impl->id,
            'jenis' => 'foto_sebelum',
            'file_path' => 'private/docs/sebelum.jpg',
            'diunggah_oleh' => $this->officerA->id,
        ]);

        // Attempt to finish
        $response = $this->actingAs($this->officerA)
            ->post(route('tim.implementations.finish', $impl->id), [
                'nilai_realisasi' => 10000000,
                'laporan' => 'Pekerjaan renovasi telah selesai dilaksanakan.',
            ]);

        $response->assertSessionHas('error');
        $this->assertEquals('dilaksanakan', $impl->fresh()->status);
        $this->assertEquals('dilaksanakan', $app->fresh()->status);

        // Add foto_sesudah ONLY (still missing tanda_terima)
        ImplementationDocument::create([
            'implementation_id' => $impl->id,
            'jenis' => 'foto_sesudah',
            'file_path' => 'private/docs/sesudah.jpg',
            'diunggah_oleh' => $this->officerA->id,
        ]);

        $response2 = $this->actingAs($this->officerA)
            ->post(route('tim.implementations.finish', $impl->id), [
                'nilai_realisasi' => 10000000,
                'laporan' => 'Pekerjaan renovasi telah selesai dilaksanakan.',
            ]);

        $response2->assertSessionHas('error');
        $this->assertEquals('dilaksanakan', $impl->fresh()->status);
    }

    /**
     * 9. Program Bantuan selesai dengan bukti lengkap: status menjadi selesai & tanggal_selesai terisi.
     */
    public function test_bantuan_program_can_be_completed_with_required_documents_and_sets_tanggal_selesai(): void
    {
        $app = $this->createVerifiedApplication($this->programBantuan);
        $app->update(['status' => 'dilaksanakan']);

        $impl = Implementation::create([
            'application_id' => $app->id,
            'petugas_id' => $this->officerA->id,
            'status' => 'dilaksanakan',
            'tanggal_mulai' => now()->toDateString(),
            'nilai_rencana' => 10000000,
        ]);

        // Attach required evidence
        ImplementationDocument::create([
            'implementation_id' => $impl->id,
            'jenis' => 'foto_sesudah',
            'file_path' => 'private/docs/sesudah.jpg',
            'diunggah_oleh' => $this->officerA->id,
        ]);

        ImplementationDocument::create([
            'implementation_id' => $impl->id,
            'jenis' => 'tanda_terima',
            'file_path' => 'private/docs/kwitansi.pdf',
            'diunggah_oleh' => $this->officerA->id,
        ]);

        $response = $this->actingAs($this->officerA)
            ->post(route('tim.implementations.finish', $impl->id), [
                'nilai_realisasi' => 9850000,
                'laporan' => 'Seluruh pekerjaan bedah rumah selesai 100% dan kunci telah diserahterimakan.',
            ]);

        $response->assertRedirect();

        $impl->refresh();
        $app->refresh();

        $this->assertEquals('selesai', $impl->status);
        $this->assertEquals('selesai', $app->status);
        $this->assertNotNull($impl->tanggal_selesai);
        $this->assertNotNull($app->tanggal_selesai);
        $this->assertEquals(now()->toDateString(), $app->tanggal_selesai->toDateString());
    }

    /**
     * 10. Program berjenis kegiatan: BISA SELESAI tanpa keharusan foto_sesudah dan tanda_terima.
     */
    public function test_kegiatan_program_can_be_completed_without_evidence_documents(): void
    {
        $app = $this->createVerifiedApplication($this->programKegiatan);
        $app->update(['status' => 'dilaksanakan']);

        $impl = Implementation::create([
            'application_id' => $app->id,
            'petugas_id' => $this->officerA->id,
            'status' => 'dilaksanakan',
            'tanggal_mulai' => now()->toDateString(),
            'nilai_rencana' => 5000000,
        ]);

        // Finish without any documents uploaded
        $response = $this->actingAs($this->officerA)
            ->post(route('tim.implementations.finish', $impl->id), [
                'nilai_realisasi' => 5000000,
                'laporan' => 'Kegiatan penyuluhan kesehatan lansia telah sukses diselenggarakan di balai desa.',
            ]);

        $response->assertRedirect();
        $this->assertEquals('selesai', $impl->fresh()->status);
        $this->assertEquals('selesai', $app->fresh()->status);
        $this->assertNotNull($app->fresh()->tanggal_selesai);
    }

    /**
     * 11. Isolasi hak akses pelaksanaan: Petugas lain TIDAK BISA mengakses pelaksanaan petugas berbeda (403).
     */
    public function test_officer_cannot_access_or_manage_implementation_assigned_to_another_officer(): void
    {
        $app = $this->createVerifiedApplication($this->programBantuan);

        $impl = Implementation::create([
            'application_id' => $app->id,
            'petugas_id' => $this->officerA->id, // Assigned to Officer A
            'status' => 'menunggu_jadwal',
        ]);

        // Officer B tries to view
        $this->actingAs($this->officerB)
            ->get(route('tim.implementations.show', $impl->id))
            ->assertStatus(403);

        // Officer B tries to start
        $this->actingAs($this->officerB)
            ->post(route('tim.implementations.start', $impl->id))
            ->assertStatus(403);

        $this->assertEquals('menunggu_jadwal', $impl->fresh()->status);
    }

    /**
     * 12. Pembatalan: Admin atau Manajer bisa membatalkan dengan alasan wajib.
     */
    public function test_admin_and_manager_can_cancel_application_with_mandatory_reason(): void
    {
        $app = $this->createVerifiedApplication($this->programBantuan);

        // 1. Cancel with empty reason fails
        $responseFail = $this->actingAs($this->admin)
            ->post(route('admin.applications.cancel', $app->id), [
                'alasan' => '',
            ]);
        $responseFail->assertSessionHasErrors('alasan');
        $this->assertEquals('terverifikasi', $app->fresh()->status);

        // 2. Admin cancels with valid reason
        $responseAdmin = $this->actingAs($this->admin)
            ->post(route('admin.applications.cancel', $app->id), [
                'alasan' => 'Pemohon mengundurkan diri karena telah pindah domisili keluar kota.',
            ]);
        $responseAdmin->assertRedirect();
        $this->assertEquals('dibatalkan', $app->fresh()->status);
        $this->assertStringContainsString('telah pindah domisili', $app->fresh()->catatan_publik);

        // 3. Manager can also cancel an application
        $app2 = $this->createVerifiedApplication($this->programKegiatan);
        $responseManager = $this->actingAs($this->manager)
            ->post(route('manager.approvals.cancel', $app2->id), [
                'alasan' => 'Program ditunda karena alokasi kuota anggaran dialihkan ke tanggap darurat bencana.',
            ]);
        $responseManager->assertRedirect();
        $this->assertEquals('dibatalkan', $app2->fresh()->status);
    }
}
