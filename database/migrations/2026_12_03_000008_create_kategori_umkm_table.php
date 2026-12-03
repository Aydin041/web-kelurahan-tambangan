<?php

use Database\Seeders\KategoriUmkmSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kategori_umkm', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->string('slug')->unique();
            $table->integer('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->boolean('kunci')->default(false);
            $table->timestamps();
        });

        (new KategoriUmkmSeeder())->run();

        Schema::table('umkm', function (Blueprint $table) {
            $table->foreignId('kategori_id')
                ->nullable()
                ->after('nama')
                ->constrained('kategori_umkm')
                ->restrictOnDelete();
        });

        $petaSlug = DB::table('kategori_umkm')->pluck('id', 'slug');
        $idLainnya = $petaSlug['lainnya'];

        $umkmLama = DB::table('umkm')->select('id', 'kategori')->get();
        foreach ($umkmLama as $row) {
            $slug = $row->kategori === 'daur_ulang' ? 'lainnya' : $row->kategori;
            $kategoriId = $petaSlug[$slug] ?? $idLainnya;

            DB::table('umkm')
                ->where('id', $row->id)
                ->update(['kategori_id' => $kategoriId]);
        }

        Schema::table('umkm', function (Blueprint $table) {
            $table->unsignedBigInteger('kategori_id')->nullable(false)->change();
            $table->dropIndex(['status', 'kategori']);
            $table->dropColumn('kategori');
            $table->index(['status', 'kategori_id']);
        });
    }

    public function down(): void
    {
        Schema::table('umkm', function (Blueprint $table) {
            $table->string('kategori', 32)->default('lainnya')->after('nama');
        });

        $petaId = DB::table('kategori_umkm')->pluck('slug', 'id');
        foreach (DB::table('umkm')->select('id', 'kategori_id')->get() as $row) {
            DB::table('umkm')
                ->where('id', $row->id)
                ->update(['kategori' => $petaId[$row->kategori_id] ?? 'lainnya']);
        }

        Schema::table('umkm', function (Blueprint $table) {
            $table->dropIndex(['status', 'kategori_id']);
            $table->dropForeign(['kategori_id']);
            $table->dropColumn('kategori_id');
            $table->index(['status', 'kategori']);
        });

        Schema::dropIfExists('kategori_umkm');
    }
};
