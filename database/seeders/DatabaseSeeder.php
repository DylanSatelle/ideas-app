<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create a user with specific credentials
        User::create([
            'name' => 'dylan',
            'email' => 'dylanjsatelle@gmail.com',
            'password' => Hash::make('dylan'),
            'email_verified_at' => now(),
        ]);

          User::create([
            'name' => 'test',
            'email' => 'test@test.com',
            'password' => Hash::make('test'),
            'email_verified_at' => now(),
        ]);

        
    }
}
