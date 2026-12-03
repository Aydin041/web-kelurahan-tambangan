<?php

namespace Tests\Feature;

use App\Models\Aspirasi;
use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KontakAspirasiPengaturanTest extends TestCase
{
    use RefreshDatabase;

    public function test_kirim_aspirasi_valid_tersimpan_dengan_ip_hash_dan_pesan_terima_kasih(): void
    {
        $response = $this->from('/kontak')->post('/kontak', [
            'nama' => 'Budi Santoso',
            'rw' => '03',
            'kategori' => 'Usaha dan UMKM',
            'pesan' => 'Mohon pelatihan foto produk untuk UMKM makanan ringan di RW 03.',
            'website' => '',
        ]);

        $response->assertRedirect('/kontak');
        $response->assertSessionHas('sukses');

        $aspirasi = Aspirasi::first();
        $this->assertNotNull($aspirasi);
        $this->assertSame('baru', $aspirasi->status);
        $this->assertSame(Aspirasi::buatIpHash('127.0.0.1'), $aspirasi->ip_hash);
        $this->assertNotSame('127.0.0.1', $aspirasi->ip_hash);
    }

    public function test_validasi_aspirasi_dan_honeypot_ditolak(): void
    {
        $this->from('/kontak')->post('/kontak', [
            'kategori' => 'Keamanan',
            'pesan' => 'Pendek',
        ])->assertSessionHasErrors('pesan');

        $this->from('/kontak')->post('/kontak', [
            'kategori' => 'Keamanan',
            'pesan' => 'Pesan ini cukup panjang untuk lolos minimal sepuluh karakter.',
            'website' => 'https://spam.example.com',
        ])->assertSessionHasErrors('website');

        $this->assertSame(0, Aspirasi::count());
    }

    public function test_pembatasan_tiga_kiriman_aspirasi_per_jam_per_ip_hash(): void
    {
        for ($i = 1; $i <= 3; $i++) {
            $this->post('/kontak', [
                'kategori' => 'Lainnya',
                'pesan' => "Aspirasi warga ke-{$i} yang panjangnya lebih dari 10 karakter.",
            ])->assertSessionHasNoErrors();
        }

        $this->from('/kontak')->post('/kontak', [
            'kategori' => 'Lainnya',
            'pesan' => 'Aspirasi warga ke-4 dalam satu jam yang harus ditolak.',
        ])->assertSessionHasErrors('pesan');

        $this->assertSame(3, Aspirasi::count());
    }

    public function test_admin_aspirasi_dapat_baca_tandai_selesai_dan_hapus_serta_izin_dicek(): void
    {
        $this->get('/admin/aspirasi')->assertRedirect('/masuk');

        $tanpaIzin = User::factory()->create(['role' => 'tamu_tak_dikenal', 'aktif' => true]);
        $this->actingAs($tanpaIzin)->get('/admin/aspirasi')->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin', 'aktif' => true]);
        $aspirasi = Aspirasi::create([
            'nama' => 'Sari',
            'rw' => '01',
            'kategori' => 'Layanan publik',
            'pesan' => 'Usulan jadwal pelayanan kelurahan sore hari.',
            'status' => 'baru',
            'ip_hash' => Aspirasi::buatIpHash('127.0.0.1'),
        ]);

        $this->actingAs($admin)->get('/admin/aspirasi')
            ->assertOk()
            ->assertSee('Usulan jadwal pelayanan');

        $this->actingAs($admin)->get(route('admin.aspirasi.show', $aspirasi))
            ->assertOk()
            ->assertSee('Usulan jadwal pelayanan kelurahan sore hari.');

        $this->assertSame('dibaca', $aspirasi->fresh()->status);

        $this->actingAs($admin)->patch(route('admin.aspirasi.selesai', $aspirasi))
            ->assertRedirect(route('admin.aspirasi.show', $aspirasi));

        $this->assertSame('selesai', $aspirasi->fresh()->status);

        $this->actingAs($admin)->delete(route('admin.aspirasi.destroy', $aspirasi))
            ->assertRedirect(route('admin.aspirasi.index'));

        $this->assertDatabaseMissing('aspirasi', ['id' => $aspirasi->id]);
    }

    public function test_pengaturan_ditolak_untuk_admin_dan_berfungsi_untuk_super_admin(): void
    {
        Storage::fake('uploads');
        $admin = User::factory()->create(['role' => 'admin', 'aktif' => true]);
        $superAdmin = User::factory()->create(['role' => 'super_admin', 'aktif' => true]);

        $this->actingAs($admin)->get('/admin/pengaturan')->assertForbidden();
        $this->actingAs($admin)->put('/admin/pengaturan', [
            'kontak_kelurahan' => '6281234567890',
        ])->assertForbidden();

        $this->actingAs($superAdmin)->put('/admin/pengaturan', [
            'kontak_kelurahan' => '6281234567890',
            'alamat_kelurahan' => 'Jl. Raya Tambangan No. 1, Mijen',
            'tautan_resmi' => 'https://keltambangan.semarangkota.go.id',
            'tautan_iumk' => 'https://keltambangan.semarangkota.go.id/umkm',
            'foto_selayang_pandang' => UploadedFile::fake()->image('kantor.jpg', 1200, 800),
        ])->assertRedirect('/admin/pengaturan');

        $this->assertSame('6281234567890', Pengaturan::nilai('kontak_kelurahan'));
        $fotoPath = Pengaturan::nilai('foto_selayang_pandang');
        $this->assertNotNull($fotoPath);
        Storage::disk('uploads')->assertExists($fotoPath);

        $this->get('/')->assertOk()->assertSee($fotoPath);
        $this->get('/kontak')->assertOk()->assertSee('6281234567890')->assertSee('Jl. Raya Tambangan No. 1, Mijen');
    }
}
