<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{

    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            StudentSeeder::class,
            CategoriesSeeder::class,
            AccountBankSeeder::class,
        ]);
    }
}
