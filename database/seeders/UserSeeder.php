<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'biostat@gmail.com'], 
            [
                'name' => 'biostat',
                'password' => Hash::make('123456'),
                'email_verified_at' => now(),
            ]
        );
    }
}
