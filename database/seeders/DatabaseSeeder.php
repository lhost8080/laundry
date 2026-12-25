<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application with the X-Laundry demo dataset that mirrors the
     * bundled template content, so a fresh install looks complete out of the box.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            SettingsSeeder::class,
            ModuleSeeder::class,
            ContentSeeder::class,
            BlogSeeder::class,
            MenuSeeder::class,
            PageSeeder::class,
            OperationalSeeder::class,
            ShopInventorySeeder::class,
        ]);
    }
}
