@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h3>Pesanan</h3>
        <a href="{{ route('pesanan.create') }}" class="btn btn-primary">+ Buat Pesanan</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="GET" class="row g-2 align-items-end mb-3">
        <div class="col-md-3">
            <label for="status" class="form-label">Status</label>
            <select id="status" name="status" class="form-select">
                <option value="">Semua status</option>
                @foreach (['pending', 'dibayar', 'selesai', 'batal'] as $status)
                    <option value="{{ $status }}" @selected(request('status') == $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label for="dari" class="form-label">Dari tanggal</label>
            <input type="date" id="dari" name="dari" value="{{ request('dari') }}"
                   class="form-control @error('dari') is-invalid @enderror">
            @error('dari') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-3">
            <label for="sampai" class="form-label">Sampai tanggal</label>
            <input type="date" id="sampai" name="sampai" value="{{ request('sampai') }}"
                   class="form-control @error('sampai') is-invalid @enderror">
            @error('sampai') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary"><i class="bi bi-funnel"></i> Terapkan</button>
            @if (request()->hasAny(['status', 'dari', 'sampai']))
                <a href="{{ route('pesanan.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

    @php $badge = ['pending' => 'warning', 'dibayar' => 'info', 'selesai' => 'success', 'batal' => 'danger']; @endphp

    <table class="table align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Kasir</th>
                <th>Total</th>
                <th>Status</th>
                <th width="260">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pesanans as $pesanan)
                <tr>
                    <td>#{{ $pesanan->id }}</td>
                    <td>{{ $pesanan->tanggal->format('d/m/Y') }}</td>
                    <td>{{ $pesanan->pelanggan->nama }}</td>
                    <td>{{ $pesanan->user->name }}</td>
                    <td>Rp {{ number_format($pesanan->total, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge rounded-pill bg-{{ $badge[$pesanan->status] }}">{{ ucfirst($pesanan->status) }}</span>
                    </td>
                    <td class="text-nowrap">
                        <a href="{{ route('pesanan.show', $pesanan) }}" class="btn btn-sm btn-info">Detail</a>
                        <a href="{{ route('pesanan.struk', $pesanan) }}" target="_blank" class="btn btn-sm btn-outline-dark" title="Cetak struk">
                            <i class="bi bi-printer"></i>
                        </a>
                        <a href="{{ route('pesanan.edit', $pesanan) }}" class="btn btn-sm btn-warning">Edit</a>
                        @can('delete', $pesanan)
                            <form action="{{ route('pesanan.destroy', $pesanan) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus pesanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted">
                    {{ request()->hasAny(['status', 'dari', 'sampai']) ? 'Tidak ada pesanan yang cocok dengan filter.' : 'Belum ada pesanan.' }}
                </td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $pesanans->links() }}
</div>
@endsection