<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_diarahkan_ke_halaman_masuk_saat_membuka_admin(): void
    {
        $this->get('/admin')->assertRedirect('/masuk');
    }

    public function test_pengguna_aktif_dapat_masuk_dan_keluar(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@tambangan.test',
            'password' => Hash::make('rahasia12345'),
            'role' => 'admin',
            'aktif' => true,
        ]);

        $this->post('/masuk', [
            'email' => 'admin@tambangan.test',
            'password' => 'rahasia12345',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($admin);

        $this->get('/admin')->assertOk()->assertSee($admin->name);

        $this->post('/keluar')->assertRedirect('/masuk');
        $this->assertGuest();

        $this->get('/admin')->assertRedirect('/masuk');
    }

    public function test_akun_nonaktif_tidak_dapat_masuk_dengan_pesan_umum(): void
    {
        User::factory()->create([
            'email' => 'nonaktif@tambangan.test',
            'password' => Hash::make('rahasia12345'),
            'aktif' => false,
        ]);

        $response = $this->from('/masuk')->post('/masuk', [
            'email' => 'nonaktif@tambangan.test',
            'password' => 'rahasia12345',
        ]);

        $response->assertRedirect('/masuk');
        $response->assertSessionHasErrors(['email' => 'Email atau password tidak sesuai.']);
        $this->assertGuest();
    }

    public function test_pembatasan_percobaan_masuk_aktif_setelah_lima_kali_gagal(): void
    {
        User::factory()->create([
            'email' => 'uji@tambangan.test',
            'password' => Hash::make('rahasia12345'),
            'aktif' => true,
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->from('/masuk')->post('/masuk', [
                'email' => 'uji@tambangan.test',
                'password' => 'salah123456',
            ])->assertSessionHasErrors('email');
        }

        $response = $this->from('/masuk')->post('/masuk', [
            'email' => 'uji@tambangan.test',
            'password' => 'rahasia12345',
        ]);

        $response->assertRedirect('/masuk');
        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString(
            'Terlalu banyak percobaan masuk',
            session('errors')->first('email')
        );
        $this->assertGuest();
    }

    public function test_pengguna_yang_dinonaktifkan_saat_sedang_login_dikeluarkan_otomatis(): void
    {
        $admin = User::factory()->create(['aktif' => true]);

        $this->actingAs($admin)->get('/admin')->assertOk();

        $admin->update(['aktif' => false]);

        $this->actingAs($admin)->get('/admin')->assertRedirect('/masuk');
        $this->assertGuest();
    }
}
