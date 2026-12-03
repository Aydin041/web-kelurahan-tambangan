<?php

namespace App\Http\Controllers;

use App\Models\KategoriUmkm;
use App\Models\Pengaturan;
use App\Models\Proker;
use App\Models\Umkm;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function __invoke(): View
    {
        $fotoSelayang = Pengaturan::nilai('foto_selayang_pandang');
        $heroFotoUrl = null;

        if (filled($fotoSelayang)) {
            $heroFotoUrl = str_starts_with($fotoSelayang, 'img/')
                ? asset($fotoSelayang)
                : asset('uploads/'.$fotoSelayang);
        } elseif (file_exists(public_path('img/dummy/hero.jpg'))) {
            $heroFotoUrl = asset('img/dummy/hero.jpg');
        }

        return view('publik.beranda', [
            'umkmUnggulan' => Umkm::tayang()->with('kategori')->withCount('produk')->latest()->limit(6)->get(),
            'prokerCuplikan' => Proker::tayang()->orderBy('urutan')->limit(3)->get(),
            'jumlahUmkm' => Umkm::tayang()->count(),
            'jumlahKategori' => KategoriUmkm::aktif()->count(),
            'jumlahProker' => Proker::tayang()->count(),
            'heroFotoUrl' => $heroFotoUrl,
        ]);
    }
}
