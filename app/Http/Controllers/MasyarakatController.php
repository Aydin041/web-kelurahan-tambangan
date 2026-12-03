<?php

namespace App\Http\Controllers;

use App\Models\Proker;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MasyarakatController extends Controller
{
    public function index(Request $request): View
    {
        $kategori = (string) $request->query('kategori', '');

        $kategoriAktifList = Proker::tayang()
            ->select('kategori')
            ->distinct()
            ->pluck('kategori')
            ->all();

        $daftarKategori = array_intersect_key(
            Proker::KATEGORI,
            array_flip($kategoriAktifList)
        );

        $daftarProker = Proker::tayang()
            ->withCount(['galeri' => fn ($query) => $query->tayang()])
            ->when($kategori !== '' && array_key_exists($kategori, Proker::KATEGORI), function ($query) use ($kategori): void {
                $query->where('kategori', $kategori);
            })
            ->orderBy('urutan')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('publik.masyarakat-index', [
            'daftarProker' => $daftarProker,
            'daftarKategori' => $daftarKategori,
            'kategoriAktif' => $kategori,
        ]);
    }

    public function show(string $slug): View
    {
        $proker = Proker::tayang()
            ->with(['galeri' => fn ($query) => $query->tayang()->orderByDesc('tanggal_kegiatan')->orderByDesc('id')])
            ->where('slug', $slug)
            ->firstOrFail();

        return view('publik.masyarakat-detail', [
            'proker' => $proker,
        ]);
    }
}
