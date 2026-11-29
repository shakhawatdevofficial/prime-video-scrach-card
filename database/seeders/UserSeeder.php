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
                'role' => 'admin',
                'is_active' => true,
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Reseller User',
                'email' => 'reseller@primevideo.cards',
                'role' => 'reseller',
                'is_active' => true,
                'password' => Hash::make('password'),
            ],
            [
                'name' => 'Dummy User',
                'email' => 'user@primevideo.cards',
                'role' => 'reseller',
                'is_active' => true,
                'password' => Hash::make('password'),
            ],
        ];

        foreach ($users as $user) {
            User::updateOrCreate(
                ['email' => $user['email']],
                $user
            );
        }

        if ($this->command) {
            $this->command->info('Seeded User Credentials:');
            $this->command->table(
                ['Role', 'Name', 'Email', 'Password'],
                [
                    ['Admin', 'Admin User', 'admin@primevideo.cards', 'password'],
                    ['Reseller', 'Reseller User', 'reseller@primevideo.cards', 'password'],
                    ['Reseller (Dummy)', 'Dummy User', 'user@primevideo.cards', 'password'],
                ]
            );
        }
    }
}
