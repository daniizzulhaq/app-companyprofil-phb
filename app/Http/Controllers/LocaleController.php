<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LocaleController extends Controller
{
    public function __invoke(Request $request, string $locale): RedirectResponse
    {
        abort_unless(array_key_exists($locale, config('site.locales')), 404);

        $request->session()->put('locale', $locale);

        // Hapus ?lang= lama dari URL sebelumnya agar tidak menimpa pilihan baru.
        $previous = url()->previous();
        $previous = preg_replace('/([?&])lang=[a-z]{2}(&|$)/', '$1', $previous);

        return redirect()->to(rtrim($previous, '?&'));
    }
}
