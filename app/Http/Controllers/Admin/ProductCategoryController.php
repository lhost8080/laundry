<?php

namespace App\Http\Controllers\Admin;

use App\Models\ProductCategory;

class ProductCategoryController extends ResourceController
{
    protected function model(): string { return ProductCategory::class; }
    protected function labels(): array { return ['Product Category', 'Product Categories']; }
    protected function key(): string { return 'product-categories'; }

    protected function columns(): array
    {
        return [
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'slug', 'label' => 'Slug'],
            ['key' => 'is_active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'required' => true, 'col' => 8],
            ['name' => 'slug', 'label' => 'Slug', 'from' => 'name', 'col' => 4],
            ['name' => 'order', 'label' => 'Order', 'type' => 'number', 'col' => 6, 'default' => 0],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'boolean', 'col' => 6, 'default' => true],
        ];
    }
}
