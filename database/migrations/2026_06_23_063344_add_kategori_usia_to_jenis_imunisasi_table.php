<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('jenis_imunisasi', function (Blueprint $table) {

            $table->integer('usia_rekomendasi_min')->nullable();
            $table->integer('usia_rekomendasi_max')->nullable();

            $table->integer('usia_baduta_min')->nullable();
            $table->integer('usia_baduta_max')->nullable();

            $table->integer('usia_kejar_min')->nullable();
            $table->integer('usia_kejar_max')->nullable();

        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jenis_imunisasi', function (Blueprint $table) {
            //
        });
    }
};
