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
        Schema::create('anak_asuhs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->date('tgl_lahir')->nullable();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->enum('tipe', ['A', 'B'])->default('A'); // A: Asrama, B: Keluarga
            $table->string('foto')->nullable();
            $table->string('sekolah')->nullable();
            $table->string('kelas')->nullable();
            $table->string('wali_nama')->nullable();
            $table->string('wali_hp')->nullable();
            $table->string('wali_hubungan')->nullable();
            $table->text('alamat')->nullable();
            $table->string('status')->default('aktif'); // aktif, lulus, nonaktif
            $table->date('tgl_masuk')->nullable();
            $table->boolean('consent_foto')->default(false);
            $table->text('catatan_internal')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('anak_asuhs');
    }
};

