<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $category = Category::first();

        Service::create([
            'name_service' => 'Pembayaran SPP',
            'price' => 450000,
            'start_date' => '2025-07-12',
            'end_date' => '2025-07-22',
            'is_active' => 'active',
            'categories_id' => $category->id,
        ]);
    }
}
