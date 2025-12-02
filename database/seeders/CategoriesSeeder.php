<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriesSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        Category::firstOrCreate(['name' => 'General']);
    }
}
