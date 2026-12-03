<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PengaturanRequest;
use App\Models\Pengaturan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function index(): View
    {
        return view('admin.pengaturan.index', [
            'kontakKelurahan' => Pengaturan::nilai('kontak_kelurahan'),
            'alamatKelurahan' => Pengaturan::nilai('alamat_kelurahan'),
            'tautanResmi' => Pengaturan::nilai('tautan_resmi', 'https://keltambangan.semarangkota.go.id'),
            'tautanIumk' => Pengaturan::nilai('tautan_iumk', 'https://keltambangan.semarangkota.go.id/umkm'),
            'fotoSelayangPandang' => Pengaturan::nilai('foto_selayang_pandang'),
        ]);
    }

    public function update(PengaturanRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Pengaturan::simpan('kontak_kelurahan', $data['kontak_kelurahan'] ?? null);
        Pengaturan::simpan('alamat_kelurahan', $data['alamat_kelurahan'] ?? null);
        Pengaturan::simpan('tautan_resmi', $data['tautan_resmi'] ?? null);
        Pengaturan::simpan('tautan_iumk', $data['tautan_iumk'] ?? null);

        $fotoLama = Pengaturan::nilai('foto_selayang_pandang');

        if ($request->boolean('hapus_foto') && filled($fotoLama)) {
            if (! str_starts_with($fotoLama, 'img/')) {
                Storage::disk('uploads')->delete($fotoLama);
            }
            Pengaturan::simpan('foto_selayang_pandang', null);
            $fotoLama = null;
        }

        if ($request->hasFile('foto_selayang_pandang')) {
            if (filled($fotoLama) && ! str_starts_with($fotoLama, 'img/')) {
                Storage::disk('uploads')->delete($fotoLama);
            }
            $fotoBaru = Storage::disk('uploads')->putFile('pengaturan', $request->file('foto_selayang_pandang'));
            Pengaturan::simpan('foto_selayang_pandang', $fotoBaru);
        }

        return redirect()
            ->route('admin.pengaturan.index')
            ->with('sukses', 'Pengaturan situs berhasil disimpan.');
    }
}
