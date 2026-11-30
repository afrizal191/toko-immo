<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'status' => 'nullable|in:pending,dibayar,selesai,batal',
            'dari'   => 'nullable|date',
            'sampai' => ['nullable', 'date', Rule::when($request->filled('dari'), 'after_or_equal:dari')],
        ], [
            'sampai.after_or_equal' => 'Tanggal akhir tidak boleh sebelum tanggal awal.',
        ]);

        $pesanans = Pesanan::with(['pelanggan', 'user'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('dari'), fn ($q) => $q->whereDate('tanggal', '>=', $request->dari))
            ->when($request->filled('sampai'), fn ($q) => $q->whereDate('tanggal', '<=', $request->sampai))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pesanan.index', compact('pesanans'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::orderBy('nama')->get();

        $produkData = Produk::where('stok', '>', 0)
            ->orderBy('nama')
            ->get(['id', 'nama', 'harga', 'stok'])
            ->toArray();

        $oldItems = old('items', []);

        return view('pesanan.create', compact('pelanggans', 'produkData', 'oldItems'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pelanggan_id'       => 'required|exists:pelanggans,id',
            'tanggal'            => 'required|date',
            'items'              => 'required|array|min:1',
            'items.*.produk_id'  => 'required|distinct|exists:produks,id',
            'items.*.jumlah'     => 'required|integer|min:1',
        ], [
            'items.required'             => 'Tambahkan minimal satu produk.',
            'items.*.produk_id.required' => 'Pilih produk pada setiap baris.',
            'items.*.produk_id.distinct' => 'Produk yang sama tidak boleh dipilih dua kali.',
            'items.*.jumlah.min'         => 'Jumlah minimal 1.',
        ]);

        DB::transaction(function () use ($data) {
            $pesanan = Pesanan::create([
                'pelanggan_id' => $data['pelanggan_id'],
                'user_id'      => auth()->id(),
                'tanggal'      => $data['tanggal'],
                'status'       => 'pending',
                'total'        => 0,
            ]);

            $total = 0;

            foreach ($data['items'] as $item) {
                $produk = Produk::lockForUpdate()->findOrFail($item['produk_id']);

                if ($produk->stok < $item['jumlah']) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$produk->nama} tidak cukup (tersisa {$produk->stok}).",
                    ]);
                }

                $pesanan->produks()->attach($produk->id, [
                    'jumlah'       => $item['jumlah'],
                    'harga_satuan' => $produk->harga,
                ]);

                $produk->decrement('stok', $item['jumlah']);
                $total += $produk->harga * $item['jumlah'];
            }

            $pesanan->update(['total' => $total]);
        });

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan berhasil dibuat.');
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['pelanggan', 'user', 'produks']);
        return view('pesanan.show', compact('pesanan'));
    }

    public function edit(Pesanan $pesanan)
    {
        $pelanggans = Pelanggan::orderBy('nama')->get();
        return view('pesanan.edit', compact('pesanan', 'pelanggans'));
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        $data = $request->validate([
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'tanggal'      => 'required|date',
            'status'       => 'required|in:pending,dibayar,selesai,batal',
        ]);

        if ($pesanan->status === 'batal') {
            return back()->with('error', 'Pesanan yang sudah dibatalkan tidak dapat diubah.');
        }

        DB::transaction(function () use ($pesanan, $data) {
            if ($data['status'] === 'batal') {
                $this->restoreStock($pesanan);
            }
            $pesanan->update($data);
        });

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function destroy(Pesanan $pesanan)
    {
        Gate::authorize('delete', $pesanan);

        DB::transaction(function () use ($pesanan) {
            if ($pesanan->status !== 'batal') {
                $this->restoreStock($pesanan);
            }
            $pesanan->delete();
        });

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan berhasil dihapus.');
    }

    private function restoreStock(Pesanan $pesanan): void
    {
        foreach ($pesanan->produks as $produk) {
            $produk->increment('stok', $produk->pivot->jumlah);
        }
    }

    public function struk(Pesanan $pesanan)
    {
        $pesanan->load(['pelanggan', 'user', 'produks']);
        return view('pesanan.struk', compact('pesanan'));
    }
}