<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_reservasi', 30)->unique();
            $table->foreignId('pasien_id')->constrained('pasien')->onDelete('cascade');
            $table->foreignId('jadwal_dokter_id')->constrained('jadwal_dokter')->onDelete('cascade');
            $table->date('tanggal_kunjungan');
            $table->text('keluhan');
            $table->string('surat_rujukan')->nullable();
            $table->enum('status', ['menunggu', 'dikonfirmasi', 'selesai', 'batal'])->default('menunggu');
            $table->text('catatan_admin')->nullable();
            $table->timestamps();

            $table->index(['jadwal_dokter_id', 'tanggal_kunjungan']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};
