<?php

namespace App\Console\Commands;

use App\Models\Category;
use App\Models\Umkm;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class ImportUmkm extends Command
{
    protected $signature = 'umkm:import {berkas : Path ke berkas CSV}';

    protected $description = 'Impor data UMKM dari berkas CSV';

    public function handle(): int
    {
        $path = $this->argument('berkas');
        if (! is_file($path)) {
            $this->error("Berkas tidak ditemukan: {$path}");

            return self::FAILURE;
        }

        $handle = fopen($path, 'r');
        if ($handle === false) {
            $this->error('Gagal membuka berkas CSV.');

            return self::FAILURE;
        }

        $header = fgetcsv($handle);
        if (! $header) {
            fclose($handle);
            $this->error('Berkas CSV kosong.');

            return self::FAILURE;
        }

        $header = array_map(fn ($col) => trim((string) $col), $header);
        $imported = 0;
        $updated = 0;
        $failed = 0;
        $line = 1;

        while (($row = fgetcsv($handle)) !== false) {
            $line++;
            if (count($row) !== count($header)) {
                $this->warn("Baris {$line} dilewati: jumlah kolom tidak sesuai.");
                $failed++;

                continue;
            }

            $data = array_combine($header, array_map('trim', $row));
            if (empty($data['name']) || empty($data['category']) || empty($data['owner_name']) || empty($data['description']) || empty($data['address'])) {
                $this->warn("Baris {$line} dilewati: kolom wajib kosong.");
                $failed++;

                continue;
            }

            $category = Category::firstOrCreate(
                ['slug' => Str::slug($data['category'])],
                ['name' => $data['category'], 'sort_order' => 0]
            );

            $menuUrl = $data['menu_url'] ?? '';
            if ($menuUrl !== '' && ! str_starts_with($menuUrl, 'https://drive.google.com/')) {
                $this->warn("Baris {$line} dilewati: menu_url harus diawali https://drive.google.com/.");
                $failed++;

                continue;
            }

            $existing = Umkm::where('category_id', $category->id)
                ->where('name', $data['name'])
                ->first();

            $payload = [
                'category_id' => $category->id,
                'name' => $data['name'],
                'owner_name' => $data['owner_name'],
                'description' => $data['description'],
                'address' => $data['address'],
                'rt' => $data['rt'] ?: null,
                'rw' => $data['rw'] ?: null,
                'whatsapp' => Umkm::normalizeWhatsapp($data['whatsapp'] ?? null),
                'opening_hours' => $data['opening_hours'] ?: null,
                'latitude' => isset($data['latitude']) && $data['latitude'] !== '' ? (float) $data['latitude'] : null,
                'longitude' => isset($data['longitude']) && $data['longitude'] !== '' ? (float) $data['longitude'] : null,
                'menu_url' => $menuUrl !== '' ? $menuUrl : null,
                'is_published' => filter_var($data['is_published'] ?? false, FILTER_VALIDATE_BOOLEAN),
            ];

            if ($existing) {
                $existing->update($payload);
                $updated++;
            } else {
                $base = Str::slug($data['name']) ?: 'umkm';
                $slug = $base;
                $counter = 2;
                while (Umkm::withTrashed()->where('slug', $slug)->exists()) {
                    $slug = "{$base}-{$counter}";
                    $counter++;
                }
                $payload['slug'] = $slug;
                Umkm::create($payload);
                $imported++;
            }
        }

        fclose($handle);
        $this->info("Selesai: {$imported} ditambah, {$updated} diperbarui, {$failed} gagal.");

        return self::SUCCESS;
    }
}
