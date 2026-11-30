<?php

namespace Database\Seeders;

use App\Models\Pelanggan;
use Illuminate\Database\Seeder;

class PelangganSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Budi Santoso', 'email' => 'budi@example.com',  'telepon' => '081234567801', 'alamat' => 'Jl. Merdeka No. 10, Bandung'],
            ['nama' => 'Siti Aminah',  'email' => 'siti@example.com',  'telepon' => '081234567802', 'alamat' => 'Jl. Asia Afrika No. 5, Bandung'],
            ['nama' => 'Rudi Hartono', 'email' => 'rudi@example.com',  'telepon' => '081234567803', 'alamat' => 'Jl. Dago No. 21, Bandung'],
            ['nama' => 'Dewi Lestari', 'email' => 'dewi@example.com',  'telepon' => '081234567804', 'alamat' => 'Jl. Braga No. 8, Bandung'],
        ];

        foreach ($data as $row) {
            Pelanggan::updateOrCreate(['email' => $row['email']], $row);
        }
    }
}