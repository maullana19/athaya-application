<?php

namespace Database\Seeders;

use App\Models\UserProfile;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        UserProfile::create([
            'user_id' => 1,
            'phone' => '00000000',
            'address' => 'Kalideres, Jakarta Barat',
            'birthdate' => '1975-06-5',
            'gender' => 'female',
        ]);
    }
}
