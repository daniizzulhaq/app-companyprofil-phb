@php
    $primary = setting('color_primary', config('site.defaults.color_primary'));
    $secondary = setting('color_secondary', config('site.defaults.color_secondary'));
    $fontHeading = setting('font_heading', config('site.defaults.font_heading'));
    $fontBody = setting('font_body', config('site.defaults.font_body'));
    $fontFamilies = collect([$fontHeading, $fontBody])->unique()
        ->map(fn ($font) => config("site.fonts.{$font}"))
        ->filter();
    if (app()->getLocale() === 'zh') {
        $fontFamilies->push('Noto+Sans+SC:wght@400;500;700');
    }
@endphp
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family={{ $fontFamilies->implode('&family=') }}&display=swap">
<style>
    :root {
        --c-primary: {{ hex_to_rgb($primary) }};
        --c-primary-dark: {{ hex_to_rgb(color_shade($primary, -14)) }};
        --c-primary-light: {{ hex_to_rgb(color_shade($primary, 88)) }};
        --c-secondary: {{ hex_to_rgb($secondary) }};
        --c-secondary-dark: {{ hex_to_rgb(color_shade($secondary, -36)) }};
        --c-secondary-light: {{ hex_to_rgb(color_shade($secondary, 90)) }};
        --font-heading: '{{ $fontHeading }}', 'Noto Sans SC';
        --font-body: '{{ $fontBody }}', 'Noto Sans SC';
    }
</style>
