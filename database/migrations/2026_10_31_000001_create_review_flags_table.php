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
        Schema::create('review_flags', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')->constrained('applications')->cascadeOnDelete();
            $table->string('jenis', 50);
            $table->foreignId('ditinjau_oleh')->constrained('users');
            $table->text('catatan')->nullable();
            $table->timestamp('ditinjau_at');
            $table->timestamps();

            $table->index(['application_id', 'jenis']);
            $table->index('jenis');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('review_flags');
    }
};
