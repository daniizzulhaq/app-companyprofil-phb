@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination" class="flex items-center justify-center gap-1.5">
        @if ($paginator->onFirstPage())
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl text-slate-300" aria-disabled="true"><x-icon name="chevron-left" class="h-5 w-5" /></span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-ink transition hover:border-secondary hover:text-secondary" aria-label="@lang('pagination.previous')"><x-icon name="chevron-left" class="h-5 w-5" /></a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="inline-flex h-10 min-w-10 items-center justify-center px-2 text-sm text-muted">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span aria-current="page" class="inline-flex h-10 min-w-10 items-center justify-center rounded-xl bg-secondary px-3 text-sm font-semibold text-white">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="inline-flex h-10 min-w-10 items-center justify-center rounded-xl border border-slate-200 px-3 text-sm font-medium text-ink transition hover:border-secondary hover:text-secondary">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-ink transition hover:border-secondary hover:text-secondary" aria-label="@lang('pagination.next')"><x-icon name="chevron-right" class="h-5 w-5" /></a>
        @else
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl text-slate-300" aria-disabled="true"><x-icon name="chevron-right" class="h-5 w-5" /></span>
        @endif
    </nav>
@endif
