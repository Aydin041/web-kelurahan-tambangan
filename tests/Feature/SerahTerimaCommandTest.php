<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SerahTerimaCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_perintah_serah_terima_membuat_super_admin_baru_dan_menonaktifkan_yang_lama(): void
    {
        $lama = User::factory()->create([
            'email' => 'kkn@tambangan.test',
            'role' => 'super_admin',
            'aktif' => true,
        ]);

        $this->artisan('serah:terima')
            ->expectsQuestion('Nama Super Admin kelurahan', 'Perangkat Kelurahan')
            ->expectsQuestion('Email Super Admin baru', 'kelurahan@tambangan.test')
            ->expectsQuestion('Password (minimal 10 karakter)', 'kelurahan12345')
            ->expectsQuestion('Ulangi password', 'kelurahan12345')
            ->expectsConfirmation('Ditemukan 1 akun Super Admin aktif lain. Nonaktifkan semua akun Super Admin lain?', 'yes')
            ->assertSuccessful();

        $baru = User::where('email', 'kelurahan@tambangan.test')->first();
        $this->assertNotNull($baru);
        $this->assertSame('super_admin', $baru->role);
        $this->assertTrue($baru->aktif);
        $this->assertTrue(Hash::check('kelurahan12345', $baru->password));

        $this->assertFalse($lama->fresh()->aktif);
    }

    public function test_perintah_serah_terima_menolak_password_pendek(): void
    {
        $this->artisan('serah:terima')
            ->expectsQuestion('Nama Super Admin kelurahan', 'Perangkat Kelurahan')
            ->expectsQuestion('Email Super Admin baru', 'pendek@tambangan.test')
            ->expectsQuestion('Password (minimal 10 karakter)', '123456789')
            ->expectsQuestion('Ulangi password', '123456789')
            ->assertFailed();

        $this->assertDatabaseMissing('users', ['email' => 'pendek@tambangan.test']);
    }
}
