<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::firstOrCreate(
        //     ['email' => 'test@example.com'],
        //     [
        //         'name' => 'Test User',
        //         'password' => 'password',
        //         'email_verified_at' => now(),
        //     ]
        // );

        \App\Models\User::factory()->create([
        'name' => 'Cliente Demo',
        'email' => 'cliente@demo.com',
        'password' => 'password',
        'role' => 'cliente',
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Transportista Demo',
            'email' => 'transportista@demo.com',
            'password' => 'password',
            'role' => 'transportista',
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Administrador',
            'email' => 'admin@demo.com',
            'password' => 'password',
            'role' => 'admin',
        ]);
    }
}
