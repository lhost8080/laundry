<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\PricingPlan;

class PricingController extends Controller
{
    public function index()
    {
        return view('pages.pricing', [
            'pricingPlans' => PricingPlan::active()->ordered()->get(),
            'faqs' => Faq::active()->ordered()->limit(6)->get(),
        ]);
    }
}
