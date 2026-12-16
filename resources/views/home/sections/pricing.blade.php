@if ($plans->isNotEmpty())
@php
    $groups = $plans->groupBy('category');
    $tabs = collect(['ai' => __('site.services.ai_title'), 'software' => __('site.services.software_title')])->filter(fn ($label, $key) => $groups->has($key));
@endphp
<section id="pricing" class="section bg-cream" x-data="{ tab: '{{ $tabs->keys()->first() }}' }">
    <div class="container-site">
        <x-section-heading :eyebrow="__('site.pricing.eyebrow')" :title="__('site.pricing.title')" :lead="__('site.pricing.lead')" />

        @if ($tabs->count() > 1)
            <div class="mt-10 flex justify-center" data-animate>
                <div class="inline-flex rounded-2xl border border-slate-200 bg-white p-1.5 shadow-soft" role="tablist">
                    @foreach ($tabs as $key => $label)
                        <button type="button" role="tab" @click="tab = '{{ $key }}'" :aria-selected="tab === '{{ $key }}'"
                                :class="tab === '{{ $key }}' ? 'bg-secondary text-white shadow' : 'text-ink/70 hover:text-secondary'"
                                class="rounded-xl px-4 py-2.5 text-sm font-semibold transition sm:px-6">{{ $label }}</button>
                    @endforeach
                </div>
            </div>
        @endif

        @foreach ($tabs as $key => $label)
            <div x-show="tab === '{{ $key }}'" x-transition.opacity.duration.300ms class="mt-12 grid items-stretch gap-6 md:grid-cols-2 lg:grid-cols-3" role="tabpanel">
                @foreach ($groups[$key] as $plan)
                    @php
                        $name = $plan->t('name');
                        $message = __('site.pricing.wa_message', ['plan' => $name, 'price' => rupiah($plan->price)]);
                    @endphp
                    <div @class([
                        'relative flex flex-col rounded-3xl p-8 transition duration-300 hover:-translate-y-1',
                        'bg-secondary-dark text-white shadow-lift ring-2 ring-primary' => $plan->is_popular,
                        'card hover:shadow-lift' => ! $plan->is_popular,
                    ]) data-animate style="--delay: {{ $loop->index * 80 }}ms">
                        @if ($plan->is_popular)
                            <span class="absolute -top-3.5 left-8 rounded-full bg-primary px-4 py-1 text-xs font-bold uppercase tracking-wider text-secondary-dark">{{ __('site.pricing.popular') }}</span>
                        @endif
                        @if ($plan->service)
                            <p @class(['text-sm font-medium', 'text-white/60' => $plan->is_popular, 'text-muted' => ! $plan->is_popular])>{{ $plan->service->t('title') }}</p>
                        @endif
                        <h3 class="mt-1 text-xl font-bold">{{ $name }}</h3>
                        <p class="mt-6 flex flex-wrap items-baseline gap-x-2">
                            <span @class(['font-heading text-3xl font-extrabold sm:text-4xl', 'text-primary' => $plan->is_popular, 'text-secondary' => ! $plan->is_popular])>{{ rupiah($plan->price) }}</span>
                            <span @class(['text-sm', 'text-white/60' => $plan->is_popular, 'text-muted' => ! $plan->is_popular])>{{ $plan->t('period') }}</span>
                        </p>
                        <ul @class(['mt-8 flex-1 space-y-3 border-t pt-8', 'border-white/10' => $plan->is_popular, 'border-slate-100' => ! $plan->is_popular])>
                            @foreach ($plan->t('features') ?? [] as $feature)
                                <li class="flex items-start gap-3 text-sm">
                                    <span @class(['mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full', 'bg-primary text-secondary-dark' => $plan->is_popular, 'bg-primary/15 text-primary-dark' => ! $plan->is_popular])>
                                        <x-icon name="check" class="h-3 w-3" stroke="3" />
                                    </span>
                                    <span @class(['text-white/85' => $plan->is_popular, 'text-ink/80' => ! $plan->is_popular])>{{ $feature }}</span>
                                </li>
                            @endforeach
                        </ul>
                        <a href="{{ wa_link($message) }}" target="_blank" rel="noopener" @class(['mt-8 w-full', 'btn-primary' => $plan->is_popular, 'btn-secondary' => ! $plan->is_popular])>
                            <x-social-icon name="whatsapp" class="h-4 w-4" /> {{ __('site.pricing.order') }}
                        </a>
                    </div>
                @endforeach
            </div>
        @endforeach

        <p class="mt-10 text-center text-sm text-muted" data-animate>
            {{ __('site.pricing.custom') }}
            <a href="{{ wa_link(__('site.pricing.custom_message')) }}" target="_blank" rel="noopener" class="font-semibold text-secondary underline-offset-4 hover:underline">{{ __('site.pricing.custom_link') }}</a>
        </p>
    </div>
</section>
@endif
