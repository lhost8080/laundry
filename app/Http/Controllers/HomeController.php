<?php

namespace App\Http\Controllers;

use App\Models\Counter;
use App\Models\Faq;
use App\Models\Feature;
use App\Models\Partner;
use App\Models\Post;
use App\Models\PricingPlan;
use App\Models\ProcessStep;
use App\Models\Service;
use App\Models\Slider;
use App\Models\TeamMember;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Render the dynamic homepage. Every section is pulled from the CMS so
     * the whole page is editable, while visually mirroring the Laun template.
     */
    public function index()
    {
        return view('home.index', $this->homeData());
    }

    /**
     * Alternate homepage layouts shipped with the template
     * (dry-cleaning, laundry-dry-services). Falls back to the default.
     */
    public function variant(string $variant)
    {
        $variants = array_keys(config('xlaundry.homepages', []));

        if (! in_array($variant, $variants, true) || ! view()->exists("home.$variant")) {
            return redirect()->route('home');
        }

        return view("home.$variant", $this->homeData());
    }

    protected function homeData(): array
    {
        return [
            'sliders' => Slider::active()->ordered()->get(),
            'featuredServices' => Service::active()->featured()->ordered()->limit(8)->get(),
            'services' => Service::active()->ordered()->limit(8)->get(),
            'whyChoose' => Feature::section('why_choose')->active()->ordered()->get(),
            'featureBoxes' => Feature::section('feature_box')->active()->ordered()->get(),
            'contactInfo' => Feature::section('contact_info')->active()->ordered()->get(),
            'processSteps' => ProcessStep::active()->ordered()->get(),
            'team' => TeamMember::active()->ordered()->limit(8)->get(),
            'faqs' => Faq::active()->ordered()->limit(6)->get(),
            'counters' => Counter::active()->ordered()->get(),
            'testimonials' => $this->testimonials(),
            'pricingPlans' => PricingPlan::active()->ordered()->limit(3)->get(),
            'partners' => Partner::active()->ordered()->get(),
            'posts' => Post::published()->latestFirst()->limit(3)->get(),
        ];
    }

    /**
     * Curated testimonials plus real approved customer reviews, shaped to the
     * same accessors the testimonial slider expects.
     */
    protected function testimonials()
    {
        $curated = Testimonial::active()->ordered()->get();

        $fromReviews = \App\Models\Review::approved()->latest()->limit(6)->get()->map(fn ($r) => (object) [
            'avatar' => null,
            'rating' => $r->rating,
            'content' => $r->body,
            'name' => $r->author_name ?: 'Verified Customer',
            'role' => 'Verified Customer',
        ]);

        return $curated->concat($fromReviews);
    }
}
