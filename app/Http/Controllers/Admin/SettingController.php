<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingRequest;
use App\Models\Setting;
use App\Services\ImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit');
    }

    public function update(SettingRequest $request, ImageService $images): RedirectResponse
    {
        $data = $request->safe()->except(['logo', 'favicon', 'remove_logo', 'remove_favicon']);

        if ($request->hasFile('logo')) {
            $data['logo'] = $images->replace($request->file('logo'), setting('logo'), 'settings', 600);
        } elseif ($request->boolean('remove_logo')) {
            $images->delete(setting('logo'));
            $data['logo'] = null;
        }

        if ($request->hasFile('favicon')) {
            $images->delete(setting('favicon'));
            $data['favicon'] = $images->storeRaw($request->file('favicon'), 'settings');
        } elseif ($request->boolean('remove_favicon')) {
            $images->delete(setting('favicon'));
            $data['favicon'] = null;
        }

        Setting::setMany($data);

        return back()->with('success', 'Pengaturan umum berhasil disimpan.');
    }
}
