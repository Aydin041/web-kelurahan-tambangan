<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Umkm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SidikuAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_umkm_with_whatsapp_normalization_and_unique_slug(): void
    {
        $admin = User::factory()->create();
        $cat = Category::create(['name' => 'Kuliner', 'slug' => 'kuliner', 'sort_order' => 1]);

        $this->actingAs($admin)->post('/admin/umkm', [
            'category_id' => $cat->id,
            'name' => 'Warung Enak',
            'owner_name' => 'Siti',
            'description' => 'Enak sekali',
            'address' => 'Jl. Tambangan',
            'whatsapp' => '081234567890',
            'menu_url' => 'https://drive.google.com/drive/folders/123',
            'is_published' => '1',
        ])->assertRedirect();

        $umkm = Umkm::first();
        $this->assertNotNull($umkm);
        $this->assertSame('warung-enak', $umkm->slug);
        $this->assertSame('6281234567890', $umkm->whatsapp);
        $this->assertTrue($umkm->is_published);

        // Toggle publish
        $this->actingAs($admin)->patch("/admin/umkm/{$umkm->id}/publikasi")->assertRedirect();
        $this->assertFalse($umkm->fresh()->is_published);

        // Soft delete
        $this->actingAs($admin)->delete("/admin/umkm/{$umkm->id}")->assertRedirect('/admin/umkm');
        $this->assertSoftDeleted($umkm);
    }

    public function test_menu_url_and_coordinates_validation(): void
    {
        $admin = User::factory()->create();
        $cat = Category::create(['name' => 'Kuliner', 'slug' => 'kuliner', 'sort_order' => 1]);

        $this->actingAs($admin)->post('/admin/umkm', [
            'category_id' => $cat->id,
            'name' => 'Test Validasi',
            'owner_name' => 'Siti',
            'description' => 'Desc',
            'address' => 'Addr',
            'menu_url' => 'https://example.com/menu.pdf',
            'latitude' => 95,
            'longitude' => 200,
        ])->assertSessionHasErrors(['menu_url', 'latitude', 'longitude']);
    }

    public function test_photo_upload_limits_and_cover_management(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create();
        $cat = Category::create(['name' => 'Kuliner', 'slug' => 'kuliner', 'sort_order' => 1]);
        $umkm = Umkm::create([
            'category_id' => $cat->id,
            'name' => 'Warung Foto',
            'slug' => 'warung-foto',
            'owner_name' => 'Siti',
            'description' => 'Desc',
            'address' => 'Addr',
        ]);

        // Upload 4 photos
        for ($i = 1; $i <= 4; $i++) {
            $this->actingAs($admin)->post("/admin/umkm/{$umkm->id}/foto", [
                'photo' => UploadedFile::fake()->image("foto{$i}.jpg", 800, 600),
            ])->assertRedirect();
        }

        $this->assertCount(4, $umkm->fresh()->photos);
        $this->assertCount(1, $umkm->photos()->where('is_cover', true)->get());

        // 5th photo rejected
        $this->actingAs($admin)->post("/admin/umkm/{$umkm->id}/foto", [
            'photo' => UploadedFile::fake()->image('foto5.jpg', 800, 600),
        ])->assertSessionHas('error');
    }

    public function test_qr_routes_require_auth_and_return_correct_content_types(): void
    {
        $admin = User::factory()->create();
        $cat = Category::create(['name' => 'Kuliner', 'slug' => 'kuliner', 'sort_order' => 1]);
        $umkm = Umkm::create([
            'category_id' => $cat->id,
            'name' => 'Warung QR',
            'slug' => 'warung-qr',
            'owner_name' => 'Siti',
            'description' => 'Desc',
            'address' => 'Addr',
            'menu_url' => 'https://drive.google.com/drive/folders/qr123',
        ]);

        $this->get("/admin/umkm/{$umkm->id}/qr.svg")->assertRedirect('/masuk-pengelola-kkn15');

        $this->actingAs($admin)->get("/admin/umkm/{$umkm->id}/qr.svg")
            ->assertOk()
            ->assertHeader('Content-Type', 'image/svg+xml');

        $this->actingAs($admin)->get("/admin/umkm/{$umkm->id}/qr.png")
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');
    }

    public function test_category_cannot_be_deleted_if_in_use(): void
    {
        $admin = User::factory()->create();
        $cat = Category::create(['name' => 'Kuliner', 'slug' => 'kuliner', 'sort_order' => 1]);
        Umkm::create([
            'category_id' => $cat->id,
            'name' => 'Warung',
            'slug' => 'warung',
            'owner_name' => 'Siti',
            'description' => 'Desc',
            'address' => 'Addr',
        ]);

        $this->actingAs($admin)->delete("/admin/kategori/{$cat->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $cat->id]);
    }
}
