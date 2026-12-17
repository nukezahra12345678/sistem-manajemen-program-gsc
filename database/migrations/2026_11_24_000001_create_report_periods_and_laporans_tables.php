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
        // 1. Periode Pelaporan Bulanan
        Schema::create('report_periods', function (Blueprint $table) {
            $table->id();
            $table->string('nama'); // Contoh: "November 2026"
            $table->unsignedTinyInteger('bulan'); // 1 - 12
            $table->unsignedSmallInteger('tahun'); // 2026
            $table->date('tgl_buka');
            $table->date('tgl_tutup');
            $table->enum('status', ['draft', 'buka', 'tutup'])->default('draft');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['bulan', 'tahun']);
        });

        // 2. Laporan Anak Asuh Per Periode
        Schema::create('laporans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('period_id')->constrained('report_periods')->cascadeOnDelete();
            $table->foreignId('anak_asuh_id')->constrained('anak_asuhs')->cascadeOnDelete();
            $table->foreignId('template_id')->nullable()->constrained('care_form_templates')->nullOnDelete();
            $table->enum('status', ['belum_diisi', 'draft', 'diajukan', 'perlu_revisi', 'disetujui'])->default('belum_diisi');
            $table->enum('pengisi_tipe', ['anak', 'wali', 'pembina'])->nullable();
            $table->string('nama_pengisi')->nullable();
            $table->string('kontak_pengisi')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('catatan_admin')->nullable(); // Catatan revisi atau evaluasi
            $table->text('catatan_untuk_donatur')->nullable();
            $table->timestamps();

            // 1 anak hanya punya 1 laporan per periode
            $table->unique(['period_id', 'anak_asuh_id']);
        });

        // 3. Jawaban Laporan Per Bagian (JSON)
        Schema::create('laporan_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laporan_id')->constrained('laporans')->cascadeOnDelete();
            $table->foreignId('section_id')->constrained('care_form_sections')->cascadeOnDelete();
            $table->json('jawaban')->nullable();
            $table->text('catatan_revisi')->nullable();
            $table->timestamps();

            $table->unique(['laporan_id', 'section_id']);
        });

        // 4. Foto-foto Dokumentasi Aktivitas
        Schema::create('laporan_fotos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('laporan_id')->constrained('laporans')->cascadeOnDelete();
            $table->string('path');
            $table->string('caption')->nullable();
            $table->unsignedInteger('urutan')->default(1);
            $table->boolean('tampil_ke_donatur')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_fotos');
        Schema::dropIfExists('laporan_sections');
        Schema::dropIfExists('laporans');
        Schema::dropIfExists('report_periods');
    }
};

