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
        Schema::create('form_fields', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->cascadeOnDelete();
            $table->string('nama_field', 60);
            $table->string('label', 150);
            $table->enum('tipe', ['text', 'textarea', 'number', 'date', 'select', 'radio', 'checkbox']);
            $table->json('opsi')->nullable();
            $table->boolean('wajib')->default(false);
            $table->string('bantuan_teks', 255)->nullable();
            $table->smallInteger('urutan')->default(0);
            $table->timestamps();

            $table->unique(['program_id', 'nama_field']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('form_fields');
    }
};
