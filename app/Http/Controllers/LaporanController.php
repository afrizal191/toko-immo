<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tgl = fn ($v, $default) => (is_string($v) && strtotime($v))
            ? date('Y-m-d', strtotime($v))
            : $default;

        $dari   = $tgl($request->query('dari'), now()->startOfMonth()->toDateString());
        $sampai = $tgl($request->query('sampai'), now()->toDateString());

        if ($dari > $sampai) {
            [$dari, $sampai] = [$sampai, $dari];
        }

        // Hanya pesanan yang sudah dibayar atau selesai yang dihitung sebagai pendapatan
        $pesanans = Pesanan::with('pelanggan')
            ->whereIn('status', ['dibayar', 'selesai'])
            ->whereBetween('tanggal', [$dari, $sampai])
            ->orderBy('tanggal')
            ->get();

        $totalPendapatan = $pesanans->sum('total');

        $produkTerlaris = DB::table('pesanan_produk')
            ->join('pesanans', 'pesanans.id', '=', 'pesanan_produk.pesanan_id')
            ->join('produks', 'produks.id', '=', 'pesanan_produk.produk_id')
            ->whereIn('pesanans.status', ['dibayar', 'selesai'])
            ->whereBetween('pesanans.tanggal', [$dari, $sampai])
            ->groupBy('produks.id', 'produks.nama')
            ->select(
                'produks.nama',
                DB::raw('SUM(pesanan_produk.jumlah) as terjual'),
                DB::raw('SUM(pesanan_produk.jumlah * pesanan_produk.harga_satuan) as omzet')
            )
            ->orderByDesc('terjual')
            ->limit(5)
            ->get();

        return view('laporan.index', compact('dari', 'sampai', 'pesanans', 'totalPendapatan', 'produkTerlaris'));
    }
}
