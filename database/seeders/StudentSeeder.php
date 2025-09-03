<?php

namespace Database\Seeders;

use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $user = User::first();

        Student::create([
            'name_student' => 'Subakti cahaya sakti',
            'code_student' => 'PT-5544',
            'nisn' => '12345678999',
            'place_of_birth' => 'jakarta',
            'date_of_birth' => '2023-12-01',
            'gender' => 'l',
            'religion' => 'islam',
            'address' => 'jl. bulak teko, kalideres, jakbar.',
            'hobbies' => 'belajar dan bermain',
            'aspiration' => 'PNS',
            'images_src' => '234234234234',
            'status' => 'active',
            'user_id' => $user->id,
        ]);
    }
}
