<?php

namespace Tests\Feature;

use App\Models\KategoriUmkm;
use App\Models\Pengaturan;
use App\Models\Umkm;
use App\Models\UmkmProduk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminUmkmTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengguna_tanpa_izin_umkm_kelola_ditolak(): void
    {
        $roleLain = User::factory()->create([
            'role' => 'tamu_tak_dikenal',
            'aktif' => true,
        ]);

        $this->actingAs($roleLain)->get('/admin/umkm')->assertForbidden();
        $this->actingAs($roleLain)->post('/admin/umkm', [])->assertForbidden();
    }

    public function test_admin_dapat_crud_umkm_dengan_unggah_foto_dan_kode_tetap(): void
    {
        Storage::fake('uploads');
        $admin = User::factory()->create(['role' => 'admin', 'aktif' => true]);

        $kulinerId = KategoriUmkm::where('slug', 'kuliner')->firstOrFail()->id;

        $response = $this->actingAs($admin)->post('/admin/umkm', [
            'nama' => 'Warung Mbak Sri',
            'kategori_id' => $kulinerId,
            'pemilik' => 'Sri Wahyuni',
            'deskripsi' => 'Menjual nasi pecel dan gorengan hangat.',
            'alamat' => 'Jl. Tambangan No. 5',
            'rt' => '01',
            'rw' => '02',
            'jam_operasional' => '06.00 - 13.00 WIB',
            'foto_utama' => UploadedFile::fake()->image('warung.jpg', 600, 400),
            'kontak_mode' => 'whatsapp',
            'wa_nomor' => '6281234567890',
            'persetujuan_pemilik' => '1',
            'status' => 'tayang',
        ]);

        $umkm = Umkm::where('nama', 'Warung Mbak Sri')->first();
        $this->assertNotNull($umkm);
        $response->assertRedirect(route('admin.umkm.edit', $umkm));
        $this->assertSame(8, strlen($umkm->kode));
        $this->assertNotNull($umkm->foto_utama);
        Storage::disk('uploads')->assertExists($umkm->foto_utama);

        $kodeAwal = $umkm->kode;
        $fotoLama = $umkm->foto_utama;

        $this->actingAs($admin)->put(route('admin.umkm.update', $umkm), [
            'nama' => 'Warung Mbak Sri Baru',
            'slug' => 'warung-mbak-sri-baru',
            'kategori_id' => $kulinerId,
            'pemilik' => 'Sri Wahyuni',
            'deskripsi' => 'Menjual nasi pecel dan lauk rumahan.',
            'alamat' => 'Jl. Tambangan No. 5',
            'foto_utama' => UploadedFile::fake()->image('warung-baru.png', 600, 400),
            'kontak_mode' => 'lokasi_saja',
            'persetujuan_pemilik' => '1',
            'status' => 'tayang',
        ])->assertRedirect(route('admin.umkm.edit', $umkm));

        $umkm->refresh();
        $this->assertSame($kodeAwal, $umkm->kode);
        $this->assertSame('warung-mbak-sri-baru', $umkm->slug);
        Storage::disk('uploads')->assertMissing($fotoLama);
        Storage::disk('uploads')->assertExists($umkm->foto_utama);

        $fotoBaru = $umkm->foto_utama;
        $this->actingAs($admin)->delete(route('admin.umkm.destroy', $umkm))
            ->assertRedirect(route('admin.umkm.index'));

        $this->assertDatabaseMissing('umkm', ['id' => $umkm->id]);
        Storage::disk('uploads')->assertMissing($fotoBaru);
    }

    public function test_umkm_tidak_bisa_tayang_tanpa_persetujuan_pemilik(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'aktif' => true]);

        $jasaId = KategoriUmkm::where('slug', 'jasa')->firstOrFail()->id;

        $response = $this->actingAs($admin)->from('/admin/umkm/buat')->post('/admin/umkm', [
            'nama' => 'Usaha Belum Setuju',
            'kategori_id' => $jasaId,
            'pemilik' => 'Budi',
            'deskripsi' => 'Deskripsi usaha jasa.',
            'alamat' => 'Jl. Tambangan No. 8',
            'kontak_mode' => 'lokasi_saja',
            'status' => 'tayang',
        ]);

        $response->assertRedirect('/admin/umkm/buat');
        $response->assertSessionHasErrors('status');
        $this->assertDatabaseMissing('umkm', ['nama' => 'Usaha Belum Setuju']);
    }

    public function test_mode_kontak_whatsapp_dan_via_kelurahan_divalidasi(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'aktif' => true]);

        $kulinerId = KategoriUmkm::where('slug', 'kuliner')->firstOrFail()->id;

        $this->actingAs($admin)->post('/admin/umkm', [
            'nama' => 'Usaha Tanpa WA',
            'kategori_id' => $kulinerId,
            'pemilik' => 'Siti',
            'deskripsi' => 'Deskripsi singkat.',
            'alamat' => 'Jl. Tambangan No. 9',
            'kontak_mode' => 'whatsapp',
            'status' => 'draf',
        ])->assertSessionHasErrors('wa_nomor');

        $this->actingAs($admin)->post('/admin/umkm', [
            'nama' => 'Usaha Via Kelurahan Kosong',
            'kategori_id' => $kulinerId,
            'pemilik' => 'Siti',
            'deskripsi' => 'Deskripsi singkat.',
            'alamat' => 'Jl. Tambangan No. 9',
            'kontak_mode' => 'via_kelurahan',
            'status' => 'draf',
        ])->assertSessionHasErrors('kontak_mode');

        Pengaturan::simpan('kontak_kelurahan', '6281111222333');

        $this->actingAs($admin)->post('/admin/umkm', [
            'nama' => 'Usaha Via Kelurahan Sah',
            'kategori_id' => $kulinerId,
            'pemilik' => 'Siti',
            'deskripsi' => 'Deskripsi singkat.',
            'alamat' => 'Jl. Tambangan No. 9',
            'kontak_mode' => 'via_kelurahan',
            'status' => 'draf',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('umkm', [
            'nama' => 'Usaha Via Kelurahan Sah',
            'kontak_mode' => 'via_kelurahan',
        ]);
    }

    public function test_admin_dapat_crud_produk_dan_unduh_qr_svg(): void
    {
        Storage::fake('uploads');
        $admin = User::factory()->create(['role' => 'admin', 'aktif' => true]);

        $kulinerId = KategoriUmkm::where('slug', 'kuliner')->firstOrFail()->id;

        $umkm = Umkm::create([
            'kode' => 'PROD0001',
            'slug' => 'warung-produk',
            'nama' => 'Warung Produk',
            'kategori_id' => $kulinerId,
            'pemilik' => 'Bu Rini',
            'deskripsi' => 'Warung kuliner.',
            'alamat' => 'Jl. Tambangan 1',
            'kontak_mode' => 'lokasi_saja',
            'persetujuan_pemilik' => true,
            'status' => 'tayang',
        ]);

        $this->actingAs($admin)->post(route('admin.umkm.produk.store', $umkm), [
            'nama' => 'Nasi Goreng Spesial',
            'harga' => 15000,
            'keterangan' => 'Pakai telur mata sapi',
            'urutan' => 1,
            'foto' => UploadedFile::fake()->image('nasgor.webp', 400, 400),
        ])->assertRedirect(route('admin.umkm.produk.index', $umkm));

        $produk = UmkmProduk::where('umkm_id', $umkm->id)->first();
        $this->assertNotNull($produk);
        $this->assertSame(15000, $produk->harga);
        Storage::disk('uploads')->assertExists($produk->foto);

        $this->actingAs($admin)->put(route('admin.umkm.produk.update', [$umkm, $produk]), [
            'nama' => 'Nasi Goreng Kampung',
            'harga' => 16000,
            'urutan' => 2,
        ])->assertRedirect(route('admin.umkm.produk.index', $umkm));

        $umkmLain = Umkm::create([
            'kode' => 'LAIN0001',
            'slug' => 'warung-lain',
            'nama' => 'Warung Lain',
            'kategori_id' => $kulinerId,
            'pemilik' => 'Pak Budi',
            'deskripsi' => 'Warung lain.',
            'alamat' => 'Jl. Tambangan 2',
            'kontak_mode' => 'lokasi_saja',
        ]);
        $this->actingAs($admin)
            ->get(route('admin.umkm.produk.edit', [$umkmLain, $produk]))
            ->assertNotFound();

        $this->assertSame('Nasi Goreng Kampung', $produk->fresh()->nama);
        $this->assertSame(16000, $produk->fresh()->harga);

        $qrResponse = $this->actingAs($admin)->get(route('admin.umkm.qr.unduh', $umkm));
        $qrResponse->assertOk();
        $qrResponse->assertHeader('Content-Type', 'image/svg+xml');
        $this->assertStringContainsString('<svg', $qrResponse->getContent());

        $fotoProduk = $produk->foto;
        $this->actingAs($admin)->delete(route('admin.umkm.produk.destroy', [$umkm, $produk]))
            ->assertRedirect(route('admin.umkm.produk.index', $umkm));

        $this->assertDatabaseMissing('umkm_produk', ['id' => $produk->id]);
        Storage::disk('uploads')->assertMissing($fotoProduk);
    }
}
