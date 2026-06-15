<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kehamilan', function (Blueprint $table) {

            $table->string('no_jkn')->nullable()->after('nik');

            $table->string('tempat_lahir')->nullable()->after('alamat');

            $table->date('tanggal_lahir')->nullable()
                ->after('tempat_lahir');

            $table->string('pendidikan')->nullable()
                ->after('tanggal_lahir');

            $table->string('pekerjaan')->nullable()
                ->after('pendidikan');

        });
    }

    public function down(): void
    {
        Schema::table('kehamilan', function (Blueprint $table) {

            $table->dropColumn([
                'no_jkn',
                'tempat_lahir',
                'tanggal_lahir',
                'pendidikan',
                'pekerjaan'
            ]);

        });
    }
};