<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('driver_direksis', function (Blueprint $table) {
            $table->id();
            $table->string('no_arsip');
            $table->date('tanggal_pembuatan');
            $table->string('jenis_dokumen');
            $table->string('no_referensi_pd_sap')->nullable();
            $table->decimal('nilai', 15, 2)->nullable();
            $table->string('keterangan_pembayaran')->nullable();
            $table->string('dokumen')->nullable();
            $table->string('disetujui')->nullable();
            $table->string('pencairan')->nullable();
            $table->string('ket')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('driver_direksis');
    }
};
