@if (setting('whatsapp'))
    <a href="{{ wa_link(__('site.wa.message')) }}" target="_blank" rel="noopener"
       class="group fixed bottom-5 right-5 z-40 flex items-center gap-3 sm:bottom-6 sm:right-6"
       aria-label="{{ __('site.wa.label') }}">
        <span class="pointer-events-none hidden translate-x-2 rounded-xl bg-white px-3 py-2 text-sm font-medium text-ink opacity-0 shadow-lift transition duration-200 group-hover:translate-x-0 group-hover:opacity-100 sm:block">{{ __('site.wa.label') }}</span>
        <span class="relative inline-flex h-14 w-14 items-center justify-center rounded-full bg-[#25D366] text-white shadow-lift transition duration-200 group-hover:scale-105">
            <span class="absolute inset-0 animate-ping rounded-full bg-[#25D366] opacity-20 motion-reduce:hidden"></span>
            <x-social-icon name="whatsapp" class="relative h-7 w-7" />
        </span>
    </a>
@endif
