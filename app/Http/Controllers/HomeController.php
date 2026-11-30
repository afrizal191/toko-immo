<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Produk;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $stats = [
            'produk'     => Produk::count(),
            'pelanggan'  => Pelanggan::count(),
            'pesanan'    => Pesanan::count(),
            'pendapatan' => Pesanan::whereIn('status', ['dibayar', 'selesai'])->sum('total'),
        ];

        $stokMenipis    = Produk::where('stok', '<=', 20)->orderBy('stok')->take(5)->get();
        $pesananTerbaru = Pesanan::with('pelanggan')->latest()->take(5)->get();

        return view('home', compact('stats', 'stokMenipis', 'pesananTerbaru'));
    }
}
