<?php

namespace App\Http\Controllers\Admin;

use App\Models\Slider;

class SliderController extends ResourceController
{
    protected function model(): string { return Slider::class; }
    protected function labels(): array { return ['Hero Slide', 'Hero Slides']; }
    protected function key(): string { return 'sliders'; }

    protected function columns(): array
    {
        return [
            ['key' => 'image', 'label' => 'Image', 'type' => 'image'],
            ['key' => 'title', 'label' => 'Title'],
            ['key' => 'subtitle', 'label' => 'Subtitle'],
            ['key' => 'order', 'label' => 'Order'],
            ['key' => 'is_active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'subtitle', 'label' => 'Subtitle', 'col' => 6],
            ['name' => 'title', 'label' => 'Title', 'required' => true, 'col' => 6],
            ['name' => 'text', 'label' => 'Text', 'type' => 'textarea'],
            ['name' => 'image', 'label' => 'Background Image', 'type' => 'image'],
            ['name' => 'btn_text', 'label' => 'Button Text', 'col' => 6],
            ['name' => 'btn_url', 'label' => 'Button URL', 'col' => 6],
            ['name' => 'order', 'label' => 'Order', 'type' => 'number', 'col' => 6, 'default' => 0],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'boolean', 'col' => 6, 'default' => true],
        ];
    }
}
