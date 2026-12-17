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
        Schema::create('program_suggestions', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100)->nullable();
            $table->string('kontak', 100)->nullable();
            $table->string('kategori', 50)->nullable()->default('Sosial & Kemanusiaan');
            $table->string('judul_program', 200);
            $table->text('alasan');
            $table->string('status', 30)->default('baru'); // baru, ditinjau, dipertimbangkan, diarsipkan
            $table->text('catatan_admin')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_suggestions');
    }
};
