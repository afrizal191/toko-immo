<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['Makanan',         'Beras Premium 5 kg',     68000, 40],
            ['Makanan',         'Mie Instan Goreng',       3500, 200],
            ['Makanan',         'Biskuit Cokelat',        12000, 80],
            ['Minuman',         'Teh Botol 450 ml',        5000, 120],
            ['Minuman',         'Kopi Instan 10 Sachet',  15000, 60],
            ['Minuman',         'Air Mineral 600 ml',      3500, 150],
            ['Kebutuhan Dapur', 'Minyak Goreng 2 L',      38000, 50],
            ['Kebutuhan Dapur', 'Sabun Cuci Piring 800 ml', 15000, 45],
            ['Alat Tulis',      'Buku Tulis 38 Lembar',    4500, 100],
            ['Alat Tulis',      'Pulpen Hitam',            3000, 150],
            ['Alat Tulis',      'Pensil 2B',               2500, 120],
        ];

        foreach ($data as [$kategori, $nama, $harga, $stok]) {
            Produk::updateOrCreate(
                ['nama' => $nama],
                [
                    'kategori_id' => Kategori::where('nama', $kategori)->firstOrFail()->id,
                    'harga'       => $harga,
                    'stok'        => $stok,
                    'deskripsi'   => null,
                ]
            );
        }
    }
}
