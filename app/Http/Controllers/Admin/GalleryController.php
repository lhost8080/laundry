<?php

namespace App\Http\Controllers\Admin;

use App\Models\Gallery;
use App\Models\GalleryCategory;

class GalleryController extends ResourceController
{
    protected function model(): string { return Gallery::class; }
    protected function labels(): array { return ['Gallery Item', 'Gallery']; }
    protected function key(): string { return 'galleries'; }
    protected function uploadDir(): string { return 'gallery'; }

    protected function columns(): array
    {
        return [
            ['key' => 'image', 'label' => 'Image', 'type' => 'image'],
            ['key' => 'title', 'label' => 'Title'],
            ['key' => 'type', 'label' => 'Type', 'type' => 'badge'],
            ['key' => 'is_active', 'label' => 'Active', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'col' => 8],
            ['name' => 'gallery_category_id', 'label' => 'Category', 'type' => 'select', 'col' => 4,
                'options' => ['' => '— None —'] + GalleryCategory::pluck('name', 'id')->all()],
            ['name' => 'type', 'label' => 'Type', 'type' => 'select', 'col' => 4,
                'options' => ['photo' => 'Photo', 'video' => 'Video', 'before_after' => 'Before / After']],
            ['name' => 'image', 'label' => 'Image', 'type' => 'image', 'col' => 4],
            ['name' => 'video_url', 'label' => 'Video URL', 'col' => 4],
            ['name' => 'before_image', 'label' => 'Before Image', 'type' => 'image', 'col' => 6],
            ['name' => 'after_image', 'label' => 'After Image', 'type' => 'image', 'col' => 6],
            ['name' => 'order', 'label' => 'Order', 'type' => 'number', 'col' => 6, 'default' => 0],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'boolean', 'col' => 6, 'default' => true],
        ];
    }
}
