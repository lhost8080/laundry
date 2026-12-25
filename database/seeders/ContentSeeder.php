<?php

namespace Database\Seeders;

use App\Models\Counter;
use App\Models\Faq;
use App\Models\Feature;
use App\Models\Partner;
use App\Models\PricingPlan;
use App\Models\ProcessStep;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Slider;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->sliders();
        $this->categoriesAndServices();
        $this->features();
        $this->process();
        $this->team();
        $this->testimonials();
        $this->faqs();
        $this->counters();
        $this->pricing();
        $this->partners();
    }

    private function sliders(): void
    {
        $slides = [
            ['We Clean, You Shine', 'Quality Laundry Every Thread', 'assets/img/hero/hero_bg_1_1.jpg'],
            ['Fresh & Spotless', 'Doorstep Pickup & Delivery', 'assets/img/hero/hero_bg_1_2.jpg'],
            ['Trusted By Thousands', 'Premium Dry Cleaning In Nigeria', 'assets/img/hero/hero_bg_1_3.jpg'],
        ];
        foreach ($slides as $i => [$sub, $title, $img]) {
            Slider::updateOrCreate(['title' => $title], [
                'subtitle' => $sub,
                'text' => 'Professional laundry and dry cleaning with reliable pickup and delivery — tailored for homes, hotels, and businesses across Nigeria.',
                'image' => $img,
                'btn_text' => 'Discover More',
                'btn_url' => '/about',
                'order' => $i,
            ]);
        }
    }

    private function categoriesAndServices(): void
    {
        $categories = [
            'Laundry' => 'fa-shirt',
            'Dry Cleaning' => 'fa-wind',
            'Home & Household' => 'fa-couch',
            'Commercial' => 'fa-building',
        ];
        $catModels = [];
        foreach (array_values(array_keys($categories)) as $i => $name) {
            $catModels[$name] = ServiceCategory::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'icon' => $categories[$name], 'order' => $i]
            );
        }

        // title, excerpt, category, box img #, icon #, price, unit, featured
        $services = [
            ['Dry Cleaning', 'A method of cleaning clothing and textiles that uses a solvent other than water to remove dirt and stains.', 'Dry Cleaning', 1, 1, 1500, 'per item', true],
            ['Wash & Fold', 'Drop-off laundry service where your clothes are washed, dried, neatly folded and ready to wear.', 'Laundry', 2, 2, 1200, 'per kg', true],
            ['Ironing / Pressing', 'Using a heated iron or press to smooth out wrinkles and creases for a crisp, professional finish.', 'Laundry', 3, 3, 500, 'per item', true],
            ['Express Laundry', 'Same-day turnaround for when you need your garments cleaned and returned fast.', 'Laundry', 4, 4, 2500, 'per bag', true],
            ['Household Textile Care', 'Cleaning of curtains, duvets, bed sheets and other textiles used around your home.', 'Home & Household', 5, 5, 3000, 'per item', true],
            ['Leather & Suede Care', 'Specialist cleaning and conditioning for durable, stylish leather and suede items.', 'Dry Cleaning', 1, 6, 5000, 'per item', true],
            ['Carpet & Rug Cleaning', 'Deep cleaning for carpets and rugs to remove dust, stains and allergens.', 'Home & Household', 2, 7, 4000, 'per sqm', false],
            ['Hotel & Corporate Laundry', 'Bulk laundry contracts for hotels, restaurants, hospitals and corporate clients.', 'Commercial', 3, 8, 0, 'on request', false],
        ];

        foreach ($services as $i => [$title, $excerpt, $cat, $boxImg, $icon, $price, $unit, $featured]) {
            Service::updateOrCreate(['slug' => Str::slug($title)], [
                'service_category_id' => $catModels[$cat]->id,
                'title' => $title,
                'excerpt' => $excerpt,
                'description' => $excerpt.' Our trained specialists handle every garment with care, using premium detergents and modern equipment. Enjoy transparent pricing, reliable turnaround and free doorstep pickup and delivery across your area.',
                'image' => "assets/img/service/service_box_{$boxImg}.jpg",
                'icon' => "assets/img/icon/service_box_{$icon}.svg",
                'price' => $price,
                'price_unit' => $unit,
                'duration' => $featured ? '24 Hours' : '48 Hours',
                'is_featured' => $featured,
                'order' => $i,
            ]);
        }
    }

    private function features(): void
    {
        $boxes = [
            ['100% Happiness Guarantee', 'Emphasize the use of high-quality detergents and fabric softeners.', 'assets/img/icon/feature_1_1.svg'],
            ['Free Collection & Delivery', 'We pick up and drop off your laundry at no extra cost.', 'assets/img/icon/feature_1_2.svg'],
            ['24/7 Dedicated Support', 'Our team is always available to answer your questions.', 'assets/img/icon/feature_1_3.svg'],
        ];
        foreach ($boxes as $i => [$title, $text, $icon]) {
            Feature::updateOrCreate(['section' => 'feature_box', 'title' => $title], [
                'text' => $text, 'icon' => $icon, 'order' => $i,
            ]);
        }

        foreach (['Quality Assurance', 'Expert Handling', 'Transparent Pricing', 'Folding Preferences'] as $i => $title) {
            Feature::updateOrCreate(['section' => 'why_choose', 'title' => $title], ['order' => $i]);
        }
    }

    private function process(): void
    {
        $steps = [
            ['Step - 01', 'Schedule Your Service', 'Begin by scheduling your laundry service online or via WhatsApp — choose from our convenient options.', 'assets/img/icon/process_card_1.svg'],
            ['Step - 02', 'Expert Cleaning Process', 'Once we receive your laundry, our skilled team sorts and cleans every garment with care.', 'assets/img/icon/process_card_2.svg'],
            ['Step - 03', 'Packaging and Delivery', 'We package your fresh laundry with eco-friendly materials and deliver it back to your door.', 'assets/img/icon/process_card_3.svg'],
        ];
        foreach ($steps as $i => [$num, $title, $text, $icon]) {
            ProcessStep::updateOrCreate(['title' => $title], [
                'number' => $num, 'text' => $text, 'icon' => $icon, 'order' => $i,
            ]);
        }
    }

    private function team(): void
    {
        $members = [
            ['William James', 'Dry Cleaner', 'team_1_1'],
            ['Jasmin Mentara', 'Laundry Specialist', 'team_1_2'],
            ['Daniel Facundo', 'Pressing Expert', 'team_1_3'],
            ['Ema Margret', 'Quality Supervisor', 'team_1_4'],
            ['Henry Haninkot', 'Delivery Lead', 'team_1_5'],
        ];
        foreach ($members as $i => [$name, $role, $photo]) {
            TeamMember::updateOrCreate(['slug' => Str::slug($name)], [
                'name' => $name,
                'role' => $role,
                'photo' => "assets/img/team/{$photo}.jpg",
                'bio' => "$name is a dedicated member of the X-Laundry team, bringing years of hands-on experience in professional garment care.",
                'socials' => ['facebook' => 'https://facebook.com/', 'twitter' => 'https://twitter.com/', 'instagram' => 'https://instagram.com/'],
                'order' => $i,
            ]);
        }
    }

    private function testimonials(): void
    {
        $items = [
            ['Alex Michel', 'Founder CEO', 'testi_1_1', 4],
            ['Jenny Wilson', 'Project Manager', 'testi_1_2', 5],
        ];
        foreach ($items as $i => [$name, $role, $avatar, $rating]) {
            Testimonial::updateOrCreate(['name' => $name], [
                'role' => $role,
                'avatar' => "assets/img/testimonial/{$avatar}.jpg",
                'rating' => $rating,
                'content' => 'If you opted for pickup and delivery, our dedicated team will bring your laundry back to your doorstep at the scheduled time. For drop-offs, your clean clothes will be waiting.',
                'order' => $i,
            ]);
        }
    }

    private function faqs(): void
    {
        $faqs = [
            ['What Services Do You Offer?', 'We offer wash & fold, dry cleaning, ironing, express laundry, household textile care, leather & suede care, plus commercial laundry for hotels and businesses.'],
            ['Do You Have Certified Technicians?', 'Yes. Every garment is handled by trained specialists using premium detergents and modern equipment for the best possible results.'],
            ['Can You Provide a Customized Service Plan?', 'Absolutely. We offer weekly, biweekly, monthly and corporate subscription plans tailored to your needs.'],
            ['What is Your Pricing Structure?', 'Pricing is transparent and based on item, weight or bag. See our pricing page for full details, or request a custom quote.'],
        ];
        foreach ($faqs as $i => [$q, $a]) {
            Faq::updateOrCreate(['question' => $q], ['answer' => $a, 'category' => 'General', 'order' => $i]);
        }
    }

    private function counters(): void
    {
        $counters = [
            ['Laundry & Dry Complete', '16', 'M+'],
            ['Garments in Circulation', '18', 'k+'],
            ['Satisfied Our Customer', '12', 'M+'],
        ];
        foreach ($counters as $i => [$label, $value, $suffix]) {
            Counter::updateOrCreate(['label' => $label], ['value' => $value, 'suffix' => $suffix, 'order' => $i]);
        }
    }

    private function pricing(): void
    {
        $plans = [
            ['Dry Cleaning Price', 20000, '20 CLOTHES PER MONTH', ['4 T-Shirts', '3 Button-Down Shirts', '7 Pairs of Underwear', '6 Pairs of Socks', '-8 Towel', '-2 Set of Bed Sheets'], false],
            ['Dry Clean / Laundry', 35000, '28 CLOTHES PER MONTH', ['4 T-Shirts', '3 Button-Down Shirts', '7 Pairs of Underwear', '6 Pairs of Socks', '8 Towel', '-2 Set of Bed Sheets'], true],
            ['Dry Clean / Iron / Fold', 45000, '30 CLOTHES PER MONTH', ['4 T-Shirts', '3 Button-Down Shirts', '7 Pairs of Underwear', '6 Pairs of Socks', '8 Towel', '2 Set of Bed Sheets'], false],
        ];
        foreach ($plans as $i => [$name, $price, $desc, $features, $featured]) {
            PricingPlan::updateOrCreate(['slug' => Str::slug($name)], [
                'name' => $name,
                'price' => $price,
                'period' => 'per month',
                'interval_days' => 30,
                'is_subscription' => true,
                'description' => $desc,
                'features' => $features,
                'is_featured' => $featured,
                'btn_text' => 'Choose Packages',
                'order' => $i,
            ]);
        }
    }

    private function partners(): void
    {
        for ($i = 1; $i <= 8; $i++) {
            Partner::updateOrCreate(['logo' => "assets/img/brand/brand_1_{$i}.svg"], [
                'name' => "Partner {$i}",
                'order' => $i,
            ]);
        }
    }
}
