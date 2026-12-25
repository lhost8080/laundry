<?php

namespace App\Http\Controllers\Admin;

use App\Models\Counter;

class CounterController extends ResourceController
{
    protected function model(): string { return Counter::class; }
    protected function labels(): array { return ['Counter', 'Counters']; }
    protected function key(): string { return 'counters'; }

    protected function columns(): array
    {
        return [
            ['key' => 'label', 'label' => 'Label'],
            ['key' => 'value', 'label' => 'Value'],
            ['key' => 'suffix', 'label' => 'Suffix'],
            ['key' => 'is_active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'label', 'label' => 'Label', 'required' => true, 'col' => 6],
            ['name' => 'value', 'label' => 'Value', 'col' => 3, 'default' => '0'],
            ['name' => 'suffix', 'label' => 'Suffix', 'col' => 3, 'help' => 'e.g. +, k+, M+'],
            ['name' => 'icon', 'label' => 'Icon Image', 'type' => 'image', 'col' => 6],
            ['name' => 'order', 'label' => 'Order', 'type' => 'number', 'col' => 3, 'default' => 0],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'boolean', 'col' => 3, 'default' => true],
        ];
    }
}
