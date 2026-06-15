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
       Schema::create('kehamilan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');

            $table->string('nik', 20)->nullable();
            $table->string('gol_darah', 5)->nullable();

            $table->text('alamat')->nullable();
            $table->string('telepon', 20)->nullable();

            $table->string('nama_suami')->nullable();

            $table->date('hpht')->nullable();
            $table->date('hpl')->nullable();

            $table->enum('status', ['Aktif', 'Selesai'])
                ->default('Aktif');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kehamilan');
    }
};
