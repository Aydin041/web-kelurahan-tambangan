<?php

namespace Tests\Feature;

use App\Models\Umkm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SidikuImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_csv_import_creates_and_updates_umkms(): void
    {
        $csvPath = storage_path('app/test_import.csv');
        $content = implode("\n", [
            'category,name,owner_name,description,address,rt,rw,whatsapp,opening_hours,latitude,longitude,menu_url,is_published',
            'Kuliner,Warung CSV,Budi,Enak,Jl. Tambangan,01,02,081234567890,08.00-17.00,-7.05,110.33,https://drive.google.com/drive/folders/csv1,1',
            'Kuliner,Warung CSV,Budi Santoso,Sangat Enak,Jl. Tambangan,01,02,081234567890,08.00-17.00,-7.05,110.33,https://drive.google.com/drive/folders/csv1,1',
            'Kuliner,,Budi,Kosong,Jl. Tambangan,01,02,081234567890,08.00-17.00,-7.05,110.33,,1',
        ]);
        file_put_contents($csvPath, $content);

        $this->artisan('umkm:import', ['berkas' => $csvPath])
            ->assertSuccessful();

        $this->assertDatabaseCount('umkms', 1);
        $umkm = Umkm::first();
        $this->assertSame('Budi Santoso', $umkm->owner_name);
        $this->assertSame('6281234567890', $umkm->whatsapp);

        @unlink($csvPath);
    }
}
