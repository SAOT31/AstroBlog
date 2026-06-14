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
        // Súper Administrador
        User::factory()->create([
            'name' => 'Admin Central',
            'email' => 'admin@example.com',
            'role' => 'super_admin',
            'password' => bcrypt('password'),
        ]);

        // Blogger de prueba
        User::factory()->create([
            'name' => 'Blogger Prueba',
            'email' => 'blogger@example.com',
            'role' => 'blogger',
            'password' => bcrypt('password'),
        ]);
    }
}
