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
        Schema::create('donaturs', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->string('sapaan')->default('Bapak/Ibu'); // Bapak, Ibu, Kakak, Sahabat, Bapak/Ibu
            $table->string('no_wa');
            $table->string('email')->nullable();
            $table->text('alamat')->nullable();
            $table->string('status')->default('aktif'); // aktif, nonaktif
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donaturs');
    }
};

