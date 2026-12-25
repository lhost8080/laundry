<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use App\Models\ProductCategory;

class ProductController extends ResourceController
{
    protected function model(): string { return Product::class; }
    protected function labels(): array { return ['Product', 'Products']; }
    protected function key(): string { return 'products'; }
    protected function uploadDir(): string { return 'products'; }

    protected function columns(): array
    {
        return [
            ['key' => 'image', 'label' => 'Image', 'type' => 'image'],
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'price', 'label' => 'Price'],
            ['key' => 'stock', 'label' => 'Stock'],
            ['key' => 'is_active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'required' => true, 'col' => 8],
            ['name' => 'slug', 'label' => 'Slug', 'from' => 'name', 'col' => 4],
            ['name' => 'product_category_id', 'label' => 'Category', 'type' => 'select', 'col' => 6,
                'options' => ['' => '— None —'] + ProductCategory::pluck('name', 'id')->all()],
            ['name' => 'image', 'label' => 'Image', 'type' => 'image', 'col' => 6],
            ['name' => 'short_description', 'label' => 'Short Description', 'type' => 'textarea'],
            ['name' => 'description', 'label' => 'Description', 'type' => 'richtext'],
            ['name' => 'price', 'label' => 'Price', 'type' => 'number', 'col' => 4, 'default' => 0],
            ['name' => 'compare_price', 'label' => 'Compare Price', 'type' => 'number', 'col' => 4],
            ['name' => 'stock', 'label' => 'Stock', 'type' => 'number', 'col' => 4, 'default' => 0],
            ['name' => 'is_featured', 'label' => 'Featured', 'type' => 'boolean', 'col' => 4],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'boolean', 'col' => 4, 'default' => true],
            ['name' => 'order', 'label' => 'Order', 'type' => 'number', 'col' => 4, 'default' => 0],
        ];
    }
}
