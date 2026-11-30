@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h3>Pelanggan</h3>
        <a href="{{ route('pelanggan.create') }}" class="btn btn-primary">+ Tambah</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form method="GET" class="mb-3 d-flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}"
               class="form-control" placeholder="Cari nama atau email...">
        <button class="btn btn-outline-secondary">Cari</button>
    </form>

    <table class="table table-bordered align-middle">
        <thead>
            <tr><th>#</th><th>Nama</th><th>Email</th><th>Telepon</th><th>Pesanan</th><th width="160">Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($pelanggans as $pelanggan)
                <tr>
                    <td>{{ $pelanggans->firstItem() + $loop->index }}</td>
                    <td>{{ $pelanggan->nama }}</td>
                    <td>{{ $pelanggan->email }}</td>
                    <td>{{ $pelanggan->telepon }}</td>
                    <td>{{ $pelanggan->pesanans_count }}</td>
                    <td>
                        <a href="{{ route('pelanggan.edit', $pelanggan) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('pelanggan.destroy', $pelanggan) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus pelanggan ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $pelanggans->links() }}
</div>
@endsection