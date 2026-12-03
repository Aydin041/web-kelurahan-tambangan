<?php

namespace App\Console\Commands;

use App\Models\Aspirasi;
use App\Models\Galeri;
use App\Models\Proker;
use App\Models\Umkm;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class HapusDummyCommand extends Command
{
    protected $signature = 'dummy:hapus {--aset : Ikut menghapus folder public/img/dummy beserta berkasnya}';

    protected $description = 'Menghapus seluruh data uji (is_dummy = true) dari database';

    public function handle(): int
    {
        $jumlahGaleri = Galeri::where('is_dummy', true)->delete();
        $jumlahProker = Proker::where('is_dummy', true)->delete();
        $jumlahUmkm = Umkm::where('is_dummy', true)->delete();
        $jumlahAspirasi = Aspirasi::where('pesan', 'like', '[DUMMY]%')->delete();

        $this->info("Data dummy berhasil dihapus: {$jumlahUmkm} UMKM (beserta produknya), {$jumlahProker} proker, {$jumlahGaleri} galeri, {$jumlahAspirasi} aspirasi.");

        if ($this->option('aset')) {
            $folderDummy = public_path('img/dummy');

            if (File::isDirectory($folderDummy)) {
                if ($this->confirm('Hapus juga folder public/img/dummy beserta seluruh berkas gambarnya?', false)) {
                    File::deleteDirectory($folderDummy);
                    $this->info('Folder public/img/dummy berhasil dihapus.');
                } else {
                    $this->line('Penghapusan folder public/img/dummy dibatalkan.');
                }
            } else {
                $this->line('Folder public/img/dummy sudah tidak ada.');
            }
        }

        return self::SUCCESS;
    }
}
