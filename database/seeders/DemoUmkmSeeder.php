<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Umkm;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoUmkmSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'slug');

        $items = [
            [
                'category_slug' => 'kuliner',
                'name' => 'Warung Mbak Sari',
                'owner_name' => 'Sari Wulandari',
                'description' => 'Menyajikan nasi rames, soto ayam kampung, dan aneka gorengan hangat setiap pagi untuk warga Kelurahan Tambangan.',
                'address' => 'Jl. Raya Tambangan No. 12',
                'rt' => '01',
                'rw' => '02',
                'whatsapp' => '6281234567001',
                'opening_hours' => '06.00 - 15.00 WIB',
                'latitude' => -7.0495,
                'longitude' => 110.3298,
                'menu_url' => 'https://drive.google.com/drive/folders/1demoWarungMbakSari',
                'is_published' => true,
            ],
            [
                'category_slug' => 'minuman',
                'name' => 'Es Teh & Kopi Pak Budi',
                'owner_name' => 'Budi Santoso',
                'description' => 'Racikan es teh manis segar, kopi tubruk, dan wedang jahe hangat dengan harga terjangkau.',
                'address' => 'Jl. Tambangan Barat No. 5',
                'rt' => '02',
                'rw' => '01',
                'whatsapp' => '6281234567002',
                'opening_hours' => '09.00 - 21.00 WIB',
                'latitude' => -7.0508,
                'longitude' => 110.3312,
                'menu_url' => 'https://drive.google.com/drive/folders/1demoKopiPakBudi',
                'is_published' => true,
            ],
            [
                'category_slug' => 'kerajinan',
                'name' => 'Anyaman Bambu Berkah',
                'owner_name' => 'Sutrisno',
                'description' => 'Kerajinan besek, tampah, dan keranjang bambu buatan tangan warga RW 03 untuk kebutuhan rumah tangga maupun acara.',
                'address' => 'Dusun Krajan, Tambangan',
                'rt' => '03',
                'rw' => '03',
                'whatsapp' => '6281234567003',
                'opening_hours' => '08.00 - 17.00 WIB',
                'latitude' => -7.0518,
                'longitude' => 110.3285,
                'menu_url' => null,
                'is_published' => true,
            ],
            [
                'category_slug' => 'jasa',
                'name' => 'Jahit Rapi Bu Dewi',
                'owner_name' => 'Dewi Lestari',
                'description' => 'Menerima permak pakaian, jahit seragam sekolah, dan kebaya dengan hasil rapi serta tepat waktu.',
                'address' => 'Jl. Melati No. 8, Tambangan',
                'rt' => '04',
                'rw' => '02',
                'whatsapp' => '6281234567004',
                'opening_hours' => '08.00 - 18.00 WIB',
                'latitude' => -7.0488,
                'longitude' => 110.3320,
                'menu_url' => null,
                'is_published' => true,
            ],
            [
                'category_slug' => 'pertanian',
                'name' => 'Kebun Sayur Hidroponik Mijen',
                'owner_name' => 'Ahmad Fauzi',
                'description' => 'Menjual selada, pakcoy, dan kangkung hidroponik segar tanpa pestisida langsung dari kebun warga.',
                'address' => 'Jl. Sawah Baru No. 3, Tambangan',
                'rt' => '01',
                'rw' => '04',
                'whatsapp' => '6281234567005',
                'opening_hours' => '07.00 - 16.00 WIB',
                'latitude' => -7.0525,
                'longitude' => 110.3335,
                'menu_url' => 'https://drive.google.com/drive/folders/1demoHidroponikMijen',
                'is_published' => true,
            ],
            [
                'category_slug' => 'kuliner',
                'name' => 'Kue Basah & Snack Ibu Rina',
                'owner_name' => 'Rina Kartika',
                'description' => 'Pesanan kue basah, risoles, lemper, dan snack box untuk rapat, pengajian, serta acara keluarga.',
                'address' => 'Jl. Kenanga No. 14, Tambangan',
                'rt' => '05',
                'rw' => '01',
                'whatsapp' => '6281234567006',
                'opening_hours' => '05.30 - 14.00 WIB',
                'latitude' => -7.0499,
                'longitude' => 110.3304,
                'menu_url' => 'https://drive.google.com/drive/folders/1demoKueIbuRina',
                'is_published' => true,
            ],
        ];

        foreach ($items as $item) {
            $categoryId = $categories[$item['category_slug']] ?? $categories->first();
            $slug = Str::slug($item['name']);

            Umkm::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $categoryId,
                    'name' => $item['name'],
                    'owner_name' => $item['owner_name'],
                    'description' => $item['description'],
                    'address' => $item['address'],
                    'rt' => $item['rt'],
                    'rw' => $item['rw'],
                    'whatsapp' => $item['whatsapp'],
                    'opening_hours' => $item['opening_hours'],
                    'latitude' => $item['latitude'],
                    'longitude' => $item['longitude'],
                    'menu_url' => $item['menu_url'],
                    'is_published' => $item['is_published'],
                ]
            );
        }
    }
}
