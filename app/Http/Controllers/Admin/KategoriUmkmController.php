<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\KategoriUmkmRequest;
use App\Models\KategoriUmkm;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KategoriUmkmController extends Controller
{
    public function index(): View
    {
        return view('admin.kategori.index', [
            'daftarKategori' => KategoriUmkm::withCount('umkm')->terurut()->get(),
            'kategoriEdit' => null,
        ]);
    }

    public function store(KategoriUmkmRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $urutan = $data['urutan'] ?? ((KategoriUmkm::max('urutan') ?? 0) + 1);

        KategoriUmkm::create([
            'nama' => $data['nama'],
            'slug' => KategoriUmkm::generateSlugUnik($data['nama']),
            'urutan' => $urutan,
            'aktif' => $request->boolean('aktif', true),
            'kunci' => false,
        ]);

        return redirect()
            ->route('admin.kategori.index')
            ->with('sukses', 'Kategori UMKM baru berhasil ditambahkan.');
    }

    public function edit(KategoriUmkm $kategori): View
    {
        return view('admin.kategori.index', [
            'daftarKategori' => KategoriUmkm::withCount('umkm')->terurut()->get(),
            'kategoriEdit' => $kategori,
        ]);
    }

    public function update(KategoriUmkmRequest $request, KategoriUmkm $kategori): RedirectResponse
    {
        $data = $request->validated();

        $kategori->update([
            'nama' => $data['nama'],
            'slug' => KategoriUmkm::generateSlugUnik($data['nama'], $kategori->id),
            'urutan' => $data['urutan'] ?? $kategori->urutan,
            'aktif' => $kategori->kunci ? true : $request->boolean('aktif'),
        ]);

        return redirect()
            ->route('admin.kategori.index')
            ->with('sukses', "Kategori {$kategori->nama} berhasil diperbarui.");
    }

    public function toggleStatus(KategoriUmkm $kategori): RedirectResponse
    {
        if ($kategori->kunci && $kategori->aktif) {
            return back()->with('galat', 'Kategori bawaan yang berkunci tidak dapat dinonaktifkan.');
        }

        $kategori->update(['aktif' => ! $kategori->aktif]);

        $statusLabel = $kategori->aktif ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()
            ->route('admin.kategori.index')
            ->with('sukses', "Kategori {$kategori->nama} berhasil {$statusLabel}.");
    }

    public function destroy(KategoriUmkm $kategori): RedirectResponse
    {
        if ($kategori->kunci) {
            return back()->with('galat', 'Kategori bawaan yang berkunci tidak dapat dihapus.');
        }

        $jumlahUmkm = $kategori->umkm()->count();
        if ($jumlahUmkm > 0) {
            return back()->with(
                'galat',
                "Kategori {$kategori->nama} tidak dapat dihapus karena masih digunakan oleh {$jumlahUmkm} UMKM."
            );
        }

        $nama = $kategori->nama;
        $kategori->delete();

        return redirect()
            ->route('admin.kategori.index')
            ->with('sukses', "Kategori {$nama} berhasil dihapus.");
    }
}
