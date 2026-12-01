<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Budi Santoso',   'email' => 'budi@example.com',   'telepon' => '081234567801', 'alamat' => 'Jl. Merdeka No. 10, Bandung'],
            ['nama' => 'Siti Aminah',    'email' => 'siti@example.com',   'telepon' => '081234567802', 'alamat' => 'Jl. Asia Afrika No. 5, Bandung'],
            ['nama' => 'Rudi Hartono',   'email' => 'rudi@example.com',   'telepon' => '081234567803', 'alamat' => 'Jl. Dago No. 21, Bandung'],
            ['nama' => 'Dewi Lestari',   'email' => 'dewi@example.com',   'telepon' => '081234567804', 'alamat' => 'Jl. Braga No. 8, Bandung'],
            ['nama' => 'Agus Setiawan',  'email' => 'agus@example.com',   'telepon' => '081234567805', 'alamat' => 'Jl. Cihampelas No. 33, Bandung'],
            ['nama' => 'Rina Marlina',   'email' => 'rina@example.com',   'telepon' => '081234567806', 'alamat' => 'Jl. Buah Batu No. 17, Bandung'],
            ['nama' => 'Hendra Wijaya',  'email' => 'hendra@example.com', 'telepon' => '081234567807', 'alamat' => 'Jl. Setiabudi No. 45, Bandung'],
            ['nama' => 'Maya Puspita',   'email' => 'maya@example.com',   'telepon' => '081234567808', 'alamat' => 'Jl. Riau No. 12, Bandung'],
            ['nama' => 'Tono Kurniawan', 'email' => 'tono@example.com',   'telepon' => '081234567809', 'alamat' => 'Jl. Pasteur No. 9, Bandung'],
            ['nama' => 'Lina Anggraini', 'email' => 'lina@example.com',   'telepon' => '081234567810', 'alamat' => 'Jl. Ciumbuleuit No. 27, Bandung'],
        ];

        foreach ($data as $row) {
            Pelanggan::updateOrCreate(['email' => $row['email']], $row);
        }
    }
}