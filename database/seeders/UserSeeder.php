<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin toko
        User::create([
            'name'     => 'Admin TriftDauz',
            'email'    => 'admin@triftdauz.test',
            'password' => 'password',   // otomatis di-hash oleh cast 'hashed' pada Model User
            'role'     => 'admin',
        ]);

        // Akun pengunjung (pembeli)
        User::create([
            'name'     => 'rakuy beunghar',
            'email'    => 'rakuy@triftdauz.test',
            'password' => 'password',
            'role'     => 'user',
        ]);
    }
}