<?php

namespace App\Http\Controllers\Admin;

use App\Models\Complaint;

class ComplaintController extends ResourceController
{
    protected function model(): string { return Complaint::class; }
    protected function labels(): array { return ['Complaint', 'Complaints']; }
    protected function key(): string { return 'complaints'; }

    protected function columns(): array
    {
        return [
            ['key' => 'name', 'label' => 'From'],
            ['key' => 'subject', 'label' => 'Subject'],
            ['key' => 'status', 'label' => 'Status', 'type' => 'badge'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Customer Name', 'col' => 6],
            ['name' => 'subject', 'label' => 'Subject', 'required' => true, 'col' => 6],
            ['name' => 'body', 'label' => 'Complaint', 'type' => 'textarea', 'required' => true],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'col' => 6,
                'options' => ['open' => 'Open', 'in_progress' => 'In Progress', 'resolved' => 'Resolved']],
            ['name' => 'resolution', 'label' => 'Resolution', 'type' => 'textarea'],
        ];
    }
}
