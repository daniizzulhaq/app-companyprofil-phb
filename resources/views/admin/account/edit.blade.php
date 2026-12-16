@extends('layouts.admin')
@section('title', 'Akun')

@section('content')
    <div class="grid max-w-5xl gap-6 lg:grid-cols-2">
        <form method="POST" action="{{ route('admin.account.profile') }}">
            @csrf @method('PUT')
            <x-admin.card title="Profil" description="Nama & email untuk login.">
                <x-admin.input name="name" label="Nama" :value="$user->name" required maxlength="100" />
                <x-admin.input name="email" type="email" label="Email" :value="$user->email" required maxlength="150" />
                <div class="flex justify-end"><button type="submit" class="btn-primary !py-2.5">Simpan Profil</button></div>
            </x-admin.card>
        </form>

        <form method="POST" action="{{ route('admin.account.password') }}">
            @csrf @method('PUT')
            <x-admin.card title="Ganti Password" description="Minimal 8 karakter, berisi huruf dan angka.">
                @foreach (['current_password' => 'Password saat ini', 'password' => 'Password baru', 'password_confirmation' => 'Ulangi password baru'] as $field => $label)
                    <div>
                        <label for="{{ $field }}" class="admin-label">{{ $label }}</label>
                        <input type="password" id="{{ $field }}" name="{{ $field }}" autocomplete="{{ $field === 'current_password' ? 'current-password' : 'new-password' }}"
                               @class(['admin-input', '!border-red-300' => $errors->updatePassword->has($field)])>
                        @foreach ($errors->updatePassword->get($field) as $message)<p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>@endforeach
                    </div>
                @endforeach
                <div class="flex justify-end"><button type="submit" class="btn-primary !py-2.5">Ganti Password</button></div>
            </x-admin.card>
        </form>
    </div>
@endsection
