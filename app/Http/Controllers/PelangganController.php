<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $pelanggans = Pelanggan::withCount('pesanans')
            ->when($request->q, function ($query, $q) {
                $query->where('nama', 'like', "%{$q}%")
                      ->orWhere('email', 'like', "%{$q}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pelanggan.index', compact('pelanggans'));
    }

    public function create()
    {
        return view('pelanggan.create');
    }

    public function store(Request $request)
    {
        Pelanggan::create($this->validated($request));

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function edit(Pelanggan $pelanggan)
    {
        return view('pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, Pelanggan $pelanggan)
    {
        $pelanggan->update($this->validated($request, $pelanggan));

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil diperbarui.');
    }

    public function destroy(Pelanggan $pelanggan)
    {
        if ($pelanggan->pesanans()->exists()) {
            return redirect()->route('pelanggan.index')
                ->with('error', 'Pelanggan tidak bisa dihapus karena memiliki riwayat pesanan.');
        }

        $pelanggan->delete();

        return redirect()->route('pelanggan.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }

    private function validated(Request $request, ?Pelanggan $pelanggan = null): array
    {
        return $request->validate([
            'nama'    => 'required|string|max:100',
            'email'   => ['required', 'email', 'max:150',
                          Rule::unique('pelanggans', 'email')->ignore($pelanggan?->id)],
            'telepon' => ['required', 'regex:/^(\+62|62|0)[0-9]{8,13}$/'],
            'alamat'  => 'nullable|string|max:500',
        ], [
            'telepon.regex' => 'Format telepon tidak valid (contoh: 081234567890).',
        ]);
    }
}