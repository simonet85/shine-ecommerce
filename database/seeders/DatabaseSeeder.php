<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class, // Must be first to create roles and permissions
            CategorySeeder::class,
            ProductSeeder::class,
            UserSeeder::class,
            OrderSeeder::class,
            CourierSeeder::class,
            NotificationSeeder::class,
            MessageSeeder::class,
            SettingsSeeder::class,
            PagesSeeder::class,
            TeamMemberSeeder::class,
        ]);
    }
}
