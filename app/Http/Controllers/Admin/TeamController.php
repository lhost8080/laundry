<?php

namespace App\Http\Controllers\Admin;

use App\Models\TeamMember;

class TeamController extends ResourceController
{
    protected function model(): string { return TeamMember::class; }
    protected function labels(): array { return ['Team Member', 'Team Members']; }
    protected function key(): string { return 'team'; }
    protected function uploadDir(): string { return 'team'; }

    protected function columns(): array
    {
        return [
            ['key' => 'photo', 'label' => 'Photo', 'type' => 'image'],
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'role', 'label' => 'Role'],
            ['key' => 'is_active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'required' => true, 'col' => 8],
            ['name' => 'slug', 'label' => 'Slug', 'from' => 'name', 'col' => 4],
            ['name' => 'role', 'label' => 'Role / Designation', 'col' => 6],
            ['name' => 'photo', 'label' => 'Photo', 'type' => 'image', 'col' => 6],
            ['name' => 'bio', 'label' => 'Bio', 'type' => 'textarea'],
            ['name' => 'phone', 'label' => 'Phone', 'col' => 6],
            ['name' => 'email', 'label' => 'Email', 'col' => 6],
            ['name' => 'socials', 'label' => 'Social Links', 'type' => 'keyvalue', 'help' => 'e.g. facebook: https://...'],
            ['name' => 'order', 'label' => 'Order', 'type' => 'number', 'col' => 6, 'default' => 0],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'boolean', 'col' => 6, 'default' => true],
        ];
    }
}
