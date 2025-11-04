<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure at least 1 user exists
        $this->call(UserSeeder::class);

        // Add dummy orders
        $this->call(OrderSeeder::class);
    }
}
