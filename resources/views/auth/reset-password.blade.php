<x-guest-layout>
    <h1 class="font-heading text-2xl font-bold">Buat Password Baru</h1>

    <form method="POST" action="{{ route('password.store') }}" class="mt-8 space-y-5">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">
        <div>
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autocomplete="username" class="form-input">
            @error('email')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password" class="form-label">Password baru</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" class="form-input">
            @error('password')<p class="form-error">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password_confirmation" class="form-label">Ulangi password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="form-input">
        </div>
        <button type="submit" class="btn-secondary w-full py-3.5">Simpan Password</button>
    </form>
</x-guest-layout>
