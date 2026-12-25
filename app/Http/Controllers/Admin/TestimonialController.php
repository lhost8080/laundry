<?php

namespace App\Http\Controllers\Admin;

use App\Models\Testimonial;

class TestimonialController extends ResourceController
{
    protected function model(): string { return Testimonial::class; }
    protected function labels(): array { return ['Testimonial', 'Testimonials']; }
    protected function key(): string { return 'testimonials'; }

    protected function columns(): array
    {
        return [
            ['key' => 'avatar', 'label' => 'Avatar', 'type' => 'image'],
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'role', 'label' => 'Role'],
            ['key' => 'rating', 'label' => 'Rating'],
            ['key' => 'is_active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'required' => true, 'col' => 6],
            ['name' => 'role', 'label' => 'Role', 'col' => 6],
            ['name' => 'avatar', 'label' => 'Avatar', 'type' => 'image', 'col' => 6],
            ['name' => 'rating', 'label' => 'Rating (1-5)', 'type' => 'number', 'col' => 6, 'default' => 5],
            ['name' => 'content', 'label' => 'Testimonial', 'type' => 'textarea', 'required' => true],
            ['name' => 'order', 'label' => 'Order', 'type' => 'number', 'col' => 6, 'default' => 0],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'boolean', 'col' => 6, 'default' => true],
        ];
    }
}
