<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Struk #{{ $pesanan->id }} - {{ config('app.name') }}</title>
    <style>
        body { font-family: 'Courier New', monospace; font-size: 13px; color: #000; margin: 0; background: #f1f5f9; }
        .struk { width: 320px; margin: 20px auto; background: #fff; padding: 20px; }
        h1 { font-size: 18px; text-align: center; margin: 0; }
        .center { text-align: center; }
        .right { text-align: right; }
        hr { border: 0; border-top: 1px dashed #000; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; }
        td { padding: 2px 0; vertical-align: top; }
        .actions { text-align: center; margin: 20px; }
        .actions button, .actions a {
            font: inherit; padding: 6px 14px; margin: 0 4px; cursor: pointer;
            border: 1px solid #1e40af; border-radius: 6px; text-decoration: none;
            background: #1e40af; color: #fff;
        }
        .actions a { background: #fff; color: #1e40af; }
        @media print {
            body { background: #fff; }
            .struk { margin: 0; width: 100%; padding: 0; }
            .actions { display: none; }
        }
    </style>
</head>
<body>
    <div class="struk">
        <h1>{{ config('app.name') }}</h1>
        <p class="center">Struk Pesanan #{{ $pesanan->id }}</p>
        <hr>

        <table>
            <tr><td>Tanggal</td><td class="right">{{ $pesanan->tanggal->format('d/m/Y') }}</td></tr>
            <tr><td>Pelanggan</td><td class="right">{{ $pesanan->pelanggan->nama }}</td></tr>
            <tr><td>Kasir</td><td class="right">{{ $pesanan->user->name }}</td></tr>
        </table>
        <hr>

        <table>
            @foreach ($pesanan->produks as $produk)
                <tr><td colspan="2">{{ $produk->nama }}</td></tr>
                <tr>
                    <td>{{ $produk->pivot->jumlah }} x {{ number_format($produk->pivot->harga_satuan, 0, ',', '.') }}</td>
                    <td class="right">{{ number_format($produk->pivot->jumlah * $produk->pivot->harga_satuan, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </table>
        <hr>

        <table>
            <tr><td><strong>TOTAL</strong></td><td class="right"><strong>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</strong></td></tr>
            <tr><td>Status</td><td class="right">{{ strtoupper($pesanan->status) }}</td></tr>
        </table>
        <hr>

        <p class="center">Terima kasih sudah berbelanja!</p>
    </div>

    <div class="actions">
        <button onclick="window.print()">Cetak</button>
        <a href="{{ route('pesanan.index') }}">Kembali</a>
    </div>
</body>
</html>