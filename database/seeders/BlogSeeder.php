<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::where('role', 'super_admin')->first() ?? User::first();

        $categories = ['Laundry Tips', 'Dry Cleaning', 'Fabric Care', 'Company News'];
        $catModels = [];
        foreach ($categories as $i => $name) {
            $catModels[] = BlogCategory::updateOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'order' => $i]);
        }

        $tags = ['laundry', 'dry-cleaning', 'stain-removal', 'fabric-care', 'tips', 'delivery'];
        $tagModels = collect($tags)->map(fn ($t) => Tag::updateOrCreate(['slug' => $t], ['name' => Str::title(str_replace('-', ' ', $t))]));

        $posts = [
            ['What Kind of Fabrics Really Need Dry Cleaning', 'blog_1_1'],
            ['The Art of Dry Cleaning: Care for Your Clothes', 'blog_1_2'],
            ['Clean and Fresh: The World of Dry Cleaning', 'blog_1_3'],
            ['Caring for Your Clothes: The World of Dry Cleaning', 'blog_1_4'],
            ['5 Laundry Mistakes That Ruin Your Favourite Clothes', 'blog_1_1'],
            ['How Pickup & Delivery Laundry Saves You Time', 'blog_1_2'],
        ];

        foreach ($posts as $i => [$title, $img]) {
            $post = Post::updateOrCreate(['slug' => Str::slug($title)], [
                'blog_category_id' => $catModels[$i % count($catModels)]->id,
                'author_id' => $author?->id,
                'title' => $title,
                'image' => "assets/img/blog/{$img}.jpg",
                'excerpt' => 'Discover practical, expert-backed advice to keep your garments looking their best for longer.',
                'content' => "<p>Discover practical, expert-backed advice to keep your garments looking their best for longer.</p><p>At X-Laundry we combine modern equipment, premium detergents and years of experience to deliver spotless results every time. In this article we share professional insights you can use at home and explain how our services can save you time and effort.</p><p>Need a hand? Schedule a pickup and let our specialists take care of the rest.</p>",
                'is_published' => true,
                'is_featured' => $i < 3,
                'published_at' => now()->subDays(30 - $i * 4),
            ]);
            $post->tags()->sync($tagModels->random(2)->pluck('id'));
        }
    }
}
