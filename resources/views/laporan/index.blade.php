@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-1">Laporan Penjualan</h3>
    <p class="text-muted">
        Periode {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}
        (hanya pesanan berstatus dibayar atau selesai)
    </p>

    <form method="GET" class="row g-2 align-items-end mb-4 no-print">
        <div class="col-md-3">
            <label for="dari" class="form-label">Dari</label>
            <input type="date" id="dari" name="dari" value="{{ $dari }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label for="sampai" class="form-label">Sampai</label>
            <input type="date" id="sampai" name="sampai" value="{{ $sampai }}" class="form-control">
        </div>
        <div class="col-md-auto">
            <button class="btn btn-primary"><i class="bi bi-funnel"></i> Tampilkan</button>
            <button type="button" class="btn btn-outline-secondary" onclick="window.print()">
                <i class="bi bi-printer"></i> Cetak
            </button>
        </div>
    </form>

    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card stat-card"><div class="card-body">
                <div class="text-muted small">Total Pendapatan</div>
                <div class="fs-4 fw-bold">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div>
            </div></div>
        </div>
        <div class="col-md-6">
            <div class="card stat-card"><div class="card-body">
                <div class="text-muted small">Jumlah Pesanan</div>
                <div class="fs-4 fw-bold">{{ $pesanans->count() }}</div>
            </div></div>
        </div>
    </div>

    <h5 class="mb-3">Produk Terlaris</h5>
    <table class="table align-middle mb-4">
        <thead>
            <tr><th>Produk</th><th class="text-end">Terjual</th><th class="text-end">Omzet</th></tr>
        </thead>
        <tbody>
            @forelse ($produkTerlaris as $row)
                <tr>
                    <td>{{ $row->nama }}</td>
                    <td class="text-end">{{ $row->terjual }}</td>
                    <td class="text-end">Rp {{ number_format($row->omzet, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted">Tidak ada data pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h5 class="mb-3">Daftar Pesanan</h5>
    <table class="table align-middle">
        <thead>
            <tr><th>No</th><th>Tanggal</th><th>Pelanggan</th><th>Status</th><th class="text-end">Total</th></tr>
        </thead>
        <tbody>
            @forelse ($pesanans as $pesanan)
                <tr>
                    <td>#{{ $pesanan->id }}</td>
                    <td>{{ $pesanan->tanggal->format('d/m/Y') }}</td>
                    <td>{{ $pesanan->pelanggan->nama }}</td>
                    <td>{{ ucfirst($pesanan->status) }}</td>
                    <td class="text-end">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted">Tidak ada pesanan pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection