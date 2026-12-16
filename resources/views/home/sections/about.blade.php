@php
    $mission = setting_lines('about_mission');
    $values = collect(setting_lines('about_values'))->map(function ($line) {
        [$title, $desc] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');
        return compact('title', 'desc');
    });
    $paragraphs = preg_split('/\R{2,}/', (string) setting_t('about_description'));
@endphp
<section id="about" class="section bg-white">
    <div class="container-site">
        <div class="grid items-center gap-12 lg:grid-cols-2 lg:gap-16">
            <div class="relative" data-animate>
                @if (setting('about_image'))
                    <img src="{{ media_url(setting('about_image')) }}" alt="{{ setting_t('about_headline') }}" loading="lazy"
                         class="aspect-[4/3] w-full rounded-2xl object-cover shadow-lift">
                @else
                    <div class="relative flex aspect-[4/3] items-center justify-center overflow-hidden rounded-2xl bg-secondary-dark shadow-lift">
                        <div class="bg-network absolute inset-0" aria-hidden="true"></div>
                        <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-primary/25 blur-3xl" aria-hidden="true"></div>
                        <img src="{{ logo_url() }}" alt="{{ setting('company_name') }}" loading="lazy" class="relative h-40 w-40 object-contain sm:h-52 sm:w-52">
                    </div>
                @endif
                <div class="absolute -bottom-6 -right-2 hidden rounded-2xl bg-primary px-6 py-5 text-secondary-dark shadow-lift sm:block lg:-right-6">
                    <p class="font-heading text-lg font-bold leading-tight">{{ setting('company_name_zh') }}</p>
                    <p class="mt-1 text-xs font-medium opacity-80">{{ setting_t('tagline') }}</p>
                </div>
            </div>

            <div data-animate style="--delay: 100ms">
                <p class="eyebrow">{{ __('site.about.eyebrow') }}</p>
                <h2 class="section-title">{{ setting_t('about_headline') }}</h2>
                <div class="mt-6 space-y-4 text-base leading-relaxed text-muted">
                    @foreach ($paragraphs as $paragraph)
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="mt-20 grid gap-6 lg:grid-cols-2">
            <div class="card p-8" data-animate>
                <div class="icon-tile bg-primary/10 text-primary-dark"><x-icon name="light-bulb" /></div>
                <h3 class="mt-5 text-xl font-bold">{{ __('site.about.vision') }}</h3>
                <p class="mt-3 leading-relaxed text-muted">{{ setting_t('about_vision') }}</p>
            </div>
            <div class="card p-8" data-animate style="--delay: 100ms">
                <div class="icon-tile"><x-icon name="rocket-launch" /></div>
                <h3 class="mt-5 text-xl font-bold">{{ __('site.about.mission') }}</h3>
                <ul class="mt-3 space-y-2.5">
                    @foreach ($mission as $item)
                        <li class="flex gap-3 text-muted"><x-icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0 text-primary" /><span>{{ $item }}</span></li>
                    @endforeach
                </ul>
            </div>
        </div>

        @if ($values->isNotEmpty())
            <div class="mt-16">
                <h3 class="text-center text-sm font-semibold uppercase tracking-[0.14em] text-muted" data-animate>{{ __('site.about.values') }}</h3>
                <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($values as $value)
                        <div class="rounded-2xl border border-slate-200/70 p-6 transition hover:border-primary/40" data-animate style="--delay: {{ $loop->index * 80 }}ms">
                            <p class="font-heading text-3xl font-extrabold text-primary/30">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                            <h4 class="mt-3 text-lg font-bold">{{ $value['title'] }}</h4>
                            <p class="mt-2 text-sm leading-relaxed text-muted">{{ $value['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
