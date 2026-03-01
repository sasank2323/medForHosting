<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Monitor User
        User::create([
            'name' => 'Monitor Admin',
            'email' => 'monitor@medtransparency.com',
            'password' => Hash::make('password'),
            'role' => 'monitor',
            'status' => 'active',
        ]);

        // Create Sample Patient Users
        $patients = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
            ],
            [
                'name' => 'Robert Johnson',
                'email' => 'robert@example.com',
            ],
        ];

        foreach ($patients as $patient) {
            User::create([
                'name' => $patient['name'],
                'email' => $patient['email'],
                'password' => Hash::make('password'),
                'role' => 'patient',
                'status' => 'active',
            ]);
        }
    }
}
