@props(['eyebrow' => null, 'title', 'lead' => null, 'center' => true, 'dark' => false])
<div {{ $attributes->class(['max-w-2xl', 'mx-auto text-center' => $center]) }} data-animate>
    @if ($eyebrow)
        <p class="eyebrow">{{ $eyebrow }}</p>
    @endif
    <h2 @class(['section-title', '!text-white' => $dark])>{{ $title }}</h2>
    @if ($lead)
        <p @class(['section-lead', '!text-white/70' => $dark])>{{ $lead }}</p>
    @endif
</div>
