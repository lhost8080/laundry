<?php

namespace Database\Seeders;

use App\Models\Module;
use Illuminate\Database\Seeder;

class ModuleSeeder extends Seeder
{
    public function run(): void
    {
        $modules = [
            // key, name, group, is_enabled, is_core, icon
            ['services', 'Services', 'sections', true, true, 'fa-shirt'],
            ['pricing', 'Pricing Plans', 'sections', true, false, 'fa-tags'],
            ['team', 'Team', 'sections', true, false, 'fa-users'],
            ['testimonials', 'Testimonials', 'sections', true, false, 'fa-quote-right'],
            ['gallery', 'Gallery', 'sections', true, false, 'fa-images'],
            ['faq', 'FAQ', 'sections', true, false, 'fa-circle-question'],
            ['blog', 'Blog', 'sections', true, false, 'fa-newspaper'],
            ['partners', 'Partners / Brands', 'sections', true, false, 'fa-handshake'],
            ['counters', 'Statistics Counter', 'sections', true, false, 'fa-chart-simple'],
            ['newsletter', 'Newsletter', 'sections', true, false, 'fa-envelope'],

            ['shop', 'Shop / Store', 'features', true, false, 'fa-cart-shopping'],
            ['booking', 'Online Booking', 'features', true, true, 'fa-calendar-check'],
            ['orders', 'Order Management', 'features', true, true, 'fa-box'],
            ['wallet', 'Customer Wallet', 'features', true, false, 'fa-wallet'],
            ['loyalty', 'Loyalty & Referrals', 'features', true, false, 'fa-gift'],
            ['subscriptions', 'Subscription Plans', 'features', true, false, 'fa-rotate'],
            ['riders', 'Rider Management', 'features', true, false, 'fa-motorcycle'],
            ['branches', 'Multi-Branch', 'features', true, false, 'fa-code-branch'],
            ['inventory', 'Inventory', 'features', true, false, 'fa-warehouse'],
            ['crm', 'CRM', 'features', true, false, 'fa-address-book'],

            ['paystack', 'Paystack', 'integrations', true, false, 'fa-credit-card'],
            ['flutterwave', 'Flutterwave', 'integrations', true, false, 'fa-credit-card'],
            ['whatsapp_button', 'WhatsApp Button', 'integrations', true, false, 'fa-whatsapp'],
            ['google_maps', 'Google Maps', 'integrations', true, false, 'fa-map-location-dot'],
        ];

        foreach ($modules as $i => [$key, $name, $group, $enabled, $core, $icon]) {
            Module::updateOrCreate(['key' => $key], [
                'name' => $name,
                'group' => $group,
                'is_enabled' => $enabled,
                'is_core' => $core,
                'icon' => $icon,
                'order' => $i,
            ]);
        }
    }
}
