<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin1',
                'email' => 'admin1@gaspenjualan.com',
                'password' => Hash::make('Admin12345'),
                'role' => 'admin',
            ],
            [
                'name' => 'Kasir1',
                'email' => 'kasir1@gaspenjualan.com',
                'password' => Hash::make('Kasir1gas'),
                'role' => 'kasir',
            ],
            [
                'name' => 'Kasir2',
                'email' => 'kasir2@gaspenjualan.com',
                'password' => Hash::make('Kasir2gas'),
                'role' => 'kasir',
            ]
        ];

        foreach ($users as $userData) {
            \App\Models\User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
        $this->command->info('Default users created successfully.');
    }
}

