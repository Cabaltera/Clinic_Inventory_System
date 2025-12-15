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
        // Create a test admin user
        User::create([
            'first_name' => 'Test',
            'last_name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create a test pharmacist user
        User::create([
            'first_name' => 'Test',
            'last_name' => 'Pharmacist',
            'email' => 'pharmacist@example.com',
            'password' => bcrypt('password'),
            'role' => 'pharmacist',
        ]);

        // Create a test medical staff user
        User::create([
            'first_name' => 'Test',
            'last_name' => 'Medical',
            'email' => 'medical@example.com',
            'password' => bcrypt('password'),
            'role' => 'medical_staff',
        ]);

        // Create a test inventory staff user
        User::create([
            'first_name' => 'Test',
            'last_name' => 'Inventory',
            'email' => 'inventory@example.com',
            'password' => bcrypt('password'),
            'role' => 'inventory_staff',
        ]);
    }
}
