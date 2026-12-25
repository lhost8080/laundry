<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Service;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $this->primaryMenu();
        $this->footerServicesMenu();
    }

    private function primaryMenu(): void
    {
        $menu = Menu::updateOrCreate(['location' => 'primary'], ['name' => 'Primary Navigation']);
        $menu->items()->getQuery()->delete();

        // Home (with variants). Store relative paths so links are host/port independent.
        $home = $this->item($menu, 'Home', route('home', [], false), null, 0);
        $this->item($menu, 'Laundry Services', route('home', [], false), $home, 0);
        $this->item($menu, 'Home Dry Cleaning', route('home.variant', 'dry-cleaning', false), $home, 1);
        $this->item($menu, 'Laundry & Dry Services', route('home.variant', 'laundry-dry-services', false), $home, 2);

        $this->item($menu, 'About Us', route('about', [], false), null, 1);

        $service = $this->item($menu, 'Service', route('services.index', [], false), null, 2);
        $this->item($menu, 'All Services', route('services.index', [], false), $service, 0);
        $this->item($menu, 'Pricing', route('pricing', [], false), $service, 1);

        $pages = $this->item($menu, 'Pages', '#', null, 3);
        $this->item($menu, 'Team', route('team.index', [], false), $pages, 0);
        $this->item($menu, 'Gallery', route('gallery', [], false), $pages, 1);
        $this->item($menu, 'FAQ', route('faq', [], false), $pages, 2);
        $this->item($menu, 'Pricing', route('pricing', [], false), $pages, 3);

        $blog = $this->item($menu, 'Blog', route('blog.index', [], false), null, 4);
        $this->item($menu, 'Blog', route('blog.index', [], false), $blog, 0);

        $this->item($menu, 'Contact', route('contact', [], false), null, 5);
    }

    private function footerServicesMenu(): void
    {
        $menu = Menu::updateOrCreate(['location' => 'footer_services'], ['name' => 'Footer Services']);
        $menu->items()->getQuery()->delete();

        Service::active()->ordered()->limit(8)->get()->each(function ($service, $i) use ($menu) {
            $this->item($menu, $service->title, route('services.show', $service, false), null, $i);
        });
    }

    private function item(Menu $menu, string $label, string $url, ?MenuItem $parent, int $order): MenuItem
    {
        return MenuItem::create([
            'menu_id' => $menu->id,
            'parent_id' => $parent?->id,
            'label' => $label,
            'url' => $url,
            'order' => $order,
        ]);
    }
}
