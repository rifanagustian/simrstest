<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rujukan', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('kunjungan_id')
                ->unique()
                ->constrained('kunjungan')
                ->cascadeOnDelete();
            $table->string('no_rujukan', 30)->unique();
            $table->string('faskes_tujuan', 150);
            $table->string('poli_tujuan', 100);
            $table->text('alasan_rujuk');
            $table->text('kondisi_pasien');
            $table->date('tgl_rujuk');
            $table->timestamps();

            $table->index('tgl_rujuk');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rujukan');
    }
};
