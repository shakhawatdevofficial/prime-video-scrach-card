<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed the application's users (admin, reseller, and dummy user).
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin User',
                'email' => 'admin@primevideo.cards',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '1234567890',
            ],
            [
                'name' => 'Reseller User',
                'email' => 'reseller@primevideo.cards',
                'password' => Hash::make('password'),
                'role' => 'reseller',
                'phone' => '0987654321',
            ],
            [
                'name' => 'Dummy User',
                'email' => 'user@primevideo.cards',
                'password' => Hash::make('password'),
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }
    }
}
