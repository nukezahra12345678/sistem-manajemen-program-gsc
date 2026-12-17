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
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 5)->unique();
            $table->string('nama', 150);
            $table->string('slug', 160)->unique();
            $table->enum('jenis', ['bantuan', 'kegiatan'])->default('bantuan');
            $table->text('deskripsi');
            $table->text('info_jadwal')->nullable();
            $table->boolean('status_buka')->default(true);
            $table->date('periode_buka')->nullable();
            $table->date('periode_tutup')->nullable();
            $table->boolean('survei_wajib')->default(false);
            $table->smallInteger('urutan')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('programs');
    }
};
