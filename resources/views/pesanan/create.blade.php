@extends('layouts.app')

@section('content')
<div class="container">
    <h3 class="mb-3">Buat Pesanan</h3>

    <form action="{{ route('pesanan.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="pelanggan_id" class="form-label">Pelanggan</label>
                <select id="pelanggan_id" name="pelanggan_id"
                        class="form-select @error('pelanggan_id') is-invalid @enderror">
                    <option value="">-- Pilih pelanggan --</option>
                    @foreach ($pelanggans as $pelanggan)
                        <option value="{{ $pelanggan->id }}" @selected(old('pelanggan_id') == $pelanggan->id)>
                            {{ $pelanggan->nama }}
                        </option>
                    @endforeach
                </select>
                @error('pelanggan_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" id="tanggal" name="tanggal"
                       class="form-control @error('tanggal') is-invalid @enderror"
                       value="{{ old('tanggal', now()->format('Y-m-d')) }}">
                @error('tanggal') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <h5>Produk</h5>

        @error('items') <div class="alert alert-danger">{{ $message }}</div> @enderror
        @foreach ($errors->get('items.*') as $messages)
            @foreach ($messages as $message)
                <div class="alert alert-danger py-1">{{ $message }}</div>
            @endforeach
        @endforeach

        <table class="table table-bordered align-middle">
            <thead>
                <tr><th>Produk</th><th width="120">Jumlah</th><th width="160" class="text-end">Subtotal</th><th width="50"></th></tr>
            </thead>
            <tbody id="items-body"></tbody>
            <tfoot>
                <tr>
                    <th colspan="2" class="text-end">Total</th>
                    <th class="text-end" id="total">Rp 0</th>
                    <th></th>
                </tr>
            </tfoot>
        </table>

        <button type="button" id="btn-add" class="btn btn-outline-primary mb-3">+ Tambah Produk</button>
        <div>
            <button type="submit" class="btn btn-primary">Simpan Pesanan</button>
            <a href="{{ route('pesanan.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>

<script>
const produks = @json($produkData);
const oldItems = @json($oldItems);
    const body = document.getElementById('items-body');
    let index = 0;

    function esc(text) {
        const d = document.createElement('div');
        d.textContent = text;
        return d.innerHTML;
    }

    function addRow(item = {}) {
        const i = index++;
        const options = produks.map(p =>
            `<option value="${p.id}" data-harga="${p.harga}" ${item.produk_id == p.id ? 'selected' : ''}>` +
            `${esc(p.nama)} (stok ${p.stok}) - Rp ${p.harga.toLocaleString('id-ID')}</option>`
        ).join('');

        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><select name="items[${i}][produk_id]" class="form-select produk-select">
                <option value="">-- Pilih produk --</option>${options}</select></td>
            <td><input type="number" min="1" name="items[${i}][jumlah]"
                       value="${item.jumlah ?? 1}" class="form-control jumlah-input"></td>
            <td class="subtotal text-end">Rp 0</td>
            <td><button type="button" class="btn btn-sm btn-danger btn-remove">&times;</button></td>`;
        body.appendChild(tr);
        recalc();
    }

    function recalc() {
        let total = 0;
        body.querySelectorAll('tr').forEach(tr => {
            const harga = Number(tr.querySelector('.produk-select').selectedOptions[0]?.dataset.harga || 0);
            const qty = Number(tr.querySelector('.jumlah-input').value || 0);
            tr.querySelector('.subtotal').textContent = 'Rp ' + (harga * qty).toLocaleString('id-ID');
            total += harga * qty;
        });
        document.getElementById('total').textContent = 'Rp ' + total.toLocaleString('id-ID');
    }

    document.getElementById('btn-add').addEventListener('click', () => addRow());
    body.addEventListener('input', recalc);
    body.addEventListener('change', recalc);
    body.addEventListener('click', e => {
        if (e.target.classList.contains('btn-remove')) {
            e.target.closest('tr').remove();
            recalc();
        }
    });

    const initial = Object.values(oldItems);
    if (initial.length) initial.forEach(addRow); else addRow();
</script>
@endsection