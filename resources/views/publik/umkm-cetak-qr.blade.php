@php
    $namaTampil = trim(str_replace('(Contoh)', '', $umkm->nama));
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cetak QR — {{ $namaTampil }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <main class="cetak-qr-page">
        <div class="cetak-qr-toolbar no-print">
            <button type="button" class="btn btn-primary" onclick="window.print()">
                Cetak Kartu QR (A5 / A4)
            </button>
            <a href="{{ route('umkm.show', $umkm->slug) }}" class="btn btn-secondary">
                Kembali ke Detail UMKM
            </a>
        </div>

        <section class="cetak-qr-kartu" aria-label="Kartu QR {{ $namaTampil }}">
            <div class="cetak-qr-header">UMKM Kelurahan Tambangan</div>
            <h1 class="cetak-qr-nama">{{ $namaTampil }}</h1>

            <div class="cetak-qr-kode-frame qr-svg-wrap">
                {!! $qrSvg !!}
            </div>

            <p class="cetak-qr-petunjuk">
                Pindai kode QR ini dengan kamera HP untuk melihat profil dan daftar menu terbaru.
            </p>
            <div class="cetak-qr-alamat">{{ $umkm->urlQr() }}</div>
        </section>
    </main>
</body>
</html>
