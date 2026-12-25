<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\FaqResource;
use App\Http\Resources\PostResource;
use App\Http\Resources\PricingPlanResource;
use App\Http\Resources\ServiceResource;
use App\Http\Resources\SliderResource;
use App\Http\Resources\TeamMemberResource;
use App\Http\Resources\TestimonialResource;
use App\Models\Counter;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Post;
use App\Models\PricingPlan;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Slider;
use App\Models\TeamMember;
use App\Models\Testimonial;

class ContentController extends Controller
{
    /** Aggregated payload to render the mobile home screen in one call. */
    public function home()
    {
        return response()->json([
            'sliders' => SliderResource::collection(Slider::active()->ordered()->get()),
            'featured_services' => ServiceResource::collection(Service::active()->featured()->ordered()->limit(8)->get()),
            'testimonials' => TestimonialResource::collection(Testimonial::active()->ordered()->get()),
            'counters' => Counter::active()->ordered()->get(['label', 'value', 'suffix']),
            'pricing_plans' => PricingPlanResource::collection(PricingPlan::active()->ordered()->limit(3)->get()),
            'latest_posts' => PostResource::collection(Post::published()->latestFirst()->limit(4)->get()),
        ]);
    }

    public function services()
    {
        return ServiceResource::collection(Service::active()->with('category')->ordered()->paginate(20));
    }

    public function service(Service $service)
    {
        abort_unless($service->is_active, 404);

        return new ServiceResource($service->load('category'));
    }

    public function posts()
    {
        return PostResource::collection(Post::published()->latestFirst()->with('category', 'author')->paginate(10));
    }

    public function post(Post $post)
    {
        abort_unless($post->is_published, 404);

        return new PostResource($post->load('category', 'author', 'tags'));
    }

    public function pricing()
    {
        return PricingPlanResource::collection(PricingPlan::active()->ordered()->get());
    }

    public function team()
    {
        return TeamMemberResource::collection(TeamMember::active()->ordered()->get());
    }

    public function faqs()
    {
        return FaqResource::collection(Faq::active()->ordered()->get());
    }

    public function page(Page $page)
    {
        abort_unless($page->is_active, 404);

        return response()->json(['data' => [
            'title' => $page->title,
            'slug' => $page->slug,
            'content' => $page->content,
        ]]);
    }

    /** Public site settings needed by the mobile app (branding, contact, currency). */
    public function settings()
    {
        $keys = [
            'site_name', 'site_tagline', 'logo', 'currency', 'currency_symbol',
            'contact_phone', 'contact_email', 'contact_address', 'whatsapp_number',
            'opening_hours', 'social_facebook', 'social_instagram', 'social_twitter',
        ];

        $all = Setting::all_cached();
        $out = [];
        foreach ($keys as $k) {
            $out[$k] = $k === 'logo' ? media($all[$k] ?? null) : ($all[$k] ?? null);
        }

        return response()->json(['data' => $out]);
    }
}
