@if ($advantages->isNotEmpty())
<section id="advantages" class="section bg-white">
    <div class="container-site">
        <x-section-heading :eyebrow="__('site.advantages.eyebrow')" :title="__('site.advantages.title')" :lead="__('site.advantages.lead')" />

        <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($advantages as $advantage)
                <div class="card card-hover group p-7" data-animate style="--delay: {{ ($loop->index % 3) * 80 }}ms">
                    <div class="icon-tile transition group-hover:bg-secondary group-hover:text-white">
                        <x-icon :name="$advantage->icon" />
                    </div>
                    <h3 class="mt-5 text-lg font-bold">{{ $advantage->t('title') }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ $advantage->t('description') }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
