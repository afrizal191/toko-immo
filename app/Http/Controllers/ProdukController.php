<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index(Request $request)
{
    // Hanya kolom ini yang boleh dipakai untuk mengurutkan (mencegah input sembarangan)
    $sort = in_array($request->sort, ['harga', 'stok'], true) ? $request->sort : null;
    $arah = $request->arah === 'desc' ? 'desc' : 'asc';

    $produks = Produk::with('kategori')
        ->when($request->q, fn ($query, $q) => $query->where('nama', 'like', "%{$q}%"))
        ->when($request->filled('kategori'), fn ($query) => $query->where('kategori_id', $request->kategori))
        ->when($sort, fn ($query) => $query->orderBy($sort, $arah), fn ($query) => $query->latest())
        ->paginate(10)
        ->withQueryString();

    $kategoris = Kategori::orderBy('nama')->get();

    return view('produk.index', compact('produks', 'kategoris'));
}

    public function create()
    {
        $kategoris = Kategori::orderBy('nama')->get();
        return view('produk.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        Produk::create($this->validated($request));

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        $kategoris = Kategori::orderBy('nama')->get();
        return view('produk.edit', compact('produk', 'kategoris'));
    }

    public function update(Request $request, Produk $produk)
    {
        $produk->update($this->validated($request));

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        if ($produk->pesanans()->exists()) {
            return redirect()->route('produk.index')
                ->with('error', 'Produk tidak bisa dihapus karena sudah ada di pesanan.');
        }

        $produk->delete();

        return redirect()->route('produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama'        => 'required|string|max:150',
            'harga'       => 'required|integer|min:0',
            'stok'        => 'required|integer|min:0',
            'deskripsi'   => 'nullable|string|max:1000',
        ]);
    }
}
