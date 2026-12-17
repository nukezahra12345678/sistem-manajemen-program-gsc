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
        Schema::create('care_form_templates', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->enum('tipe', ['A', 'B'])->default('A'); // A: Asrama, B: Keluarga
            $table->string('versi')->default('1.0');
            $table->text('deskripsi')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('care_form_sections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('template_id')->constrained('care_form_templates')->cascadeOnDelete();
            $table->string('kode'); // misal: pendidikan, tahfiz, karakter, keluarga
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->integer('urutan')->default(1);
            $table->boolean('tampil_ke_donatur')->default(true); // false untuk data internal sensitif
            $table->timestamps();
        });

        Schema::create('care_form_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('section_id')->constrained('care_form_sections')->cascadeOnDelete();
            $table->string('kode'); // identifier unik dalam form
            $table->string('label');
            $table->string('tipe_input'); // text, textarea, number, select, radio, rating, mood_emoji
            $table->json('opsi')->nullable(); // pilihan untuk select/radio/checkbox
            $table->boolean('wajib')->default(false);
            $table->string('petunjuk')->nullable();
            $table->integer('urutan')->default(1);
            $table->boolean('tampil_ke_donatur')->default(true); // jika false, tidak tercetak di PDF
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('care_form_fields');
        Schema::dropIfExists('care_form_sections');
        Schema::dropIfExists('care_form_templates');
    }
};

