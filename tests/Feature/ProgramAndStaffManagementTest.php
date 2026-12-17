<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\FormField;
use App\Models\Program;
use App\Models\ProgramRequirement;
use App\Models\User;
use Database\Seeders\ProgramSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProgramAndStaffManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $manajer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([UserSeeder::class, ProgramSeeder::class]);

        $this->admin = User::where('email', 'admin@gsc.test')->firstOrFail();
        $this->manajer = User::where('email', 'manajer@gsc.test')->firstOrFail();
    }

    /**
     * 1. Test Admin can create a new program and it immediately appears on public catalog and detail.
     */
    public function test_admin_can_create_program_and_it_appears_in_public(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.programs.store'), [
            'kode' => 'KSM',
            'nama' => 'Santunan Khitan Massal Ceria',
            'jenis' => 'kegiatan',
            'deskripsi' => 'Program khitan massal bebas biaya untuk anak dhuafa dan yatim.',
            'info_jadwal' => 'Bulan Liburan Sekolah',
            'status_buka' => '1',
            'survei_wajib' => '0',
            'urutan' => '5',
        ]);

        $response->assertRedirect(route('admin.programs.index'));
        $this->assertDatabaseHas('programs', [
            'kode' => 'KSM',
            'nama' => 'Santunan Khitan Massal Ceria',
            'slug' => 'santunan-khitan-massal-ceria',
            'status_buka' => true,
        ]);

        // Verify program immediately appears in public catalog
        $catalogResponse = $this->get(route('public.programs.index'));
        $catalogResponse->assertStatus(200);
        $catalogResponse->assertSee('Santunan Khitan Massal Ceria');
        $catalogResponse->assertSee(route('public.programs.show', 'santunan-khitan-massal-ceria'));

        // Verify detail page works immediately
        $detailResponse = $this->get(route('public.programs.show', 'santunan-khitan-massal-ceria'));
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('Santunan Khitan Massal Ceria');
        $detailResponse->assertSee('Ajukan Permohonan');

        // Verify activity log recorded
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->admin->id,
            'aksi' => 'tambah_program',
        ]);
    }

    /**
     * 2. Test Admin can manage requirements and form fields, and public form is dynamically generated.
     */
    public function test_dynamic_form_and_requirements_validation(): void
    {
        // Create new program
        $program = Program::create([
            'kode' => 'BEA',
            'nama' => 'Beasiswa Santri Berprestasi',
            'slug' => 'beasiswa-santri-berprestasi',
            'jenis' => 'bantuan',
            'deskripsi' => 'Bantuan biaya pesantren dan perlengkapan santri.',
            'status_buka' => true,
            'urutan' => 1,
        ]);

        // Add custom form fields (select, checkbox, text)
        $this->actingAs($this->admin)->post(route('admin.programs.fields.store', $program), [
            'nama_field' => 'nama_pesantren',
            'label' => 'Nama Pondok Pesantren',
            'tipe' => 'text',
            'wajib' => '1',
            'urutan' => 1,
        ]);

        $this->actingAs($this->admin)->post(route('admin.programs.fields.store', $program), [
            'nama_field' => 'jenjang_kelas',
            'label' => 'Tingkat / Jenjang Kelas',
            'tipe' => 'select',
            'opsi' => "Tsanawiyah\nAliyah",
            'wajib' => '1',
            'urutan' => 2,
        ]);

        // Add requirement document
        $this->actingAs($this->admin)->post(route('admin.programs.requirements.store', $program), [
            'nama_dokumen' => 'Surat Rekomendasi Pengasuh Pesantren',
            'keterangan' => 'Scan surat bertanda tangan pengasuh',
            'wajib' => '1',
            'urutan' => 1,
        ]);

        $this->assertDatabaseHas('form_fields', [
            'program_id' => $program->id,
            'nama_field' => 'nama_pesantren',
        ]);
        $this->assertDatabaseHas('program_requirements', [
            'program_id' => $program->id,
            'nama_dokumen' => 'Surat Rekomendasi Pengasuh Pesantren',
        ]);

        // Public apply page renders the dynamic fields and requirements
        $applyResponse = $this->get(route('public.programs.apply', $program->slug));
        $applyResponse->assertStatus(200);
        $applyResponse->assertSee('Nama Pondok Pesantren');
        $applyResponse->assertSee('Tingkat / Jenjang Kelas');
        $applyResponse->assertSee('Surat Rekomendasi Pengasuh Pesantren');

        // Test Validation: Submitting without required dynamic fields must fail
        $reqDoc = $program->requirements()->first();
        $submitFailResponse = $this->post(route('public.programs.store', $program->slug), [
            'nama_pemohon' => 'Santri Budi',
            'nik' => '3301011234567890',
            'no_hp' => '081234567899',
            'alamat' => 'Cilacap Selatan',
            'jawaban' => [
                'nama_pesantren' => '', // empty required field
            ],
        ]);
        $submitFailResponse->assertSessionHasErrors([
            'jawaban.nama_pesantren',
            'dokumen.' . $reqDoc->id,
        ]);

        // Test Validation: Submitting with all valid dynamic fields must succeed
        $dummyFile = UploadedFile::fake()->create('rekomendasi.pdf', 300, 'application/pdf');
        $submitSuccessResponse = $this->post(route('public.programs.store', $program->slug), [
            'nama_pemohon' => 'Santri Budi',
            'nik' => '3301011234567890',
            'no_hp' => '081234567899',
            'alamat' => 'Cilacap Selatan',
            'jawaban' => [
                'nama_pesantren' => 'Pesantren Ihya Ulumuddin',
                'jenjang_kelas' => 'Aliyah',
            ],
            'dokumen' => [
                $reqDoc->id => $dummyFile,
            ],
        ]);

        $submitSuccessResponse->assertRedirectContains(route('public.tracking.show'));
        $this->assertDatabaseHas('applications', [
            'program_id' => $program->id,
            'nama_pemohon' => 'Santri Budi',
            'nik' => '3301011234567890',
        ]);
    }

    /**
     * Test Admin can reorder custom form fields via drag and drop.
     */
    public function test_admin_can_reorder_form_fields(): void
    {
        $program = Program::where('kode', 'BNR')->first();
        $fields = $program->formFields()->take(3)->get();
        $this->assertGreaterThanOrEqual(3, $fields->count());

        $f1 = $fields[0];
        $f2 = $fields[1];
        $f3 = $fields[2];

        // Reorder: 3, 1, 2
        $response = $this->actingAs($this->admin)->postJson(route('admin.programs.fields.reorder', $program), [
            'order' => [$f3->id, $f1->id, $f2->id],
        ]);

        $response->assertStatus(200);
        $response->assertJson(['status' => 'success']);

        $this->assertEquals(1, $f3->fresh()->urutan);
        $this->assertEquals(2, $f1->fresh()->urutan);
        $this->assertEquals(3, $f2->fresh()->urutan);
    }

    /**
     * 3. Test Closed Program or Program Outside Period cannot be applied.
     */
    public function test_closed_or_outside_period_program_cannot_be_applied(): void
    {
        // Program explicitly closed
        $closedProgram = Program::create([
            'kode' => 'CLS',
            'nama' => 'Program Bantuan Ditutup',
            'slug' => 'program-bantuan-ditutup',
            'jenis' => 'bantuan',
            'deskripsi' => 'Program sedang ditutup.',
            'status_buka' => false,
        ]);

        // Apply page redirects with error
        $applyClosed = $this->get(route('public.programs.apply', $closedProgram->slug));
        $applyClosed->assertRedirect(route('public.programs.show', $closedProgram->slug));
        $applyClosed->assertSessionHas('error');

        // Store attempt rejected
        $storeClosed = $this->post(route('public.programs.store', $closedProgram->slug), [
            'nama_pemohon' => 'Budi',
            'nik' => '3301011234567890',
            'no_hp' => '081234567899',
            'alamat' => 'Cilacap',
        ]);
        $storeClosed->assertSessionHas('error');

        // Program with future opening period
        $futureProgram = Program::create([
            'kode' => 'FTR',
            'nama' => 'Program Masa Depan',
            'slug' => 'program-masa-depan',
            'jenis' => 'bantuan',
            'deskripsi' => 'Program baru buka bulan depan.',
            'status_buka' => true,
            'periode_buka' => now()->addDays(5)->toDateString(),
            'periode_tutup' => now()->addDays(20)->toDateString(),
        ]);

        $applyFuture = $this->get(route('public.programs.apply', $futureProgram->slug));
        $applyFuture->assertRedirect(route('public.programs.show', $futureProgram->slug));
        $applyFuture->assertSessionHas('error');
    }

    /**
     * 4. Test Admin can manage staff accounts (create, edit role, reset password).
     */
    public function test_super_admin_can_manage_staff_accounts(): void
    {
        // Create new staff
        $response = $this->actingAs($this->admin)->post(route('admin.users.store'), [
            'name' => 'Fulan Verifikator',
            'email' => 'fulan@gsc.org',
            'password' => 'password123',
            'role' => 'admin',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'fulan@gsc.org',
            'role' => 'admin',
            'is_active' => true,
        ]);

        $newStaff = User::where('email', 'fulan@gsc.org')->firstOrFail();

        // Change role to manajer
        $editResponse = $this->actingAs($this->admin)->put(route('admin.users.update', $newStaff), [
            'name' => 'Fulan Manajer',
            'email' => 'fulan@gsc.org',
            'role' => 'manajer',
            'is_active' => '1',
        ]);
        $editResponse->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseHas('users', [
            'id' => $newStaff->id,
            'role' => 'manajer',
        ]);

        // Reset password
        $resetResponse = $this->actingAs($this->admin)->patch(route('admin.users.reset_password', $newStaff), [
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);
        $resetResponse->assertSessionHas('success');
        $this->assertTrue(Hash::check('newpassword123', $newStaff->fresh()->password));

        // Manager is forbidden from accessing user management
        $forbiddenResponse = $this->actingAs($this->manajer)->get(route('admin.users.index'));
        $forbiddenResponse->assertStatus(403);
    }

    /**
     * 5. Test Admin cannot deactivate themselves.
     */
    public function test_super_admin_cannot_deactivate_self(): void
    {
        $response = $this->actingAs($this->admin)->patch(route('admin.users.toggle_status', $this->admin));
        $response->assertSessionHas('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        $this->assertTrue($this->admin->fresh()->is_active);

        // Via update profile form
        $updateResponse = $this->actingAs($this->admin)->put(route('admin.users.update', $this->admin), [
            'name' => 'Administrator GSC',
            'email' => $this->admin->email,
            'role' => 'admin',
            'is_active' => '0',
        ]);
        $updateResponse->assertSessionHasErrors('is_active');
        $this->assertTrue($this->admin->fresh()->is_active);
    }

    /**
     * 6. Test Inactive user cannot log in.
     */
    public function test_inactive_user_cannot_login(): void
    {
        $staff = User::create([
            'name' => 'Staf Nonaktif',
            'email' => 'nonaktif@gsc.org',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'is_active' => false,
        ]);

        $loginResponse = $this->post(route('login'), [
            'email' => 'nonaktif@gsc.org',
            'password' => 'secret123',
        ]);

        $loginResponse->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    /**
     * 7. Test Activity Logs record changes with data_lama and data_baru.
     */
    public function test_activity_logs_record_changes(): void
    {
        $program = Program::firstOrFail();
        $oldNama = $program->nama;

        $this->actingAs($this->admin)->put(route('admin.programs.update', $program), [
            'kode' => $program->kode,
            'nama' => 'Nama Program Hasil Edit',
            'jenis' => $program->jenis,
            'deskripsi' => $program->deskripsi,
            'status_buka' => '1',
        ]);

        $log = ActivityLog::where('aksi', 'ubah_program')
            ->where('subject_id', $program->id)
            ->latest('id')
            ->first();

        $this->assertNotNull($log);
        $this->assertEquals($oldNama, $log->data_lama['nama']);
        $this->assertEquals('Nama Program Hasil Edit', $log->data_baru['nama']);
    }
}
