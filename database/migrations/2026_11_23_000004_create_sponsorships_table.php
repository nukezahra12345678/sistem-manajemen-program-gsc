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
        Schema::create('sponsorships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donatur_id')->constrained('donaturs')->cascadeOnDelete();
            $table->foreignId('anak_asuh_id')->constrained('anak_asuhs')->cascadeOnDelete();
            $table->decimal('nominal_bulanan', 12, 2)->default(0);
            $table->date('tgl_mulai');
            $table->date('tgl_selesai')->nullable();
            $table->string('status')->default('aktif'); // aktif, selesai, nonaktif
            $table->text('catatan')->nullable();
            $table->timestamps();

            // Ensure unique pairing when active
            $table->index(['donatur_id', 'anak_asuh_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sponsorships');
    }
};

