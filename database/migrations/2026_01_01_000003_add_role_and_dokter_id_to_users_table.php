<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('role', 30)->default('pendaftaran')->after('password');
            $table->foreignId('dokter_id')
                ->nullable()
                ->after('role')
                ->constrained('dokter')
                ->nullOnDelete();

            $table->index('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('dokter_id');
            $table->dropIndex(['role']);
            $table->dropColumn('role');
        });
    }
};
