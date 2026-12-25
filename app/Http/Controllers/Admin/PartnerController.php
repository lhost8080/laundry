<?php

namespace App\Http\Controllers\Admin;

use App\Models\Partner;

class PartnerController extends ResourceController
{
    protected function model(): string { return Partner::class; }
    protected function labels(): array { return ['Partner', 'Partners']; }
    protected function key(): string { return 'partners'; }

    protected function columns(): array
    {
        return [
            ['key' => 'logo', 'label' => 'Logo', 'type' => 'image'],
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'order', 'label' => 'Order'],
            ['key' => 'is_active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'col' => 6],
            ['name' => 'url', 'label' => 'Website URL', 'col' => 6],
            ['name' => 'logo', 'label' => 'Logo', 'type' => 'image'],
            ['name' => 'order', 'label' => 'Order', 'type' => 'number', 'col' => 6, 'default' => 0],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'boolean', 'col' => 6, 'default' => true],
        ];
    }
}
