<?php

namespace App\Http\Controllers;

use App\Models\Umkm;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;

class QrController extends Controller
{
    public function __invoke(string $kode): RedirectResponse|Response
    {
        $umkm = Umkm::where('kode', $kode)->first();

        if (! $umkm || $umkm->status !== 'tayang') {
            return response()->view('publik.umkm-tidak-tersedia', [], 404);
        }

        if (filled($umkm->menu_pdf_url)) {
            return redirect()->away($umkm->menu_pdf_url);
        }

        return redirect()->route('umkm.show', ['slug' => $umkm->slug]);
    }
}
