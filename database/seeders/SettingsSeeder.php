<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            // Branding
            ['general', 'site_name', 'X-Laundry', 'text'],
            ['general', 'site_tagline', 'Laundry Service & Dry Cleaning', 'text'],
            ['general', 'logo', 'assets/img/logo.svg', 'image'],
            ['general', 'logo_white', 'assets/img/logo-white.svg', 'image'],
            ['general', 'active_homepage', 'laundry-services', 'text'],

            // SEO
            ['seo', 'meta_description', 'X-Laundry — professional laundry, dry cleaning, pickup & delivery across Nigeria. Clean clothes, zero stress.', 'textarea'],
            ['seo', 'meta_keywords', 'laundry Nigeria, dry cleaning Lagos, pickup and delivery laundry, wash and fold', 'text'],

            // Contact
            ['contact', 'contact_phone', '+234 800 000 0000', 'text'],
            ['contact', 'contact_email', 'hello@xlaundry.com', 'text'],
            ['contact', 'contact_address', '12 Admiralty Way, Lekki Phase 1, Lagos, Nigeria', 'text'],
            ['contact', 'opening_hours', 'Monday to Saturday (9:00 AM - 8:00 PM)', 'text'],
            ['contact', 'whatsapp_number', '+2348000000000', 'text'],
            ['contact', 'header_notice', 'Welcome to X-Laundry Service & Dry Cleaning', 'text'],
            ['contact', 'header_cta_text', 'Schedule A Pickup', 'text'],
            ['contact', 'google_map', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31708.11!2d3.47!3d6.44!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1', 'text'],

            // Social
            ['social', 'social_facebook', 'https://www.facebook.com/', 'text'],
            ['social', 'social_twitter', 'https://www.twitter.com/', 'text'],
            ['social', 'social_linkedin', 'https://www.linkedin.com/', 'text'],
            ['social', 'social_instagram', 'https://www.instagram.com/', 'text'],
            ['social', 'social_youtube', 'https://www.youtube.com/', 'text'],
            ['social', 'social_whatsapp', 'https://www.whatsapp.com/', 'text'],

            // Currency
            ['general', 'currency', 'NGN', 'text'],
            ['general', 'currency_symbol', '₦', 'text'],

            // Payments
            ['payments', 'paystack_public_key', '', 'text'],
            ['payments', 'paystack_secret_key', '', 'text'],
            ['payments', 'flutterwave_public_key', '', 'text'],
            ['payments', 'flutterwave_secret_key', '', 'text'],
            ['payments', 'flutterwave_webhook_hash', '', 'text'],
            ['payments', 'bank_details', "Bank: GTBank\nAccount Name: X-Laundry Ltd\nAccount Number: 0123456789", 'textarea'],
            ['shop', 'shop_shipping_fee', '1000', 'number'],

            // Loyalty & referrals
            ['loyalty', 'loyalty_earn_rate', '100', 'number'],     // 1 point per ₦100 spent
            ['loyalty', 'loyalty_redeem_value', '1', 'number'],    // ₦1 per point on redemption
            ['loyalty', 'referral_bonus_points', '100', 'number'],

            // Order pricing & coupon engine
            ['orders', 'pickup_fee', '500', 'number'],
            ['orders', 'delivery_fee', '500', 'number'],
            ['orders', 'express_fee', '1500', 'number'],
            ['orders', 'coupon_code', 'WELCOME10', 'text'],
            ['orders', 'coupon_type', 'percent', 'text'],
            ['orders', 'coupon_value', '10', 'number'],

            // Homepage — About
            ['home', 'about_short', 'X-Laundry delivers professional laundry, dry cleaning, and doorstep pickup & delivery across Nigeria — clean clothes, zero stress.', 'textarea'],
            ['home', 'home_about_subtitle', 'About Us', 'text'],
            ['home', 'home_about_title', 'Experience the Pinnacle of Laundry Excellence', 'text'],
            ['home', 'home_about_text', 'From wash and fold, dry cleaning, ironing and stain removal to specialized treatments for delicate fabrics — we cover the full range of laundry services your home and business need.', 'textarea'],
            ['home', 'home_about_years', '24', 'text'],
            ['home', 'home_about_checklist', 'Pickup and Delivery Service|Energy-Efficient Machines|Same-Day or Express Service|Folding Preferences|Hanging or Bagging Options|Satisfaction Guarantee', 'textarea'],

            // Homepage — section headings
            ['home', 'home_services_subtitle', 'Our Best Services', 'text'],
            ['home', 'home_services_title', 'Our Best Laundry Services For You!', 'text'],
            ['home', 'home_why_subtitle', 'Why Choose Us', 'text'],
            ['home', 'home_why_title', 'We Take Pride in Perfecting Your Clothes Laundry', 'text'],
            ['home', 'home_why_text', 'We prioritize the highest standards of cleanliness and garment care. Our experienced team uses top-quality detergents and equipment to ensure your clothes are returned fresh and spotless, with hassle-free pickup and delivery.', 'textarea'],
            ['home', 'home_why_person', 'Alex Hamilton', 'text'],
            ['home', 'home_why_person_role', 'Company Director', 'text'],
            ['home', 'home_why_video', 'https://www.youtube.com/watch?v=_sI_Ps7JSEk', 'text'],
            ['home', 'home_process_subtitle', 'Work Process', 'text'],
            ['home', 'home_process_title', 'How We Work It!', 'text'],
            ['home', 'home_cta_subtitle', 'Get Free Contact For Services', 'text'],
            ['home', 'home_cta_title', 'You Get Premium Laundry Service From Us!', 'text'],
            ['home', 'home_team_subtitle', 'Expert Team', 'text'],
            ['home', 'home_team_title', 'Our Expert Workers', 'text'],
            ['home', 'home_faq_title', 'Frequently Asked Have Any Questions', 'text'],
            ['home', 'home_pricing_subtitle', 'What We Offer', 'text'],
            ['home', 'home_pricing_title', 'Affordable Price Package', 'text'],
            ['home', 'home_blog_title', 'Latest News & Updates', 'text'],

            // Footer
            ['footer', 'footer_about', 'Begin by scheduling your laundry service. Choose from our convenient options — any visible stains are pre-treated to ensure a spotless finish.', 'textarea'],
            ['footer', 'footer_services_title', 'Our Services', 'text'],
            ['footer', 'newsletter_title', 'Sign Up For Newsletter', 'text'],
        ];

        foreach ($settings as [$group, $key, $value, $type]) {
            Setting::updateOrCreate(['key' => $key], compact('group', 'value', 'type'));
        }
    }
}
