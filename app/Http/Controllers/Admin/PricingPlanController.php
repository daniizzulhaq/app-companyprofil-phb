<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PricingPlanRequest;
use App\Models\PricingPlan;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PricingPlanController extends Controller
{
    public function index(Request $request): View
    {
        $plans = PricingPlan::query()
            ->with('service:id,category,title_id')
            ->search($request->query('q'), ['name'])
            ->ordered()
            ->paginate(15)
            ->withQueryString();

        return view('admin.pricing-plans.index', compact('plans'));
    }

    public function create(): View
    {
        return $this->form(new PricingPlan(['is_active' => true, 'price' => 0, 'sort_order' => PricingPlan::max('sort_order') + 1]));
    }

    public function store(PricingPlanRequest $request): RedirectResponse
    {
        PricingPlan::create($request->validated());

        return to_route('admin.pricing-plans.index')->with('success', 'Paket harga berhasil ditambahkan.');
    }

    public function edit(PricingPlan $pricingPlan): View
    {
        return $this->form($pricingPlan);
    }

    public function update(PricingPlanRequest $request, PricingPlan $pricingPlan): RedirectResponse
    {
        $pricingPlan->update($request->validated());

        return to_route('admin.pricing-plans.index')->with('success', 'Paket harga berhasil diperbarui.');
    }

    public function destroy(PricingPlan $pricingPlan): RedirectResponse
    {
        $pricingPlan->delete();

        return back()->with('success', 'Paket harga berhasil dihapus.');
    }

    private function form(PricingPlan $plan): View
    {
        return view('admin.pricing-plans.form', [
            'plan' => $plan,
            'services' => Service::ordered()->get(['id', 'category', 'title_id']),
        ]);
    }
}
