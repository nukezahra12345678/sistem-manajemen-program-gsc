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
        Schema::create('implementation_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('implementation_id')->constrained('implementations')->cascadeOnDelete();
            $table->enum('jenis', ['foto_sebelum', 'foto_sesudah', 'tanda_terima', 'laporan', 'lainnya']);
            $table->string('file_path', 255);
            $table->string('keterangan', 255)->nullable();
            $table->foreignId('diunggah_oleh')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('implementation_documents');
    }
};
