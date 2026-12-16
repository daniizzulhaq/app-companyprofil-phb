<x-guest-layout>
    <h1 class="font-heading text-2xl font-bold">Lupa Password</h1>
    <p class="mt-2 text-sm text-muted">Masukkan email admin. Kami akan mengirim link untuk membuat password baru (memerlukan konfigurasi email/SMTP di .env).</p>

    @if (session('status'))
        <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-700">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="mt-8 space-y-5">
        @csrf
        <div>
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="form-input">
            @error('email')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <button type="submit" class="btn-secondary w-full py-3.5">Kirim Link Reset</button>
    </form>
    <a href="{{ route('login') }}" class="mt-8 inline-flex items-center gap-2 text-sm text-muted hover:text-secondary"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke login</a>
</x-guest-layout>
