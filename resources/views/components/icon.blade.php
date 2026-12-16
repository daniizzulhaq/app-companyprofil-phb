@props(['name', 'stroke' => '1.5'])
<svg {{ $attributes->merge(['class' => 'h-6 w-6']) }} xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="{{ $stroke }}" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ \App\Support\Icons::path($name) }}"/></svg>
