<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspirasi;
use App\Models\Galeri;
use App\Models\Proker;
use App\Models\Umkm;
use App\Models\UmkmProduk;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'ringkasan' => [
                'umkm_total' => Umkm::count(),
                'umkm_tayang' => Umkm::tayang()->count(),
                'produk_total' => UmkmProduk::count(),
                'galeri_total' => Galeri::count(),
                'proker_total' => Proker::count(),
                'aspirasi_baru' => Aspirasi::where('status', 'baru')->count(),
            ],
            'umkmTerbaru' => Umkm::withCount('produk')->latest()->limit(5)->get(),
        ]);
    }
}
