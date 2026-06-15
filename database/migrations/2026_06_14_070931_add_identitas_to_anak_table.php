<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('anak', function (Blueprint $table) {

            $table->string('nik_anak', 16)
                  ->nullable()
                  ->unique()
                  ->after('nama');

            $table->string('no_kk', 16)
                  ->nullable()
                  ->after('nik_anak');

            $table->decimal('bb_lahir', 4, 2)
                  ->nullable()
                  ->after('tanggal_lahir');

            $table->decimal('pb_lahir', 5, 2)
                  ->nullable()
                  ->after('bb_lahir');

        });
    }

    public function down(): void
    {
        Schema::table('anak', function (Blueprint $table) {
            $table->dropColumn([
                'nik_anak',
                'no_kk',
                'bb_lahir',
                'pb_lahir'
            ]);
        });
    }
};