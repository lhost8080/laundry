<?php

namespace App\Http\Controllers;

use App\Models\BlogCategory;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::query()->published()->latestFirst()->with('category', 'author');

        if ($category = $request->query('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $category));
        }

        if ($search = $request->query('q')) {
            $query->where(fn ($q) => $q->where('title', 'like', "%$search%")->orWhere('content', 'like', "%$search%"));
        }

        return view('pages.blog', [
            'posts' => $query->paginate(6)->withQueryString(),
            'categories' => BlogCategory::active()->ordered()->withCount('posts')->get(),
            'recentPosts' => Post::published()->latestFirst()->limit(4)->get(),
            'tags' => Tag::limit(12)->get(),
        ]);
    }

    public function show(Post $post)
    {
        abort_unless($post->is_published, 404);

        $post->increment('views');

        return view('pages.blog-details', [
            'post' => $post->load('category', 'author', 'tags', 'comments.replies'),
            'recentPosts' => Post::published()->latestFirst()->where('id', '!=', $post->id)->limit(4)->get(),
            'categories' => BlogCategory::active()->ordered()->withCount('posts')->get(),
            'tags' => Tag::limit(12)->get(),
        ]);
    }

    public function comment(Request $request, Post $post)
    {
        $data = $request->validate([
            'author_name' => ['required', 'string', 'max:120'],
            'author_email' => ['required', 'email', 'max:190'],
            'body' => ['required', 'string', 'max:2000'],
            'parent_id' => ['nullable', 'exists:comments,id'],
        ]);

        $post->comments()->getRelated()->create([
            'post_id' => $post->id,
            'parent_id' => $data['parent_id'] ?? null,
            'user_id' => auth()->id(),
            'author_name' => $data['author_name'],
            'author_email' => $data['author_email'],
            'body' => $data['body'],
            'is_approved' => false,
        ]);

        return back()->with('status', 'Your comment has been submitted and is awaiting moderation.');
    }
}
