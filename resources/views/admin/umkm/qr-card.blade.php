<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kartu QR — {{ $umkm->name }}</title>
    <style>
        @page {
            size: A6 portrait;
            margin: 10mm;
        }
        * { box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background: #F6FAF7;
            color: #12221B;
            margin: 0;
            padding: 24px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .card {
            width: 105mm;
            min-height: 148mm;
            background: #FFFFFF;
            border: 2px solid #0E7C5A;
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            align-items: center;
        }
        .badge {
            display: inline-block;
            background: #DFF1E7;
            color: #0A4F3A;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 12px;
            border-radius: 999px;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }
        .title {
            font-size: 20px;
            font-weight: 800;
            margin: 12px 0 4px;
            line-height: 1.25;
        }
        .category {
            font-size: 12px;
            color: #4F6358;
            margin: 0;
        }
        .qr-box {
            margin: 16px 0;
            padding: 12px;
            border: 1px solid #D9E6DE;
            border-radius: 12px;
            background: #FFFFFF;
        }
        .qr-box svg {
            display: block;
            width: 210px;
            height: 210px;
        }
        .cta {
            font-size: 15px;
            font-weight: 700;
            color: #0E7C5A;
            margin: 0 0 6px;
        }
        .footer {
            font-size: 10px;
            color: #4F6358;
            border-top: 1px solid #D9E6DE;
            padding-top: 10px;
            width: 100%;
        }
        .print-actions {
            margin-top: 20px;
            display: flex;
            gap: 10px;
        }
        .btn {
            background: #0E7C5A;
            color: #FFFFFF;
            border: none;
            padding: 10px 18px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            text-decoration: none;
        }
        @media print {
            body { background: #FFFFFF; padding: 0; min-height: auto; }
            .print-actions { display: none; }
        }
    </style>
</head>
<body>
    <div class="card">
        <div>
            <span class="badge">SIDIKU &middot; Tambangan</span>
            <h1 class="title">{{ $umkm->name }}</h1>
            <p class="category">{{ $umkm->category->name }}</p>
        </div>

        <div class="qr-box">
            {!! $qrSvg !!}
        </div>

        <div>
            <p class="cta">Scan untuk lihat menu</p>
        </div>

        <div class="footer">
            Katalog UMKM Kelurahan Tambangan, Kec. Mijen, Semarang
        </div>
    </div>

    <div class="print-actions">
        <button type="button" class="btn" onclick="window.print()">Cetak Kartu (A6)</button>
    </div>
</body>
</html>
