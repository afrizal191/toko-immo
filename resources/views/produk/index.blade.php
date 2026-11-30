@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h3>Produk</h3>
        <a href="{{ route('produk.create') }}" class="btn btn-primary">+ Tambah</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="GET" class="row g-2 mb-3">
    <div class="col-md-5">
        <input type="text" name="q" value="{{ request('q') }}"
               class="form-control" placeholder="Cari nama produk...">
    </div>
    <div class="col-md-4">
        <select name="kategori" class="form-select">
            <option value="">Semua kategori</option>
            @foreach ($kategoris as $kategori)
                <option value="{{ $kategori->id }}" @selected(request('kategori') == $kategori->id)>
                    {{ $kategori->nama }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3 d-flex gap-2">
        <button class="btn btn-primary"><i class="bi bi-funnel"></i> Terapkan</button>
        @if (request()->hasAny(['q', 'kategori']))
            <a href="{{ route('produk.index') }}" class="btn btn-outline-secondary">Reset</a>
        @endif
    </div>
</form>

    <table class="table table-bordered align-middle">
        <thead>
            <tr><th>#</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th width="160">Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($produks as $produk)
                <tr>
                    <td>{{ $produks->firstItem() + $loop->index }}</td>
                    <td>{{ $produk->nama }}</td>
                    <td>{{ $produk->kategori->nama }}</td>
                    <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                    <td>{{ $produk->stok }}</td>
                    <td>
                        <a href="{{ route('produk.edit', $produk) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('produk.destroy', $produk) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                        <tr><td colspan="6" class="text-center text-muted">
            {{ request()->hasAny(['q', 'kategori']) ? 'Tidak ada produk yang cocok dengan filter.' : 'Belum ada data.' }}
        </td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $produks->links() }}
</div>
@endsection