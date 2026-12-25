<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            ['Privacy Policy', 'privacy-policy', '<p>This Privacy Policy explains how X-Laundry collects, uses and protects your personal information when you use our services. We are committed to safeguarding your privacy in line with the Nigeria Data Protection Regulation (NDPR).</p><h4>Information We Collect</h4><p>We collect contact details, addresses and order information necessary to provide laundry pickup, cleaning and delivery services.</p><h4>How We Use Your Information</h4><p>Your information is used to process orders, schedule pickups and deliveries, process payments and communicate service updates.</p>'],
            ['Terms & Conditions', 'terms-and-conditions', '<p>By using X-Laundry services you agree to the following terms and conditions.</p><h4>Services</h4><p>We provide laundry, dry cleaning, ironing and related services subject to availability in your area.</p><h4>Payments</h4><p>Payments can be made via Paystack, Flutterwave, bank transfer, cash or wallet. All prices are in Nigerian Naira.</p><h4>Liability</h4><p>While we take utmost care with your garments, our liability is limited to the terms outlined at drop-off.</p>'],
            ['Careers', 'careers', '<p>Join the X-Laundry team! We are always looking for dedicated professionals — dry cleaners, laundry specialists, riders and customer care agents.</p><p>Send your CV to <a href="mailto:careers@xlaundry.com">careers@xlaundry.com</a>.</p>'],
        ];

        foreach ($pages as [$title, $slug, $content]) {
            Page::updateOrCreate(['slug' => $slug], [
                'title' => $title,
                'content' => $content,
                'meta_title' => $title.' — X-Laundry',
            ]);
        }
    }
}
