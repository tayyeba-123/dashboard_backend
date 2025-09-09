<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        // Admin
        if (!User::where('email', 'admin@example.com')->exists()) {
            User::create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin'
            ]);
        }

        // Multiple Users
        $users = [
            ['name' => 'Maaz', 'email' => 'maaz@gmail.com'],
            ['name' => 'Test User', 'email' => 'user@example.com'],
            ['name' => 'Alice', 'email' => 'alice@example.com'],
            ['name' => 'Bob', 'email' => 'bob@example.com']
        ];

        foreach ($users as $u) {
            if (!User::where('email', $u['email'])->exists()) {
                User::create([
                    'name' => $u['name'],
                    'email' => $u['email'],
                    'password' => Hash::make('user123'),
                    'role' => 'user'
                ]);
            }
        }
    }
}
