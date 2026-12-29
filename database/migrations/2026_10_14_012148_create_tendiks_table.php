<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tendiks', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('tahun');

            $table->string('ptk_id')->nullable();
            $table->string('nuptk')->nullable();
            $table->string('nip')->nullable();
            $table->string('nama');
            $table->date('tanggal_lahir')->nullable();
            $table->string('jenis_kelamin')->nullable();

            $table->string('sk_pengangkatan')->nullable();
            $table->date('tmt_pengangkatan')->nullable();
            $table->string('status_kepegawaian')->nullable();
            $table->string('pagol_terakhir')->nullable();
            $table->date('tmt_pagol_terakhir')->nullable();
            $table->string('pend_terakhir')->nullable();
            $table->string('jurusan_pend_terakhir')->nullable();

            $table->string('nama_prop')->nullable();
            $table->string('nama_kab')->nullable();
            $table->string('jenis_ptk')->nullable();
            $table->string('jabatan_ptk')->nullable();
            $table->string('npsn')->nullable();
            $table->string('nama_sekolah')->nullable();
            $table->string('jenjang')->nullable();
            $table->string('status_sekolah')->nullable();
            $table->string('nomor_surat_tugas')->nullable();
            $table->date('tmt_tugas')->nullable();
            $table->unsignedSmallInteger('masa_kerja_tahun')->nullable();
            $table->date('update_penugasan')->nullable();

            $table->string('npsn_tambahan')->nullable();
            $table->string('sekolah_tambahan')->nullable();
            $table->string('tugas_tambahan')->nullable();
            $table->string('sk_tambahan')->nullable();
            $table->date('tmt_tambahan')->nullable();
            $table->date('update_tugas_tambahan')->nullable();

            $table->string('kategori')->nullable();
            $table->string('email')->nullable();
            $table->string('belajar_id')->nullable();

            $table->timestamps();

            $table->index('tahun');
            $table->index(['tahun', 'ptk_id']);
            $table->index('nama_kab');
            $table->index('jenis_ptk');
            $table->index('status_kepegawaian');
            $table->index('jenjang');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tendiks');
    }
};