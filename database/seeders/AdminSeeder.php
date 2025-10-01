<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Atmin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create sample siswa
        User::create([
            'name' => 'Melvin',
            'email' => 'siswa@example.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
            'nis' => '12345678',
            'kelas' => '12 IPA 1',
            'poin' => 100,
            'email_verified_at' => now(),
        ]);

        $this->command->info('Admin dan siswa contoh berhasil dibuat!');
        $this->command->info('Admin: admin@perpustakaan.com / password');
        $this->command->info('Siswa: siswa@example.com / password');
    }
}


