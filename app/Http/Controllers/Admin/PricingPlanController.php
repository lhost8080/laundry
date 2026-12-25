<?php

namespace App\Http\Controllers\Admin;

use App\Models\PricingPlan;

class PricingPlanController extends ResourceController
{
    protected function model(): string { return PricingPlan::class; }
    protected function labels(): array { return ['Pricing Plan', 'Pricing Plans']; }
    protected function key(): string { return 'pricing-plans'; }

    protected function columns(): array
    {
        return [
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'price', 'label' => 'Price'],
            ['key' => 'period', 'label' => 'Period'],
            ['key' => 'is_featured', 'label' => 'Featured', 'type' => 'boolean'],
            ['key' => 'is_active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'required' => true, 'col' => 8],
            ['name' => 'slug', 'label' => 'Slug', 'from' => 'name', 'col' => 4],
            ['name' => 'price', 'label' => 'Price', 'type' => 'number', 'col' => 4, 'default' => 0],
            ['name' => 'period', 'label' => 'Period', 'col' => 4, 'default' => 'per month'],
            ['name' => 'description', 'label' => 'Subtitle / Description', 'col' => 4],
            ['name' => 'features', 'label' => 'Features', 'type' => 'list'],
            ['name' => 'btn_text', 'label' => 'Button Text', 'col' => 6, 'default' => 'Choose Packages'],
            ['name' => 'btn_url', 'label' => 'Button URL', 'col' => 6],
            ['name' => 'is_featured', 'label' => 'Featured (highlighted)', 'type' => 'boolean', 'col' => 3],
            ['name' => 'is_subscription', 'label' => 'Recurring subscription', 'type' => 'boolean', 'col' => 3],
            ['name' => 'interval_days', 'label' => 'Renewal (days)', 'type' => 'number', 'col' => 3, 'default' => 30],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'boolean', 'col' => 3, 'default' => true],
            ['name' => 'order', 'label' => 'Order', 'type' => 'number', 'col' => 4, 'default' => 0],
        ];
    }
}
