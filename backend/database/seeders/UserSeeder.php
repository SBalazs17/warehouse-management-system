<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Manager User',
            'email' => 'manager@example.com',
            'password' => Hash::make('password123'),
            'role' => 'manager',
        ]);

        User::create([
            'name' => 'Warehouse Manager User',
            'email' => 'warehousemanager@example.com',
            'password' => Hash::make('password123'),
            'role' => 'warehouse_manager',
            'warehouse_id' => 1,
        ]);

        User::create([
            'name' => 'Worker User',
            'email' => 'worker@example.com',
            'password' => Hash::make('password123'),
            'role' => 'worker',
            'warehouse_id' => 1,
        ]);

        User::create([
            'name' => 'Nagy Béla',
            'email' => 'bela@example.com',
            'password' => Hash::make('password123'),
            'role' => 'worker',
            'warehouse_id' => 1,
        ]);

        User::create([
            'name' => 'Kis Károly',
            'email' => 'karcsi@example.com',
            'password' => Hash::make('password123'),
            'role' => 'worker',
            'warehouse_id' => 2,
        ]);
    }
}
