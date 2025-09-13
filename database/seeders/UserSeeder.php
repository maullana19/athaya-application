<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // USER ADMIN
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('123456789'),
            'role' => 'administrator',
            'aggrement' => true,
            'email_verified_at' => now(),
        ]);

        $admin->profile()->create([
            'phone' => '08123456789',
            'address' => 'Kp. Bulak Teko, Kalideres. Jakarta barat',
            'birthdate' => '1990-01-01',
            'gender' => 'l',
        ]);

        // USER DEFAULT
        $user = User::create([
            'name' => 'User Testing',
            'email' => 'usertest@example.com',
            'password' => Hash::make('123456789'),
            'role' => 'user',
            'aggrement' => true,
            'email_verified_at' => now(),
        ]);

        $user->profile()->create([
            'phone' => '505050500505',
            'address' => 'Jl. kalideres No.1',
            'birthdate' => '1995-01-01',
            'gender' => 'l',
        ]);
    }
}
