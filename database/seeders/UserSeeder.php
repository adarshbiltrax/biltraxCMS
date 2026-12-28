<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Rahul',
            'email' => 'rahul@gmail.com',   
            'password' => Hash::make('Rahul@123'),
        ]);

        User::create([
            'name' => 'Amit',
            'email' => 'amit@gmail.com',
            'password' => Hash::make('Amit@123'),
        ]);
    }
}