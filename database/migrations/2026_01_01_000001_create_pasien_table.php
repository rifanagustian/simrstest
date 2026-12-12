<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pasien', function (Blueprint $table): void {
            $table->id();
            $table->string('no_rm', 20)->unique();
            $table->string('nik', 16)->unique();
            $table->string('nama_pasien', 150);
            $table->date('tgl_lahir');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('no_hp', 20);
            $table->text('alamat');
            $table->timestamps();

            $table->index('nama_pasien');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pasien');
    }
};
