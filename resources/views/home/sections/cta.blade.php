<section id="cta" class="bg-white py-20 sm:py-24">
    <div class="container-site">
        <div class="relative isolate overflow-hidden rounded-3xl bg-secondary-dark px-6 py-16 text-center text-white shadow-lift sm:px-12 sm:py-20" data-animate>
            <div class="bg-network absolute inset-0 -z-10" aria-hidden="true"></div>
            <div class="absolute -left-20 -top-24 -z-10 h-72 w-72 rounded-full bg-primary/25 blur-3xl" aria-hidden="true"></div>
            <div class="absolute -bottom-24 -right-16 -z-10 h-80 w-80 rounded-full bg-secondary blur-3xl" aria-hidden="true"></div>

            <h2 class="mx-auto max-w-2xl text-3xl font-bold leading-tight sm:text-4xl lg:text-5xl">{{ setting_t('cta_title') }}</h2>
            <p class="mx-auto mt-5 max-w-xl text-base text-white/70 sm:text-lg">{{ setting_t('cta_subtitle') }}</p>
            <div class="mt-10 flex flex-col justify-center gap-3 sm:flex-row">
                <a href="{{ wa_link(__('site.wa.message')) }}" target="_blank" rel="noopener" class="btn-primary px-7 py-3.5 text-base">
                    <x-social-icon name="whatsapp" class="h-5 w-5" /> {{ __('site.cta.whatsapp') }}
                </a>
                @if (section_visible('contact'))
                    <a href="{{ section_url('contact') }}" class="btn-outline-light px-7 py-3.5 text-base">{{ __('site.cta.contact') }}</a>
                @endif
            </div>
        </div>
    </div>
</section>
