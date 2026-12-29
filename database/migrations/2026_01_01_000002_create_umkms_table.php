<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umkms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('name', 120);
            $table->string('slug', 150)->unique();
            $table->string('owner_name', 100);
            $table->text('description');
            $table->string('address', 255);
            $table->string('rt', 3)->nullable();
            $table->string('rw', 3)->nullable();
            $table->string('whatsapp', 20)->nullable();
            $table->string('opening_hours', 120)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('menu_url', 500)->nullable();
            $table->boolean('is_published')->default(false)->index();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['is_published', 'deleted_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umkms');
    }
};
