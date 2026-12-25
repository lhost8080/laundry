<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCategory;

class ServiceController extends Controller
{
    public function index()
    {
        return view('pages.services', [
            'services' => Service::active()->ordered()->paginate(9),
            'categories' => ServiceCategory::active()->ordered()->get(),
        ]);
    }

    public function show(Service $service)
    {
        abort_unless($service->is_active, 404);

        return view('pages.service-details', [
            'service' => $service,
            'related' => Service::active()->where('id', '!=', $service->id)
                ->where('service_category_id', $service->service_category_id)
                ->ordered()->limit(3)->get(),
            'categories' => ServiceCategory::active()->ordered()->get(),
            'reviews' => \App\Models\Review::approved()->where('service_id', $service->id)->latest()->limit(6)->get(),
        ]);
    }
}
