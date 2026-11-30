@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Edit Pesanan #{{ $pesanan->id }}</h3>

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <p class="text-muted">Isi produk tidak dapat diubah. Untuk mengubahnya, batalkan pesanan lalu buat pesanan baru.</p>

    <form action="{{ route('pesanan.update', $pesanan) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="pelanggan_id" class="form-label">Pelanggan</label>
            <select id="pelanggan_id" name="pelanggan_id"
                    class="form-select @error('pelanggan_id') is-invalid @enderror">
                @foreach ($pelanggans as $pelanggan)
                    <option value="{{ $pelanggan->id }}"
                        @selected(old('pelanggan_id', $pesanan->pelanggan_id) == $pelanggan->id)>
                        {{ $pelanggan->nama }}
                    </option>
                @endforeach
            </select>
            @error('pelanggan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" id="tanggal" name="tanggal"
                       class="form-control @error('tanggal') is-invalid @enderror"
                       value="{{ old('tanggal', $pesanan->tanggal->format('Y-m-d')) }}">
                @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="status" class="form-label">Status</label>
                <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                    @foreach (['pending', 'dibayar', 'selesai', 'batal'] as $status)
                        <option value="{{ $status }}" @selected(old('status', $pesanan->status) == $status)>
                            {{ ucfirst($status) }}
                        </option>
                    @endforeach
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('pesanan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
