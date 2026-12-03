<?php

namespace Tests\Feature;

use App\Models\KategoriUmkm;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KategoriUmkmTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_dan_pengguna_tanpa_izin_ditolak_mengakses_kategori(): void
    {
        $this->get('/admin/kategori')->assertRedirect('/masuk');

        $tanpaIzin = User::factory()->create(['role' => 'tamu_tak_dikenal', 'aktif' => true]);
        $this->actingAs($tanpaIzin)->get('/admin/kategori')->assertForbidden();
        $this->actingAs($tanpaIzin)->post('/admin/kategori', ['nama' => 'Baru'])->assertForbidden();
    }

    public function test_admin_dapat_menambah_dan_mengubah_kategori(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'aktif' => true]);

        $this->actingAs($admin)->post('/admin/kategori', [
            'nama' => 'Daur Ulang',
            'urutan' => 6,
            'aktif' => '1',
        ])->assertRedirect('/admin/kategori');

        $kategori = KategoriUmkm::where('slug', 'daur-ulang')->first();
        $this->assertNotNull($kategori);
        $this->assertSame('Daur Ulang', $kategori->nama);
        $this->assertFalse($kategori->kunci);
        $this->assertTrue($kategori->aktif);

        $this->actingAs($admin)->put("/admin/kategori/{$kategori->id}", [
            'nama' => 'Kreasi Daur Ulang',
            'urutan' => 10,
            'aktif' => '1',
        ])->assertRedirect('/admin/kategori');

        $kategori->refresh();
        $this->assertSame('Kreasi Daur Ulang', $kategori->nama);
        $this->assertSame('kreasi-daur-ulang', $kategori->slug);
        $this->assertSame(10, $kategori->urutan);
    }

    public function test_penghapusan_kategori_yang_dipakai_umkm_ditolak_dengan_jumlah_umkm(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'aktif' => true]);
        $kategori = KategoriUmkm::create([
            'nama' => 'Minuman',
            'slug' => 'minuman',
            'urutan' => 6,
            'aktif' => true,
            'kunci' => false,
        ]);

        Umkm::create([
            'kode' => 'KAT00001',
            'slug' => 'es-degan-1',
            'nama' => 'Es Degan 1',
            'kategori_id' => $kategori->id,
            'pemilik' => 'Pak A',
            'deskripsi' => 'Segar.',
            'alamat' => 'Jl. 1',
            'kontak_mode' => 'lokasi_saja',
        ]);

        Umkm::create([
            'kode' => 'KAT00002',
            'slug' => 'es-degan-2',
            'nama' => 'Es Degan 2',
            'kategori_id' => $kategori->id,
            'pemilik' => 'Pak B',
            'deskripsi' => 'Segar.',
            'alamat' => 'Jl. 2',
            'kontak_mode' => 'lokasi_saja',
        ]);

        $response = $this->actingAs($admin)->from('/admin/kategori')->delete("/admin/kategori/{$kategori->id}");
        $response->assertRedirect('/admin/kategori');
        $response->assertSessionHas('galat');
        $this->assertStringContainsString('masih digunakan oleh 2 UMKM', session('galat'));
        $this->assertDatabaseHas('kategori_umkm', ['id' => $kategori->id]);
    }

    public function test_kategori_berkunci_tidak_bisa_dihapus_atau_dinonaktifkan(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'aktif' => true]);
        $kuliner = KategoriUmkm::where('slug', 'kuliner')->firstOrFail();

        $this->actingAs($admin)->delete("/admin/kategori/{$kuliner->id}")
            ->assertSessionHas('galat');
        $this->assertDatabaseHas('kategori_umkm', ['id' => $kuliner->id]);

        $this->actingAs($admin)->patch("/admin/kategori/{$kuliner->id}/status")
            ->assertSessionHas('galat');
        $this->assertTrue($kuliner->fresh()->aktif);
    }

    public function test_filter_publik_menyembunyikan_kategori_kosong_dan_kategori_nonaktif(): void
    {
        $kuliner = KategoriUmkm::where('slug', 'kuliner')->firstOrFail();
        $jasa = KategoriUmkm::where('slug', 'jasa')->firstOrFail();
        $nonaktif = KategoriUmkm::create([
            'nama' => 'Kategori Nonaktif',
            'slug' => 'kategori-nonaktif',
            'urutan' => 8,
            'aktif' => false,
            'kunci' => false,
        ]);

        Umkm::create([
            'kode' => 'PUBKAT01',
            'slug' => 'warung-kuliner',
            'nama' => 'Warung Kuliner',
            'kategori_id' => $kuliner->id,
            'pemilik' => 'Bu Siti',
            'deskripsi' => 'Enak.',
            'alamat' => 'Jl. 1',
            'kontak_mode' => 'lokasi_saja',
            'persetujuan_pemilik' => true,
            'status' => 'tayang',
        ]);

        Umkm::create([
            'kode' => 'PUBKAT02',
            'slug' => 'jasa-draf',
            'nama' => 'Jasa Draf',
            'kategori_id' => $jasa->id,
            'pemilik' => 'Pak Eko',
            'deskripsi' => 'Draf.',
            'alamat' => 'Jl. 2',
            'kontak_mode' => 'lokasi_saja',
            'persetujuan_pemilik' => false,
            'status' => 'draf',
        ]);

        Umkm::create([
            'kode' => 'PUBKAT03',
            'slug' => 'usaha-nonaktif',
            'nama' => 'Usaha Kategori Nonaktif',
            'kategori_id' => $nonaktif->id,
            'pemilik' => 'Pak Dedi',
            'deskripsi' => 'Tetap utuh.',
            'alamat' => 'Jl. 3',
            'kontak_mode' => 'lokasi_saja',
            'persetujuan_pemilik' => true,
            'status' => 'tayang',
        ]);

        $response = $this->get('/umkm');
        $response->assertOk();
        $response->assertSee('/umkm?kategori=kuliner');
        $response->assertDontSee('/umkm?kategori=jasa');
        $response->assertDontSee('/umkm?kategori=pertanian');
        $response->assertDontSee('/umkm?kategori=kategori-nonaktif');
        $response->assertSee('Usaha Kategori Nonaktif');
    }
}
