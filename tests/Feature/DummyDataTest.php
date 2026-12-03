<?php

namespace Tests\Feature;

use App\Models\Galeri;
use App\Models\KategoriUmkm;
use App\Models\Proker;
use App\Models\Umkm;
use App\Models\UmkmProduk;
use Database\Seeders\DummyDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DummyDataTest extends TestCase
{
    use RefreshDatabase;

    public function test_dummy_seeder_dan_perintah_dummy_hapus_bekerja_tanpa_menghapus_data_asli(): void
    {
        $kulinerId = KategoriUmkm::where('slug', 'kuliner')->firstOrFail()->id;

        $umkmAsli = Umkm::create([
            'kode' => 'ASLI0001',
            'slug' => 'usaha-warga-asli',
            'nama' => 'Usaha Warga Asli',
            'kategori_id' => $kulinerId,
            'pemilik' => 'Warga Asli',
            'deskripsi' => 'Data nyata.',
            'alamat' => 'Jl. Tambangan Asli',
            'kontak_mode' => 'lokasi_saja',
            'persetujuan_pemilik' => true,
            'status' => 'tayang',
            'is_dummy' => false,
        ]);

        $this->seed(DummyDataSeeder::class);

        $this->assertSame(8, Umkm::where('is_dummy', true)->count());
        $this->assertSame(20, UmkmProduk::count());
        $this->assertSame(4, Proker::where('is_dummy', true)->count());
        $this->assertSame(10, Galeri::where('is_dummy', true)->count());
        $this->assertStringStartsWith('img/dummy/', Umkm::where('is_dummy', true)->firstOrFail()->foto_utama);

        $this->artisan('dummy:hapus')->assertSuccessful();

        $this->assertSame(0, Umkm::where('is_dummy', true)->count());
        $this->assertSame(0, UmkmProduk::count());
        $this->assertSame(0, Proker::where('is_dummy', true)->count());
        $this->assertSame(0, Galeri::where('is_dummy', true)->count());
        $this->assertDatabaseHas('umkm', ['id' => $umkmAsli->id, 'is_dummy' => false]);
    }
}
