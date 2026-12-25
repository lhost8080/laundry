<?php

namespace App\Http\Controllers\Admin;

use App\Models\Feature;

class FeatureController extends ResourceController
{
    protected function model(): string { return Feature::class; }
    protected function labels(): array { return ['Feature', 'Features']; }
    protected function key(): string { return 'features'; }

    protected function columns(): array
    {
        return [
            ['key' => 'title', 'label' => 'Title'],
            ['key' => 'section', 'label' => 'Section', 'type' => 'badge'],
            ['key' => 'order', 'label' => 'Order'],
            ['key' => 'is_active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'section', 'label' => 'Section', 'type' => 'select', 'col' => 4,
                'options' => ['why_choose' => 'Why Choose Us', 'feature_box' => 'Feature Box', 'contact_info' => 'Contact Info']],
            ['name' => 'title', 'label' => 'Title', 'required' => true, 'col' => 8],
            ['name' => 'text', 'label' => 'Text', 'type' => 'textarea'],
            ['name' => 'icon', 'label' => 'Icon Image', 'type' => 'image', 'col' => 6],
            ['name' => 'image', 'label' => 'Image', 'type' => 'image', 'col' => 6],
            ['name' => 'link', 'label' => 'Link', 'col' => 6],
            ['name' => 'order', 'label' => 'Order', 'type' => 'number', 'col' => 3, 'default' => 0],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'boolean', 'col' => 3, 'default' => true],
        ];
    }
}
