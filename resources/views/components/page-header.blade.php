@props(['eyebrow' => null, 'title', 'lead' => null])
<section class="relative overflow-hidden bg-secondary-dark text-white">
    <div class="bg-network absolute inset-0" aria-hidden="true"></div>
    <div class="absolute -right-32 -top-32 h-96 w-96 rounded-full bg-primary/15 blur-3xl" aria-hidden="true"></div>
    <div class="container-site relative pb-16 pt-32 sm:pb-20 sm:pt-40">
        {{ $before ?? '' }}
        @if ($eyebrow)
            <p class="eyebrow">{{ $eyebrow }}</p>
        @endif
        <h1 class="mt-3 max-w-3xl text-3xl font-bold leading-tight sm:text-5xl">{{ $title }}</h1>
        @if ($lead)
            <p class="mt-5 max-w-2xl text-base text-white/70 sm:text-lg">{{ $lead }}</p>
        @endif
        {{ $slot }}
    </div>
</section>
