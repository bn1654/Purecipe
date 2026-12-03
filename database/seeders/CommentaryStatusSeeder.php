<?php

namespace Database\Seeders;

use App\Models\CommentaryStatus;
use Illuminate\Database\Seeder;

class CommentaryStatusSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([CommentaryStatus::PUBLISHED, CommentaryStatus::HIDDEN] as $name) {
            CommentaryStatus::firstOrCreate(['name' => $name]);
        }
    }
}