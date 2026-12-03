<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umkm_produk', function (Blueprint $table) {
            $table->id();
            $table->foreignId('umkm_id')->constrained('umkm')->cascadeOnDelete();
            $table->string('nama');
            $table->unsignedInteger('harga');
            $table->text('keterangan')->nullable();
            $table->string('foto')->nullable();
            $table->integer('urutan')->default(0);
            $table->timestamps();

            $table->index(['umkm_id', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umkm_produk');
    }
};
