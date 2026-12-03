<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            RecipeStatusSeeder::class,
            CommentaryStatusSeeder::class,
            ReportStatusSeeder::class,
            UnitSeeder::class,
            CategorySeeder::class,
        ]);

        $adminRoleId = Role::where('name', Role::ADMIN)->value('id');
        $userRoleId = Role::where('name', Role::USER)->value('id');

        User::firstOrCreate(
            ['email' => 'admin@purecipe.local'],
            [
                'name' => 'Администратор',
                'login' => 'admin',
                'password' => 'password',
                'email_verified_at' => now(),
                'role_id' => $adminRoleId,
                'registration_date' => now()->toDateString(),
            ]
        );

        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'login' => 'test',
                'password' => 'password',
                'email_verified_at' => now(),
                'role_id' => $userRoleId,
                'registration_date' => now()->toDateString(),
            ]
        );

        $this->call([
            RecipeSeeder::class,
        ]);
    }
}
