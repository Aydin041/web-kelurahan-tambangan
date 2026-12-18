<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Umkm;
use App\Services\QrService;
use Illuminate\Http\Response;
use Illuminate\View\View;

class QrController extends Controller
{
    public function __construct(private readonly QrService $qrService) {}

    public function download(Umkm $umkm, string $format): Response
    {
        abort_unless($umkm->menu_url, 404, 'Tautan menu belum tersedia.');
        abort_unless(in_array($format, ['svg', 'png'], true), 404);

        $filename = "qr-menu-{$umkm->slug}.{$format}";

        if ($format === 'svg') {
            $content = $this->qrService->generateSvg($umkm->menu_url);

            return response($content, 200, [
                'Content-Type' => 'image/svg+xml',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            ]);
        }

        $content = $this->qrService->generatePng($umkm->menu_url);

        return response($content, 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    public function card(Umkm $umkm): View
    {
        abort_unless($umkm->menu_url, 404, 'Tautan menu belum tersedia.');

        $qrSvg = $this->qrService->generateSvg($umkm->menu_url, 280);

        return view('admin.umkm.qr-card', compact('umkm', 'qrSvg'));
    }
}
