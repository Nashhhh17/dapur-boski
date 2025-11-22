<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin Boski',
            'email' => 'admin@boski.com',
            'password' => Hash::make('password123'),
            'role' => 'admin', // Pakai 'role'
            'phone' => '081234567890',
            'address' => 'Kantor Dapur Boski, Malang'
        ]);
    }
}