<?php

namespace App\Services;

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class QrService
{
    /**
     * Hasilkan QR Code dalam format SVG di server tanpa Imagick.
     */
    public function buatSvg(string $isi, int $ukuran = 240, bool $untukInline = true): string
    {
        $renderer = new ImageRenderer(
            new RendererStyle($ukuran, 2),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);
        $svg = $writer->writeString($isi);

        if ($untukInline) {
            return preg_replace('/^<\?xml[^>]*\?>\s*/', '', $svg) ?? $svg;
        }

        return $svg;
    }
}
