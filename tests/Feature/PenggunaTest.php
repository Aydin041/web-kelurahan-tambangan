<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PenggunaTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_dapat_menambah_mengubah_dan_menonaktifkan_admin(): void
    {
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'aktif' => true,
        ]);

        $this->actingAs($superAdmin)->get('/admin/pengguna')->assertOk();

        $this->actingAs($superAdmin)->post('/admin/pengguna', [
            'name' => 'Admin Baru',
            'email' => 'adminbaru@tambangan.test',
            'password' => 'passwordkuat10',
            'password_confirmation' => 'passwordkuat10',
            'role' => 'admin',
            'aktif' => '1',
        ])->assertRedirect('/admin/pengguna');

        $adminBaru = User::where('email', 'adminbaru@tambangan.test')->first();
        $this->assertNotNull($adminBaru);
        $this->assertSame('admin', $adminBaru->role);
        $this->assertTrue($adminBaru->aktif);

        $this->actingAs($superAdmin)->put("/admin/pengguna/{$adminBaru->id}", [
            'name' => 'Admin Diubah',
            'email' => 'adminbaru@tambangan.test',
            'password' => 'passwordbaru10',
            'password_confirmation' => 'passwordbaru10',
            'role' => 'admin',
            'aktif' => '1',
        ])->assertRedirect('/admin/pengguna');

        $adminBaru->refresh();
        $this->assertSame('Admin Diubah', $adminBaru->name);
        $this->assertTrue(Hash::check('passwordbaru10', $adminBaru->password));

        $this->actingAs($superAdmin)->patch("/admin/pengguna/{$adminBaru->id}/status")
            ->assertRedirect('/admin/pengguna');

        $this->assertFalse($adminBaru->fresh()->aktif);
    }

    public function test_super_admin_tidak_dapat_menonaktifkan_dirinya_sendiri(): void
    {
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'aktif' => true,
        ]);

        $this->actingAs($superAdmin)
            ->patch("/admin/pengguna/{$superAdmin->id}/status")
            ->assertSessionHas('galat');

        $this->assertTrue($superAdmin->fresh()->aktif);
    }

    public function test_admin_biasa_ditolak_membuka_menu_pengguna_dan_pengaturan(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'aktif' => true,
        ]);

        $this->actingAs($admin)->get('/admin/pengguna')->assertForbidden();
        $this->actingAs($admin)->get('/admin/pengguna/buat')->assertForbidden();
        $this->actingAs($admin)->post('/admin/pengguna', [])->assertForbidden();
        $this->actingAs($admin)->get('/admin/pengaturan')->assertForbidden();
    }

    public function test_super_admin_dapat_membuka_halaman_pengaturan(): void
    {
        $superAdmin = User::factory()->create([
            'role' => 'super_admin',
            'aktif' => true,
        ]);

        $this->actingAs($superAdmin)->get('/admin/pengaturan')->assertOk();
    }
}
