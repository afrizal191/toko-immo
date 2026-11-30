<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'afrizal@gmail.com'],
            ['name' => 'Admin', 'password' => Hash::make('password'), 'role' => 'admin']
        );

        User::updateOrCreate(
            ['email' => 'gabriyan@gmail.com'],
            ['name' => 'Kasir', 'password' => Hash::make('password'), 'role' => 'kasir']
        );

        $this->call([
            KategoriSeeder::class,
            ProdukSeeder::class,
            PelangganSeeder::class,
            PesananSeeder::class,
        ]);
    }
}
