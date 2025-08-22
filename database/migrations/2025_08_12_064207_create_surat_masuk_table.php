<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSuratMasukTable extends Migration
{
    public function up()
    {
        Schema::create('surat_masuk', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_arsip')->index();
            $table->string('nomor_surat')->index();
            $table->date('tanggal_surat');
            $table->string('perihal');
            $table->string('dari');
            $table->string('tujuan');
            $table->string('dokumen')->nullable();
            $table->string('klasifikasi')->nullable();
            $table->string('pic')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('surat_masuk');
    }
}
