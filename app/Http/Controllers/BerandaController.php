<?php

namespace App\Http\Controllers;

use App\Models\KategoriUmkm;
use App\Models\Proker;
use App\Models\Umkm;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function __invoke(): View
    {
        return view('publik.beranda', [
            'umkmUnggulan' => Umkm::tayang()->with('kategori')->withCount('produk')->latest()->limit(6)->get(),
            'prokerCuplikan' => Proker::tayang()->orderBy('urutan')->limit(3)->get(),
            'jumlahUmkm' => Umkm::tayang()->count(),
            'jumlahKategori' => KategoriUmkm::aktif()->count(),
            'jumlahProker' => Proker::tayang()->count(),
        ]);
    }
}
