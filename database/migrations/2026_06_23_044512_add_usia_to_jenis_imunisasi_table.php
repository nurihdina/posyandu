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
            $table->integer('usia_rekomendasi')->nullable();
            $table->integer('usia_batas')->nullable();
        });
    }
    
    public function down(): void
    {
        Schema::table('jenis_imunisasi', function (Blueprint $table) {
            //
        });
    }
};
