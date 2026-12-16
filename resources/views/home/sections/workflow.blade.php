@if ($workSteps->isNotEmpty())
<section id="workflow" class="section bg-cream">
    <div class="container-site">
        <x-section-heading :eyebrow="__('site.workflow.eyebrow')" :title="__('site.workflow.title')" :lead="__('site.workflow.lead')" />

        <ol class="relative mt-16 grid gap-10 sm:grid-cols-2 {{ [1 => "lg:grid-cols-1", 2 => "lg:grid-cols-2", 3 => "lg:grid-cols-3"][$workSteps->count()] ?? "lg:grid-cols-4" }} lg:gap-8">
            <span class="absolute left-[12%] right-[12%] top-7 hidden h-px bg-gradient-to-r from-transparent via-primary/50 to-transparent lg:block" aria-hidden="true"></span>
            @foreach ($workSteps as $step)
                <li class="relative text-center" data-animate style="--delay: {{ $loop->index * 100 }}ms">
                    <div class="relative mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-secondary text-white shadow-lift ring-8 ring-cream">
                        <x-icon :name="$step->icon" />
                        <span class="absolute -right-2 -top-2 flex h-6 w-6 items-center justify-center rounded-full bg-primary text-xs font-bold text-secondary-dark">{{ $loop->iteration }}</span>
                    </div>
                    <p class="mt-6 text-xs font-semibold uppercase tracking-[0.14em] text-primary">{{ __('site.workflow.step') }} {{ $loop->iteration }}</p>
                    <h3 class="mt-2 text-lg font-bold">{{ $step->t('title') }}</h3>
                    <p class="mx-auto mt-2 max-w-xs text-sm leading-relaxed text-muted">{{ $step->t('description') }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
@endif
