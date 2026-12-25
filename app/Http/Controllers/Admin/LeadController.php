<?php

namespace App\Http\Controllers\Admin;

use App\Models\Lead;
use App\Models\User;

class LeadController extends ResourceController
{
    protected function model(): string { return Lead::class; }
    protected function labels(): array { return ['Lead', 'Leads']; }
    protected function key(): string { return 'leads'; }

    protected function columns(): array
    {
        return [
            ['key' => 'name', 'label' => 'Name'],
            ['key' => 'phone', 'label' => 'Phone'],
            ['key' => 'source', 'label' => 'Source'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'required' => true, 'col' => 6],
            ['name' => 'phone', 'label' => 'Phone', 'col' => 6],
            ['name' => 'email', 'label' => 'Email', 'col' => 6],
            ['name' => 'source', 'label' => 'Source', 'col' => 3, 'default' => 'website'],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'col' => 3,
                'options' => ['new' => 'New', 'contacted' => 'Contacted', 'converted' => 'Converted', 'lost' => 'Lost']],
            ['name' => 'assigned_to', 'label' => 'Assigned To', 'type' => 'select', 'col' => 6,
                'options' => ['' => '— None —'] + User::whereIn('role', User::STAFF_ROLES)->pluck('name', 'id')->all()],
            ['name' => 'notes', 'label' => 'Notes', 'type' => 'textarea'],
        ];
    }
}
