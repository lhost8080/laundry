<?php

namespace App\Http\Controllers\Admin;

use App\Models\BlogCategory;
use App\Models\Post;
use App\Models\User;

class PostController extends ResourceController
{
    protected function model(): string { return Post::class; }
    protected function labels(): array { return ['Post', 'Blog Posts']; }
    protected function key(): string { return 'posts'; }
    protected function uploadDir(): string { return 'blog'; }

    protected function columns(): array
    {
        return [
            ['key' => 'image', 'label' => 'Image', 'type' => 'image'],
            ['key' => 'title', 'label' => 'Title'],
            ['key' => 'is_featured', 'label' => 'Featured', 'type' => 'boolean'],
            ['key' => 'is_published', 'label' => 'Published', 'type' => 'boolean'],
        ];
    }

    protected function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'required' => true, 'col' => 8],
            ['name' => 'slug', 'label' => 'Slug', 'from' => 'title', 'col' => 4],
            ['name' => 'blog_category_id', 'label' => 'Category', 'type' => 'select', 'col' => 6,
                'options' => ['' => '— None —'] + BlogCategory::pluck('name', 'id')->all()],
            ['name' => 'author_id', 'label' => 'Author', 'type' => 'select', 'col' => 6,
                'options' => ['' => '— None —'] + User::whereIn('role', User::STAFF_ROLES)->pluck('name', 'id')->all()],
            ['name' => 'image', 'label' => 'Featured Image', 'type' => 'image'],
            ['name' => 'excerpt', 'label' => 'Excerpt', 'type' => 'textarea'],
            ['name' => 'content', 'label' => 'Content', 'type' => 'richtext', 'rows' => 12],
            ['name' => 'published_at', 'label' => 'Publish Date', 'type' => 'date', 'col' => 4],
            ['name' => 'is_published', 'label' => 'Published', 'type' => 'boolean', 'col' => 4, 'default' => true],
            ['name' => 'is_featured', 'label' => 'Featured', 'type' => 'boolean', 'col' => 4],
            ['name' => 'meta_title', 'label' => 'Meta Title', 'col' => 6],
            ['name' => 'meta_description', 'label' => 'Meta Description', 'type' => 'textarea'],
        ];
    }
}
