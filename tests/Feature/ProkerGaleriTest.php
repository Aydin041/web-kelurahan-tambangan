<?php

namespace Tests\Feature;

use App\Models\Galeri;
use App\Models\Proker;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProkerGaleriTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_dan_pengguna_tanpa_izin_ditolak_mengakses_proker_dan_galeri(): void
    {
        $this->get('/admin/proker')->assertRedirect('/masuk');
        $this->get('/admin/galeri')->assertRedirect('/masuk');

        $tanpaIzin = User::factory()->create(['role' => 'tamu_tak_dikenal', 'aktif' => true]);
        $this->actingAs($tanpaIzin)->get('/admin/proker')->assertForbidden();
        $this->actingAs($tanpaIzin)->post('/admin/proker', [])->assertForbidden();
        $this->actingAs($tanpaIzin)->get('/admin/galeri')->assertForbidden();
        $this->actingAs($tanpaIzin)->post('/admin/galeri', [])->assertForbidden();
    }

    public function test_admin_dapat_crud_proker_dengan_unggah_foto_sampul(): void
    {
        Storage::fake('uploads');
        $admin = User::factory()->create(['role' => 'admin', 'aktif' => true]);

        $this->actingAs($admin)->post('/admin/proker', [
            'judul' => 'Pelatihan QRIS UMKM',
            'kategori' => 'ekonomi',
            'ringkasan' => 'Pelatihan singkat QRIS.',
            'tujuan' => 'Memudahkan pembayaran non-tunai.',
            'isi' => "Paragraf pertama.\n\nParagraf kedua.",
            'foto_sampul' => UploadedFile::fake()->image('sampul.jpg', 800, 500),
            'tanggal_mulai' => '2026-12-05',
            'tanggal_selesai' => '2026-12-10',
            'urutan' => 1,
            'status' => 'tayang',
        ])->assertRedirect('/admin/proker');

        $proker = Proker::where('slug', 'pelatihan-qris-umkm')->first();
        $this->assertNotNull($proker);
        Storage::disk('uploads')->assertExists($proker->foto_sampul);

        $fotoLama = $proker->foto_sampul;

        $this->actingAs($admin)->put("/admin/proker/{$proker->id}", [
            'judul' => 'Pelatihan QRIS Lanjutan',
            'kategori' => 'ekonomi',
            'ringkasan' => 'Ringkasan baru.',
            'tujuan' => 'Tujuan baru.',
            'isi' => 'Isi baru.',
            'hapus_foto' => '1',
            'status' => 'tayang',
        ])->assertRedirect('/admin/proker');

        $proker->refresh();
        $this->assertSame('Pelatihan QRIS Lanjutan', $proker->judul);
        $this->assertNull($proker->foto_sampul);
        Storage::disk('uploads')->assertMissing($fotoLama);

        $this->actingAs($admin)->delete("/admin/proker/{$proker->id}")
            ->assertRedirect('/admin/proker');
        $this->assertDatabaseMissing('proker', ['id' => $proker->id]);
    }

    public function test_admin_dapat_crud_galeri_dan_menautkan_ke_proker(): void
    {
        Storage::fake('uploads');
        $admin = User::factory()->create(['role' => 'admin', 'aktif' => true]);

        $proker = Proker::create([
            'slug' => 'proker-uji-galeri',
            'judul' => 'Proker Uji Galeri',
            'kategori' => 'lingkungan',
            'ringkasan' => 'Ringkasan.',
            'tujuan' => 'Tujuan.',
            'isi' => 'Isi.',
            'status' => 'tayang',
        ]);

        $this->actingAs($admin)->post('/admin/galeri', [
            'judul' => 'Kerja Bakti RW 01',
            'kategori' => 'lingkungan',
            'proker_id' => $proker->id,
            'foto' => UploadedFile::fake()->image('bakti.png', 800, 600),
            'tanggal_kegiatan' => '2026-12-03',
            'status' => 'tayang',
        ])->assertRedirect('/admin/galeri');

        $galeri = Galeri::where('judul', 'Kerja Bakti RW 01')->first();
        $this->assertNotNull($galeri);
        $this->assertSame($proker->id, $galeri->proker_id);
        Storage::disk('uploads')->assertExists($galeri->foto);

        $fotoPath = $galeri->foto;

        $this->actingAs($admin)->put("/admin/galeri/{$galeri->id}", [
            'judul' => 'Kerja Bakti RW 01 (Edit)',
            'kategori' => 'umum',
            'proker_id' => null,
            'status' => 'sembunyi',
        ])->assertRedirect('/admin/galeri');

        $this->assertSame('sembunyi', $galeri->fresh()->status);

        $this->actingAs($admin)->delete("/admin/galeri/{$galeri->id}")
            ->assertRedirect('/admin/galeri');

        $this->assertDatabaseMissing('galeri', ['id' => $galeri->id]);
        Storage::disk('uploads')->assertMissing($fotoPath);
    }

    public function test_masyarakat_dan_galeri_publik_menampilkan_konten_tayang_dan_filter_kategori(): void
    {
        $prokerTayang = Proker::create([
            'slug' => 'proker-ekonomi-tayang',
            'judul' => 'Proker Ekonomi Tayang',
            'kategori' => 'ekonomi',
            'ringkasan' => 'Ringkasan ekonomi.',
            'tujuan' => 'Tujuan ekonomi.',
            'isi' => 'Isi ekonomi.',
            'status' => 'tayang',
        ]);

        Proker::create([
            'slug' => 'proker-kesehatan-draf',
            'judul' => 'Proker Kesehatan Draf',
            'kategori' => 'kesehatan',
            'ringkasan' => 'Ringkasan draf.',
            'tujuan' => 'Tujuan draf.',
            'isi' => 'Isi draf.',
            'status' => 'draf',
        ]);

        Galeri::create([
            'judul' => 'Foto Proker Tayang',
            'kategori' => 'ekonomi',
            'proker_id' => $prokerTayang->id,
            'foto' => 'img/dummy/hero.jpg',
            'status' => 'tayang',
        ]);

        Galeri::create([
            'judul' => 'Foto Proker Sembunyi',
            'kategori' => 'ekonomi',
            'proker_id' => $prokerTayang->id,
            'foto' => 'img/dummy/warung.jpg',
            'status' => 'sembunyi',
        ]);

        $this->get('/masyarakat')
            ->assertOk()
            ->assertSee('Proker Ekonomi Tayang')
            ->assertDontSee('Proker Kesehatan Draf')
            ->assertSee('/masyarakat?kategori=ekonomi')
            ->assertDontSee('/masyarakat?kategori=kesehatan');

        $this->get('/masyarakat/proker-ekonomi-tayang')
            ->assertOk()
            ->assertSee('Proker Ekonomi Tayang')
            ->assertSee('Foto Proker Tayang')
            ->assertDontSee('Foto Proker Sembunyi');

        $this->get('/masyarakat/proker-kesehatan-draf')->assertNotFound();

        $this->get('/galeri')
            ->assertOk()
            ->assertSee('Foto Proker Tayang')
            ->assertDontSee('Foto Proker Sembunyi');
    }
}
