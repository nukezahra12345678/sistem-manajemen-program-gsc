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
        Schema::create('application_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications')->cascadeOnDelete();
            $table->foreignId('requirement_id')->nullable()->constrained('program_requirements')->nullOnDelete();
            $table->string('jenis_dokumen', 150);
            $table->string('file_path', 255);
            $table->string('nama_asli', 255);
            $table->string('mime_type', 100);
            $table->unsignedInteger('ukuran_kb');
            $table->enum('status', ['menunggu', 'lengkap', 'perlu_diperbaiki'])->default('menunggu');
            $table->text('catatan')->nullable();
            $table->foreignId('diperiksa_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('diperiksa_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_documents');
    }
};
