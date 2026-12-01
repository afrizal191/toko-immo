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
            // Produk lama
            ['Makanan',         'Beras Premium 5 kg',          68000, 40],
            ['Makanan',         'Mie Instan Goreng',            3500, 200],
            ['Makanan',         'Biskuit Cokelat',             12000, 80],
            ['Minuman',         'Teh Botol 450 ml',             5000, 120],
            ['Minuman',         'Kopi Instan 10 Sachet',       15000, 60],
            ['Minuman',         'Air Mineral 600 ml',           3500, 150],
            ['Kebutuhan Dapur', 'Minyak Goreng 2 L',           38000, 50],
            ['Kebutuhan Dapur', 'Sabun Cuci Piring 800 ml',    15000, 45],
            ['Alat Tulis',      'Buku Tulis 38 Lembar',         4500, 100],
            ['Alat Tulis',      'Pulpen Hitam',                 3000, 150],
            ['Alat Tulis',      'Pensil 2B',                    2500, 120],

            // Obat & P3K
            ['Obat & P3K', 'Masker medis 3 ply (pack isi 10 pcs)',     10000, 56],
            ['Obat & P3K', 'Obat maag kunyah (strip isi 10 tablet)',    9000, 70],
            ['Obat & P3K', 'Obat flu & batuk (strip isi 4 tablet)',     5000, 86],
            ['Obat & P3K', 'Obat sakit kepala (strip isi 4 tablet)',    5000, 78],
            ['Obat & P3K', 'Obat masuk angin (pack isi 5 sachet)',     20000, 15],
            ['Obat & P3K', 'Koyo (pack isi 10 lembar)',                14000, 35],
            ['Obat & P3K', 'Minyak telon 60 ml',                       20000, 92],
            ['Obat & P3K', 'Minyak kayu putih 60 ml',                  24000, 85],
            ['Obat & P3K', 'Kapas gulung 25 gr',                        6000, 90],
            ['Obat & P3K', 'Povidone iodine / obat merah 30 ml',       15000, 54],
            ['Obat & P3K', 'Alkohol 70% 100 ml',                        9000, 45],
            ['Obat & P3K', 'Perban gulung 5 cm',                        6000, 55],
            ['Obat & P3K', 'Kasa steril (box isi 10 lembar)',           8000, 70],
            ['Obat & P3K', 'Plester luka anti air (box isi 10 lembar)', 12000, 60],
            ['Obat & P3K', 'Plester luka kain (box isi 10 lembar)',     6000, 80],

            // Peralatan Mandi
            ['Peralatan Mandi', 'Tempat Sikat Gigi',    8000, 20],
            ['Peralatan Mandi', 'Tempat Sabun Batang',  8000, 25],
            ['Peralatan Mandi', 'Obat Kumur',          19000, 44],
            ['Peralatan Mandi', 'Handuk Wajah',        15000, 85],
            ['Peralatan Mandi', 'Handuk',              25000, 55],
            ['Peralatan Mandi', 'Alat Cukur Jenggot',   9000, 88],
            ['Peralatan Mandi', 'Gayung',              11000, 90],
            ['Peralatan Mandi', 'Spons Mandi',         10000, 45],
            ['Peralatan Mandi', 'Pasta Gigi',          15000, 70],
            ['Peralatan Mandi', 'Sikat Gigi',          10000, 67],
            ['Peralatan Mandi', 'Kondisioner',         27000, 30],
            ['Peralatan Mandi', 'Sabun Cuci Muka',     25000, 35],
            ['Peralatan Mandi', 'Shampo 170 ml',       24000, 70],
            ['Peralatan Mandi', 'Sabun Mandi Batang',   5000, 55],
            ['Peralatan Mandi', 'Sabun Mandi Cair',    22000, 44],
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