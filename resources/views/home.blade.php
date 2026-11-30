@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-1">Halo, {{ auth()->user()->name }} 👋</h3>
    <p class="text-muted mb-4">Ringkasan toko Anda hari ini.</p>

    @php
        $cards = [
            ['Produk',     $stats['produk'],    'bi-box-seam', 'primary'],
            ['Pelanggan',  $stats['pelanggan'], 'bi-people',   'success'],
            ['Pesanan',    $stats['pesanan'],   'bi-receipt',  'warning'],
            ['Pendapatan', 'Rp ' . number_format($stats['pendapatan'], 0, ',', '.'), 'bi-cash-stack', 'danger'],
        ];
        $badge = ['pending' => 'warning', 'dibayar' => 'info', 'selesai' => 'success', 'batal' => 'danger'];
    @endphp

    <div class="row g-3 mb-4">
        @foreach ($cards as [$label, $value, $icon, $color])
            <div class="col-md-6 col-xl-3">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center gap-3">
                        <div class="stat-icon bg-{{ $color }} bg-opacity-10 text-{{ $color }}">
                            <i class="bi {{ $icon }}"></i>
                        </div>
                        <div>
                            <div class="text-muted small">{{ $label }}</div>
                            <div class="fs-5 fw-bold">{{ $value }}</div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <h5 class="mb-3">Pesanan Terbaru</h5>
            <table class="table align-middle">
                <thead>
                    <tr><th>No</th><th>Pelanggan</th><th class="text-end">Total</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @forelse ($pesananTerbaru as $pesanan)
                        <tr>
                            <td><a href="{{ route('pesanan.show', $pesanan) }}">#{{ $pesanan->id }}</a></td>
                            <td>{{ $pesanan->pelanggan->nama }}</td>
                            <td class="text-end">Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge rounded-pill bg-{{ $badge[$pesanan->status] }}">
                                    {{ ucfirst($pesanan->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="col-lg-5">
            <h5 class="mb-3">Stok Menipis</h5>
            <table class="table align-middle">
                <thead>
                    <tr><th>Produk</th><th class="text-end">Stok</th></tr>
                </thead>
                <tbody>
                    @forelse ($stokMenipis as $produk)
                        <tr>
                            <td>{{ $produk->nama }}</td>
                            <td class="text-end">
                                <span class="badge rounded-pill bg-{{ $produk->stok <= 5 ? 'danger' : 'warning' }}">
                                    {{ $produk->stok }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="text-center text-muted">Semua stok aman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
