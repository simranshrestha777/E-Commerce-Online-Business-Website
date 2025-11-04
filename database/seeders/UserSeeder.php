<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Create 5 dummy users
        for ($i = 1; $i <= 5; $i++) {
            User::firstOrCreate(
                ['email' => 'user'.$i.'@example.com'],
                [
                    'name' => 'User '.$i,
                    'password' => bcrypt('password'),
                ]
            );
        }
    }
}
