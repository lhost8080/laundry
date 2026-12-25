<?php

namespace App\Http\Controllers;

use App\Models\Counter;
use App\Models\Feature;
use App\Models\Page;
use App\Models\ProcessStep;
use App\Models\TeamMember;
use App\Models\Testimonial;

class PageController extends Controller
{
    public function about()
    {
        return view('pages.about', [
            'whyChoose' => Feature::section('why_choose')->active()->ordered()->get(),
            'processSteps' => ProcessStep::active()->ordered()->get(),
            'counters' => Counter::active()->ordered()->get(),
            'team' => TeamMember::active()->ordered()->limit(8)->get(),
            'testimonials' => Testimonial::active()->ordered()->get(),
        ]);
    }

    /** Generic CMS page (privacy, terms, careers, custom). */
    public function show(Page $page)
    {
        abort_unless($page->is_active, 404);

        return view('pages.show', compact('page'));
    }
}
