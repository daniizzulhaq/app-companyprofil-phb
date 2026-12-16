@php
    $nav = [
        ['group' => null, 'items' => [
            ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'home'],
        ]],
        ['group' => 'Pengaturan', 'items' => [
            ['route' => 'admin.settings.edit', 'match' => 'admin.settings.*', 'label' => 'Pengaturan Umum', 'icon' => 'cog'],
            ['route' => 'admin.appearance.edit', 'match' => 'admin.appearance.*', 'label' => 'Tampilan', 'icon' => 'paint-brush'],
        ]],
        ['group' => 'Konten Beranda', 'items' => [
            ['route' => 'admin.about.edit', 'match' => 'admin.about.*', 'label' => 'Tentang Kami', 'icon' => 'information-circle'],
            ['route' => 'admin.services.index', 'match' => 'admin.services.*', 'label' => 'Layanan', 'icon' => 'squares-2x2'],
            ['route' => 'admin.pricing-plans.index', 'match' => 'admin.pricing-plans.*', 'label' => 'Paket Harga', 'icon' => 'tag'],
            ['route' => 'admin.portfolios.index', 'match' => 'admin.portfolios.*', 'label' => 'Portofolio', 'icon' => 'briefcase'],
            ['route' => 'admin.advantages.index', 'match' => 'admin.advantages.*', 'label' => 'Keunggulan', 'icon' => 'check-badge'],
            ['route' => 'admin.work-steps.index', 'match' => 'admin.work-steps.*', 'label' => 'Alur Kerja', 'icon' => 'queue-list'],
            ['route' => 'admin.testimonials.index', 'match' => 'admin.testimonials.*', 'label' => 'Testimoni', 'icon' => 'star'],
            ['route' => 'admin.faqs.index', 'match' => 'admin.faqs.*', 'label' => 'FAQ', 'icon' => 'question-mark-circle'],
        ]],
        ['group' => 'Lainnya', 'items' => [
            ['route' => 'admin.posts.index', 'match' => 'admin.posts.*', 'label' => 'Blog', 'icon' => 'document-text'],
            ['route' => 'admin.messages.index', 'match' => 'admin.messages.*', 'label' => 'Pesan Masuk', 'icon' => 'inbox', 'badge' => $unreadMessages ?? 0],
            ['route' => 'admin.account.edit', 'match' => 'admin.account.*', 'label' => 'Akun', 'icon' => 'user-circle'],
        ]],
    ];
    $toasts = collect([
        session('success') ? ['type' => 'success', 'message' => session('success')] : null,
        session('error') ? ['type' => 'error', 'message' => session('error')] : null,
        $errors->any() ? ['type' => 'error', 'message' => 'Periksa kembali isian formulir: '.$errors->first()] : null,
    ])->filter()->values();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Dashboard') — Admin {{ setting('company_name', config('app.name')) }}</title>
    <link rel="icon" href="{{ favicon_url() }}">
    @include('partials.theme')
    @vite(['resources/css/app.css', 'resources/js/admin.js'])
    @stack('head')
