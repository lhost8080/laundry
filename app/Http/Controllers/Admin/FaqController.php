<?php

namespace App\Http\Controllers\Admin;

use App\Models\Faq;

class FaqController extends ResourceController
{
    protected function model(): string { return Faq::class; }
    protected function labels(): array { return ['FAQ', 'FAQs']; }
    protected function key(): string { return 'faqs'; }

    protected function columns(): array
    {
        return [
            ['key' => 'question', 'label' => 'Question'],
            ['key' => 'category', 'label' => 'Category', 'type' => 'badge'],
            ['key' => 'order', 'label' => 'Order'],
            ['key' => 'is_active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'question', 'label' => 'Question', 'required' => true, 'col' => 8],
            ['name' => 'category', 'label' => 'Category', 'col' => 4, 'default' => 'General'],
            ['name' => 'answer', 'label' => 'Answer', 'type' => 'textarea', 'required' => true, 'rows' => 5],
            ['name' => 'order', 'label' => 'Order', 'type' => 'number', 'col' => 6, 'default' => 0],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'boolean', 'col' => 6, 'default' => true],
        ];
    }
}
