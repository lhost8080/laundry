<?php

namespace App\Http\Controllers\Admin;

use App\Models\ServiceCategory;

class ServiceCategoryController extends ResourceController
{
    protected function model(): string { return ServiceCategory::class; }
    protected function labels(): array { return ['Service Category', 'Service Categories']; }
    protected function key(): string { return 'service-categories'; }

    protected function columns(): array
    {
        return [
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'slug', 'label' => 'Slug'],
            ['key' => 'order', 'label' => 'Order'],
            ['key' => 'is_active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'required' => true, 'col' => 8],
            ['name' => 'slug', 'label' => 'Slug', 'from' => 'name', 'col' => 4],
            ['name' => 'icon', 'label' => 'Icon (Font Awesome class or image path)', 'col' => 6],
            ['name' => 'image', 'label' => 'Image', 'type' => 'image', 'col' => 6],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
            ['name' => 'order', 'label' => 'Order', 'type' => 'number', 'col' => 6, 'default' => 0],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'boolean', 'col' => 6, 'default' => true],
        ];
    }
}
