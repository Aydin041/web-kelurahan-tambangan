<?php

namespace Database\Seeders;

use App\Models\KategoriUmkm;
use Illuminate\Database\Seeder;

class KategoriUmkmSeeder extends Seeder
{
    public function run(): void
    {
        $kategoriBawaan = [
            ['nama' => 'Kuliner', 'slug' => 'kuliner', 'urutan' => 1],
            ['nama' => 'Kerajinan', 'slug' => 'kerajinan', 'urutan' => 2],
            ['nama' => 'Jasa', 'slug' => 'jasa', 'urutan' => 3],
            ['nama' => 'Pertanian', 'slug' => 'pertanian', 'urutan' => 4],
            ['nama' => 'Lainnya', 'slug' => 'lainnya', 'urutan' => 5],
        ];

        foreach ($kategoriBawaan as $item) {
            KategoriUmkm::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'nama' => $item['nama'],
                    'urutan' => $item['urutan'],
                    'aktif' => true,
                    'kunci' => true,
                ]
            );
        }
    }
}
