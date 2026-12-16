@props(['title' => null, 'description' => null])
<section {{ $attributes->merge(['class' => 'admin-card']) }}>
    @if ($title)
        <header class="border-b border-slate-100 px-5 py-4 sm:px-6">
            <h3 class="font-heading text-base font-bold text-ink">{{ $title }}</h3>
            @if ($description)<p class="mt-0.5 text-sm text-slate-500">{{ $description }}</p>@endif
        </header>
    @endif
    <div class="space-y-5 p-5 sm:p-6">{{ $slot }}</div>
</section>
