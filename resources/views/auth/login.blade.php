<x-guest-layout>
    <h1 class="font-heading text-2xl font-bold">Masuk ke Admin</h1>
    <p class="mt-2 text-sm text-muted">Silakan login dengan akun administrator.</p>

    @if (session('status'))
        <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-700">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
        @csrf
        <div>
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="form-input @error('email') !border-red-400 @enderror">
            @error('email')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div x-data="{ show: false }">
            <div class="mb-1.5 flex items-center justify-between">
                <label for="password" class="form-label !mb-0">Password</label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-xs font-medium text-secondary hover:underline">Lupa password?</a>
                @endif
            </div>
            <div class="relative">
                <input id="password" :type="show ? 'text' : 'password'" type="password" name="password" required autocomplete="current-password" class="form-input pr-12 @error('password') !border-red-400 @enderror">
                <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-slate-400 hover:text-slate-600" :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'">
                    <x-icon name="eye" class="h-5 w-5" x-show="!show" /><x-icon name="eye-slash" class="h-5 w-5" x-show="show" x-cloak />
                </button>
            </div>
            @error('password')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <label class="flex items-center gap-2 text-sm text-muted">
            <input type="checkbox" name="remember" class="rounded border-slate-300 text-primary focus:ring-primary"> Ingat saya
        </label>
        <button type="submit" class="btn-secondary w-full py-3.5">Masuk</button>
    </form>

    <a href="{{ route('home') }}" class="mt-8 inline-flex items-center gap-2 text-sm text-muted hover:text-secondary"><x-icon name="arrow-left" class="h-4 w-4" /> Kembali ke website</a>
</x-guest-layout>
