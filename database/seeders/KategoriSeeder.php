<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Makanan',         'deskripsi' => 'Makanan pokok dan camilan'],
            ['nama' => 'Minuman',         'deskripsi' => 'Minuman kemasan dan seduh'],
            ['nama' => 'Kebutuhan Dapur', 'deskripsi' => 'Bahan dan perlengkapan dapur'],
            ['nama' => 'Alat Tulis',      'deskripsi' => 'Perlengkapan sekolah dan kantor'],
        ];

        foreach ($data as $row) {
            Kategori::updateOrCreate(['nama' => $row['nama']], $row);
        }
    }
}
