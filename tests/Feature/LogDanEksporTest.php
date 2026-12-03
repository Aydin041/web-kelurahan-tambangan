<?php

namespace Tests\Feature;

use App\Models\Aspirasi;
use App\Models\KategoriUmkm;
use App\Models\LogAktivitas;
use App\Models\Pengaturan;
use App\Models\Umkm;
use App\Models\UmkmProduk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LogDanEksporTest extends TestCase
{
    use RefreshDatabase;

    public function test_log_tercatat_saat_tambah_ubah_dan_hapus_umkm(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'aktif' => true]);
        $kulinerId = KategoriUmkm::where('slug', 'kuliner')->firstOrFail()->id;

        $this->actingAs($admin);

        $umkm = Umkm::create([
            'kode' => 'LOG00001',
            'slug' => 'warung-log',
            'nama' => 'Warung Log',
            'kategori_id' => $kulinerId,
            'pemilik' => 'Bu Sari',
            'deskripsi' => 'Warung uji log.',
            'alamat' => 'Jl. Tambangan 1',
            'kontak_mode' => 'lokasi_saja',
        ]);

        $umkm->update(['nama' => 'Warung Log Diubah']);
        $umkmId = $umkm->id;
        $umkm->delete();

        $this->assertDatabaseHas('log_aktivitas', [
            'user_id' => $admin->id,
            'aksi' => 'tambah',
            'objek' => 'umkm',
            'objek_id' => $umkmId,
            'ringkasan' => 'Menambah UMKM: Warung Log',
        ]);

        $this->assertDatabaseHas('log_aktivitas', [
            'user_id' => $admin->id,
            'aksi' => 'ubah',
            'objek' => 'umkm',
            'objek_id' => $umkmId,
            'ringkasan' => 'Mengubah UMKM: Warung Log Diubah',
        ]);

        $this->assertDatabaseHas('log_aktivitas', [
            'user_id' => $admin->id,
            'aksi' => 'hapus',
            'objek' => 'umkm',
            'objek_id' => $umkmId,
            'ringkasan' => 'Menghapus UMKM: Warung Log Diubah',
        ]);
    }

    public function test_log_tidak_memuat_data_sensitif(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => Hash::make('RahasiaSuper123!'),
            'aktif' => true,
        ]);

        $this->actingAs($admin);
        $kulinerId = KategoriUmkm::where('slug', 'kuliner')->firstOrFail()->id;

        Umkm::create([
            'kode' => 'SENS0001',
            'slug' => 'warung-sensitif',
            'nama' => 'Warung Sensitif',
            'kategori_id' => $kulinerId,
            'pemilik' => 'Pak Budi',
            'deskripsi' => 'Warung.',
            'alamat' => 'Jl. 1',
            'kontak_mode' => 'whatsapp',
            'wa_nomor' => '6281234567899',
        ]);

        Aspirasi::create([
            'nama' => 'Warga',
            'kategori' => 'Keamanan',
            'pesan' => 'Isi pesan rahasia warga yang tidak boleh masuk log.',
            'status' => 'baru',
            'ip_hash' => Aspirasi::buatIpHash('127.0.0.1'),
        ]);

        Pengaturan::simpan('kontak_kelurahan', '6289999111222');

        $semuaRingkasan = LogAktivitas::pluck('ringkasan')->implode(' | ');

        $this->assertStringNotContainsString('RahasiaSuper123!', $semuaRingkasan);
        $this->assertStringNotContainsString('6281234567899', $semuaRingkasan);
        $this->assertStringNotContainsString('Isi pesan rahasia warga', $semuaRingkasan);
        $this->assertStringNotContainsString('6289999111222', $semuaRingkasan);
    }

    public function test_aksi_masuk_tercatat_dan_izin_halaman_log_ditegakkan(): void
    {
        $admin = User::factory()->create([
            'email' => 'logadmin@tambangan.test',
            'password' => Hash::make('rahasia12345'),
            'role' => 'admin',
            'aktif' => true,
        ]);

        $this->post('/masuk', [
            'email' => 'logadmin@tambangan.test',
            'password' => 'rahasia12345',
        ])->assertRedirect('/admin');

        $this->assertDatabaseHas('log_aktivitas', [
            'user_id' => $admin->id,
            'aksi' => 'masuk',
            'objek' => 'users',
            'objek_id' => $admin->id,
        ]);

        $this->actingAs($admin)->get('/admin/log')->assertOk();

        $tanpaIzin = User::factory()->create(['role' => 'tamu_tak_dikenal', 'aktif' => true]);
        $this->actingAs($tanpaIzin)->get('/admin/log')->assertForbidden();
    }

    public function test_ekspor_csv_umkm_dan_produk_dengan_proteksi_rumus_dan_izin_403_untuk_admin(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'aktif' => true]);
        $superAdmin = User::factory()->create(['role' => 'super_admin', 'aktif' => true]);

        $this->actingAs($admin)->get('/admin/ekspor')->assertForbidden();
        $this->actingAs($admin)->get('/admin/ekspor/umkm')->assertForbidden();
        $this->actingAs($admin)->get('/admin/ekspor/produk')->assertForbidden();

        $kulinerId = KategoriUmkm::where('slug', 'kuliner')->firstOrFail()->id;

        $umkm = Umkm::create([
            'kode' => 'CSV00001',
            'slug' => 'warung-csv',
            'nama' => '=HYPERLINK("http://evil.test","Warung")',
            'kategori_id' => $kulinerId,
            'pemilik' => '+Pak Budi',
            'deskripsi' => '-Deskripsi aman',
            'alamat' => '@Jl. Tambangan',
            'kontak_mode' => 'lokasi_saja',
            'persetujuan_pemilik' => true,
            'status' => 'tayang',
        ]);

        UmkmProduk::create([
            'umkm_id' => $umkm->id,
            'nama' => '=SUM(1,2)',
            'harga' => 12000,
            'urutan' => 1,
        ]);

        $this->actingAs($superAdmin)->get('/admin/ekspor')->assertOk();

        $umkmCsv = $this->actingAs($superAdmin)->get('/admin/ekspor/umkm');
        $umkmCsv->assertOk();
        $umkmContent = $umkmCsv->streamedContent();

        $this->assertStringStartsWith("\xEF\xBB\xBF", $umkmContent);
        $this->assertStringContainsString('kode,slug,nama,kategori,pemilik', $umkmContent);
        $this->assertStringContainsString('Kuliner', $umkmContent);
        $this->assertStringContainsString("'=HYPERLINK", $umkmContent);
        $this->assertStringContainsString("'+Pak Budi", $umkmContent);
        $this->assertStringContainsString("'-Deskripsi aman", $umkmContent);
        $this->assertStringContainsString("'@Jl. Tambangan", $umkmContent);

        $produkCsv = $this->actingAs($superAdmin)->get('/admin/ekspor/produk');
        $produkCsv->assertOk();
        $produkContent = $produkCsv->streamedContent();

        $this->assertStringStartsWith("\xEF\xBB\xBF", $produkContent);
        $this->assertStringContainsString('umkm,kode_umkm,nama_produk,harga', $produkContent);
        $this->assertStringContainsString("'=SUM(1,2)", $produkContent);
    }
}
