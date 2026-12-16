@extends('layouts.app')

@php
    $categories = config('site.portfolio_categories');
    $gallery = collect([$portfolio->image])->filter()->merge($portfolio->images->pluck('path'))->map(fn ($p) => media_url($p))->values();
@endphp

@section('title', $portfolio->t('title'))
@section('description', $portfolio->t('excerpt'))
@section('og_image', media_url($portfolio->image))

@section('content')
    <x-page-header :eyebrow="$categories[$portfolio->category] ?? $portfolio->category" :title="$portfolio->t('title')" :lead="$portfolio->t('excerpt')">
        <x-slot:before>
            <a href="{{ section_url('portfolio') }}" class="mb-6 inline-flex items-center gap-2 text-sm font-medium text-white/70 transition hover:text-primary">
                <x-icon name="arrow-left" class="h-4 w-4" stroke="2" /> {{ __('site.portfolio.back') }}
            </a>
        </x-slot:before>
    </x-page-header>

    <section class="section !pt-12 sm:!pt-16" x-data="{ lightbox: null, images: @js($gallery) }" @keydown.escape.window="lightbox = null">
        <div class="container-site grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-8">
                @if ($portfolio->image)
                    <button type="button" @click="lightbox = 0" class="block w-full overflow-hidden rounded-2xl shadow-lift" data-animate>
                        <img src="{{ media_url($portfolio->image) }}" alt="{{ $portfolio->t('title') }}" width="1200" height="800" class="w-full object-cover">
                    </button>
                @endif

                <div class="mt-12" data-animate>
                    <h2 class="text-2xl font-bold">{{ __('site.portfolio.about_project') }}</h2>
                    <div class="prose prose-slate mt-5 max-w-none prose-headings:font-heading prose-a:text-secondary">
                        {!! $portfolio->t('description') !!}
                    </div>
                </div>

                @if ($portfolio->images->isNotEmpty())
                    <div class="mt-12" data-animate>
                        <h2 class="text-2xl font-bold">{{ __('site.portfolio.gallery') }}</h2>
                        <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3">
                            @foreach ($portfolio->images as $image)
                                <button type="button" @click="lightbox = {{ $loop->iteration - ($portfolio->image ? 0 : 1) }}" class="group overflow-hidden rounded-xl bg-slate-100">
                                    <img src="{{ media_url($image->path) }}" alt="{{ $portfolio->t('title') }} {{ $loop->iteration }}" loading="lazy" class="aspect-[4/3] w-full object-cover transition duration-500 group-hover:scale-105">
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <aside class="lg:col-span-4">
                <div class="space-y-6 lg:sticky lg:top-28">
                    <dl class="card divide-y divide-slate-100 p-2" data-animate>
                        @if ($portfolio->client)
                            <div class="px-5 py-4"><dt class="text-sm text-muted">{{ __('site.portfolio.client') }}</dt><dd class="mt-1 font-semibold">{{ $portfolio->client }}</dd></div>
                        @endif
                        <div class="px-5 py-4"><dt class="text-sm text-muted">{{ __('site.portfolio.category') }}</dt><dd class="mt-1 font-semibold">{{ $categories[$portfolio->category] ?? $portfolio->category }}</dd></div>
                        @if ($portfolio->project_date)
                            <div class="px-5 py-4"><dt class="text-sm text-muted">{{ __('site.portfolio.date') }}</dt><dd class="mt-1 font-semibold">{{ $portfolio->project_date->locale(app()->getLocale())->translatedFormat('F Y') }}</dd></div>
                        @endif
                        @if ($portfolio->technologies)
                            <div class="px-5 py-4">
                                <dt class="text-sm text-muted">{{ __('site.portfolio.technologies') }}</dt>
                                <dd class="mt-3 flex flex-wrap gap-2">
                                    @foreach ($portfolio->technologies as $tech)
                                        <span class="rounded-lg bg-secondary/5 px-3 py-1.5 text-xs font-semibold text-secondary">{{ $tech }}</span>
                                    @endforeach
                                </dd>
                            </div>
                        @endif
                        @if ($portfolio->demo_url)
                            <div class="p-4"><a href="{{ $portfolio->demo_url }}" target="_blank" rel="noopener" class="btn-outline w-full">{{ __('site.portfolio.visit_demo') }} <x-icon name="external" class="h-4 w-4" /></a></div>
                        @endif
                    </dl>

                    <div class="relative overflow-hidden rounded-2xl bg-secondary-dark p-7 text-white" data-animate>
                        <div class="bg-network absolute inset-0" aria-hidden="true"></div>
                        <div class="relative">
                            <h3 class="text-xl font-bold">{{ __('site.portfolio.similar_cta') }}</h3>
                            <a href="{{ wa_link(__('site.portfolio.similar_message', ['project' => $portfolio->t('title')])) }}" target="_blank" rel="noopener" class="btn-primary mt-5 w-full">
                                <x-social-icon name="whatsapp" class="h-4 w-4" /> {{ __('site.nav.cta') }}
                            </a>
                        </div>
                    </div>
                </div>
            </aside>
        </div>

        {{-- Lightbox --}}
        <template x-teleport="body">
            <div x-show="lightbox !== null" x-cloak x-transition.opacity class="fixed inset-0 z-[60] flex items-center justify-center bg-secondary-dark/95 p-4" @click.self="lightbox = null" role="dialog" aria-modal="true">
                <button type="button" @click="lightbox = null" class="absolute right-4 top-4 inline-flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20" aria-label="{{ __('site.portfolio.close') }}"><x-icon name="x-mark" /></button>
                <button type="button" x-show="images.length > 1" @click="lightbox = (lightbox - 1 + images.length) % images.length" class="absolute left-4 inline-flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20" aria-label="Prev"><x-icon name="chevron-left" /></button>
                <img :src="images[lightbox]" alt="" class="max-h-[85vh] max-w-full rounded-xl object-contain">
                <button type="button" x-show="images.length > 1" @click="lightbox = (lightbox + 1) % images.length" class="absolute right-4 inline-flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-white hover:bg-white/20" aria-label="Next"><x-icon name="chevron-right" /></button>
            </div>
        </template>
    </section>

    @if ($others->isNotEmpty())
        <section class="section bg-cream">
            <div class="container-site">
                <h2 class="text-2xl font-bold sm:text-3xl" data-animate>{{ __('site.portfolio.other') }}</h2>
                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($others as $other)
                        <a href="{{ route('portfolio.show', $other->slug) }}" class="card card-hover group block overflow-hidden" data-animate style="--delay: {{ $loop->index * 80 }}ms">
                            <div class="aspect-[4/3] overflow-hidden bg-slate-100">
                                <img src="{{ media_url($other->image) }}" alt="{{ $other->t('title') }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            </div>
                            <div class="p-6">
                                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-primary">{{ $categories[$other->category] ?? $other->category }}</p>
                                <h3 class="mt-2 text-lg font-bold transition group-hover:text-secondary">{{ $other->t('title') }}</h3>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
