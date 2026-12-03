<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('galeri', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('kategori', 32);
            $table->foreignId('proker_id')->nullable()->constrained('proker')->nullOnDelete();
            $table->string('foto');
            $table->date('tanggal_kegiatan')->nullable();
            $table->string('status', 32)->default('tayang');
            $table->boolean('is_dummy')->default(false);
            $table->timestamps();

            $table->index(['status', 'kategori']);
            $table->index('is_dummy');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('galeri');
    }
};
