<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class PermissionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_memiliki_semua_izin(): void
    {
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'aktif' => true,
        ]);

        foreach (config('permissions.permissions') as $permission) {
            $this->assertTrue(
                Gate::forUser($superAdmin)->allows($permission),
                "Super Admin seharusnya memiliki izin {$permission}."
            );
        }
    }

    public function test_admin_memiliki_izin_konten_dan_ditolak_izin_super_admin(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'aktif' => true,
        ]);

        $diizinkan = [
            'umkm.kelola',
            'kategori.kelola',
            'galeri.kelola',
            'proker.kelola',
            'aspirasi.kelola',
            'log.lihat',
        ];

        $ditolak = [
            'data.ekspor',
            'pengguna.kelola',
            'pengaturan.kelola',
        ];

        foreach ($diizinkan as $permission) {
            $this->assertTrue(
                Gate::forUser($admin)->allows($permission),
                "Admin seharusnya memiliki izin {$permission}."
            );
        }

        foreach ($ditolak as $permission) {
            $this->assertFalse(
                Gate::forUser($admin)->allows($permission),
                "Admin seharusnya tidak memiliki izin {$permission}."
            );
        }
    }

    public function test_pengguna_nonaktif_ditolak_semua_izin(): void
    {
        $user = User::factory()->create([
            'role' => 'super_admin',
            'aktif' => false,
        ]);

        foreach (config('permissions.permissions') as $permission) {
            $this->assertFalse(
                Gate::forUser($user)->allows($permission),
                "Pengguna nonaktif seharusnya tidak memiliki izin {$permission}."
            );
        }
    }
}
