<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proker', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('judul');
            $table->string('kategori', 32);
            $table->text('ringkasan');
            $table->text('tujuan');
            $table->longText('isi');
            $table->string('foto_sampul')->nullable();
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->integer('urutan')->default(0);
            $table->string('status', 32)->default('draf');
            $table->boolean('is_dummy')->default(false);
            $table->timestamps();

            $table->index(['status', 'kategori']);
            $table->index('is_dummy');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proker');
    }
};
