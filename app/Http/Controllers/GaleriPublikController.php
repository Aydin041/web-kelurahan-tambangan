<?php

namespace App\Http\Controllers;

use App\Models\Galeri;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GaleriPublikController extends Controller
{
    public function index(Request $request): View
    {
        $kategori = (string) $request->query('kategori', '');

        $kategoriAktifList = Galeri::tayang()
            ->select('kategori')
            ->distinct()
            ->pluck('kategori')
            ->all();

        $daftarKategori = array_intersect_key(
            Galeri::KATEGORI,
            array_flip($kategoriAktifList)
        );

        $daftarGaleri = Galeri::tayang()
            ->with('proker')
            ->when($kategori !== '' && array_key_exists($kategori, Galeri::KATEGORI), function ($query) use ($kategori): void {
                $query->where('kategori', $kategori);
            })
            ->orderByDesc('tanggal_kegiatan')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('publik.galeri-index', [
            'daftarGaleri' => $daftarGaleri,
            'daftarKategori' => $daftarKategori,
            'kategoriAktif' => $kategori,
        ]);
    }
}
