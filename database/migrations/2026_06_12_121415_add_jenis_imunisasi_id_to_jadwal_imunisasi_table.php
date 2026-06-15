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
    Schema::table('jadwal_imunisasi', function (Blueprint $table) {

        $table->foreignId('jenis_imunisasi_id')
              ->nullable()
              ->constrained('jenis_imunisasi')
              ->onDelete('cascade');

    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jadwal_imunisasi', function (Blueprint $table) {
            //
        });
    }
};
