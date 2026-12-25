<?php

namespace App\Http\Controllers\Admin;

use App\Models\Branch;
use App\Models\User;

class BranchController extends ResourceController
{
    protected function model(): string { return Branch::class; }
    protected function labels(): array { return ['Branch', 'Branches']; }
    protected function key(): string { return 'branches'; }

    protected function columns(): array
    {
        return [
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'code', 'label' => 'Code'],
            ['key' => 'city', 'label' => 'City'],
            ['key' => 'phone', 'label' => 'Phone'],
            ['key' => 'is_active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'required' => true, 'col' => 8],
            ['name' => 'code', 'label' => 'Code', 'required' => true, 'col' => 4],
            ['name' => 'phone', 'label' => 'Phone', 'col' => 6],
            ['name' => 'email', 'label' => 'Email', 'col' => 6],
            ['name' => 'address', 'label' => 'Address'],
            ['name' => 'city', 'label' => 'City', 'col' => 4],
            ['name' => 'state', 'label' => 'State', 'col' => 4],
            ['name' => 'manager_id', 'label' => 'Manager', 'type' => 'select', 'col' => 4,
                'options' => ['' => '— None —'] + User::whereIn('role', ['branch_manager', 'admin', 'super_admin'])->pluck('name', 'id')->all()],
            ['name' => 'order', 'label' => 'Order', 'type' => 'number', 'col' => 6, 'default' => 0],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'boolean', 'col' => 6, 'default' => true],
        ];
    }
}
