<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\Program;
use App\Models\User;
use Database\Seeders\ProgramSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApplicationWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $manager;
    protected User $programTeam;
    protected Program $benahRumah;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('local');

        // Seed default programs
        $this->seed(ProgramSeeder::class);
        $this->benahRumah = Program::where('kode', 'BNR')->first();

        // Create staff users
        $this->admin = User::create([
            'name' => 'Admin Verifikasi',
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

        $this->programTeam = User::create([
            'name' => 'Tim Lapangan',
            'email' => 'program@gsc.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);
    }

    /**
     * 1. Test pengajuan baru program Benah Rumah lengkap dengan dynamic form & upload file.
     */
    public function test_public_can_submit_new_application_for_benah_rumah(): void
    {
        $payload = [
            'nama_pemohon' => 'Ahmad Dahlan',
            'nik' => '3201123456780001',
            'no_kk' => '3201123456780002',
            'no_hp' => '081234567890',
            'email' => 'ahmad@example.com',
            'alamat' => 'Kampung Cibinong RT 03 RW 02 No. 12',
            'kelurahan' => 'Cibinong',
            'kecamatan' => 'Cibinong',
            'kota_kabupaten' => 'Bogor',
            'jawaban' => [
                'status_kepemilikan' => 'Sendiri',
                'luas_rumah' => 'Sedang (36 - 45 m² / 5x7 M)',
                'kondisi_atap' => 'Genteng',
                'kondisi_dinding' => 'Semi Tembok',
                'kondisi_lantai' => 'Semen / Plester',
                'sumber_air' => 'Sumur Gali',
                'fasilitas_mck' => 'Sendiri di Dalam Rumah',
                'daya_listrik' => 'PLN 450 VA',
                'bagian_rusak' => 'Atap bocor parah dan dinding belakang retak',
                'pekerjaan_kepala_keluarga' => 'Buruh / Serabutan',
                'jumlah_penghuni' => 5,
                'penghasilan_bulanan' => 1200000,
                'deskripsi_kondisi' => 'Tinggal bersama istri dan 3 anak di rumah warisan dengan atap bocor parah dan dinding anyaman bambu lapuk. Bekerja sebagai buruh serabutan dengan penghasilan Rp 1.200.000/bulan.',
                'bantuan_lembaga_lain' => 'Belum Pernah Sama Sekali',
            ],
            'dokumen' => [],
        ];

        // Attach fake files for all requirements
        foreach ($this->benahRumah->requirements as $req) {
            $payload['dokumen'][$req->id] = UploadedFile::fake()->create("dok_{$req->id}.pdf", 300, 'application/pdf');
        }

        $response = $this->post(route('public.programs.store', $this->benahRumah->slug), $payload);

        $response->assertRedirect();

        $this->assertDatabaseHas('applications', [
            'program_id' => $this->benahRumah->id,
            'nama_pemohon' => 'Ahmad Dahlan',
            'nik' => '3201123456780001',
            'status' => 'diajukan',
            'ada_indikasi_duplikat' => false,
        ]);

        $application = Application::where('nik', '3201123456780001')->first();
        $this->assertNotNull($application);
        $this->assertStringStartsWith('GSC-BNR-', $application->nomor_pengajuan);
        $this->assertEquals(4, $application->documents()->count());
        $this->assertDatabaseHas('status_histories', [
            'application_id' => $application->id,
            'ke_status' => 'diajukan',
            'aktor' => 'pemohon',
        ]);
    }

    /**
     * 2. Test deteksi indikasi duplikat saat NIK yang sama diajukan ulang.
     */
    public function test_duplicate_indicator_is_detected_when_nik_already_registered(): void
    {
        // First submission using generator
        $nomorAwal = app(\App\Services\ApplicationNumberGenerator::class)->generate($this->benahRumah);
        Application::create([
            'nomor_pengajuan' => $nomorAwal,
            'program_id' => $this->benahRumah->id,
            'nama_pemohon' => 'Budi Santoso',
            'nik' => '3201999999990001',
            'no_hp' => '089912345678',
            'alamat' => 'Jl. Merdeka No 1',
            'status' => 'diajukan',
            'diajukan_at' => now(),
        ]);

        // Second submission with identical NIK
        $payload = [
            'nama_pemohon' => 'Budi Santoso Baru',
            'nik' => '3201999999990001', // Same NIK
            'no_hp' => '089988887777',
            'alamat' => 'Jl. Raya Baru No 2',
            'jawaban' => [
                'status_kepemilikan' => 'Sendiri',
                'luas_rumah' => 'Sedang (36 - 45 m² / 5x7 M)',
                'kondisi_atap' => 'Genteng',
                'kondisi_dinding' => 'Semi Tembok',
                'kondisi_lantai' => 'Semen / Plester',
                'sumber_air' => 'Sumur Gali',
                'fasilitas_mck' => 'Sendiri di Dalam Rumah',
                'daya_listrik' => 'PLN 450 VA',
                'bagian_rusak' => 'Atap bocor parah dan dinding belakang retak',
                'pekerjaan_kepala_keluarga' => 'Buruh / Serabutan',
                'jumlah_penghuni' => 5,
                'penghasilan_bulanan' => 1200000,
                'deskripsi_kondisi' => 'Tinggal bersama istri dan 3 anak di rumah warisan dengan atap bocor parah dan dinding anyaman bambu lapuk. Bekerja sebagai buruh serabutan dengan penghasilan Rp 1.200.000/bulan.',
                'bantuan_lembaga_lain' => 'Belum Pernah Sama Sekali',
            ],
            'dokumen' => [],
        ];

        foreach ($this->benahRumah->requirements as $req) {
            $payload['dokumen'][$req->id] = UploadedFile::fake()->create("file_{$req->id}.jpg", 200, 'image/jpeg');
        }

        $response = $this->post(route('public.programs.store', $this->benahRumah->slug), $payload);
        $response->assertRedirect();

        $secondApp = Application::where('nama_pemohon', 'Budi Santoso Baru')->first();
        $this->assertNotNull($secondApp);
        $this->assertTrue((bool) $secondApp->ada_indikasi_duplikat);
        $this->assertStringContainsString('3201999999990001', $secondApp->keterangan_duplikat);
    }

    /**
     * 3. Test cek status menggunakan nomor pengajuan + nomor HP.
     */
    public function test_public_can_track_status_with_application_number_and_phone(): void
    {
        $app = Application::create([
            'nomor_pengajuan' => 'GSC-BNR-2026-0010',
            'program_id' => $this->benahRumah->id,
            'nama_pemohon' => 'Siti Aisyah',
            'nik' => '3201777777770001',
            'no_hp' => '081299990000',
            'alamat' => 'Jl. Melati No. 5',
            'status' => 'diajukan',
            'diajukan_at' => now(),
        ]);

        // Success tracking with matching phone
        $response = $this->post(route('public.tracking.search'), [
            'nomor_pengajuan' => 'GSC-BNR-2026-0010',
            'no_hp' => '081299990000',
        ]);
        $response->assertStatus(200);
        $response->assertSee('GSC-BNR-2026-0010');
        $response->assertSee('Siti Aisyah');

        // Fail tracking with wrong phone
        $failResponse = $this->post(route('public.tracking.search'), [
            'nomor_pengajuan' => 'GSC-BNR-2026-0010',
            'no_hp' => '081211112222',
        ]);
        $failResponse->assertSessionHas('error');
    }

    /**
     * 3b. Test cek status & riwayat menggunakan NIK KTP + nomor HP.
     */
    public function test_public_can_track_status_and_history_with_nik_and_phone(): void
    {
        $app1 = Application::create([
            'nomor_pengajuan' => 'GSC-BNR-2026-0011',
            'program_id' => $this->benahRumah->id,
            'nama_pemohon' => 'Bambang Sudarmono',
            'nik' => '3301011234560001',
            'no_hp' => '081322334455',
            'alamat' => 'Desa Karangmangu RT 01 RW 02',
            'status' => 'diperiksa',
            'diajukan_at' => now()->subDays(2),
        ]);

        $app2 = Application::create([
            'nomor_pengajuan' => 'GSC-BNR-2026-0012',
            'program_id' => $this->benahRumah->id,
            'nama_pemohon' => 'Bambang Sudarmono',
            'nik' => '3301011234560001',
            'no_hp' => '081322334455',
            'alamat' => 'Desa Karangmangu RT 01 RW 02',
            'status' => 'disurvei',
            'diajukan_at' => now()->subDay(),
        ]);

        // Track with NIK and Phone
        $response = $this->post(route('public.tracking.search'), [
            'mode' => 'nik',
            'nik' => '3301011234560001',
            'no_hp' => '081322334455',
        ]);

        $response->assertStatus(200);
        $response->assertSee('Bambang Sudarmono');
        $response->assertSee('GSC-BNR-2026-0011');
        $response->assertSee('GSC-BNR-2026-0012');
        $response->assertSee('2 Pengajuan');

        // Can navigate to detail page with session
        $detailResponse = $this->get(route('public.tracking.show', [
            'nomor_pengajuan' => 'GSC-BNR-2026-0012',
        ]));
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('GSC-BNR-2026-0012');

        // Can view history page
        $historyResponse = $this->get(route('public.tracking.history'));
        $historyResponse->assertStatus(200);
        $historyResponse->assertSee('Bambang Sudarmono');
    }

    /**
     * 3c. Test pemohon bisa lacak status hanya dengan salah satu: NIK saja atau No. HP saja.
     */
    public function test_public_can_track_status_with_either_nik_only_or_phone_only(): void
    {
        Application::create([
            'nomor_pengajuan' => 'GSC-BNR-2026-0099',
            'program_id' => $this->benahRumah->id,
            'nama_pemohon' => 'Ahmad Solihin',
            'nik' => '3301019876543210',
            'no_hp' => '081988776655',
            'alamat' => 'Jl. Merdeka No. 9, Sidakaya, Cilacap Selatan',
            'status' => 'diperiksa',
            'diajukan_at' => now(),
        ]);

        // 1. Track with NIK only
        $nikResponse = $this->post(route('public.tracking.search'), [
            'search_by' => 'nik',
            'nik' => '3301019876543210',
        ]);
        $nikResponse->assertStatus(200);
        $nikResponse->assertSee('Ahmad Solihin');
        $nikResponse->assertSee('GSC-BNR-2026-0099');

        // 2. Track with Phone only
        $phoneResponse = $this->post(route('public.tracking.search'), [
            'search_by' => 'no_hp',
            'no_hp' => '081988776655',
        ]);
        $phoneResponse->assertStatus(200);
        $phoneResponse->assertSee('Ahmad Solihin');
        $phoneResponse->assertSee('GSC-BNR-2026-0099');

        // 3. Track with neither fails cleanly
        $emptyResponse = $this->post(route('public.tracking.search'), []);
        $emptyResponse->assertSessionHas('error');
    }

    /**
     * 4. Test admin periksa berkas, tandai perlu_diperbaiki, dan minta perbaikan ke pemohon.
     */
    public function test_admin_can_mark_document_as_needs_repair_and_request_repair(): void
    {
        $app = Application::create([
            'nomor_pengajuan' => 'GSC-BNR-2026-0020',
            'program_id' => $this->benahRumah->id,
            'nama_pemohon' => 'Rahmat Hidayat',
            'nik' => '3201555555550001',
            'no_hp' => '081344445555',
            'alamat' => 'Jl. Cempaka No. 8',
            'status' => 'diperiksa',
            'diajukan_at' => now(),
        ]);

        $doc = ApplicationDocument::create([
            'application_id' => $app->id,
            'requirement_id' => $this->benahRumah->requirements->first()->id,
            'jenis_dokumen' => 'KTP Pemohon',
            'file_path' => 'private/documents/test_ktp.pdf',
            'nama_asli' => 'ktp.pdf',
            'mime_type' => 'application/pdf',
            'ukuran_kb' => 150,
            'status' => 'menunggu',
        ]);

        // Admin marks doc as 'perlu_diperbaiki'
        $this->actingAs($this->admin)
            ->post(route('admin.documents.review', $doc->id), [
                'status' => 'perlu_diperbaiki',
                'catatan' => 'Foto KTP buram dan terpotong di bagian NIK.',
            ])
            ->assertRedirect();

        $this->assertEquals('perlu_diperbaiki', $doc->fresh()->status);

        // Admin requests repair from applicant
        $this->actingAs($this->admin)
            ->post(route('admin.applications.request_repair', $app->id), [
                'catatan_publik' => 'Mohon unggah ulang foto KTP yang jelas dan tidak buram.',
            ])
            ->assertRedirect();

        $this->assertEquals('perlu_perbaikan', $app->fresh()->status);
        $this->assertEquals('Mohon unggah ulang foto KTP yang jelas dan tidak buram.', $app->fresh()->catatan_publik);
    }

    /**
     * 5. Test pemohon unggah ulang dokumen perbaikan dan status kembali 'diperiksa'.
     */
    public function test_applicant_can_reupload_document_and_status_returns_to_reviewed(): void
    {
        $app = Application::create([
            'nomor_pengajuan' => 'GSC-BNR-2026-0030',
            'program_id' => $this->benahRumah->id,
            'nama_pemohon' => 'Hendra Gunawan',
            'nik' => '3201666666660001',
            'no_hp' => '081377778888',
            'alamat' => 'Jl. Dahlia No. 12',
            'status' => 'perlu_perbaikan',
            'diajukan_at' => now(),
        ]);

        $doc = ApplicationDocument::create([
            'application_id' => $app->id,
            'requirement_id' => $this->benahRumah->requirements->first()->id,
            'jenis_dokumen' => 'Foto Kondisi Rumah',
            'file_path' => 'private/documents/old_photo.jpg',
            'nama_asli' => 'old_photo.jpg',
            'mime_type' => 'image/jpeg',
            'ukuran_kb' => 200,
            'status' => 'perlu_diperbaiki',
            'catatan' => 'Foto bagian atap belum disertakan.',
        ]);

        // Simulate authorized tracking session
        $this->withSession(['verified_tracking_application_id' => $app->id])
            ->post(route('public.tracking.reupload', $doc->id), [
                'file_dokumen' => UploadedFile::fake()->create('foto_atap_jelas.jpg', 400, 'image/jpeg'),
                'catatan_pemohon' => 'Sudah saya ambil foto atap bagian dalam dan luar.',
            ])
            ->assertRedirect();

        $this->assertEquals('menunggu', $doc->fresh()->status);
        // Because no more 'perlu_diperbaiki' docs remain, status transitions back to 'diperiksa'
        $this->assertEquals('diperiksa', $app->fresh()->status);
    }

    /**
     * 6. Test ADMIN DILARANG menyetujui atau menolak permohonan bantuan (Policy 403).
     */
    public function test_admin_cannot_approve_or_reject_application(): void
    {
        $app = Application::create([
            'nomor_pengajuan' => 'GSC-BNR-2026-0040',
            'program_id' => $this->benahRumah->id,
            'nama_pemohon' => 'Kurniawan',
            'nik' => '3201888888880001',
            'no_hp' => '081399990000',
            'alamat' => 'Jl. Mawar No. 3',
            'status' => 'menunggu_keputusan',
            'diajukan_at' => now(),
        ]);

        // Admin attempts approval -> Must be 403 Forbidden
        $this->actingAs($this->admin)
            ->post(route('manager.approvals.approve', $app->id), [
                'alasan' => 'Layak menurut admin',
                'nilai_disetujui' => 20000000,
            ])
            ->assertForbidden();

        // Admin attempts rejection -> Must be 403 Forbidden
        $this->actingAs($this->admin)
            ->post(route('manager.approvals.reject', $app->id), [
                'alasan' => 'Ditolak menurut admin',
            ])
            ->assertForbidden();
    }

    /**
     * 7. Test manajer menyetujui permohonan dengan nominal bantuan dan alasan wajib.
     */
    public function test_manager_can_approve_application_with_amount_and_reason(): void
    {
        $app = Application::create([
            'nomor_pengajuan' => 'GSC-BNR-2026-0050',
            'program_id' => $this->benahRumah->id,
            'nama_pemohon' => 'Iskandar',
            'nik' => '3201444444440001',
            'no_hp' => '081233334444',
            'alamat' => 'Jl. Kenanga No. 7',
            'status' => 'menunggu_keputusan',
            'diperiksa_oleh' => $this->admin->id, // Inspected by admin (segregation preserved)
            'diajukan_at' => now(),
        ]);

        $this->actingAs($this->manager)
            ->post(route('manager.approvals.approve', $app->id), [
                'alasan' => 'Disetujui berdasarkan hasil verifikasi dan kondisi mustahik sangat mendesak.',
                'nilai_disetujui' => 25000000,
            ])
            ->assertRedirect(route('manager.approvals.index', ['status' => 'disetujui']));

        // Status moves to disetujui then automatically to menunggu_jadwal for execution
        $this->assertEquals('menunggu_jadwal', $app->fresh()->status);

        $this->assertDatabaseHas('approvals', [
            'application_id' => $app->id,
            'manajer_id' => $this->manager->id,
            'keputusan' => 'disetujui',
            'nilai_disetujui' => 25000000.00,
        ]);

        $this->assertDatabaseHas('implementations', [
            'application_id' => $app->id,
            'status' => 'menunggu_jadwal',
            'nilai_rencana' => 25000000.00,
        ]);

        $this->assertDatabaseHas('activity_logs', [
            'subject_id' => $app->id,
            'user_id' => $this->manager->id,
        ]);
    }

    /**
     * Test manajer menyetujui program Beasiswa Anak Asuh dengan memilih skema lanjutan / insidental.
     */
    public function test_manager_can_approve_beasiswa_anak_asuh_with_skema(): void
    {
        $beasiswa = Program::where('kode', 'BAA')->first();

        $app = Application::create([
            'nomor_pengajuan' => 'GSC-BAA-2026-0099',
            'program_id' => $beasiswa->id,
            'nama_pemohon' => 'Siti Aisyah',
            'nik' => '3201123456780099',
            'no_kk' => '3201123456780098',
            'no_hp' => '081299998888',
            'alamat' => 'Cilacap Selatan',
            'status' => 'menunggu_keputusan',
            'diajukan_at' => now(),
        ]);

        // Validation fails if skema_bantuan is missing for Beasiswa Anak Asuh
        $this->actingAs($this->manager)
            ->post(route('manager.approvals.approve', $app->id), [
                'alasan' => 'Layak dibantu untuk SPP',
                'nilai_disetujui' => 1500000,
            ])
            ->assertSessionHasErrors('skema_bantuan');

        // Approve with skema_bantuan = lanjutan
        $this->actingAs($this->manager)
            ->post(route('manager.approvals.approve', $app->id), [
                'alasan' => 'Disetujui sebagai anak binaan tetap beasiswa rutin bulanan.',
                'nilai_disetujui' => 2000000,
                'skema_bantuan' => 'lanjutan',
            ])
            ->assertRedirect(route('manager.approvals.index', ['status' => 'disetujui']));

        $this->assertDatabaseHas('approvals', [
            'application_id' => $app->id,
            'keputusan' => 'disetujui',
            'skema_bantuan' => 'lanjutan',
            'nilai_disetujui' => 2000000.00,
        ]);
    }

    /**
     * 8. Test manajer menolak permohonan dengan alasan wajib.
     */
    public function test_manager_can_reject_application_with_mandatory_reason(): void
    {
        $app = Application::create([
            'nomor_pengajuan' => 'GSC-BNR-2026-0060',
            'program_id' => $this->benahRumah->id,
            'nama_pemohon' => 'Zainuddin',
            'nik' => '3201222222220001',
            'no_hp' => '081255556666',
            'alamat' => 'Jl. Anggrek No. 11',
            'status' => 'menunggu_keputusan',
            'diperiksa_oleh' => $this->admin->id,
            'diajukan_at' => now(),
        ]);

        $this->actingAs($this->manager)
            ->post(route('manager.approvals.reject', $app->id), [
                'alasan' => 'Penghasilan pemohon melebihi batas nishab mustahik dan rumah berada di tanah sengketa.',
            ])
            ->assertRedirect(route('manager.approvals.index', ['status' => 'ditolak']));

        $this->assertEquals('ditolak', $app->fresh()->status);

        $this->assertDatabaseHas('approvals', [
            'application_id' => $app->id,
            'manajer_id' => $this->manager->id,
            'keputusan' => 'ditolak',
        ]);
    }

    /**
     * 9. Test aturan pemisahan tugas (Segregation of Duties): Pengguna dilarang memutuskan aplikasi yang diverifikasinya sendiri.
     */
    public function test_segregation_of_duties_prevents_inspector_from_approving_same_application(): void
    {
        $app = Application::create([
            'nomor_pengajuan' => 'GSC-BNR-2026-0070',
            'program_id' => $this->benahRumah->id,
            'nama_pemohon' => 'Fulan',
            'nik' => '3201333333330001',
            'no_hp' => '081277778888',
            'alamat' => 'Jl. Flamboyan No. 20',
            'status' => 'menunggu_keputusan',
            'diperiksa_oleh' => $this->manager->id, // Conflict: Manager examined it himself!
            'diajukan_at' => now(),
        ]);

        $this->actingAs($this->manager)
            ->post(route('manager.approvals.approve', $app->id), [
                'alasan' => 'Mencoba menyetujui berkas sendiri',
                'nilai_disetujui' => 10000000,
            ])
            ->assertForbidden();
    }

    /**
     * 10. Test manajer dapat menolak permohonan yang berstatus disurvei.
     */
    public function test_manager_can_reject_application_from_disurvei_status(): void
    {
        $app = Application::create([
            'nomor_pengajuan' => 'GSC-BNR-2026-0080',
            'program_id' => $this->benahRumah->id,
            'nama_pemohon' => 'Siti Rohmah',
            'nik' => '3201999999990001',
            'no_hp' => '081288889999',
            'alamat' => 'Jl. Dahlia No. 12',
            'status' => 'disurvei',
            'diperiksa_oleh' => $this->admin->id,
            'diajukan_at' => now(),
        ]);

        $survey = \App\Models\Survey::create([
            'application_id' => $app->id,
            'petugas_id' => $this->programTeam->id,
            'jadwal_survei' => now()->addDay(),
            'status' => 'dijadwalkan',
        ]);

        $this->actingAs($this->manager)
            ->post(route('manager.approvals.reject', $app->id), [
                'alasan' => 'Berdasarkan telaah awal, data kepemilikan tanah tidak valid sehingga permohonan ditolak sebelum survei.',
            ])
            ->assertRedirect(route('manager.approvals.index', ['status' => 'ditolak']));

        $this->assertEquals('ditolak', $app->fresh()->status);
        $this->assertEquals('dibatalkan', $survey->fresh()->status);
    }

    /**
     * 11. Test pengajuan permohonan program Sinergi & Sponsorship oleh pihak eksternal.
     */
    public function test_public_can_submit_proposal_for_sinergi_and_sponsorship(): void
    {
        $programSSP = Program::where('kode', 'SSP')->first();
        $this->assertNotNull($programSSP);
        $this->assertFalse((bool) $programSSP->survei_wajib);

        // Omit no_kk, email, and alamat for Sinergi & Sponsorship
        $payload = [
            'nama_pemohon' => 'Bambang Pamungkas (Ketua Panitia)',
            'nik' => '3301012203950005',
            'no_hp' => '081234567811',
            'jawaban' => [
                'nama_lembaga' => 'Karang Taruna Tunas Bangsa',
                'nama_penanggung_jawab' => 'Bambang Pamungkas',
                'nama_kegiatan' => 'Festival Ramadhan & Khitanan Massal 2026',
                'tanggal_kegiatan' => '2026-12-20',
                'lokasi_kegiatan' => 'Alun-alun Cilacap',
                'jumlah_sasaran' => '500 Peserta',
                'harapan_dukungan' => 'Bantuan sponsorship dana serta kehadiran tim medis dan ambulans gratis LAZ GSC.',
            ],
        ];

        // Attach required documents
        foreach ($programSSP->requirements as $req) {
            $payload['dokumen'][$req->id] = UploadedFile::fake()->create('berkas_' . $req->id . '.pdf', 500, 'application/pdf');
        }

        $response = $this->post(route('public.programs.store', $programSSP->slug), $payload);
        $response->assertRedirect();

        $app = Application::where('nik', '3301012203950005')->first();
        $this->assertNotNull($app);
        $this->assertEquals('diajukan', $app->status);
        $this->assertStringStartsWith('GSC-SSP-', $app->nomor_pengajuan);
        $this->assertEquals('Karang Taruna Tunas Bangsa', $app->jawaban_form['nama_lembaga']);
        $this->assertEquals(2, $app->documents()->count());
    }

    /**
     * 12. Test alur lengkap internal Sinergi & Sponsorship: Verifikasi berkas Admin -> Forward keputusan tanpa survei -> Manajer menetapkan output (Sponsorship, Sinergi, atau Fasilitas).
     */
    public function test_manager_approves_sinergi_and_sponsorship_with_scheme_options(): void
    {
        $programSSP = Program::where('kode', 'SSP')->first();

        $app = Application::create([
            'nomor_pengajuan' => 'GSC-SSP-2026-0001',
            'program_id' => $programSSP->id,
            'nama_pemohon' => 'Ustadz Abdullah',
            'nik' => '3301021204880003',
            'no_hp' => '081399887766',
            'alamat' => 'Kecamatan Kesugihan, Cilacap',
            'status' => 'terverifikasi',
            'diperiksa_oleh' => $this->admin->id,
            'diajukan_at' => now(),
        ]);

        // Admin forwards directly to manager decision (since survei_wajib is false)
        $this->actingAs($this->admin)
            ->post(route('admin.applications.forward_decision', $app->id))
            ->assertRedirect();

        $this->assertEquals('menunggu_keputusan', $app->fresh()->status);

        // Manager approval validation fails if skema_bantuan is omitted
        $this->actingAs($this->manager)
            ->post(route('manager.approvals.approve', $app->id), [
                'alasan' => 'Kegiatan positif perlu didukung',
            ])
            ->assertSessionHasErrors('skema_bantuan');

        // Manager approval fails if skema_bantuan is sponsorship but nominal is missing or 0
        $this->actingAs($this->manager)
            ->post(route('manager.approvals.approve', $app->id), [
                'skema_bantuan' => 'sponsorship',
                'alasan' => 'Disetujui sponsorship dana kegiatan',
                'nilai_disetujui' => 0,
            ])
            ->assertSessionHasErrors('nilai_disetujui');

        // Case A: Manager approves as Sponsorship with amount
        $this->actingAs($this->manager)
            ->post(route('manager.approvals.approve', $app->id), [
                'skema_bantuan' => 'sponsorship',
                'alasan' => 'Disetujui sponsorship dana dengan branding backdrop dan umbul-umbul LAZ GSC.',
                'nilai_disetujui' => 3000000,
            ])
            ->assertRedirect(route('manager.approvals.index', ['status' => 'disetujui']));

        $this->assertEquals('menunggu_jadwal', $app->fresh()->status);
        $this->assertDatabaseHas('approvals', [
            'application_id' => $app->id,
            'keputusan' => 'disetujui',
            'skema_bantuan' => 'sponsorship',
            'nilai_disetujui' => 3000000.00,
        ]);

        // Case B: Testing Sinergi Kolaborasi scheme (non-cash)
        $app2 = Application::create([
            'nomor_pengajuan' => 'GSC-SSP-2026-0002',
            'program_id' => $programSSP->id,
            'nama_pemohon' => 'Komunitas Peduli Sesama',
            'nik' => '3301021204880004',
            'no_hp' => '081399887767',
            'alamat' => 'Cilacap',
            'status' => 'menunggu_keputusan',
            'diperiksa_oleh' => $this->admin->id,
            'diajukan_at' => now(),
        ]);

        $this->actingAs($this->manager)
            ->post(route('manager.approvals.approve', $app2->id), [
                'skema_bantuan' => 'sinergi',
                'alasan' => 'Disetujui sebagai sinergi kolaborasi bersama dalam program khitanan berkah.',
            ])
            ->assertRedirect(route('manager.approvals.index', ['status' => 'disetujui']));

        $this->assertDatabaseHas('approvals', [
            'application_id' => $app2->id,
            'keputusan' => 'disetujui',
            'skema_bantuan' => 'sinergi',
            'nilai_disetujui' => null,
        ]);

        // Case C: Testing Fasilitas scheme
        $app3 = Application::create([
            'nomor_pengajuan' => 'GSC-SSP-2026-0003',
            'program_id' => $programSSP->id,
            'nama_pemohon' => 'Panitia Tabligh Akbar',
            'nik' => '3301021204880005',
            'no_hp' => '081399887768',
            'alamat' => 'Cilacap',
            'status' => 'menunggu_keputusan',
            'diperiksa_oleh' => $this->admin->id,
            'diajukan_at' => now(),
        ]);

        $this->actingAs($this->manager)
            ->post(route('manager.approvals.approve', $app3->id), [
                'skema_bantuan' => 'fasilitas',
                'alasan' => 'Disetujui dukungan armada ambulans standby dan tim P3K relawan GSC.',
            ])
            ->assertRedirect(route('manager.approvals.index', ['status' => 'disetujui']));

        $this->assertDatabaseHas('approvals', [
            'application_id' => $app3->id,
            'keputusan' => 'disetujui',
            'skema_bantuan' => 'fasilitas',
        ]);
    }
}

