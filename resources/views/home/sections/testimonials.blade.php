@if ($testimonials->isNotEmpty())
<section id="testimonials" class="section overflow-hidden bg-white">
    <div class="container-site">
        <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
            <x-section-heading :eyebrow="__('site.testimonials.eyebrow')" :title="__('site.testimonials.title')" :lead="__('site.testimonials.lead')" :center="false" />
        </div>

        <div x-data="slider" @mouseenter="stop()" @mouseleave="start()" @focusin="stop()" class="mt-12" data-animate>
            <div x-ref="track" class="no-scrollbar -mx-5 flex snap-x snap-mandatory gap-6 overflow-x-auto scroll-smooth px-5 pb-4 sm:mx-0 sm:px-0" tabindex="0" aria-label="{{ __('site.testimonials.title') }}">
                @foreach ($testimonials as $testimonial)
                    <figure data-slide class="card flex w-[85%] shrink-0 snap-start flex-col p-7 sm:w-[calc(50%-12px)] sm:p-8 lg:w-[calc(33.333%-16px)]">
                        <div class="flex gap-1 text-primary" aria-label="{{ $testimonial->rating }}/5">
                            @for ($i = 1; $i <= 5; $i++)
                                <svg class="h-5 w-5 {{ $i <= $testimonial->rating ? '' : 'text-slate-200' }}" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M10.868 2.884c-.321-.772-1.415-.772-1.736 0l-1.83 4.401-4.753.381c-.833.067-1.171 1.107-.536 1.651l3.62 3.102-1.106 4.637c-.194.813.691 1.456 1.405 1.02L10 15.591l4.069 2.485c.713.436 1.598-.207 1.404-1.02l-1.106-4.637 3.62-3.102c.635-.544.297-1.584-.536-1.65l-4.752-.382-1.831-4.401Z"/></svg>
                            @endfor
                        </div>
                        <blockquote class="mt-5 flex-1 leading-relaxed text-ink/80">&ldquo;{{ $testimonial->t('content') }}&rdquo;</blockquote>
                        <figcaption class="mt-7 flex items-center gap-4 border-t border-slate-100 pt-6">
                            @if ($testimonial->photo)
                                <img src="{{ media_url($testimonial->photo) }}" alt="{{ $testimonial->name }}" loading="lazy" class="h-12 w-12 rounded-full object-cover">
                            @else
                                <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-secondary font-heading text-sm font-bold text-white">
                                    {{ \Illuminate\Support\Str::of($testimonial->name)->replaceMatches('/^(dr|ir|drs|h)\.?\s+/i', '')->explode(' ')->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode('') }}
                                </span>
                            @endif
                            <div>
                                <p class="font-semibold text-ink">{{ $testimonial->name }}</p>
                                @if ($testimonial->position)
                                    <p class="text-sm text-muted">{{ $testimonial->position }}</p>
                                @endif
                            </div>
                        </figcaption>
                    </figure>
                @endforeach
            </div>

            @if ($testimonials->count() > 1)
                <div class="mt-6 flex justify-end gap-2">
                    <button type="button" @click="prev()" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 text-ink transition hover:border-secondary hover:bg-secondary hover:text-white" aria-label="{{ __('site.testimonials.prev') }}">
                        <x-icon name="chevron-left" class="h-5 w-5" />
                    </button>
                    <button type="button" @click="next()" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-slate-200 text-ink transition hover:border-secondary hover:bg-secondary hover:text-white" aria-label="{{ __('site.testimonials.next') }}">
                        <x-icon name="chevron-right" class="h-5 w-5" />
                    </button>
                </div>
            @endif
        </div>
    </div>
</section>
@endif
