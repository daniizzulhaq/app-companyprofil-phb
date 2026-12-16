<article class="card card-hover group flex flex-col overflow-hidden" data-animate style="--delay: {{ ($index ?? 0) * 80 }}ms">
    <a href="{{ route('blog.show', $post->slug) }}" class="block aspect-[16/10] overflow-hidden bg-slate-100">
        <img src="{{ media_url($post->thumbnail, 'images/hero.svg') }}" alt="{{ $post->t('title') }}" loading="lazy" decoding="async" width="640" height="400"
             class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
    </a>
    <div class="flex flex-1 flex-col p-6">
        <p class="flex items-center gap-2 text-xs font-medium text-muted">
            <time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->locale(app()->getLocale())->translatedFormat('d M Y') }}</time>
            <span aria-hidden="true">&middot;</span>
            <span>{{ __('site.blog.min_read', ['count' => $post->readingMinutes()]) }}</span>
        </p>
        <h3 class="mt-3 text-lg font-bold leading-snug">
            <a href="{{ route('blog.show', $post->slug) }}" class="transition hover:text-secondary">{{ $post->t('title') }}</a>
        </h3>
        <p class="mt-2 line-clamp-3 flex-1 text-sm leading-relaxed text-muted">{{ $post->summary() }}</p>
        <a href="{{ route('blog.show', $post->slug) }}" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-secondary transition hover:gap-3">
            {{ __('site.blog.read_more') }} <x-icon name="arrow-right" class="h-4 w-4" stroke="2" />
        </a>
    </div>
</article>
