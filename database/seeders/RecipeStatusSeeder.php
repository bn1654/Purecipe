<?php

namespace Database\Seeders;

use App\Models\RecipeStatus;
use Illuminate\Database\Seeder;

class RecipeStatusSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([RecipeStatus::PUBLISHED, RecipeStatus::PENDING, RecipeStatus::REJECTED, RecipeStatus::DELETED] as $name) {
            RecipeStatus::firstOrCreate(['name' => $name]);
        }
    }
}