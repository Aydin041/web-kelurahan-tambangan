<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BuatAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_perintah_admin_buat_membuat_akun_super_admin(): void
    {
        $this->artisan('admin:buat')
            ->expectsQuestion('Nama lengkap Super Admin', 'Aydin Koordinator')
            ->expectsQuestion('Email Super Admin', 'aydin@tambangan.test')
            ->expectsQuestion('Password (minimal 10 karakter)', 'rahasia12345')
            ->expectsQuestion('Ulangi password', 'rahasia12345')
            ->assertSuccessful();

        $user = User::where('email', 'aydin@tambangan.test')->first();

        $this->assertNotNull($user);
        $this->assertSame('Aydin Koordinator', $user->name);
        $this->assertSame('super_admin', $user->role);
        $this->assertTrue($user->aktif);
        $this->assertTrue(Hash::check('rahasia12345', $user->password));
    }

    public function test_perintah_admin_buat_menolak_password_kurang_dari_10_karakter(): void
    {
        $this->artisan('admin:buat')
            ->expectsQuestion('Nama lengkap Super Admin', 'Admin Pendek')
            ->expectsQuestion('Email Super Admin', 'pendek@tambangan.test')
            ->expectsQuestion('Password (minimal 10 karakter)', '123456789')
            ->expectsQuestion('Ulangi password', '123456789')
            ->assertFailed();

        $this->assertDatabaseMissing('users', ['email' => 'pendek@tambangan.test']);
    }

    public function test_perintah_admin_buat_menolak_email_duplikat(): void
    {
        User::factory()->create(['email' => 'sudah@tambangan.test']);

        $this->artisan('admin:buat')
            ->expectsQuestion('Nama lengkap Super Admin', 'Admin Duplikat')
            ->expectsQuestion('Email Super Admin', 'sudah@tambangan.test')
            ->expectsQuestion('Password (minimal 10 karakter)', 'rahasia12345')
            ->expectsQuestion('Ulangi password', 'rahasia12345')
            ->assertFailed();

        $this->assertSame(1, User::where('email', 'sudah@tambangan.test')->count());
    }
}
