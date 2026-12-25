<?php

namespace App\Http\Controllers\Admin;

use App\Models\Supplier;

class SupplierController extends ResourceController
{
    protected function model(): string { return Supplier::class; }
    protected function labels(): array { return ['Supplier', 'Suppliers']; }
    protected function key(): string { return 'suppliers'; }

    protected function columns(): array
    {
        return [
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'phone', 'label' => 'Phone'],
            ['key' => 'email', 'label' => 'Email'],
            ['key' => 'is_active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'required' => true, 'col' => 6],
            ['name' => 'phone', 'label' => 'Phone', 'col' => 6],
            ['name' => 'email', 'label' => 'Email', 'col' => 6],
            ['name' => 'address', 'label' => 'Address', 'col' => 6],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'boolean', 'col' => 6, 'default' => true],
        ];
    }
}
