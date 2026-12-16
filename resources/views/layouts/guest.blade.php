<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>Login Admin — {{ setting('company_name', config('app.name')) }}</title>
    <link rel="icon" href="{{ favicon_url() }}">
    @include('partials.theme')
    @vite(['resources/css/app.css', 'resources/js/admin.js'])
</head>
<body class="font-sans text-ink antialiased">
    <div class="grid min-h-screen lg:grid-cols-2">
        <div class="relative hidden overflow-hidden bg-secondary-dark lg:flex lg:flex-col lg:justify-between lg:p-12">
            <div class="bg-network absolute inset-0" aria-hidden="true"></div>
            <div class="absolute -right-24 -top-24 h-96 w-96 rounded-full bg-primary/20 blur-3xl" aria-hidden="true"></div>
            <a href="{{ route('home') }}" class="relative"><x-logo dark /></a>
            <div class="relative">
                <p class="font-heading text-4xl font-bold leading-tight text-white">{{ setting_t('tagline') }}</p>
                <p class="mt-4 max-w-md text-white/60">Panel admin untuk mengelola konten, tampilan, dan pesan masuk website.</p>
            </div>
            <p class="relative text-sm text-white/40">&copy; {{ now()->year }} {{ setting('company_name') }}</p>
        </div>
        <div class="flex items-center justify-center bg-cream px-6 py-12">
            <div class="w-full max-w-sm">
                <a href="{{ route('home') }}" class="mb-10 inline-block lg:hidden"><x-logo /></a>
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>
