@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Detail Pesanan #{{ $pesanan->id }}</h3>

    <dl class="row">
        <dt class="col-sm-2">Tanggal</dt><dd class="col-sm-10">{{ $pesanan->tanggal->format('d/m/Y') }}</dd>
        <dt class="col-sm-2">Pelanggan</dt><dd class="col-sm-10">{{ $pesanan->pelanggan->nama }}</dd>
        <dt class="col-sm-2">Kasir</dt><dd class="col-sm-10">{{ $pesanan->user->name }}</dd>
        <dt class="col-sm-2">Status</dt><dd class="col-sm-10">{{ ucfirst($pesanan->status) }}</dd>
    </dl>

    <table class="table table-bordered">
        <thead>
            <tr><th>Produk</th><th class="text-end">Harga</th><th class="text-end">Jumlah</th><th class="text-end">Subtotal</th></tr>
        </thead>
        <tbody>
            @foreach ($pesanan->produks as $produk)
                <tr>
                    <td>{{ $produk->nama }}</td>
                    <td class="text-end">Rp {{ number_format($produk->pivot->harga_satuan, 0, ',', '.') }}</td>
                    <td class="text-end">{{ $produk->pivot->jumlah }}</td>
                    <td class="text-end">Rp {{ number_format($produk->pivot->harga_satuan * $produk->pivot->jumlah, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-end">Total</th>
                <th class="text-end">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>

    <a href="{{ route('pesanan.index') }}" class="btn btn-secondary">Kembali</a>
</div>
@endsection