<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KategoriUmkmSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $kategoriBawaan = [
            ['nama' => 'Kuliner', 'slug' => 'kuliner', 'urutan' => 1],
            ['nama' => 'Kerajinan', 'slug' => 'kerajinan', 'urutan' => 2],
            ['nama' => 'Jasa', 'slug' => 'jasa', 'urutan' => 3],
            ['nama' => 'Pertanian', 'slug' => 'pertanian', 'urutan' => 4],
            ['nama' => 'Lainnya', 'slug' => 'lainnya', 'urutan' => 5],
        ];

        foreach ($kategoriBawaan as $item) {
            $ada = DB::table('kategori_umkm')->where('slug', $item['slug'])->exists();

            if (! $ada) {
                DB::table('kategori_umkm')->insert([
                    'nama' => $item['nama'],
                    'slug' => $item['slug'],
                    'urutan' => $item['urutan'],
                    'aktif' => true,
                    'kunci' => true,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }
}
