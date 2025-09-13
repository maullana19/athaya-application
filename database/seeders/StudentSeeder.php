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
            'name_student' => 'Siswa Test',
            'code_student' => 'PT-5544-TEST',
            'nisn' => '1234567891',
            'place_of_birth' => 'Jakarta',
            'date_of_birth' => '2020-12-01',
            'gender' => 'l',
            'religion' => 'islam',
            'address' => 'jl. bulak teko, kalideres, jakbar.',
            'hobbies' => 'Bermain Sepak Bola',
            'aspiration' => 'PNS',
            'images_src' => '121212121212',
            'status' => 'active',
            'user_id' => $user->id,
        ]);
    }
}
