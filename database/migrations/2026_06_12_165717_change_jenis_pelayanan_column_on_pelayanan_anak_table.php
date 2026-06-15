<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE pelayanan_anak
            MODIFY jenis_pelayanan VARCHAR(255)
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE pelayanan_anak
            MODIFY jenis_pelayanan ENUM(
                'Vitamin A Biru',
                'Vitamin A Merah',
                'Obat Cacing'
            )
        ");
    }
};