<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AppearanceRequest;
use App\Models\Setting;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AppearanceController extends Controller
{
    public function edit(): View
    {
        $labels = config('site.sections');

        return view('admin.appearance.edit', [
            'sections' => collect(home_sections())
                ->map(fn ($s) => [...$s, 'label' => $labels[$s['key']] ?? $s['key']])
                ->values(),
            'stats' => setting_json('hero_stats'),
            'fonts' => array_keys(config('site.fonts')),
        ]);
    }

    public function update(AppearanceRequest $request, ImageService $images): RedirectResponse
    {
        $data = $request->safe()->except(['hero_image', 'reset_hero_image']);
        $data['color_primary'] = strtoupper($data['color_primary']);
        $data['color_secondary'] = strtoupper($data['color_secondary']);

        if ($request->hasFile('hero_image')) {
            $data['hero_image'] = $images->replace($request->file('hero_image'), setting('hero_image'), 'settings', 1400);
        } elseif ($request->boolean('reset_hero_image')) {
            $images->delete(setting('hero_image'));
            $data['hero_image'] = 'images/hero.svg';
        }

        Setting::setMany($data);

        return back()->with('success', 'Pengaturan tampilan berhasil disimpan.');
    }
}
