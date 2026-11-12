<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed the application's core role-based users.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        $users = [
            [
                'name' => 'CargoTrace Admin',
                'email' => 'admin@cargotrace.test',
                'role' => User::ROLE_ADMIN,
            ],
            [
                'name' => 'Operations Specialist',
                'email' => 'operator@cargotrace.test',
                'role' => User::ROLE_OPERATOR,
            ],
            [
                'name' => 'Nusantara Export Co.',
                'email' => 'customer@cargotrace.test',
                'role' => User::ROLE_CUSTOMER,
            ],
            [
                'name' => 'Archipelago Imports Ltd.',
                'email' => 'customer2@cargotrace.test',
                'role' => User::ROLE_CUSTOMER,
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => $password,
                    'role' => $userData['role'],
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
