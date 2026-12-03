<?php

namespace Database\Seeders;

use App\Models\ReportStatus;
use Illuminate\Database\Seeder;

class ReportStatusSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([ReportStatus::PENDING, ReportStatus::RESOLVED, ReportStatus::DISMISSED] as $name) {
            ReportStatus::firstOrCreate(['name' => $name]);
        }
    }
}