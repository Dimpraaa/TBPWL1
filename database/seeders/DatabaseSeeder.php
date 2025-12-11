<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'name' => 'Barista Admin',
            'email' => 'admin@coffeespace.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // 2. Akun Customer Dummy
        User::create([
            'name' => 'Customer Satu',
            'email' => 'user@gmail.com',
            'password' => Hash::make('user123'),
            'role' => 'customer',
        ]);

        // 3. Panggil Seeder Produk (TAMBAHAN BARU)
        $this->call(ProductSeeder::class);
    }
}