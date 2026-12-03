<?php

namespace Tests\Feature;

use App\Models\KategoriUmkm;
use App\Models\Pengaturan;
use App\Models\Proker;
use App\Models\Umkm;
use App\Models\UmkmProduk;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublikDanQrTest extends TestCase
{
    use RefreshDatabase;

    public function test_beranda_menampilkan_umkm_tayang_proker_tautan_resmi_dan_iumk(): void
    {
        $kulinerId = KategoriUmkm::where('slug', 'kuliner')->firstOrFail()->id;

        Umkm::create([
            'kode' => 'PUBL0001',
            'slug' => 'warung-tayang',
            'nama' => 'Warung Tayang',
            'kategori_id' => $kulinerId,
            'pemilik' => 'Ibu Sari',
            'deskripsi' => 'Warung sarapan pagi.',
            'alamat' => 'Jl. Tambangan No. 1',
            'kontak_mode' => 'lokasi_saja',
            'persetujuan_pemilik' => true,
            'status' => 'tayang',
        ]);

        Umkm::create([
            'kode' => 'DRAF0001',
            'slug' => 'warung-draf',
            'nama' => 'Warung Draf Rahasia',
            'kategori_id' => $kulinerId,
            'pemilik' => 'Pak Budi',
            'deskripsi' => 'Belum disetujui.',
            'alamat' => 'Jl. Tambangan No. 2',
            'kontak_mode' => 'lokasi_saja',
            'persetujuan_pemilik' => false,
            'status' => 'draf',
        ]);

        Proker::create([
            'slug' => 'proker-umkm-digital',
            'judul' => 'Pendampingan Digital UMKM (Contoh)',
            'kategori' => 'ekonomi',
            'ringkasan' => 'Membantu warga membuat QR menu.',
            'tujuan' => 'Meningkatkan visibilitas usaha.',
            'isi' => 'Detail program kerja.',
            'urutan' => 1,
            'status' => 'tayang',
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Warung Tayang');
        $response->assertDontSee('Warung Draf Rahasia');
        $response->assertSee('Pendampingan Digital UMKM');
        $response->assertDontSee('(Contoh)');
        $response->assertSee('https://keltambangan.semarangkota.go.id');
        $response->assertSee('https://keltambangan.semarangkota.go.id/umkm');
        $response->assertSee('Pas foto 4x6');
    }

    public function test_direktori_mendukung_pencarian_dan_filter_kategori(): void
    {
        $kulinerId = KategoriUmkm::where('slug', 'kuliner')->firstOrFail()->id;
        $kerajinanId = KategoriUmkm::where('slug', 'kerajinan')->firstOrFail()->id;

        Umkm::create([
            'kode' => 'DIR00001',
            'slug' => 'soto-segar',
            'nama' => 'Soto Segar Tambangan',
            'kategori_id' => $kulinerId,
            'pemilik' => 'Bu Tini',
            'deskripsi' => 'Soto ayam kuah bening.',
            'alamat' => 'Jl. Tambangan 10',
            'kontak_mode' => 'lokasi_saja',
            'persetujuan_pemilik' => true,
            'status' => 'tayang',
        ]);

        Umkm::create([
            'kode' => 'DIR00002',
            'slug' => 'anyaman-bambu',
            'nama' => 'Anyaman Bambu Mijen',
            'kategori_id' => $kerajinanId,
            'pemilik' => 'Pak Jono',
            'deskripsi' => 'Kerajinan besek bambu.',
            'alamat' => 'Jl. Tambangan 11',
            'kontak_mode' => 'lokasi_saja',
            'persetujuan_pemilik' => true,
            'status' => 'tayang',
        ]);

        $this->get('/umkm?q=Soto')
            ->assertOk()
            ->assertSee('Soto Segar Tambangan')
            ->assertDontSee('Anyaman Bambu Mijen');

        $this->get('/umkm?kategori=kerajinan')
            ->assertOk()
            ->assertSee('Anyaman Bambu Mijen')
            ->assertDontSee('Soto Segar Tambangan');
    }

    public function test_detail_umkm_menampilkan_tiga_mode_kontak_sesuai_pilihan(): void
    {
        Pengaturan::simpan('kontak_kelurahan', '6289999888777');

        $kulinerId = KategoriUmkm::where('slug', 'kuliner')->firstOrFail()->id;
        $jasaId = KategoriUmkm::where('slug', 'jasa')->firstOrFail()->id;
        $kerajinanId = KategoriUmkm::where('slug', 'kerajinan')->firstOrFail()->id;

        $waUmkm = Umkm::create([
            'kode' => 'KNTK0001',
            'slug' => 'umkm-whatsapp',
            'nama' => 'UMKM Mode WhatsApp',
            'kategori_id' => $kulinerId,
            'pemilik' => 'Ani',
            'deskripsi' => 'Pakai WA.',
            'alamat' => 'Jl. 1',
            'kontak_mode' => 'whatsapp',
            'wa_nomor' => '6281234567890',
            'persetujuan_pemilik' => true,
            'status' => 'tayang',
        ]);

        UmkmProduk::create([
            'umkm_id' => $waUmkm->id,
            'nama' => 'Es Dawet',
            'harga' => 5000,
            'urutan' => 1,
        ]);

        Umkm::create([
            'kode' => 'KNTK0002',
            'slug' => 'umkm-lokasi',
            'nama' => 'UMKM Mode Lokasi',
            'kategori_id' => $jasaId,
            'pemilik' => 'Budi',
            'deskripsi' => 'Hanya lokasi.',
            'alamat' => 'Jl. Lokasi Saja No. 2',
            'jam_operasional' => '08.00 - 16.00',
            'kontak_mode' => 'lokasi_saja',
            'wa_nomor' => '6289876543210',
            'persetujuan_pemilik' => true,
            'status' => 'tayang',
        ]);

        Umkm::create([
            'kode' => 'KNTK0003',
            'slug' => 'umkm-kelurahan',
            'nama' => 'UMKM Mode Kelurahan',
            'kategori_id' => $kerajinanId,
            'pemilik' => 'Candra',
            'deskripsi' => 'Via kelurahan.',
            'alamat' => 'Jl. Kelurahan No. 3',
            'kontak_mode' => 'via_kelurahan',
            'persetujuan_pemilik' => true,
            'status' => 'tayang',
        ]);

        $this->get('/umkm/umkm-whatsapp')
            ->assertOk()
            ->assertSee('https://wa.me/6281234567890')
            ->assertSee('Es Dawet')
            ->assertSee('Rp 5.000')
            ->assertSee('<svg', false);

        $this->get('/umkm/umkm-lokasi')
            ->assertOk()
            ->assertSee('Jl. Lokasi Saja No. 2')
            ->assertSee('Kunjungi langsung lokasi usaha')
            ->assertDontSee('wa.me')
            ->assertDontSee('6289876543210');

        $this->get('/umkm/umkm-kelurahan')
            ->assertOk()
            ->assertSee('https://wa.me/6289999888777')
            ->assertSee('Hubungi via Kelurahan');
    }

    public function test_rute_qr_mengalihkan_ke_detail_atau_pdf_dan_tetap_berlaku_setelah_slug_berubah(): void
    {
        $kulinerId = KategoriUmkm::where('slug', 'kuliner')->firstOrFail()->id;

        $umkm = Umkm::create([
            'kode' => 'QRKODE01',
            'slug' => 'warung-lama',
            'nama' => 'Warung Lama',
            'kategori_id' => $kulinerId,
            'pemilik' => 'Ibu Tini',
            'deskripsi' => 'Menu harian.',
            'alamat' => 'Jl. Tambangan 12',
            'kontak_mode' => 'lokasi_saja',
            'persetujuan_pemilik' => true,
            'status' => 'tayang',
        ]);

        $this->get('/m/QRKODE01')->assertRedirect(route('umkm.show', 'warung-lama'));

        $umkm->update(['slug' => 'warung-nama-baru']);
        $this->get('/m/QRKODE01')->assertRedirect(route('umkm.show', 'warung-nama-baru'));

        $umkm->update(['menu_pdf_url' => 'https://example.com/menu-warung.pdf']);
        $this->get('/m/QRKODE01')->assertRedirect('https://example.com/menu-warung.pdf');

        $umkm->update(['status' => 'sembunyi']);
        $this->get('/m/QRKODE01')
            ->assertNotFound()
            ->assertSee('UMKM tidak tersedia');

        $this->get('/m/TIDAKADA')
            ->assertNotFound()
            ->assertSee('UMKM tidak tersedia');
    }

    public function test_halaman_cetak_qr_tampil_untuk_umkm_tayang(): void
    {
        $kulinerId = KategoriUmkm::where('slug', 'kuliner')->firstOrFail()->id;

        Umkm::create([
            'kode' => 'CETAK001',
            'slug' => 'warung-cetak',
            'nama' => 'Warung Cetak QR',
            'kategori_id' => $kulinerId,
            'pemilik' => 'Pak Eko',
            'deskripsi' => 'Warung makan.',
            'alamat' => 'Jl. Tambangan 20',
            'kontak_mode' => 'lokasi_saja',
            'persetujuan_pemilik' => true,
            'status' => 'tayang',
        ]);

        $response = $this->get('/umkm/warung-cetak/cetak-qr');
        $response->assertOk();
        $response->assertSee('Warung Cetak QR');
        $response->assertSee('Pindai kode QR ini dengan kamera HP');
        $response->assertSee('<svg', false);
    }
}
