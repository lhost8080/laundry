<?php

namespace Database\Seeders;

use App\Models\Complaint;
use App\Models\InventoryItem;
use App\Models\Lead;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Supplier;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ShopInventorySeeder extends Seeder
{
    public function run(): void
    {
        // Shop products
        $categories = ['Detergents', 'Laundry Bags', 'Fabric Softeners', 'Accessories'];
        $catModels = [];
        foreach ($categories as $i => $name) {
            $catModels[$name] = ProductCategory::updateOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'order' => $i]);
        }

        $products = [
            ['Premium Laundry Detergent 5L', 'Detergents', 6500, 40, 1],
            ['Fabric Softener 2L', 'Fabric Softeners', 3200, 30, 2],
            ['Reusable Laundry Bag (Large)', 'Laundry Bags', 2500, 100, 3],
            ['Mesh Wash Bag Set', 'Laundry Bags', 1800, 80, 4],
            ['Stain Remover Spray', 'Detergents', 2100, 50, 5],
            ['Wooden Hangers (Pack of 10)', 'Accessories', 4500, 60, 6],
            ['Scented Dryer Sheets', 'Fabric Softeners', 1500, 70, 7],
            ['Collapsible Laundry Basket', 'Accessories', 5200, 25, 8],
        ];
        foreach ($products as $i => [$name, $cat, $price, $stock, $img]) {
            Product::updateOrCreate(['slug' => Str::slug($name)], [
                'product_category_id' => $catModels[$cat]->id,
                'name' => $name,
                'image' => "assets/img/product/product_1_{$img}.jpg",
                'short_description' => 'High-quality laundry essential for a fresh, spotless finish.',
                'description' => '<p>A premium laundry product trusted by X-Laundry professionals. Gentle on fabrics, tough on stains.</p>',
                'price' => $price,
                'stock' => $stock,
                'is_featured' => $i < 4,
                'order' => $i,
            ]);
        }

        // Inventory
        $supplier = Supplier::updateOrCreate(['name' => 'CleanCo Supplies'], [
            'phone' => '+234 803 000 0000', 'email' => 'sales@cleanco.ng', 'address' => 'Ikeja, Lagos',
        ]);
        $stock = [
            ['Industrial Detergent', 'DET-001', 'Chemicals', 'litre', 120, 40, 800],
            ['Fabric Softener Concentrate', 'SOF-002', 'Chemicals', 'litre', 60, 30, 1200],
            ['Laundry Bags', 'BAG-003', 'Packaging', 'pack', 15, 20, 500],
            ['Clothes Hangers', 'HNG-004', 'Accessories', 'pack', 200, 50, 300],
            ['Starch Powder', 'STR-005', 'Chemicals', 'kg', 8, 10, 950],
        ];
        foreach ($stock as [$name, $sku, $cat, $unit, $qty, $reorder, $cost]) {
            InventoryItem::updateOrCreate(['sku' => $sku], [
                'supplier_id' => $supplier->id,
                'name' => $name, 'category' => $cat, 'unit' => $unit,
                'quantity' => $qty, 'reorder_level' => $reorder, 'cost' => $cost,
            ]);
        }

        // CRM
        Lead::updateOrCreate(['email' => 'jane.hotel@example.com'], [
            'name' => 'Jane (Grand Hotel)', 'phone' => '+234 802 111 2222',
            'source' => 'website', 'status' => 'new',
            'notes' => 'Interested in a corporate hotel laundry contract.',
        ]);
        Complaint::updateOrCreate(['subject' => 'Late delivery'], [
            'name' => 'Demo Customer', 'body' => 'My order arrived a day later than scheduled.', 'status' => 'open',
        ]);
    }
}
