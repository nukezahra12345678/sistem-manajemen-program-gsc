<?php

namespace Tests\Feature;

use App\Models\AnakAsuh;
use App\Models\Donatur;
use App\Models\Sponsorship;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AnakAsuhManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);
    }

    public function test_admin_can_view_anak_asuh_list_and_stats(): void
    {
        AnakAsuh::create([
            'kode' => 'AA-2026-0001',
            'nama' => 'Yusuf Santri',
            'jenis_kelamin' => 'L',
            'tipe' => 'A',
            'status' => 'aktif',
        ]);

        AnakAsuh::create([
            'kode' => 'AA-2026-0002',
            'nama' => 'Aisyah Non Asrama',
            'jenis_kelamin' => 'P',
            'tipe' => 'B',
            'status' => 'aktif',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.anak-asuh.index'));

        $response->assertOk();
        $response->assertSee('Yusuf Santri');
        $response->assertSee('Aisyah Non Asrama');
        $response->assertSee('Tipe A (Asrama)');
        $response->assertSee('Tipe B (Keluarga)');
    }

    public function test_admin_can_create_anak_asuh_with_automatic_login_account(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->admin)->post(route('admin.anak-asuh.store'), [
            'nama' => 'Fatih Maulana',
            'jenis_kelamin' => 'L',
            'tipe' => 'A',
            'tgl_lahir' => '2012-05-15',
            'sekolah' => 'Pondok Pesantren Al-Hikmah',
            'kelas' => 'VII SMP',
            'wali_nama' => 'Ust. Hamdan',
            'wali_hp' => '081234567890',
            'wali_hubungan' => 'Wali Asrama',
            'alamat' => 'Komplek Asrama Putra GSC',
            'tgl_masuk' => '2026-01-10',
            'consent_foto' => '1',
            'catatan_internal' => 'Hafalan 3 Juz Al-Quran',
            'buat_akun' => '1',
            'password_akun' => 'fatih123',
            'foto' => UploadedFile::fake()->create('fatih.jpg', 100, 'image/jpeg'),
        ]);

        $this->assertDatabaseHas('anak_asuhs', [
            'nama' => 'Fatih Maulana',
            'tipe' => 'A',
            'consent_foto' => true,
            'sekolah' => 'Pondok Pesantren Al-Hikmah',
        ]);

        $anak = AnakAsuh::where('nama', 'Fatih Maulana')->first();
        $this->assertNotNull($anak);
        $this->assertNotNull($anak->user_id);
        $this->assertNotNull($anak->foto);
        Storage::disk('public')->assertExists($anak->foto);

        $user = $anak->user;
        $this->assertEquals('anak_asuh', $user->role);
        $this->assertTrue(Hash::check('fatih123', $user->password));

        $response->assertRedirect(route('admin.anak-asuh.show', $anak->id));
    }

    public function test_admin_can_update_anak_asuh_and_reset_password(): void
    {
        $user = User::create([
            'name' => 'Fatih Lama',
            'email' => 'aa20260001@anak.gsc.test',
            'password' => Hash::make('lama123'),
            'role' => 'anak_asuh',
            'is_active' => true,
        ]);

        $anak = AnakAsuh::create([
            'user_id' => $user->id,
            'kode' => 'AA-2026-0001',
            'nama' => 'Fatih Lama',
            'jenis_kelamin' => 'L',
            'tipe' => 'A',
            'status' => 'aktif',
        ]);

        $updateResponse = $this->actingAs($this->admin)->put(route('admin.anak-asuh.update', $anak->id), [
            'nama' => 'Fatih Diperbarui',
            'jenis_kelamin' => 'L',
            'tipe' => 'B',
            'status' => 'aktif',
            'sekolah' => 'SMP Negeri 1 Cilacap',
        ]);

        $updateResponse->assertRedirect(route('admin.anak-asuh.show', $anak->id));
        $this->assertDatabaseHas('anak_asuhs', [
            'id' => $anak->id,
            'nama' => 'Fatih Diperbarui',
            'tipe' => 'B',
        ]);

        // Test reset password
        $resetResponse = $this->actingAs($this->admin)->post(route('admin.anak-asuh.account', $anak->id), [
            'password' => 'baruPass123',
        ]);

        $resetResponse->assertRedirect();
        $user->refresh();
        $this->assertTrue(Hash::check('baruPass123', $user->password));
    }

    public function test_admin_can_create_and_manage_donatur(): void
    {
        $response = $this->actingAs($this->admin)->post(route('admin.donatur.store'), [
            'nama' => 'Hendra Wijaya',
            'sapaan' => 'Bapak',
            'no_wa' => '081298765432',
            'email' => 'hendra@example.com',
            'alamat' => 'Jakarta Selatan',
            'status' => 'aktif',
            'catatan' => 'Donatur rutin korporat',
        ]);

        $this->assertDatabaseHas('donaturs', [
            'nama' => 'Hendra Wijaya',
            'sapaan' => 'Bapak',
            'no_wa' => '6281298765432', // Normalized phone
            'status' => 'aktif',
        ]);

        $donatur = Donatur::where('nama', 'Hendra Wijaya')->first();
        $response->assertRedirect(route('admin.donatur.show', $donatur->id));
        $this->assertEquals('Bapak Hendra Wijaya', $donatur->sapaan_nama);
    }

    public function test_admin_can_map_donatur_to_anak_asuh_and_prevent_duplicate_active(): void
    {
        $donatur = Donatur::create([
            'kode' => 'DNT-0001',
            'nama' => 'Siti Khadijah',
            'sapaan' => 'Ibu',
            'no_wa' => '628111222333',
            'status' => 'aktif',
        ]);

        $anak = AnakAsuh::create([
            'kode' => 'AA-2026-0001',
            'nama' => 'Zaidan Al-Farisi',
            'jenis_kelamin' => 'L',
            'tipe' => 'A',
            'status' => 'aktif',
        ]);

        // Create mapping
        $response = $this->actingAs($this->admin)->post(route('admin.sponsorship.store'), [
            'donatur_id' => $donatur->id,
            'anak_asuh_id' => $anak->id,
            'nominal_bulanan' => 300000,
            'tgl_mulai' => '2026-02-01',
            'status' => 'aktif',
            'catatan' => 'Beasiswa SPP pondok',
        ]);

        $response->assertRedirect(route('admin.sponsorship.index'));
        $this->assertDatabaseHas('sponsorships', [
            'donatur_id' => $donatur->id,
            'anak_asuh_id' => $anak->id,
            'nominal_bulanan' => 300000,
            'status' => 'aktif',
        ]);

        // Prevent duplicate active pairing
        $dupResponse = $this->actingAs($this->admin)->post(route('admin.sponsorship.store'), [
            'donatur_id' => $donatur->id,
            'anak_asuh_id' => $anak->id,
            'nominal_bulanan' => 500000,
            'tgl_mulai' => '2026-03-01',
            'status' => 'aktif',
        ]);

        $dupResponse->assertSessionHasErrors('anak_asuh_id');
    }

    public function test_deleting_anak_or_donatur_with_sponsorship_deactivates_safely(): void
    {
        $donatur = Donatur::create([
            'kode' => 'DNT-0002',
            'nama' => 'Rudi Hartono',
            'sapaan' => 'Bapak',
            'no_wa' => '628555666777',
            'status' => 'aktif',
        ]);

        $anak = AnakAsuh::create([
            'kode' => 'AA-2026-0002',
            'nama' => 'Bilal Habasyi',
            'jenis_kelamin' => 'L',
            'tipe' => 'A',
            'status' => 'aktif',
        ]);

        Sponsorship::create([
            'donatur_id' => $donatur->id,
            'anak_asuh_id' => $anak->id,
            'nominal_bulanan' => 250000,
            'tgl_mulai' => '2026-01-01',
            'status' => 'aktif',
        ]);

        // Attempt delete anak asuh -> should become nonaktif
        $this->actingAs($this->admin)->delete(route('admin.anak-asuh.destroy', $anak->id));
        $anak->refresh();
        $this->assertEquals('nonaktif', $anak->status);

        // Attempt delete donatur -> should become nonaktif
        $this->actingAs($this->admin)->delete(route('admin.donatur.destroy', $donatur->id));
        $donatur->refresh();
        $this->assertEquals('nonaktif', $donatur->status);
    }
}
