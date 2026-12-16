@php
    $menu = collect([
        ['anchor' => 'home', 'label' => __('site.nav.home'), 'section' => null],
        ['anchor' => 'about', 'label' => __('site.nav.about'), 'section' => 'about'],
        ['anchor' => 'services', 'label' => __('site.nav.services'), 'section' => 'services'],
        ['anchor' => 'portfolio', 'label' => __('site.nav.portfolio'), 'section' => 'portfolio'],
        ['anchor' => 'pricing', 'label' => __('site.nav.pricing'), 'section' => 'pricing'],
        ['anchor' => 'faq', 'label' => __('site.nav.faq'), 'section' => 'faq'],
        ['anchor' => 'contact', 'label' => __('site.nav.contact'), 'section' => 'contact'],
    ])->filter(fn ($item) => ! $item['section'] || section_visible($item['section']));
    $locales = config('site.locales');
    $current = app()->getLocale();
@endphp
<header x-data="navbar" @keydown.escape.window="close()"
        :class="scrolled || open ? 'bg-white/85 shadow-[0_1px_0_rgb(15_23_42/0.06)] backdrop-blur-lg' : 'bg-transparent'"
        class="fixed inset-x-0 top-0 z-50 transition-colors duration-300">
    <nav class="container-site flex h-[4.5rem] items-center justify-between gap-3 lg:h-20 lg:gap-6" aria-label="Main">
        <a href="{{ route('home') }}" class="flex min-w-0 shrink lg:shrink-0" aria-label="{{ setting('company_name') }}">
            <span class="flex min-w-0" x-show="!(scrolled || open)"><x-logo dark /></span>
            <span class="flex min-w-0" x-show="scrolled || open" x-cloak><x-logo /></span>
        </a>

        <ul class="hidden items-center gap-1 lg:flex">
            @foreach ($menu as $item)
                <li>
                    <a href="{{ $item['anchor'] === 'home' && ! request()->routeIs('home') ? route('home') : section_url($item['anchor']) }}"
                       :class="scrolled ? 'text-ink/80 hover:text-secondary hover:bg-slate-100' : 'text-white/80 hover:text-white hover:bg-white/10'"
                       class="rounded-lg px-3 py-2 text-sm font-medium transition">{{ $item['label'] }}</a>
                </li>
            @endforeach
        </ul>

        <div class="flex shrink-0 items-center gap-1 sm:gap-2">
            {{-- Pemilih bahasa --}}
            <div x-data="{ lang: false }" class="relative" @click.outside="lang = false">
                <button type="button" @click="lang = !lang" :aria-expanded="lang"
                        :class="scrolled || open ? 'text-ink/80 hover:bg-slate-100' : 'text-white/80 hover:bg-white/10'"
                        class="flex items-center gap-1 rounded-lg px-2 py-2 text-sm font-semibold transition sm:gap-1.5 sm:px-2.5">
                    <x-icon name="language" class="h-5 w-5" />
                    <span class="uppercase">{{ $current }}</span>
                    <span class="sr-only">{{ __('site.nav.language') }}</span>
                </button>
                <div x-show="lang" x-cloak x-transition.origin.top.right
                     class="absolute right-0 mt-2 w-40 overflow-hidden rounded-xl border border-slate-100 bg-white py-1 shadow-lift">
                    @foreach ($locales as $code => $label)
                        <a href="{{ route('locale.switch', $code) }}" hreflang="{{ $code }}" lang="{{ $code }}"
                           @class(['flex items-center justify-between px-4 py-2.5 text-sm transition hover:bg-slate-50', 'font-semibold text-secondary' => $code === $current, 'text-ink/80' => $code !== $current])>
                            {{ $label }}
                            @if ($code === $current)
                                <x-icon name="check" class="h-4 w-4 text-primary" stroke="2" />
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>

            <a href="{{ wa_link(__('site.wa.message')) }}" target="_blank" rel="noopener" class="btn-primary hidden !py-2.5 sm:inline-flex">
                {{ __('site.nav.cta') }}
            </a>

            <button type="button" @click="open = !open" :aria-expanded="open"
                    :class="scrolled || open ? 'text-ink' : 'text-white'"
                    class="-mr-2 inline-flex h-11 w-11 items-center justify-center rounded-lg lg:hidden">
                <span class="sr-only" x-text="open ? @js(__('site.nav.close_menu')) : @js(__('site.nav.open_menu'))"></span>
                <x-icon name="bars-3" x-show="!open" />
                <x-icon name="x-mark" x-show="open" x-cloak />
            </button>
        </div>
    </nav>

    {{-- Menu mobile --}}
    <div x-show="open" x-cloak x-transition.opacity.duration.200ms class="border-t border-slate-100 bg-white lg:hidden">
        <ul class="container-site space-y-1 py-4">
            @foreach ($menu as $item)
                <li>
                    <a href="{{ $item['anchor'] === 'home' && ! request()->routeIs('home') ? route('home') : section_url($item['anchor']) }}" @click="close()"
                       class="block rounded-lg px-3 py-3 text-base font-medium text-ink/80 hover:bg-slate-50 hover:text-secondary">{{ $item['label'] }}</a>
                </li>
            @endforeach
            <li class="pt-3">
                <a href="{{ wa_link(__('site.wa.message')) }}" target="_blank" rel="noopener" class="btn-primary w-full">{{ __('site.nav.cta') }}</a>
            </li>
        </ul>
    </div>
</header>
