<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Umkm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidikuPublicTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_published_and_non_deleted_umkms_appear_on_public_pages(): void
    {
        $cat = Category::create(['name' => 'Kuliner', 'slug' => 'kuliner', 'sort_order' => 1]);

        $published = Umkm::create([
            'category_id' => $cat->id,
            'name' => 'Warung Terbit',
            'slug' => 'warung-terbit',
            'owner_name' => 'Sari',
            'description' => 'Enak',
            'address' => 'Jl. Tambangan',
            'latitude' => -7.05,
            'longitude' => 110.33,
            'is_published' => true,
        ]);

        $draft = Umkm::create([
            'category_id' => $cat->id,
            'name' => 'Warung Draf',
            'slug' => 'warung-draf',
            'owner_name' => 'Budi',
            'description' => 'Draf',
            'address' => 'Jl. Tambangan',
            'latitude' => -7.05,
            'longitude' => 110.33,
            'is_published' => false,
        ]);

        $this->get('/')->assertOk()->assertSee('Warung Terbit')->assertDontSee('Warung Draf');
        $this->get('/umkm')->assertOk()->assertSee('Warung Terbit')->assertDontSee('Warung Draf');
        $this->get('/peta/data')->assertOk()->assertJsonFragment(['name' => 'Warung Terbit'])->assertJsonMissing(['name' => 'Warung Draf']);
        $this->get('/umkm/warung-draf')->assertNotFound();

        $published->delete();
        $this->get('/umkm')->assertDontSee('Warung Terbit');
    }

    public function test_search_and_category_filter_work(): void
    {
        $kuliner = Category::create(['name' => 'Kuliner', 'slug' => 'kuliner', 'sort_order' => 1]);
        $jasa = Category::create(['name' => 'Jasa', 'slug' => 'jasa', 'sort_order' => 2]);

        Umkm::create([
            'category_id' => $kuliner->id,
            'name' => 'Bakso Mantap',
            'slug' => 'bakso-mantap',
            'owner_name' => 'Andi',
            'description' => 'Bakso sapi',
            'address' => 'Tambangan',
            'is_published' => true,
        ]);

        Umkm::create([
            'category_id' => $jasa->id,
            'name' => 'Jahit Rapi',
            'slug' => 'jahit-rapi',
            'owner_name' => 'Dewi',
            'description' => 'Jahit baju',
            'address' => 'Tambangan',
            'is_published' => true,
        ]);

        $this->get('/umkm?q=Bakso')->assertOk()->assertSee('Bakso Mantap')->assertDontSee('Jahit Rapi');
        $this->get('/umkm?kategori=jasa')->assertOk()->assertSee('Jahit Rapi')->assertDontSee('Bakso Mantap');
        $this->get('/umkm?q=Bakso&kategori=jasa')->assertOk()->assertDontSee('Bakso Mantap')->assertDontSee('Jahit Rapi');
    }

    public function test_detail_page_shows_menu_and_qr_only_when_menu_url_is_present(): void
    {
        $cat = Category::create(['name' => 'Kuliner', 'slug' => 'kuliner', 'sort_order' => 1]);

        Umkm::create([
            'category_id' => $cat->id,
            'name' => 'Warung Tanpa Menu',
            'slug' => 'warung-tanpa-menu',
            'owner_name' => 'A',
            'description' => 'Desc',
            'address' => 'Addr',
            'menu_url' => null,
            'is_published' => true,
        ]);

        Umkm::create([
            'category_id' => $cat->id,
            'name' => 'Warung Dengan Menu',
            'slug' => 'warung-dengan-menu',
            'owner_name' => 'B',
            'description' => 'Desc',
            'address' => 'Addr',
            'menu_url' => 'https://drive.google.com/drive/folders/abc',
            'is_published' => true,
        ]);

        $this->get('/umkm/warung-tanpa-menu')->assertOk()->assertDontSee('Menu lengkap');
        $this->get('/umkm/warung-dengan-menu')->assertOk()->assertSee('Menu lengkap');
        $this->get('/umkm/tidak-ada')->assertNotFound();
    }
}
