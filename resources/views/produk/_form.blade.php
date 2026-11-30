<div class="mb-3">
    <label for="kategori_id" class="form-label">Kategori</label>
    <select id="kategori_id" name="kategori_id"
            class="form-select @error('kategori_id') is-invalid @enderror">
        <option value="">-- Pilih kategori --</option>
        @foreach ($kategoris as $kategori)
            <option value="{{ $kategori->id }}"
                @selected(old('kategori_id', $produk->kategori_id ?? '') == $kategori->id)>
                {{ $kategori->nama }}
            </option>
        @endforeach
    </select>
    @error('kategori_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="nama" class="form-label">Nama Produk</label>
    <input type="text" id="nama" name="nama"
           class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $produk->nama ?? '') }}">
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="harga" class="form-label">Harga (Rp)</label>
        <input type="number" id="harga" name="harga" min="0"
               class="form-control @error('harga') is-invalid @enderror"
               value="{{ old('harga', $produk->harga ?? '') }}">
        @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="stok" class="form-label">Stok</label>
        <input type="number" id="stok" name="stok" min="0"
               class="form-control @error('stok') is-invalid @enderror"
               value="{{ old('stok', $produk->stok ?? 0) }}">
        @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="3"
              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $produk->deskripsi ?? '') }}</textarea>
    @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>