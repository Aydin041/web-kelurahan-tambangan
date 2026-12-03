<?php

namespace Database\Seeders;

use App\Models\Aspirasi;
use App\Models\Galeri;
use App\Models\KategoriUmkm;
use App\Models\Pengaturan;
use App\Models\Proker;
use App\Models\Umkm;
use App\Models\UmkmProduk;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(KategoriUmkmSeeder::class);
        $petaKategori = KategoriUmkm::pluck('id', 'slug');

        Pengaturan::firstOrCreate(
            ['kunci' => 'kontak_kelurahan'],
            ['nilai' => '6280000000099']
        );

        $daftarUmkm = [
            [
                'kode' => 'DUMY0001',
                'slug' => 'warung-contoh-1',
                'nama' => 'Warung Contoh 1',
                'kategori' => 'kuliner',
                'pemilik' => 'Ibu Contoh Sari',
                'deskripsi' => 'Warung makan rumahan contoh dengan menu masakan Jawa harian yang segar dan terjangkau untuk warga Kelurahan Tambangan.',
                'alamat' => 'Jl. Raya Tambangan No. 10 (Contoh)',
                'rt' => '01',
                'rw' => '02',
                'maps_url' => 'https://maps.google.com/?q=-7.068,110.315',
                'jam_operasional' => 'Senin–Sabtu, 07.00–16.00 WIB',
                'foto_utama' => 'img/dummy/warung.jpg',
                'kontak_mode' => 'whatsapp',
                'wa_nomor' => '6280000000001',
                'persetujuan_pemilik' => true,
                'status' => 'tayang',
                'produk' => [
                    ['nama' => 'Nasi Rames Contoh', 'harga' => 12000, 'keterangan' => 'Lauk sayur tempe dan telur', 'foto' => 'img/dummy/warung.jpg'],
                    ['nama' => 'Soto Ayam Contoh', 'harga' => 14000, 'keterangan' => 'Kuah bening hangat dengan suwiran ayam', 'foto' => 'img/dummy/warung.jpg'],
                    ['nama' => 'Es Teh Manis Contoh', 'harga' => 4000, 'keterangan' => 'Gula asli tanpa pemanis buatan', 'foto' => 'img/dummy/jamu.jpg'],
                ],
            ],
            [
                'kode' => 'DUMY0002',
                'slug' => 'kerajinan-contoh-2',
                'nama' => 'Kerajinan Contoh 2',
                'kategori' => 'kerajinan',
                'pemilik' => 'Bapak Contoh Budi',
                'deskripsi' => 'Usaha kerajinan anyaman bambu contoh untuk perlengkapan dapur dan dekorasi rumah tangga.',
                'alamat' => 'Kampung Tambangan Kidul No. 4 (Contoh)',
                'rt' => '03',
                'rw' => '01',
                'maps_url' => 'https://maps.google.com/?q=-7.069,110.316',
                'jam_operasional' => 'Setiap hari, 08.00–17.00 WIB',
                'foto_utama' => 'img/dummy/kerajinan.jpg',
                'kontak_mode' => 'lokasi_saja',
                'wa_nomor' => null,
                'persetujuan_pemilik' => true,
                'status' => 'tayang',
                'produk' => [
                    ['nama' => 'Besek Bambu Contoh', 'harga' => 15000, 'keterangan' => 'Ukuran 20x20 cm isi sepasang', 'foto' => 'img/dummy/kerajinan.jpg'],
                    ['nama' => 'Tampah Anyaman Contoh', 'harga' => 35000, 'keterangan' => 'Diameter 45 cm kuat dan rapi', 'foto' => 'img/dummy/kerajinan.jpg'],
                    ['nama' => 'Tempat Tisu Rotan Contoh', 'harga' => 28000, 'keterangan' => 'Finishing vernis halus', 'foto' => 'img/dummy/kerajinan.jpg'],
                ],
            ],
            [
                'kode' => 'DUMY0003',
                'slug' => 'daur-ulang-contoh-3',
                'nama' => 'Bank Sampah Contoh 3',
                'kategori' => 'lainnya',
                'pemilik' => 'Ibu Contoh Rina',
                'deskripsi' => 'Kelompok pengolah barang daur ulang contoh menjadi tas belanja, pot tanaman, dan ecobrick.',
                'alamat' => 'Jl. Cangkiran Tambangan Km 2 (Contoh)',
                'rt' => '02',
                'rw' => '03',
                'maps_url' => null,
                'jam_operasional' => 'Selasa & Jumat, 09.00–14.00 WIB',
                'foto_utama' => 'img/dummy/daurulang.jpg',
                'kontak_mode' => 'via_kelurahan',
                'wa_nomor' => null,
                'persetujuan_pemilik' => true,
                'status' => 'tayang',
                'produk' => [
                    ['nama' => 'Tas Belanja Daur Ulang Contoh', 'harga' => 25000, 'keterangan' => 'Bahan plastik kemasan bersih dan jahitan kuat', 'foto' => 'img/dummy/daurulang.jpg'],
                    ['nama' => 'Pot Tanaman Galon Contoh', 'harga' => 18000, 'keterangan' => 'Sudah dicat warna pastel', 'foto' => 'img/dummy/sampah.jpg'],
                ],
            ],
            [
                'kode' => 'DUMY0004',
                'slug' => 'jahit-contoh-4',
                'nama' => 'Jahit Rumahan Contoh 4',
                'kategori' => 'jasa',
                'pemilik' => 'Ibu Contoh Ani',
                'deskripsi' => 'Layanan permak pakaian, jahit seragam sekolah, dan kebaya contoh dengan pengerjaan rapi.',
                'alamat' => 'Perumahan Tambangan Asri Blok B2 (Contoh)',
                'rt' => '04',
                'rw' => '04',
                'maps_url' => null,
                'jam_operasional' => 'Senin–Sabtu, 08.30–18.00 WIB',
                'foto_utama' => 'img/dummy/kegiatan.jpg',
                'kontak_mode' => 'whatsapp',
                'wa_nomor' => '6280000000004',
                'persetujuan_pemilik' => true,
                'status' => 'tayang',
                'produk' => [
                    ['nama' => 'Permak Potong Celana Contoh', 'harga' => 15000, 'keterangan' => 'Selesai 1 hari kerja', 'foto' => 'img/dummy/kegiatan.jpg'],
                    ['nama' => 'Jahit Seragam Sekolah Contoh', 'harga' => 85000, 'keterangan' => 'Ongkos jahit atasan dan bawahan', 'foto' => 'img/dummy/kegiatan.jpg'],
                ],
            ],
            [
                'kode' => 'DUMY0005',
                'slug' => 'tani-hidroponik-contoh-5',
                'nama' => 'Kebun Hidroponik Contoh 5',
                'kategori' => 'pertanian',
                'pemilik' => 'Bapak Contoh Hadi',
                'deskripsi' => 'Budidaya sayuran segar hidroponik contoh tanpa pestisida untuk kebutuhan dapur warga sekitar.',
                'alamat' => 'Jl. Ngadirgo Tambangan No. 18 (Contoh)',
                'rt' => '02',
                'rw' => '05',
                'maps_url' => 'https://maps.google.com/?q=-7.070,110.312',
                'jam_operasional' => 'Setiap hari, 06.00–12.00 WIB',
                'foto_utama' => 'img/dummy/gizi.jpg',
                'kontak_mode' => 'whatsapp',
                'wa_nomor' => '6280000000005',
                'persetujuan_pemilik' => true,
                'status' => 'tayang',
                'produk' => [
                    ['nama' => 'Selada Hidroponik Contoh 250g', 'harga' => 10000, 'keterangan' => 'Dipetik pagi hari saat dipesan', 'foto' => 'img/dummy/gizi.jpg'],
                    ['nama' => 'Pakcoy Segar Contoh 250g', 'harga' => 8000, 'keterangan' => 'Bebas pestisida', 'foto' => 'img/dummy/gizi.jpg'],
                    ['nama' => 'Kangkung Hidroponik Contoh', 'harga' => 6000, 'keterangan' => 'Kemasan ikat bersih', 'foto' => 'img/dummy/gizi.jpg'],
                ],
            ],
            [
                'kode' => 'DUMY0006',
                'slug' => 'jajanan-pasar-contoh-6',
                'nama' => 'Jajanan Pasar Contoh 6',
                'kategori' => 'kuliner',
                'pemilik' => 'Ibu Contoh Wati',
                'deskripsi' => 'Aneka kue basah tradisional dan snack box contoh untuk acara pengajian, arisan, dan rapat RT.',
                'alamat' => 'Jl. Tambangan Tengah No. 7 (Contoh)',
                'rt' => '01',
                'rw' => '03',
                'maps_url' => null,
                'jam_operasional' => 'Setiap hari, 05.30–11.00 WIB',
                'foto_utama' => 'img/dummy/kue.jpg',
                'kontak_mode' => 'whatsapp',
                'wa_nomor' => '6280000000006',
                'persetujuan_pemilik' => true,
                'status' => 'tayang',
                'produk' => [
                    ['nama' => 'Lemper Ayam Contoh', 'harga' => 3000, 'keterangan' => 'Per biji isi ayam suwir', 'foto' => 'img/dummy/camilan.jpg'],
                    ['nama' => 'Klepon Gula Jawa Contoh', 'harga' => 5000, 'keterangan' => 'Isi 6 butir per mika', 'foto' => 'img/dummy/kue.jpg'],
                    ['nama' => 'Paket Snack Box Contoh', 'harga' => 12000, 'keterangan' => 'Isi 3 kue dan 1 air mineral', 'foto' => 'img/dummy/kue.jpg'],
                ],
            ],
            [
                'kode' => 'DUMY0007',
                'slug' => 'jamu-tradisional-contoh-7',
                'nama' => 'Jamu Tradisional Contoh 7',
                'kategori' => 'lainnya',
                'pemilik' => 'Ibu Contoh Lastri',
                'deskripsi' => 'Racikan jamu tradisional segar contoh seperti kunyit asam, beras kencur, dan wedang jahe.',
                'alamat' => 'Jl. Krajan Tambangan No. 12 (Contoh)',
                'rt' => '05',
                'rw' => '02',
                'maps_url' => null,
                'jam_operasional' => 'Senin–Minggu, 07.00–13.00 WIB',
                'foto_utama' => 'img/dummy/jamu.jpg',
                'kontak_mode' => 'via_kelurahan',
                'wa_nomor' => null,
                'persetujuan_pemilik' => true,
                'status' => 'tayang',
                'produk' => [
                    ['nama' => 'Kunyit Asam Contoh 500ml', 'harga' => 10000, 'keterangan' => 'Botol higienis tahan 3 hari di kulkas', 'foto' => 'img/dummy/jamu.jpg'],
                    ['nama' => 'Beras Kencur Contoh 500ml', 'harga' => 10000, 'keterangan' => 'Manis gula jawa alami', 'foto' => 'img/dummy/jamu.jpg'],
                ],
            ],
            [
                'kode' => 'DUMY0008',
                'slug' => 'laundry-contoh-8',
                'nama' => 'Laundry Kiloan Contoh 8',
                'kategori' => 'jasa',
                'pemilik' => 'Bapak Contoh Deni',
                'deskripsi' => 'Jasa cuci setrika kiloan contoh (status draf untuk pengujian moderasi sebelum persetujuan pemilik).',
                'alamat' => 'Jl. Tambangan Barat No. 21 (Contoh)',
                'rt' => '02',
                'rw' => '06',
                'maps_url' => null,
                'jam_operasional' => 'Senin–Sabtu, 08.00–20.00 WIB',
                'foto_utama' => 'img/dummy/camilan.jpg',
                'kontak_mode' => 'lokasi_saja',
                'wa_nomor' => null,
                'persetujuan_pemilik' => false,
                'status' => 'draf',
                'produk' => [
                    ['nama' => 'Cuci Komplit Kiloan Contoh', 'harga' => 7000, 'keterangan' => 'Per kilogram, selesai 2 hari', 'foto' => 'img/dummy/camilan.jpg'],
                    ['nama' => 'Cuci Bedcover Contoh', 'harga' => 25000, 'keterangan' => 'Ukuran besar termasuk pewangi', 'foto' => 'img/dummy/camilan.jpg'],
                ],
            ],
        ];

        foreach ($daftarUmkm as $item) {
            $produkList = $item['produk'];
            $slugKategori = $item['kategori'];
            unset($item['produk'], $item['kategori']);

            $umkm = Umkm::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, [
                    'kategori_id' => $petaKategori[$slugKategori] ?? $petaKategori['lainnya'],
                    'menu_pdf_url' => null,
                    'is_dummy' => true,
                ])
            );

            $umkm->produk()->delete();

            foreach ($produkList as $index => $produk) {
                UmkmProduk::create([
                    'umkm_id' => $umkm->id,
                    'nama' => $produk['nama'],
                    'harga' => $produk['harga'],
                    'keterangan' => $produk['keterangan'],
                    'foto' => $produk['foto'] ?? null,
                    'urutan' => $index + 1,
                ]);
            }
        }

        $daftarProker = [
            [
                'slug' => 'pendampingan-qr-umkm-contoh',
                'judul' => 'Pendampingan Digital & QR Menu UMKM (Contoh)',
                'kategori' => 'ekonomi',
                'ringkasan' => 'Pembuatan halaman profil usaha dan QR menu dengan alamat tetap untuk pelaku UMKM Tambangan.',
                'tujuan' => 'Membantu pelaku UMKM memiliki katalog digital yang mudah diakses pembeli melalui kamera ponsel.',
                'isi' => 'Program kerja contoh untuk mendata usaha mikro warga, memotret produk unggulan, dan mencetak kartu QR siap pasang di meja kasir.',
                'foto_sampul' => 'img/dummy/hero.jpg',
                'urutan' => 1,
                'status' => 'tayang',
            ],
            [
                'slug' => 'edukasi-kelola-sampah-contoh',
                'judul' => 'Sosialisasi Pemilahan Sampah Rumah Tangga (Contoh)',
                'kategori' => 'lingkungan',
                'ringkasan' => 'Pelatihan pemilahan sampah organik dan anorganik bersama warga RW setempat.',
                'tujuan' => 'Mengurangi volume sampah rumah tangga dan mendorong pemanfaatan ulang plastik bersih.',
                'isi' => 'Kegiatan contoh berupa praktik pemilahan sampah dari rumah dan penyaluran ke bank sampah kelurahan.',
                'foto_sampul' => 'img/dummy/sampah.jpg',
                'urutan' => 2,
                'status' => 'tayang',
            ],
            [
                'slug' => 'posyandu-gizi-seimbang-contoh',
                'judul' => 'Edukasi Gizi Seimbang Keluarga (Contoh)',
                'kategori' => 'kesehatan',
                'ringkasan' => 'Pendampingan kader posyandu dalam penyuluhan menu gizi seimbang untuk balita.',
                'tujuan' => 'Meningkatkan pemahaman orang tua tentang variasi pangan lokal bergizi.',
                'isi' => 'Program contoh bersama kader kesehatan kelurahan melalui pembagian lembar informasi praktis.',
                'foto_sampul' => 'img/dummy/gizi.jpg',
                'urutan' => 3,
                'status' => 'tayang',
            ],
            [
                'slug' => 'kelas-baca-anak-contoh',
                'judul' => 'Pojok Baca Sore Anak Tambangan (Contoh)',
                'kategori' => 'pendidikan',
                'ringkasan' => 'Kegiatan literasi sore hari dengan membaca buku cerita dan permainan edukatif.',
                'tujuan' => 'Menumbuhkan minat baca anak usia sekolah dasar di lingkungan kelurahan.',
                'isi' => 'Kegiatan rutin contoh setiap akhir pekan bersama mahasiswa KKN dan karang taruna.',
                'foto_sampul' => 'img/dummy/kegiatan.jpg',
                'urutan' => 4,
                'status' => 'tayang',
            ],
        ];

        $prokerIds = [];
        foreach ($daftarProker as $prokerItem) {
            $proker = Proker::updateOrCreate(
                ['slug' => $prokerItem['slug']],
                array_merge($prokerItem, [
                    'tanggal_mulai' => '2026-12-01',
                    'tanggal_selesai' => '2026-12-20',
                    'is_dummy' => true,
                ])
            );
            $prokerIds[] = $proker->id;
        }

        Galeri::where('is_dummy', true)->delete();

        $daftarGaleri = [
            ['judul' => 'Foto Contoh Pendataan UMKM 1', 'kategori' => 'ekonomi', 'proker_id' => $prokerIds[0], 'foto' => 'img/dummy/hero.jpg'],
            ['judul' => 'Foto Contoh Pemasangan QR Menu 2', 'kategori' => 'ekonomi', 'proker_id' => $prokerIds[0], 'foto' => 'img/dummy/warung.jpg'],
            ['judul' => 'Foto Contoh Pelatihan Pemilahan Sampah 3', 'kategori' => 'lingkungan', 'proker_id' => $prokerIds[1], 'foto' => 'img/dummy/sampah.jpg'],
            ['judul' => 'Foto Contoh Kerja Bakti RW 4', 'kategori' => 'lingkungan', 'proker_id' => $prokerIds[1], 'foto' => 'img/dummy/daurulang.jpg'],
            ['judul' => 'Foto Contoh Penyuluhan Posyandu 5', 'kategori' => 'kesehatan', 'proker_id' => $prokerIds[2], 'foto' => 'img/dummy/gizi.jpg'],
            ['judul' => 'Foto Contoh Pemeriksaan Gizi 6', 'kategori' => 'kesehatan', 'proker_id' => $prokerIds[2], 'foto' => 'img/dummy/jamu.jpg'],
            ['judul' => 'Foto Contoh Pojok Baca Anak 7', 'kategori' => 'pendidikan', 'proker_id' => $prokerIds[3], 'foto' => 'img/dummy/kegiatan.jpg'],
            ['judul' => 'Foto Contoh Lomba Menggambar 8', 'kategori' => 'pendidikan', 'proker_id' => $prokerIds[3], 'foto' => 'img/dummy/kue.jpg'],
            ['judul' => 'Foto Contoh Koordinasi Kelurahan 9', 'kategori' => 'umum', 'proker_id' => null, 'foto' => 'img/dummy/kerajinan.jpg'],
            ['judul' => 'Foto Contoh Penerjunan KKN 10', 'kategori' => 'umum', 'proker_id' => null, 'foto' => 'img/dummy/camilan.jpg'],
        ];

        foreach ($daftarGaleri as $galeriItem) {
            Galeri::create([
                'judul' => $galeriItem['judul'],
                'kategori' => $galeriItem['kategori'],
                'proker_id' => $galeriItem['proker_id'],
                'foto' => $galeriItem['foto'],
                'tanggal_kegiatan' => '2026-12-03',
                'status' => 'tayang',
                'is_dummy' => true,
            ]);
        }

        Aspirasi::where('pesan', 'like', '[DUMMY]%')->delete();

        $daftarAspirasi = [
            [
                'nama' => 'Warga Contoh 1',
                'rw' => '02',
                'kategori' => 'Usaha dan UMKM',
                'pesan' => '[DUMMY] Mohon pendampingan pembuatan QR menu untuk warung di RW 02.',
                'status' => 'baru',
            ],
            [
                'nama' => 'Warga Contoh 2',
                'rw' => '04',
                'kategori' => 'Kebersihan dan lingkungan',
                'pesan' => '[DUMMY] Usulan jadwal pengangkutan sampah terpilah setiap akhir pekan.',
                'status' => 'dibaca',
            ],
        ];

        foreach ($daftarAspirasi as $aspirasiItem) {
            Aspirasi::create([
                'nama' => $aspirasiItem['nama'],
                'rw' => $aspirasiItem['rw'],
                'kategori' => $aspirasiItem['kategori'],
                'pesan' => $aspirasiItem['pesan'],
                'status' => $aspirasiItem['status'],
                'ip_hash' => Aspirasi::buatIpHash('127.0.0.1'),
            ]);
        }
    }
}
