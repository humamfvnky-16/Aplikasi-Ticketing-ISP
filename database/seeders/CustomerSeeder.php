<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Customer::create([
            'name' => 'John Doe',
            'address' => '123 Main St, City, State',
            'phone' => '123-456-7890',
            'service_type' => 'Internet',
        ]);

        \App\Models\Customer::create([
            'name' => 'Jane Smith',
            'address' => '456 Elm St, City, State',
            'phone' => '987-654-3210',
            'service_type' => 'Cable TV',
        ]);
    }
}