</head>
<body class="bg-slate-50 font-sans text-ink antialiased" x-data="{ sidebar: false }">
    {{-- Sidebar --}}
    <div x-show="sidebar" x-cloak x-transition.opacity class="fixed inset-0 z-40 bg-ink/50 lg:hidden" @click="sidebar = false"></div>
    <aside :class="sidebar ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col bg-secondary-dark text-white/70 transition-transform duration-300">
        <div class="flex h-16 shrink-0 items-center justify-between border-b border-white/10 px-5">
            <a href="{{ route('admin.dashboard') }}" class="flex min-w-0 items-center gap-3"><img src="{{ logo_url() }}" alt="" class="h-9 w-9 shrink-0 object-contain"><span class="min-w-0 leading-tight"><span class="block truncate font-heading text-sm font-bold text-white">{{ setting('company_name') }}</span><span class="block text-xs text-primary">Admin Panel</span></span></a>
            <button type="button" class="rounded-lg p-1.5 hover:bg-white/10 lg:hidden" @click="sidebar = false" aria-label="Tutup menu"><x-icon name="x-mark" class="h-5 w-5" /></button>
        </div>
        <nav class="flex-1 space-y-6 overflow-y-auto px-3 py-5">
            @foreach ($nav as $section)
                <div>
                    @if ($section['group'])
                        <p class="mb-2 px-3 text-[0.7rem] font-semibold uppercase tracking-[0.16em] text-white/35">{{ $section['group'] }}</p>
                    @endif
                    <ul class="space-y-0.5">
                        @foreach ($section['items'] as $item)
                            @php $active = request()->routeIs($item['match']); @endphp
                            <li>
                                <a href="{{ route($item['route']) }}"
                                   @class([
                                       'group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
                                       'bg-white/10 text-white' => $active,
                                       'hover:bg-white/5 hover:text-white' => ! $active,
                                   ])>
                                    @if ($active)<span class="absolute inset-y-2 left-0 w-1 rounded-r bg-primary"></span>@endif
                                    <x-icon :name="$item['icon']" @class(['h-5 w-5', 'text-primary' => $active]) />
                                    <span class="flex-1">{{ $item['label'] }}</span>
                                    @if (! empty($item['badge']))
                                        <span class="rounded-full bg-primary px-2 py-0.5 text-xs font-bold text-secondary-dark">{{ $item['badge'] }}</span>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </nav>
        <div class="border-t border-white/10 p-3">
            <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition hover:bg-white/5 hover:text-white">
                <x-icon name="external" class="h-5 w-5" /> Lihat Website
            </a>
        </div>
    </aside>

    <div class="lg:pl-72">
        {{-- Topbar --}}
        <header class="sticky top-0 z-30 flex h-16 items-center gap-4 border-b border-slate-200 bg-white/90 px-4 backdrop-blur sm:px-6 lg:px-8">
            <button type="button" class="-ml-1 rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden" @click="sidebar = true" aria-label="Buka menu"><x-icon name="bars-3" /></button>
            <h1 class="flex-1 truncate font-heading text-lg font-bold text-ink">@yield('title', 'Dashboard')</h1>
            <div x-data="{ open: false }" class="relative" @click.outside="open = false">
                <button type="button" @click="open = !open" class="flex items-center gap-3 rounded-xl py-1.5 pl-1.5 pr-3 transition hover:bg-slate-100">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-secondary text-sm font-bold text-white">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="hidden text-left sm:block">
                        <span class="block text-sm font-semibold leading-tight text-ink">{{ auth()->user()->name }}</span>
                        <span class="block text-xs text-slate-500">Administrator</span>
                    </span>
                    <x-icon name="chevron-down" class="h-4 w-4 text-slate-400" />
                </button>
                <div x-show="open" x-cloak x-transition.origin.top.right class="absolute right-0 mt-2 w-52 overflow-hidden rounded-xl border border-slate-100 bg-white py-1 shadow-lift">
                    <a href="{{ route('admin.account.edit') }}" class="flex items-center gap-2 px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50"><x-icon name="user-circle" class="h-4 w-4" /> Akun Saya</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-2 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50"><x-icon name="logout" class="h-4 w-4" /> Keluar</button>
                    </form>
                </div>
            </div>
        </header>

        <main class="px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
            @yield('content')
        </main>
    </div>

    {{-- Toast --}}
    <div x-data="toasts(@js($toasts))" class="pointer-events-none fixed right-4 top-4 z-[70] flex w-full max-w-sm flex-col gap-3" aria-live="polite">
        <template x-for="toast in items" :key="toast.id">
            <div x-transition:enter="transition duration-300" x-transition:enter-start="translate-x-6 opacity-0" x-transition:enter-end="translate-x-0 opacity-100"
                 class="pointer-events-auto flex items-start gap-3 rounded-xl border bg-white p-4 text-sm shadow-lift"
                 :class="toast.type === 'success' ? 'border-emerald-200' : 'border-red-200'">
                <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full text-white" :class="toast.type === 'success' ? 'bg-emerald-500' : 'bg-red-500'">
                    <svg x-show="toast.type === 'success'" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                    <svg x-show="toast.type !== 'success'" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </span>
                <p class="flex-1 text-slate-700" x-text="toast.message"></p>
                <button type="button" @click="remove(toast.id)" class="text-slate-400 hover:text-slate-600" aria-label="Tutup"><x-icon name="x-mark" class="h-4 w-4" /></button>
            </div>
        </template>
    </div>

    {{-- Konfirmasi hapus --}}
    <div x-data="confirmDialog" @confirm-delete.window="ask($event.detail)" @keydown.escape.window="open = false">
        <div x-show="open" x-cloak class="fixed inset-0 z-[80] flex items-center justify-center p-4" role="alertdialog" aria-modal="true">
            <div x-show="open" x-transition.opacity class="absolute inset-0 bg-ink/50" @click="open = false"></div>
            <div x-show="open" x-transition class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-lift">
                <div class="flex gap-4">
                    <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600"><x-icon name="trash" class="h-5 w-5" /></span>
                    <div>
                        <h2 class="font-heading text-lg font-bold">Hapus data ini?</h2>
                        <p class="mt-1 text-sm text-slate-500" x-text="message"></p>
                    </div>
                </div>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" class="btn-outline !py-2.5" @click="open = false">Batal</button>
                    <button type="button" class="btn !bg-red-600 !py-2.5 text-white hover:!bg-red-700" @click="confirm()" x-ref="confirm">Ya, hapus</button>
                </div>
            </div>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
