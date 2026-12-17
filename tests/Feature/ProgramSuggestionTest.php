<?php

namespace Tests\Feature;

use App\Models\ProgramSuggestion;
use App\Models\User;
use Database\Seeders\ProgramSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProgramSuggestionTest extends TestCase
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

    public function test_homepage_renders_suggestion_form(): void
    {
        $response = $this->get(route('home'));
        $response->assertStatus(200);
        $response->assertSeeText('Kotak Aspirasi Program');
        $response->assertSeeText('Ide / Usulan Program');
        $response->assertSeeText('Kirimkan Saran Program');
    }

    public function test_public_user_can_submit_suggestion(): void
    {
        $payload = [
            'nama' => 'Hamba Allah Dermawan',
            'kontak' => '081234567890',
            'kategori' => 'Ekonomi & Pemberdayaan',
            'judul_program' => 'Pelatihan Sablon Digital Pemuda Masjid',
            'alasan' => 'Banyak pemuda di sekitar masjid membutuhkan keahlian wirausaha untuk mandiri secara ekonomi.',
        ];

        $response = $this->from(route('home'))->post(route('public.suggestions.store'), $payload);

        $response->assertRedirect(route('home') . '#kotak-saran');
        $response->assertSessionHas('saran_success');

        $this->assertDatabaseHas('program_suggestions', [
            'nama' => 'Hamba Allah Dermawan',
            'kontak' => '081234567890',
            'kategori' => 'Ekonomi & Pemberdayaan',
            'judul_program' => 'Pelatihan Sablon Digital Pemuda Masjid',
            'status' => 'baru',
        ]);
    }

    public function test_public_user_can_submit_anonymous_suggestion(): void
    {
        $payload = [
            'nama' => '',
            'kontak' => '',
            'kategori' => '',
            'judul_program' => 'Gerakan Makan Siang Berkah Tiap Jumat',
            'alasan' => 'Membantu kaum dhuafa, pemulung, dan pekerja jalanan di sekitar pusat kota.',
        ];

        $response = $this->from(route('home'))->post(route('public.suggestions.store'), $payload);

        $response->assertRedirect(route('home') . '#kotak-saran');
        $this->assertDatabaseHas('program_suggestions', [
            'nama' => null,
            'kontak' => null,
            'judul_program' => 'Gerakan Makan Siang Berkah Tiap Jumat',
            'status' => 'baru',
        ]);
    }

    public function test_validation_rejects_missing_required_fields(): void
    {
        $response = $this->from(route('home'))->post(route('public.suggestions.store'), [
            'judul_program' => '',
            'alasan' => '',
        ]);

        $response->assertRedirect(route('home'));
        $response->assertSessionHasErrors(['judul_program', 'alasan']);
    }

    public function test_admin_can_view_suggestions_and_filter(): void
    {
        ProgramSuggestion::create([
            'nama' => 'Budi Santoso',
            'kontak' => '0811223344',
            'kategori' => 'Kesehatan Masyarakat',
            'judul_program' => 'Klinik Terapung Dhuafa',
            'alasan' => 'Menjangkau masyarakat pinggir sungai yang sulit akses faskes.',
            'status' => 'baru',
        ]);

        $response = $this->actingAs($this->admin)->get(route('admin.suggestions.index'));
        $response->assertStatus(200);
        $response->assertSeeText('Kotak Usulan', false);
        $response->assertSeeText('Klinik Terapung Dhuafa');
        $response->assertSeeText('Budi Santoso');
    }

    public function test_admin_can_update_status_and_admin_note(): void
    {
        $suggestion = ProgramSuggestion::create([
            'nama' => 'Siti Nurhaliza',
            'kontak' => '0899887766',
            'kategori' => 'Pendidikan & Beasiswa',
            'judul_program' => 'Beasiswa Tahfidz Yatim',
            'alasan' => 'Dukungan biaya hidup santri penghafal Quran yang yatim piatu.',
            'status' => 'baru',
        ]);

        $response = $this->actingAs($this->admin)->patch(route('admin.suggestions.update_status', $suggestion), [
            'status' => 'dipertimbangkan',
            'catatan_admin' => 'Akan dimasukkan ke agenda rapat anggaran tahun 2027.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('program_suggestions', [
            'id' => $suggestion->id,
            'status' => 'dipertimbangkan',
            'catatan_admin' => 'Akan dimasukkan ke agenda rapat anggaran tahun 2027.',
        ]);
    }

    public function test_admin_can_delete_suggestion(): void
    {
        $suggestion = ProgramSuggestion::create([
            'nama' => 'Spam Bot',
            'kontak' => 'spam@test.com',
            'kategori' => 'Lainnya',
            'judul_program' => 'Spam Subject Example',
            'alasan' => 'This is an irrelevant test suggestion to delete.',
            'status' => 'baru',
        ]);

        $response = $this->actingAs($this->admin)->delete(route('admin.suggestions.destroy', $suggestion));
        $response->assertRedirect();
        $this->assertDatabaseMissing('program_suggestions', [
            'id' => $suggestion->id,
        ]);
    }

    public function test_guest_cannot_access_admin_suggestions(): void
    {
        $response = $this->get(route('admin.suggestions.index'));
        $response->assertRedirect(route('login'));
    }
}
