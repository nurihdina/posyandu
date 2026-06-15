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
    Schema::create('jenis_imunisasi', function (Blueprint $table) {
        $table->id();

        // Nama imunisasi
        $table->string('nama_imunisasi');

        // Aturan umur (dalam bulan)
        $table->integer('umur_min')->nullable();
        $table->integer('umur_max')->nullable();

        // Keterangan tambahan
        $table->text('deskripsi')->nullable();

        // Status aktif atau tidak
        $table->boolean('aktif')->default(true);

        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_imunisasi');
    }
};
