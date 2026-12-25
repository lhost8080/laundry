<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Production install seeder — scaffolding ONLY.
 *
 * Seeds the settings, feature modules, navigation and legal pages a fresh
 * install needs, plus a single super-admin whose password is generated (never
 * a default). It deliberately seeds NO demo services, orders, products or
 * demo logins — use DatabaseSeeder for local/demo environments instead.
 *
 *   php artisan db:seed --class=ProductionSeeder --force
 */
class ProductionSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SettingsSeeder::class,
            ModuleSeeder::class,
            MenuSeeder::class,
            PageSeeder::class,
        ]);

        $this->createAdmin();
    }

    private function createAdmin(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@example.com');

        if (User::where('email', $email)->exists()) {
            $this->command?->warn("Admin {$email} already exists — skipping.");

            return;
        }

        // Use ADMIN_PASSWORD if provided, otherwise generate a strong one.
        $password = env('ADMIN_PASSWORD') ?: Str::password(16);

        User::create([
            'name' => env('ADMIN_NAME', 'Administrator'),
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'super_admin',
            'is_active' => true,
            'email_verified_at' => now(),
            'referral_code' => 'XL-'.strtoupper(Str::random(6)),
        ]);

        $this->command?->newLine();
        $this->command?->info('Super admin created:');
        $this->command?->line("  Email:    {$email}");

        if (! env('ADMIN_PASSWORD')) {
            $this->command?->line("  Password: {$password}");
            $this->command?->warn('  ^ Save this now — it will not be shown again. Change it after first login.');
        }
    }
}
