<?php

namespace App\Http\Controllers\Admin;

use App\Models\Page;

class PageController extends ResourceController
{
    protected function model(): string { return Page::class; }
    protected function labels(): array { return ['Page', 'Pages']; }
    protected function key(): string { return 'pages'; }

    protected function columns(): array
    {
        return [
            ['key' => 'title', 'label' => 'Title'],
            ['key' => 'slug', 'label' => 'Slug'],
            ['key' => 'is_active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'required' => true, 'col' => 8],
            ['name' => 'slug', 'label' => 'Slug', 'from' => 'title', 'col' => 4],
            ['name' => 'content', 'label' => 'Content', 'type' => 'richtext', 'rows' => 14],
            ['name' => 'meta_title', 'label' => 'Meta Title', 'col' => 6],
            ['name' => 'meta_description', 'label' => 'Meta Description', 'type' => 'textarea'],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'boolean', 'col' => 6, 'default' => true],
        ];
    }
}
