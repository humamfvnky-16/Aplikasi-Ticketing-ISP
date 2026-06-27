<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        \App\Models\User::create([
            'name' => 'Customer Service',
            'email' => 'cs@example.com',
            'password' => bcrypt('password'),
            'role' => 'cs',
        ]);

        \App\Models\User::create([
            'name' => 'NOC User',
            'email' => 'noc@example.com',
            'password' => bcrypt('password'),
            'role' => 'noc',
        ]);

        \App\Models\User::create([
            'name' => 'Technician 1',
            'email' => 'tech1@example.com',
            'password' => bcrypt('password'),
            'role' => 'technician',
        ]);

        \App\Models\User::create([
            'name' => 'Manager',
            'email' => 'manager@example.com',
            'password' => bcrypt('password'),
            'role' => 'manager',
        ]);
    }
}
