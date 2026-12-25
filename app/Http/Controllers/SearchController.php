<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Service;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $services = collect();
        $posts = collect();

        if ($q !== '') {
            $services = Service::active()
                ->where(fn ($query) => $query->where('title', 'like', "%$q%")->orWhere('excerpt', 'like', "%$q%"))
                ->ordered()->limit(12)->get();

            $posts = Post::published()
                ->where(fn ($query) => $query->where('title', 'like', "%$q%")->orWhere('content', 'like', "%$q%"))
                ->latestFirst()->limit(12)->get();
        }

        return view('pages.search', compact('q', 'services', 'posts'));
    }
}
