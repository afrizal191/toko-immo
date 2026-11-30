<div class="mb-3">
    <label for="nama" class="form-label">Nama Kategori</label>
    <input type="text" id="nama" name="nama"
           class="form-control @error('nama') is-invalid @enderror"
           value="{{ old('nama', $kategori->nama ?? '') }}">
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="3"
              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $kategori->deskripsi ?? '') }}</textarea>
    @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<button type="submit" class="btn btn-primary">Simpan</button>
<a href="{{ route('kategori.index') }}" class="btn btn-secondary">Batal</a>