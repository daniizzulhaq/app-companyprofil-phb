@php
    $divisions = [
        'ai' => ['title' => __('site.services.ai_title'), 'desc' => __('site.services.ai_desc'), 'icon' => 'sparkles'],
        'software' => ['title' => __('site.services.software_title'), 'desc' => __('site.services.software_desc'), 'icon' => 'code-bracket'],
    ];
@endphp
<section id="services" class="section bg-cream">
    <div class="container-site">
        <x-section-heading :eyebrow="__('site.services.eyebrow')" :title="__('site.services.title')" :lead="__('site.services.lead')" />

        <div class="mt-14 space-y-8">
            @foreach ($divisions as $key => $division)
                @continue(empty($services[$key]) || $services[$key]->isEmpty())
                @php $isAi = $key === 'ai'; @endphp
                <article class="overflow-hidden rounded-3xl border border-slate-200/70 bg-white shadow-soft" data-animate>
                    <div class="grid lg:grid-cols-12">
                        <div @class([
                            'relative overflow-hidden p-8 sm:p-10 lg:col-span-4',
                            'bg-secondary-dark text-white' => $isAi,
                            'bg-secondary text-white' => ! $isAi,
                        ])>
                            <div class="bg-network absolute inset-0 opacity-70" aria-hidden="true"></div>
                            <div class="relative flex h-full flex-col">
                                <div class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-primary text-secondary-dark">
                                    <x-icon :name="$division['icon']" class="h-7 w-7" />
                                </div>
                                <h3 class="mt-6 text-2xl font-bold sm:text-3xl">{{ $division['title'] }}</h3>
                                <p class="mt-4 leading-relaxed text-white/70">{{ $division['desc'] }}</p>
                                <a href="{{ wa_link(__('site.services.wa_message', ['service' => $division['title']])) }}" target="_blank" rel="noopener"
                                   class="mt-8 inline-flex items-center gap-2 text-sm font-semibold text-primary transition hover:gap-3 lg:mt-auto lg:pt-8">
                                    {{ __('site.services.ask') }} <x-icon name="arrow-right" class="h-4 w-4" stroke="2" />
                                </a>
                            </div>
                        </div>

                        <div class="grid gap-px bg-slate-100 sm:grid-cols-2 lg:col-span-8">
                            @foreach ($services[$key] as $service)
                                <div @class(['group bg-white p-7 transition hover:bg-slate-50/60 sm:p-8', 'sm:col-span-2' => $loop->last && $loop->count % 2 === 1])>
                                    <div class="icon-tile transition group-hover:bg-primary group-hover:text-secondary-dark">
                                        <x-icon :name="$service->icon" />
                                    </div>
                                    <h4 class="mt-5 text-lg font-bold">{{ $service->t('title') }}</h4>
                                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ $service->t('description') }}</p>
                                    @if ($features = $service->t('features'))
                                        <ul @class(['mt-5 grid gap-2.5', 'sm:grid-cols-2' => $loop->last && $loop->count % 2 === 1])>
                                            @foreach ($features as $feature)
                                                <li class="flex items-start gap-2.5 text-sm text-ink/80">
                                                    <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-primary" stroke="2.5" />
                                                    <span>{{ $feature }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
