<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create([
            'name_category' => 'SPP',
            'description' => 'Kewajiban siswa tiap bulan.',
        ]);

        Category::create([
            'name_category' => 'Eskul',
            'description' => 'Kegiatan yang dilakukan diluar jam kelas.',
        ]);

        Category::create([
            'name_category' => 'Evaluasi',
            'description' => 'Pembayaran mengenai evaluasi siswa pada akhir semester.',
        ]);
    }
}
