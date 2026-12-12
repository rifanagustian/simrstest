<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokter', function (Blueprint $table): void {
            $table->id();
            $table->string('kode_dokter', 20)->unique();
            $table->string('nama_dokter', 150);
            $table->string('poli', 100);
            $table->string('jadwal_praktek', 150);
            $table->timestamps();

            $table->index('poli');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokter');
    }
};
