<?php

namespace App\Http\Controllers;

use App\Models\Faq;

class FaqController extends Controller
{
    public function index()
    {
        return view('pages.faq', [
            'faqs' => Faq::active()->ordered()->get()->groupBy('category'),
        ]);
    }
}
