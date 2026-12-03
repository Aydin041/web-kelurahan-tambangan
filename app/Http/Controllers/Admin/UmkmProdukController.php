<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UmkmProdukRequest;
use App\Models\Umkm;
use App\Models\UmkmProduk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class UmkmProdukController extends Controller
{
    public function index(Umkm $umkm): View
    {
        $umkm->load('produk');

        return view('admin.umkm.produk', [
            'umkm' => $umkm,
            'produkEdit' => null,
        ]);
    }

    public function store(UmkmProdukRequest $request, Umkm $umkm): RedirectResponse
    {
        $data = $request->validated();

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = Storage::disk('uploads')->putFile('produk', $request->file('foto'));
        }

        $urutan = $data['urutan'] ?? (($umkm->produk()->max('urutan') ?? 0) + 1);

        $umkm->produk()->create([
            'nama' => $data['nama'],
            'harga' => $data['harga'],
            'keterangan' => $data['keterangan'] ?? null,
            'foto' => $fotoPath,
            'urutan' => $urutan,
        ]);

        return redirect()
            ->route('admin.umkm.produk.index', $umkm)
            ->with('sukses', 'Produk baru berhasil ditambahkan.');
    }

    public function edit(Umkm $umkm, UmkmProduk $produk): View
    {
        $this->pastikanMilikUmkm($umkm, $produk);
        $umkm->load('produk');

        return view('admin.umkm.produk', [
            'umkm' => $umkm,
            'produkEdit' => $produk,
        ]);
    }

    public function update(UmkmProdukRequest $request, Umkm $umkm, UmkmProduk $produk): RedirectResponse
    {
        $this->pastikanMilikUmkm($umkm, $produk);
        $data = $request->validated();
        $fotoPath = $produk->foto;

        if ($request->boolean('hapus_foto') && filled($fotoPath)) {
            if (! str_starts_with($fotoPath, 'img/')) {
                Storage::disk('uploads')->delete($fotoPath);
            }
            $fotoPath = null;
        }

        if ($request->hasFile('foto')) {
            if (filled($fotoPath) && ! str_starts_with($fotoPath, 'img/')) {
                Storage::disk('uploads')->delete($fotoPath);
            }
            $fotoPath = Storage::disk('uploads')->putFile('produk', $request->file('foto'));
        }

        $produk->update([
            'nama' => $data['nama'],
            'harga' => $data['harga'],
            'keterangan' => $data['keterangan'] ?? null,
            'foto' => $fotoPath,
            'urutan' => $data['urutan'] ?? $produk->urutan,
        ]);

        return redirect()
            ->route('admin.umkm.produk.index', $umkm)
            ->with('sukses', "Produk {$produk->nama} berhasil diperbarui.");
    }

    public function destroy(Umkm $umkm, UmkmProduk $produk): RedirectResponse
    {
        $this->pastikanMilikUmkm($umkm, $produk);

        if (filled($produk->foto) && ! str_starts_with($produk->foto, 'img/')) {
            Storage::disk('uploads')->delete($produk->foto);
        }

        $nama = $produk->nama;
        $produk->delete();

        return redirect()
            ->route('admin.umkm.produk.index', $umkm)
            ->with('sukses', "Produk {$nama} berhasil dihapus.");
    }

    private function pastikanMilikUmkm(Umkm $umkm, UmkmProduk $produk): void
    {
        abort_if($produk->umkm_id !== $umkm->id, 404);
    }
}
