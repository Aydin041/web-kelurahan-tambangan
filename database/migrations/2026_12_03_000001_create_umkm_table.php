<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umkm', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 8)->unique();
            $table->string('slug')->unique();
            $table->string('nama');
            $table->string('kategori', 32);
            $table->string('pemilik');
            $table->text('deskripsi');
            $table->text('alamat');
            $table->string('rt', 10)->nullable();
            $table->string('rw', 10)->nullable();
            $table->string('maps_url', 500)->nullable();
            $table->string('jam_operasional')->nullable();
            $table->string('foto_utama')->nullable();
            $table->string('kontak_mode', 32)->default('lokasi_saja');
            $table->string('wa_nomor', 20)->nullable();
            $table->string('menu_pdf_url', 500)->nullable();
            $table->boolean('persetujuan_pemilik')->default(false);
            $table->string('status', 32)->default('draf');
            $table->boolean('is_dummy')->default(false);
            $table->timestamps();

            $table->index(['status', 'kategori']);
            $table->index('is_dummy');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umkm');
    }
};
