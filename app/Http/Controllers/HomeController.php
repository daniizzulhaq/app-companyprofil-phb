<?php

namespace App\Http\Controllers;

use App\Models\Advantage;
use App\Models\Faq;
use App\Models\Portfolio;
use App\Models\PricingPlan;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\WorkStep;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $sections = collect(home_sections())->where('visible', true)->pluck('key');
        $needs = fn (string $key) => $sections->contains($key);

        return view('home.index', [
            'sections' => $sections,
            'services' => $needs('services')
                ? Service::active()->ordered()->get()->groupBy('category')
                : collect(),
            'advantages' => $needs('advantages') ? Advantage::active()->ordered()->get() : collect(),
            'workSteps' => $needs('workflow') ? WorkStep::active()->ordered()->get() : collect(),
            'portfolios' => $needs('portfolio') ? Portfolio::active()->ordered()->take(9)->get() : collect(),
            'plans' => $needs('pricing')
                ? PricingPlan::active()->ordered()->with('service:id,category,title_id,title_en,title_zh')->get()
                : collect(),
            'testimonials' => $needs('testimonials') ? Testimonial::active()->ordered()->get() : collect(),
            'faqs' => $needs('faq') ? Faq::active()->ordered()->get() : collect(),
        ]);
    }
}
