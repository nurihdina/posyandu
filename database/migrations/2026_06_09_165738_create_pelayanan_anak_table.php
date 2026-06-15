<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelayanan_anak', function (Blueprint $table) {
            $table->id();

            $table->foreignId('anak_id')
                  ->constrained('anak')
                  ->onDelete('cascade');

            $table->date('tanggal');

            $table->enum('jenis_pelayanan', [
                'Vitamin A Biru',
                'Vitamin A Merah',
                'Obat Cacing'
            ]);

            $table->text('keterangan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pelayanan_anak');
    }
};