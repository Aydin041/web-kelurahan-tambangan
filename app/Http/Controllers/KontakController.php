<?php

namespace App\Http\Controllers;

use App\Http\Requests\AspirasiStoreRequest;
use App\Models\Aspirasi;
use App\Models\Pengaturan;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class KontakController extends Controller
{
    public function index(): View
    {
        return view('publik.kontak', [
            'kontakKelurahan' => Pengaturan::nilai('kontak_kelurahan'),
            'alamatKelurahan' => Pengaturan::nilai('alamat_kelurahan', 'Kelurahan Tambangan, Kec. Mijen, Kota Semarang'),
            'tautanResmi' => Pengaturan::nilai('tautan_resmi', 'https://keltambangan.semarangkota.go.id'),
            'daftarKategori' => Aspirasi::KATEGORI,
        ]);
    }

    public function store(AspirasiStoreRequest $request): RedirectResponse
    {
        $data = $request->validated();

        Aspirasi::create([
            'nama' => $data['nama'] ?? null,
            'rw' => $data['rw'] ?? null,
            'kategori' => $data['kategori'],
            'pesan' => $data['pesan'],
            'status' => 'baru',
            'ip_hash' => Aspirasi::buatIpHash((string) $request->ip()),
        ]);

        return redirect()
            ->route('kontak.index')
            ->with('sukses', 'Terima kasih, aspirasi Anda telah kami terima dan akan ditinjau oleh pengelola.');
    }
}
