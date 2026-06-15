<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jadwal_imunisasi', function (Blueprint $table) {

            $table->enum('status_kehadiran', [
                'Menunggu',
                'Hadir',
                'Tidak Hadir'
            ])->default('Menunggu');

            $table->text('alasan')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('jadwal_imunisasi', function (Blueprint $table) {

            $table->dropColumn([
                'status_kehadiran',
                'alasan'
            ]);

        });
    }
};