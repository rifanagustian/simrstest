<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungan', function (Blueprint $table): void {
            $table->id();
            $table->string('no_rawat', 30)->unique();
            $table->foreignId('pasien_id')
                ->constrained('pasien')
                ->cascadeOnDelete();
            $table->foreignId('dokter_id')
                ->constrained('dokter')
                ->restrictOnDelete();
            $table->date('tgl_kunjungan');
            $table->text('keluhan_awal');
            $table->text('diagnosa')->nullable();
            $table->text('catatan_dokter')->nullable();
            $table->enum('status', ['Menunggu', 'Diperiksa', 'Selesai', 'Dirujuk'])->default('Menunggu');
            $table->timestamps();

            $table->index(['tgl_kunjungan', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungan');
    }
};
