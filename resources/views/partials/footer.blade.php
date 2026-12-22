@php
    $socials = collect(config('site.socials'))->map(fn ($label, $key) => ['key' => $key, 'label' => $label, 'url' => setting("social_{$key}")])->filter(fn ($s) => $s['url']);
    [$contactSocials, $socials] = $socials->partition(fn ($s) => in_array($s['key'], config('site.contact_socials'), true));
    $links = collect([
        ['about', __('site.nav.about')],
        ['services', __('site.nav.services')],
        ['portfolio', __('site.nav.portfolio')],
        ['pricing', __('site.nav.pricing')],
        ['faq', __('site.nav.faq')],
        ['contact', __('site.nav.contact')],
    ])->filter(fn ($l) => section_visible($l[0]));
@endphp
<footer class="relative overflow-hidden bg-secondary-dark text-white/70">
    <div class="bg-network absolute inset-0 opacity-50" aria-hidden="true"></div>
    <div class="container-site relative grid gap-12 py-16 sm:grid-cols-2 lg:grid-cols-12 lg:py-20">
        <div class="lg:col-span-4">
            <x-logo dark />
            <p class="mt-5 font-heading text-lg font-semibold text-white">{{ setting_t('tagline') }}</p>
            <p class="mt-3 max-w-sm text-sm leading-relaxed">{{ setting_t('company_description') }}</p>
            @if ($socials->isNotEmpty())
                <div class="mt-6 flex flex-wrap gap-2" aria-label="{{ __('site.footer.follow') }}">
                    @foreach ($socials as $social)
                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener" aria-label="{{ $social['label'] }}"
                           class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-white/10 text-white/70 transition hover:border-primary hover:bg-primary hover:text-secondary-dark">
                            <x-social-icon :name="$social['key']" class="h-[1.1rem] w-[1.1rem]" />
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="lg:col-span-2">
            <h3 class="text-sm font-semibold uppercase tracking-wider text-white">{{ __('site.footer.quick_links') }}</h3>
            <ul class="mt-5 space-y-3 text-sm">
                @foreach ($links as [$anchor, $label])
                    <li><a href="{{ section_url($anchor) }}" class="transition hover:text-primary">{{ $label }}</a></li>
                @endforeach
                <li><a href="{{ route('blog.index') }}" class="transition hover:text-primary">{{ __('site.nav.blog') }}</a></li>
            </ul>
        </div>

        <div class="lg:col-span-3">
            <h3 class="text-sm font-semibold uppercase tracking-wider text-white">{{ __('site.footer.services') }}</h3>
            <ul class="mt-5 space-y-3 text-sm">
                @foreach ($footerServices as $service)
                    <li><a href="{{ section_url('services') }}" class="transition hover:text-primary">{{ $service->t('title') }}</a></li>
                @endforeach
            </ul>
        </div>

        <div class="lg:col-span-3">
            <h3 class="text-sm font-semibold uppercase tracking-wider text-white">{{ __('site.footer.contact') }}</h3>
            <ul class="mt-5 space-y-4 text-sm">
                @if (setting('address'))
                    <li class="flex gap-3"><x-icon name="map-pin" class="h-5 w-5 shrink-0 text-primary" /><span>{{ setting('address') }}</span></li>
                @endif
                @if (setting('email'))
                    <li class="flex gap-3"><x-icon name="envelope" class="h-5 w-5 shrink-0 text-primary" /><a href="mailto:{{ setting('email') }}" class="hover:text-primary">{{ setting('email') }}</a></li>
                @endif
                @if (setting('whatsapp'))
                    <li class="flex gap-3"><x-social-icon name="whatsapp" class="h-5 w-5 shrink-0 text-primary" /><a href="{{ wa_link() }}" target="_blank" rel="noopener" class="hover:text-primary">{{ setting('phone', '+'.wa_number()) }}</a></li>
                @endif
                @foreach ($contactSocials as $social)
                    <li class="flex gap-3"><x-social-icon :name="$social['key']" class="h-5 w-5 shrink-0 text-primary" /><a href="{{ $social['url'] }}" target="_blank" rel="noopener" class="hover:text-primary">{{ $social['label'] }}</a></li>
                @endforeach
            </ul>
        </div>
    </div>
    <div class="relative border-t border-white/10">
        <div class="container-site flex flex-col gap-2 py-6 text-xs sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ now()->year }} {{ setting('company_name', config('app.name')) }}. {{ __('site.footer.rights') }}</p>
            <p class="text-white/50">{{ setting_t('tagline') }}</p>
        </div>
    </div>
</footer>
