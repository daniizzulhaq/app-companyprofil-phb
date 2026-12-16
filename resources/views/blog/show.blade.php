@extends('layouts.app')

@php
    $title = $post->t('title');
    $shareUrl = urlencode(route('blog.show', $post->slug));
    $shareText = urlencode($title);
@endphp

@section('title', $post->meta_title && app()->getLocale() === 'id' ? $post->meta_title : $title)
@section('description', $post->meta_description && app()->getLocale() === 'id' ? $post->meta_description : $post->summary())
@section('og_image', media_url($post->thumbnail, 'images/hero.svg'))
@section('og_type', 'article')

@push('schema')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BlogPosting',
    'headline' => $title,
    'description' => $post->summary(),
    'image' => media_url($post->thumbnail, 'images/hero.svg'),
    'datePublished' => $post->published_at?->toIso8601String(),
    'dateModified' => $post->updated_at?->toIso8601String(),
    'author' => ['@type' => 'Organization', 'name' => setting('company_name')],
    'publisher' => ['@type' => 'Organization', 'name' => setting('company_name'), 'logo' => ['@type' => 'ImageObject', 'url' => logo_url()]],
    'mainEntityOfPage' => route('blog.show', $post->slug),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')
    <x-page-header :title="$title">
        <x-slot:before>
            <a href="{{ route('blog.index') }}" class="mb-6 inline-flex items-center gap-2 text-sm font-medium text-white/70 transition hover:text-primary">
                <x-icon name="arrow-left" class="h-4 w-4" stroke="2" /> {{ __('site.blog.back') }}
            </a>
        </x-slot:before>
        <p class="mt-6 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-white/60">
            <time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->locale(app()->getLocale())->translatedFormat('d F Y') }}</time>
            <span aria-hidden="true">&middot;</span>
            <span>{{ __('site.blog.min_read', ['count' => $post->readingMinutes()]) }}</span>
            @if ($post->author)
                <span aria-hidden="true">&middot;</span><span>{{ $post->author->name }}</span>
            @endif
        </p>
    </x-page-header>

    <article class="section !pt-12 sm:!pt-16">
        <div class="container-site max-w-3xl">
            @if ($post->thumbnail)
                <img src="{{ media_url($post->thumbnail) }}" alt="{{ $title }}" width="1200" height="800" class="mb-12 w-full rounded-2xl object-cover shadow-lift" data-animate>
            @endif

            <div class="prose prose-lg prose-slate max-w-none prose-headings:font-heading prose-headings:font-bold prose-a:text-secondary prose-img:rounded-xl">
                {!! $post->t('content') !!}
            </div>

            <div class="mt-12 flex flex-wrap items-center gap-3 border-t border-slate-200 pt-8">
                <span class="text-sm font-semibold text-ink">{{ __('site.blog.share') }}:</span>
                @foreach ([
                    'whatsapp' => "https://wa.me/?text={$shareText}%20{$shareUrl}",
                    'x' => "https://twitter.com/intent/tweet?url={$shareUrl}&text={$shareText}",
                    'facebook' => "https://www.facebook.com/sharer/sharer.php?u={$shareUrl}",
                    'linkedin' => "https://www.linkedin.com/sharing/share-offsite/?url={$shareUrl}",
                ] as $network => $url)
                    <a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}"
                       class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-ink/70 transition hover:border-secondary hover:bg-secondary hover:text-white">
                        <x-social-icon :name="$network" class="h-4 w-4" />
                    </a>
                @endforeach
            </div>
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="section bg-cream">
            <div class="container-site">
                <h2 class="text-2xl font-bold sm:text-3xl" data-animate>{{ __('site.blog.related') }}</h2>
                <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($related as $item)
                        @include('blog._card', ['post' => $item, 'index' => $loop->index])
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
