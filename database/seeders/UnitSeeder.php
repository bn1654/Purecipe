<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['шт.', 'гр.', 'кг.', 'мл.', 'л.', 'ст.л.', 'ч.л.', 'щепотка', 'по вкусу'] as $name) {
            Unit::firstOrCreate(['name' => $name]);
        }
    }
}