<?php

namespace App\Http\Controllers\Admin;

use App\Models\Branch;
use App\Models\DeliveryZone;

class DeliveryZoneController extends ResourceController
{
    protected function model(): string { return DeliveryZone::class; }
    protected function labels(): array { return ['Delivery Zone', 'Delivery Zones']; }
    protected function key(): string { return 'delivery-zones'; }

    protected function columns(): array
    {
        return [
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'pickup_fee', 'label' => 'Pickup Fee'],
            ['key' => 'delivery_fee', 'label' => 'Delivery Fee'],
            ['key' => 'same_day', 'label' => 'Same Day', 'type' => 'boolean'],
            ['key' => 'is_active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'required' => true, 'col' => 8],
            ['name' => 'branch_id', 'label' => 'Branch', 'type' => 'select', 'col' => 4,
                'options' => ['' => '— Any —'] + Branch::pluck('name', 'id')->all()],
            ['name' => 'areas', 'label' => 'Covered Areas', 'type' => 'list', 'help' => 'One area/LGA per line.'],
            ['name' => 'pickup_fee', 'label' => 'Pickup Fee', 'type' => 'number', 'col' => 4, 'default' => 0],
            ['name' => 'delivery_fee', 'label' => 'Delivery Fee', 'type' => 'number', 'col' => 4, 'default' => 0],
            ['name' => 'same_day', 'label' => 'Same-day available', 'type' => 'boolean', 'col' => 4],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'boolean', 'col' => 6, 'default' => true],
        ];
    }
}
