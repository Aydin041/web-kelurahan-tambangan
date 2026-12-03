<?php

namespace App\Console\Commands;

use App\Models\Aspirasi;
use App\Models\Galeri;
use App\Models\Proker;
use App\Models\Umkm;
use Illuminate\Console\Command;

class HapusDummyCommand extends Command
{
    protected $signature = 'dummy:hapus';

    protected $description = 'Menghapus seluruh data uji (is_dummy = true) dari database';

    public function handle(): int
    {
        $jumlahGaleri = Galeri::where('is_dummy', true)->delete();
        $jumlahProker = Proker::where('is_dummy', true)->delete();
        $jumlahUmkm = Umkm::where('is_dummy', true)->delete();
        $jumlahAspirasi = Aspirasi::where('pesan', 'like', '[DUMMY]%')->delete();

        $this->info("Data dummy berhasil dihapus: {$jumlahUmkm} UMKM (beserta produknya), {$jumlahProker} proker, {$jumlahGaleri} galeri, {$jumlahAspirasi} aspirasi.");

        return self::SUCCESS;
    }
}
