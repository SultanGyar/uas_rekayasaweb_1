<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokter', function (Blueprint $table) {
            $table->id();
            $table->foreignId('poli_id')->constrained('poli')->onDelete('cascade');
            $table->string('nama_dokter', 120);
            $table->string('spesialisasi', 100);
            $table->string('no_str', 50)->unique();
            $table->unsignedInteger('kuota_harian')->default(10);
            $table->timestamps();

            $table->index('nama_dokter');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokter');
    }
};
