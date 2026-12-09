<?php

namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            RolePermissionSeeder::class,
            AdminRoleSeeder::class,
            AdminSeeder::class,
            RestaurantSeeder::class,
            SuperAdminSeeder::class,
            PlanSeeder::class,
            BalaJiDemoSeeder::class,
            UserSeeder::class,
        ]);
    }
}
