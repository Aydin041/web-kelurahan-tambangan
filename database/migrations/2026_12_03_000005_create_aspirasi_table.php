<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aspirasi', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->nullable();
            $table->string('rw', 10)->nullable();
            $table->string('kategori', 64);
            $table->text('pesan');
            $table->string('status', 32)->default('baru');
            $table->string('ip_hash', 64);
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['ip_hash', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aspirasi');
    }
};
