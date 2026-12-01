<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PesananSeeder extends Seeder
{
    public function run(): void
    {
        // Hindari data pesanan ganda kalau seeder dijalankan berulang
        if (Pesanan::exists()) {
            return;
        }

        $kasir = User::where('role', 'kasir')->firstOrFail();
        $pelanggans = Pelanggan::orderBy('id')->get()->values();

        $data = [
            ['pelanggan' => 0, 'hari' => 6, 'status' => 'selesai',
             'items' => [['Beras Premium 5 kg', 2], ['Minyak Goreng 2 L', 1]]],
            ['pelanggan' => 1, 'hari' => 4, 'status' => 'dibayar',
             'items' => [['Teh Botol 450 ml', 6], ['Biskuit Cokelat', 3], ['Air Mineral 600 ml', 6]]],
            ['pelanggan' => 2, 'hari' => 2, 'status' => 'pending',
             'items' => [['Buku Tulis 38 Lembar', 10], ['Pulpen Hitam', 5]]],
            ['pelanggan' => 3, 'hari' => 1, 'status' => 'batal',
             'items' => [['Kopi Instan 10 Sachet', 4]]],
            ['pelanggan' => 0, 'hari' => 0, 'status' => 'selesai',
             'items' => [['Mie Instan Goreng', 10], ['Sabun Cuci Piring 800 ml', 2]]],

            // Pesanan baru
            ['pelanggan' => 4, 'hari' => 5, 'status' => 'selesai',
             'items' => [['Pasta Gigi', 3], ['Sikat Gigi', 3], ['Shampo 170 ml', 2]]],
            ['pelanggan' => 5, 'hari' => 3, 'status' => 'dibayar',
             'items' => [['Obat flu & batuk (strip isi 4 tablet)', 4], ['Minyak kayu putih 60 ml', 2], ['Masker medis 3 ply (pack isi 10 pcs)', 2]]],
            ['pelanggan' => 6, 'hari' => 3, 'status' => 'selesai',
             'items' => [['Handuk', 2], ['Sabun Mandi Batang', 6]]],
            ['pelanggan' => 7, 'hari' => 2, 'status' => 'pending',
             'items' => [['Obat masuk angin (pack isi 5 sachet)', 5], ['Koyo (pack isi 10 lembar)', 3]]],
            ['pelanggan' => 8, 'hari' => 1, 'status' => 'dibayar',
             'items' => [['Alkohol 70% 100 ml', 3], ['Perban gulung 5 cm', 4], ['Kapas gulung 25 gr', 2], ['Povidone iodine / obat merah 30 ml', 2]]],
            ['pelanggan' => 9, 'hari' => 0, 'status' => 'selesai',
             'items' => [['Beras Premium 5 kg', 1], ['Kopi Instan 10 Sachet', 2], ['Pensil 2B', 10]]],
            ['pelanggan' => 2, 'hari' => 5, 'status' => 'batal',
             'items' => [['Sabun Cuci Muka', 3]]],
        ];

        foreach ($data as $row) {
            DB::transaction(function () use ($row, $kasir, $pelanggans) {
                $pesanan = Pesanan::create([
                    'pelanggan_id' => $pelanggans[$row['pelanggan']]->id,
                    'user_id'      => $kasir->id,
                    'tanggal'      => now()->subDays($row['hari'])->toDateString(),
                    'status'       => $row['status'],
                    'total'        => 0,
                ]);

                $total = 0;

                foreach ($row['items'] as [$nama, $jumlah]) {
                    $produk = Produk::where('nama', $nama)->firstOrFail();

                    $pesanan->produks()->attach($produk->id, [
                        'jumlah'       => $jumlah,
                        'harga_satuan' => $produk->harga,
                    ]);

                    // Pesanan batal tidak mengurangi stok (sama seperti logika di aplikasi)
                    if ($row['status'] !== 'batal') {
                        $produk->decrement('stok', $jumlah);
                    }

                    $total += $produk->harga * $jumlah;
                }

                $pesanan->update(['total' => $total]);
            });
        }
    }
}