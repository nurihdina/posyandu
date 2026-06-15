<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pertumbuhan', function (Blueprint $table) {

            $table->string('status_gizi')
                ->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('pertumbuhan', function (Blueprint $table) {

            $table->dropColumn('status_gizi');

        });
    }
};