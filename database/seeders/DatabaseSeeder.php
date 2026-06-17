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
        // Create an admin account for Filament access.
        User::factory()->create([
            'name' => 'Admin Gudang',
            'email' => 'admin@gudang.local',
            'password' => 'Admin123!',
            'role' => 'admin',
        ]);

        // Create a staff account for the regular dashboard.
        User::factory()->create([
            'name' => 'Staff Gudang',
            'email' => 'staff@gudang.local',
            'password' => 'Staff123!',
            'role' => 'staff',
        ]);
    }
}
