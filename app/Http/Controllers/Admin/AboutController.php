<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AboutRequest;
use App\Models\Setting;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function edit(): View
    {
        return view('admin.about.edit');
    }

    public function update(AboutRequest $request, ImageService $images): RedirectResponse
    {
        $data = $request->safe()->except(['about_image', 'remove_about_image']);

        if ($request->hasFile('about_image')) {
            $data['about_image'] = $images->replace($request->file('about_image'), setting('about_image'), 'about');
        } elseif ($request->boolean('remove_about_image')) {
            $images->delete(setting('about_image'));
            $data['about_image'] = null;
        }

        Setting::setMany($data);

        return back()->with('success', 'Konten Tentang Kami berhasil disimpan.');
    }
}
