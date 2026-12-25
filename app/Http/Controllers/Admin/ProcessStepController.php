<?php

namespace App\Http\Controllers\Admin;

use App\Models\ProcessStep;

class ProcessStepController extends ResourceController
{
    protected function model(): string { return ProcessStep::class; }
    protected function labels(): array { return ['Process Step', 'Process Steps']; }
    protected function key(): string { return 'process-steps'; }

    protected function columns(): array
    {
        return [
            ['key' => 'number', 'label' => 'Number'],
            ['key' => 'title', 'label' => 'Title'],
            ['key' => 'order', 'label' => 'Order'],
            ['key' => 'is_active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'number', 'label' => 'Number Label', 'col' => 4, 'help' => 'e.g. "Step - 01"'],
            ['name' => 'title', 'label' => 'Title', 'required' => true, 'col' => 8],
            ['name' => 'text', 'label' => 'Text', 'type' => 'textarea'],
            ['name' => 'icon', 'label' => 'Icon Image', 'type' => 'image', 'col' => 6],
            ['name' => 'order', 'label' => 'Order', 'type' => 'number', 'col' => 3, 'default' => 0],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'boolean', 'col' => 3, 'default' => true],
        ];
    }
}
