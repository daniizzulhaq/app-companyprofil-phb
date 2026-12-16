<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Models\Message;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;

class ContactController extends Controller
{
    public function store(ContactRequest $request): RedirectResponse
    {
        $redirect = redirect()->to(route('home').'#contact')
            ->with('contact_success', __('site.contact.success'));

        // Anti-spam: honeypot terisi atau form dikirim terlalu cepat (< 3 detik) = bot.
        // Bot tetap melihat "sukses" agar tidak mencoba cara lain.
        if ($request->filled('website') || $this->submittedTooFast($request->input('_ts'))) {
            return $redirect;
        }

        Message::create([
            ...$request->safe()->only(['name', 'email', 'phone', 'subject', 'message']),
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 250, ''),
        ]);

        return $redirect;
    }

    private function submittedTooFast(?string $token): bool
    {
        if (! $token) {
            return true;
        }

        try {
            return (now()->timestamp - (int) Crypt::decryptString($token)) < 3;
        } catch (DecryptException) {
            return true;
        }
    }
}
