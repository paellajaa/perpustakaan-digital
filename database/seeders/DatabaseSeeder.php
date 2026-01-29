<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

       \App\Models\User::create([
    'name' => 'Admin Perpus',
    'email' => 'admin@gmail.com',
    'password' => bcrypt('password123'),
    'role' => 'admin',
]);

\App\Models\User::create([
    'name' => 'Siswa Contoh',
    'email' => 'siswa@gmail.com',
    'password' => bcrypt('password123'),
    'role' => 'siswa',
]);
    }
}
