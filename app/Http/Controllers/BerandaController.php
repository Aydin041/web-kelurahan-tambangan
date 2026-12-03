<?php

namespace App\Http\Controllers;

use App\Models\Proker;
use App\Models\Umkm;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function __invoke(): View
    {
        return view('publik.beranda', [
            'umkmUnggulan' => Umkm::tayang()->withCount('produk')->latest()->limit(6)->get(),
            'prokerCuplikan' => Proker::tayang()->orderBy('urutan')->limit(3)->get(),
            'jumlahUmkm' => Umkm::tayang()->count(),
            'jumlahKategori' => count(Umkm::KATEGORI),
            'jumlahProker' => Proker::tayang()->count(),
        ]);
    }
}
