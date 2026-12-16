@if ($faqs->isNotEmpty())
<section id="faq" class="section bg-cream">
    <div class="container-site grid gap-12 lg:grid-cols-12">
        <div class="lg:col-span-5">
            <div class="lg:sticky lg:top-28">
                <x-section-heading :eyebrow="__('site.faq.eyebrow')" :title="__('site.faq.title')" :lead="__('site.faq.lead')" :center="false" />
                <a href="{{ wa_link(__('site.wa.message')) }}" target="_blank" rel="noopener" class="btn-secondary mt-8" data-animate>
                    <x-social-icon name="whatsapp" class="h-4 w-4" /> {{ __('site.faq.ask') }}
                </a>
            </div>
        </div>

        <div class="space-y-3 lg:col-span-7" x-data="{ active: 0 }">
            @foreach ($faqs as $faq)
                <div class="overflow-hidden rounded-2xl border bg-white transition"
                     :class="active === {{ $loop->index }} ? 'border-primary/50 shadow-soft' : 'border-slate-200/70'" data-animate style="--delay: {{ $loop->index * 50 }}ms">
                    <h3>
                        <button type="button" @click="active = active === {{ $loop->index }} ? null : {{ $loop->index }}"
                                :aria-expanded="active === {{ $loop->index }}" aria-controls="faq-{{ $faq->id }}"
                                class="flex w-full items-center justify-between gap-6 px-6 py-5 text-left font-heading font-semibold text-ink">
                            <span>{{ $faq->t('question') }}</span>
                            <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full transition"
                                  :class="active === {{ $loop->index }} ? 'bg-primary text-secondary-dark rotate-180' : 'bg-slate-100 text-ink'">
                                <x-icon name="chevron-down" class="h-4 w-4" stroke="2" />
                            </span>
                        </button>
                    </h3>
                    <div id="faq-{{ $faq->id }}" class="grid transition-all duration-300 ease-out"
                         :class="active === {{ $loop->index }} ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'">
                        <div class="overflow-hidden">
                            <p class="px-6 pb-6 leading-relaxed text-muted">{{ $faq->t('answer') }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@push('schema')
<script type="application/ld+json">{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => $faqs->map(fn ($f) => ['@type' => 'Question', 'name' => $f->t('question'), 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->t('answer')]])->values(),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
@endif
