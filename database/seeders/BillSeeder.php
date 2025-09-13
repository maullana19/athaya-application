<?php

namespace Database\Seeders;

use App\Models\Bill;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;

class BillSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */


    public function run(): void
    {
        $student = Student::first();

        Bill::create([
            'amount' => 100000,
            'paid_amount' => 0,
            'remaining_amount' => 0,
            'start_date' => '2025-07-22',
            'end_date' => '2025-08-22',
            'status' => 'unpaid',
            'student_id' => $student->id,
            'service_id' => 'uuid-user-yang-ada',
        ]);
    }
}
