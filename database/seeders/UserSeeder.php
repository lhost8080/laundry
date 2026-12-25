<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@xlaundry.com'], [
            'name' => 'Super Admin',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'phone' => '+2348000000000',
            'email_verified_at' => now(),
            'referral_code' => 'XL-ADMIN',
        ]);

        User::updateOrCreate(['email' => 'customer@xlaundry.com'], [
            'name' => 'Demo Customer',
            'password' => Hash::make('password'),
            'role' => 'customer',
            'phone' => '+2348011111111',
            'city' => 'Lagos',
            'state' => 'Lagos',
            'wallet_balance' => 5000,
            'loyalty_points' => 120,
            'email_verified_at' => now(),
            'referral_code' => 'XL-'.strtoupper(Str::random(6)),
        ]);

        User::updateOrCreate(['email' => 'rider@xlaundry.com'], [
            'name' => 'Demo Rider',
            'password' => Hash::make('password'),
            'role' => 'rider',
            'phone' => '+2348022222222',
            'email_verified_at' => now(),
            'referral_code' => 'XL-'.strtoupper(Str::random(6)),
        ]);
    }
}
