<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\GalleryCategory;

class GalleryController extends Controller
{
    public function index()
    {
        return view('pages.gallery', [
            'items' => Gallery::active()->ordered()->get(),
            'categories' => GalleryCategory::active()->ordered()->get(),
        ]);
    }
}
