@php
    $stats = setting_json('hero_stats');
    $locale = app()->getLocale();
    $cta1 = resolve_link(setting('hero_cta1_link'), __('site.wa.message'));
    $cta2 = resolve_link(setting('hero_cta2_link', '#services'), __('site.wa.message'));
@endphp
<section id="home" class="relative isolate overflow-hidden bg-secondary-dark text-white">
    <div class="bg-network absolute inset-0 -z-10" aria-hidden="true"></div>
    <div class="absolute -right-40 -top-40 -z-10 h-[34rem] w-[34rem] rounded-full bg-primary/20 blur-3xl" aria-hidden="true"></div>
    <div class="absolute -bottom-40 -left-24 -z-10 h-[28rem] w-[28rem] rounded-full bg-secondary blur-3xl" aria-hidden="true"></div>

    <div class="container-site grid items-center gap-14 pb-20 pt-32 sm:pt-36 lg:grid-cols-12 lg:gap-10 lg:pb-28 lg:pt-44">
        <div class="lg:col-span-7" data-animate>
            <p class="eyebrow">{{ setting_t('tagline') }}</p>
            <h1 class="mt-5 text-4xl font-extrabold leading-[1.1] sm:text-5xl lg:text-[3.6rem]">
                {!! highlight(setting_t('hero_title')) !!}
            </h1>
            <p class="mt-6 max-w-xl text-base leading-relaxed text-white/70 sm:text-lg">{{ setting_t('hero_subtitle') }}</p>

            <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                <a href="{{ $cta1 }}" @if (is_external($cta1)) target="_blank" rel="noopener" @endif class="btn-primary px-6 py-3.5 text-base">
                    {{ setting_t('hero_cta1_text', __('site.nav.cta')) }}
                    <x-icon name="arrow-right" class="h-4 w-4" stroke="2" />
                </a>
                <a href="{{ $cta2 }}" @if (is_external($cta2)) target="_blank" rel="noopener" @endif class="btn-outline-light px-6 py-3.5 text-base">
                    {{ setting_t('hero_cta2_text', __('site.nav.services')) }}
                </a>
            </div>

            @if ($stats)
                <dl class="mt-14 grid max-w-lg grid-cols-3 gap-6 border-t border-white/10 pt-8">
                    @foreach ($stats as $stat)
                        <div>
                            <dt class="sr-only">{{ $stat["label_{$locale}"] ?? $stat['label_id'] ?? '' }}</dt>
                            <dd class="font-heading text-2xl font-bold text-white sm:text-3xl">{{ $stat['value'] ?? '' }}</dd>
                            <dd class="mt-1 text-xs text-white/60 sm:text-sm">{{ ($stat["label_{$locale}"] ?? '') ?: ($stat['label_id'] ?? '') }}</dd>
                        </div>
                    @endforeach
                </dl>
            @endif
        </div>

        <div class="relative lg:col-span-5" data-animate style="--delay: 150ms">
            <div class="absolute inset-6 -z-10 rounded-full bg-primary/10 blur-2xl" aria-hidden="true"></div>
            <img src="{{ media_url(setting('hero_image'), 'images/hero.svg') }}" alt="{{ strip_tags(str_replace('*', '', setting_t('hero_title'))) }}"
                 width="560" height="560" fetchpriority="high" class="mx-auto w-full max-w-md lg:max-w-none">
        </div>
    </div>
</section>
