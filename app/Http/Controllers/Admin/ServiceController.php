<?php

namespace App\Http\Controllers\Admin;

use App\Models\Service;
use App\Models\ServiceCategory;

class ServiceController extends ResourceController
{
    protected function model(): string { return Service::class; }
    protected function labels(): array { return ['Service', 'Services']; }
    protected function key(): string { return 'services'; }

    protected function columns(): array
    {
        return [
            ['key' => 'image', 'label' => 'Image', 'type' => 'image'],
            ['key' => 'title', 'label' => 'Title'],
            ['key' => 'price', 'label' => 'Price'],
            ['key' => 'is_featured', 'label' => 'Featured', 'type' => 'boolean'],
            ['key' => 'is_active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'required' => true, 'col' => 8],
            ['name' => 'slug', 'label' => 'Slug', 'from' => 'title', 'col' => 4, 'help' => 'Leave blank to auto-generate.'],
            ['name' => 'service_category_id', 'label' => 'Category', 'type' => 'select', 'col' => 6,
                'options' => ['' => '— None —'] + ServiceCategory::pluck('name', 'id')->all()],
            ['name' => 'subtitle', 'label' => 'Subtitle', 'col' => 6],
            ['name' => 'excerpt', 'label' => 'Short Description', 'type' => 'textarea'],
            ['name' => 'description', 'label' => 'Full Description', 'type' => 'richtext'],
            ['name' => 'image', 'label' => 'Featured Image', 'type' => 'image', 'col' => 6],
            ['name' => 'icon', 'label' => 'Icon Image (SVG)', 'type' => 'image', 'col' => 6],
            ['name' => 'price', 'label' => 'Price', 'type' => 'number', 'col' => 4, 'default' => 0],
            ['name' => 'price_unit', 'label' => 'Price Unit', 'col' => 4, 'default' => 'per item'],
            ['name' => 'duration', 'label' => 'Duration', 'col' => 4],
            ['name' => 'is_featured', 'label' => 'Featured', 'type' => 'boolean', 'col' => 3],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'boolean', 'col' => 3, 'default' => true],
            ['name' => 'order', 'label' => 'Order', 'type' => 'number', 'col' => 3, 'default' => 0],
            ['name' => 'meta_title', 'label' => 'Meta Title', 'col' => 6],
            ['name' => 'meta_description', 'label' => 'Meta Description', 'type' => 'textarea'],
        ];
    }
}
