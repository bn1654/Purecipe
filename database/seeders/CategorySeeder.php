<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Завтрак', 'Обед', 'Ужин', 'Десерт', 'Закуска', 'Суп', 'Салат', 'Основное'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }
    }
}