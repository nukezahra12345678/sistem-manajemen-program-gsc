<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pengajuan', 30)->unique();
            $table->foreignId('program_id')->constrained('programs');
            $table->string('nama_pemohon', 150);
            $table->char('nik', 16)->index();
            $table->char('no_kk', 16)->nullable()->index();
            $table->string('no_hp', 20)->index();
            $table->string('email', 150)->nullable();
            $table->text('alamat');
            $table->string('kelurahan', 100)->nullable();
            $table->string('kecamatan', 100)->nullable();
            $table->string('kota_kabupaten', 100)->nullable();
            $table->json('jawaban_form')->nullable();
            $table->enum('status', [
                'diajukan',
                'diperiksa',
                'perlu_perbaikan',
                'terverifikasi',
                'disurvei',
                'menunggu_keputusan',
                'disetujui',
                'ditolak',
                'menunggu_jadwal',
                'dilaksanakan',
                'selesai',
                'dibatalkan'
            ])->default('diajukan')->index();
            $table->text('catatan_publik')->nullable();
            $table->text('catatan_internal')->nullable();
            $table->boolean('ada_indikasi_duplikat')->default(false);
            $table->text('keterangan_duplikat')->nullable();
            $table->timestamp('diajukan_at');
            $table->foreignId('diperiksa_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['program_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
