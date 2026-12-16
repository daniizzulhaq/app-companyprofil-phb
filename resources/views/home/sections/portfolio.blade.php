@if ($portfolios->isNotEmpty())
@php
    $categories = config('site.portfolio_categories');
    $items = $portfolios->map(fn ($p) => [
        'id' => $p->id,
        'title' => $p->t('title'),
        'category' => $p->category,
        'categoryLabel' => $categories[$p->category] ?? $p->category,
        'client' => $p->client,
        'excerpt' => $p->t('excerpt'),
        'image' => media_url($p->image),
        'technologies' => $p->technologies ?? [],
        'demo' => $p->demo_url,
        'url' => route('portfolio.show', $p->slug),
    ])->values();
@endphp
<section id="portfolio" class="section bg-white" x-data="portfolio(@js($items))" @keydown.escape.window="close()">
    <div class="container-site">
        <div class="flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
            <x-section-heading :eyebrow="__('site.portfolio.eyebrow')" :title="__('site.portfolio.title')" :lead="__('site.portfolio.lead')" :center="false" />

            <div class="flex flex-wrap gap-2" role="tablist" data-animate>
                @foreach (['all' => __('site.portfolio.all')] + $categories as $key => $label)
                    <button type="button" role="tab" @click="filter = '{{ $key }}'" :aria-selected="filter === '{{ $key }}'"
                            :class="filter === '{{ $key }}' ? 'bg-secondary text-white border-secondary' : 'bg-white text-ink/70 border-slate-200 hover:border-secondary hover:text-secondary'"
                            class="rounded-full border px-5 py-2 text-sm font-semibold transition">{{ $label }}</button>
                @endforeach
            </div>
        </div>

        <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($portfolios as $portfolio)
                <article x-show="show('{{ $portfolio->category }}')" x-transition.opacity.duration.300ms data-animate style="--delay: {{ ($loop->index % 3) * 80 }}ms">
                    <button type="button" @click="open({{ $portfolio->id }})" class="card card-hover group block w-full overflow-hidden text-left">
                        <div class="relative aspect-[4/3] overflow-hidden bg-slate-100">
                            <img src="{{ media_url($portfolio->image) }}" alt="{{ $portfolio->t('title') }}" loading="lazy" decoding="async" width="600" height="450"
                                 class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            <div class="absolute inset-0 flex items-end bg-gradient-to-t from-secondary-dark/80 via-secondary-dark/0 to-transparent p-5 opacity-0 transition duration-300 group-hover:opacity-100">
                                <span class="inline-flex items-center gap-2 text-sm font-semibold text-white">{{ __('site.portfolio.view_detail') }} <x-icon name="arrow-right" class="h-4 w-4" stroke="2" /></span>
                            </div>
                        </div>
                        <div class="p-6">
                            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-primary">{{ $categories[$portfolio->category] ?? $portfolio->category }}</p>
                            <h3 class="mt-2 text-lg font-bold leading-snug transition group-hover:text-secondary">{{ $portfolio->t('title') }}</h3>
                            @if ($portfolio->client)
                                <p class="mt-1 text-sm text-muted">{{ $portfolio->client }}</p>
                            @endif
                        </div>
                    </button>
                </article>
            @endforeach
        </div>
    </div>

    {{-- Modal detail --}}
    <template x-teleport="body">
        <div x-show="active" x-cloak class="fixed inset-0 z-[60] flex items-end justify-center p-0 sm:items-center sm:p-6" role="dialog" aria-modal="true">
            <div x-show="active" x-transition.opacity class="absolute inset-0 bg-secondary-dark/70 backdrop-blur-sm" @click="close()"></div>
            <div x-show="active" x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="translate-y-8 opacity-0" x-transition:enter-end="translate-y-0 opacity-100"
                 class="relative max-h-[92vh] w-full max-w-3xl overflow-y-auto rounded-t-3xl bg-white shadow-lift sm:rounded-3xl">
                <template x-if="active">
                    <div>
                        <div class="relative aspect-[16/9] bg-slate-100">
                            <img :src="active.image" :alt="active.title" class="h-full w-full object-cover">
                            <button type="button" @click="close()" class="absolute right-4 top-4 inline-flex h-10 w-10 items-center justify-center rounded-full bg-white/90 text-ink shadow transition hover:bg-white" aria-label="{{ __('site.portfolio.close') }}">
                                <x-icon name="x-mark" class="h-5 w-5" />
                            </button>
                        </div>
                        <div class="p-6 sm:p-8">
                            <p class="text-xs font-semibold uppercase tracking-[0.14em] text-primary" x-text="active.categoryLabel"></p>
                            <h3 class="mt-2 text-2xl font-bold" x-text="active.title"></h3>
                            <p class="mt-1 text-sm text-muted" x-show="active.client"><span>{{ __('site.portfolio.client') }}:</span> <span x-text="active.client"></span></p>
                            <p class="mt-5 leading-relaxed text-muted" x-text="active.excerpt"></p>
                            <div class="mt-6 flex flex-wrap gap-2" x-show="active.technologies.length">
                                <template x-for="tech in active.technologies" :key="tech">
                                    <span class="rounded-lg bg-secondary/5 px-3 py-1.5 text-xs font-semibold text-secondary" x-text="tech"></span>
                                </template>
                            </div>
                            <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                                <a :href="active.url" class="btn-secondary">{{ __('site.portfolio.view_project') }} <x-icon name="arrow-right" class="h-4 w-4" stroke="2" /></a>
                                <a :href="active.demo" x-show="active.demo" target="_blank" rel="noopener" class="btn-outline">{{ __('site.portfolio.visit_demo') }} <x-icon name="external" class="h-4 w-4" /></a>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </template>
</section>
@endif
