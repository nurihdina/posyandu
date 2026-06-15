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
       Schema::create('pemeriksaan_kehamilan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kehamilan_id')
                ->constrained('kehamilan')
                ->onDelete('cascade');

            $table->date('tanggal');

            $table->integer('usia_kehamilan')->nullable();
            $table->decimal('berat_badan', 5, 2)->nullable();

            $table->string('tekanan_darah')->nullable();

           $table->text('keluhan')->nullable();
           $table->text('catatan')->nullable();

            $table->enum('sumber', [
                'Kader',
                'Orang Tua'
            ]);

            $table->enum('status', [
                'Pending',
                'Disetujui'
            ])->default('Pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemeriksaan_kehamilan');
    }
};
