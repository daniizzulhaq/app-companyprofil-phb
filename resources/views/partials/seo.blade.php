@php
    $siteName = setting('company_name', config('app.name'));
    $metaTitle = trim($__env->yieldContent('title')) ?: setting_t('meta_title', $siteName);
    $fullTitle = trim($__env->yieldContent('title')) ? $metaTitle.' | '.$siteName : $metaTitle;
    $metaDescription = trim($__env->yieldContent('description')) ?: setting_t('meta_description', setting_t('company_description'));
    $metaImage = trim($__env->yieldContent('og_image'))
        ?: (file_exists(public_path('images/logo-full.jpg')) ? asset('images/logo-full.jpg') : logo_url());
    $ogType = trim($__env->yieldContent('og_type')) ?: 'website';
    $canonical = url()->current();
    $ogLocales = ['id' => 'id_ID', 'en' => 'en_US', 'zh' => 'zh_CN'];
@endphp
<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ \Illuminate\Support\Str::limit(strip_tags($metaDescription), 160) }}">
<link rel="canonical" href="{{ $canonical }}">
@foreach (array_keys(config('site.locales')) as $code)
    <link rel="alternate" hreflang="{{ $code === 'zh' ? 'zh-Hans' : $code }}" href="{{ $canonical }}?lang={{ $code }}">
@endforeach
<link rel="alternate" hreflang="x-default" href="{{ $canonical }}">

<meta property="og:site_name" content="{{ $siteName }}">
<meta property="og:title" content="{{ $fullTitle }}">
<meta property="og:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($metaDescription), 200) }}">
<meta property="og:type" content="{{ $ogType }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $metaImage }}">
<meta property="og:locale" content="{{ $ogLocales[app()->getLocale()] ?? 'id_ID' }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $fullTitle }}">
<meta name="twitter:description" content="{{ \Illuminate\Support\Str::limit(strip_tags($metaDescription), 200) }}">
<meta name="twitter:image" content="{{ $metaImage }}">

@php
    $organization = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => $siteName,
        'alternateName' => setting('company_name_zh'),
        'url' => url('/'),
        'logo' => logo_url(),
        'description' => setting_t('company_description'),
        'email' => setting('email'),
        'telephone' => setting('phone'),
        'address' => setting('address') ? ['@type' => 'PostalAddress', 'streetAddress' => setting('address'), 'addressCountry' => 'ID'] : null,
        'sameAs' => collect(array_keys(config('site.socials')))->map(fn ($s) => setting("social_{$s}"))->filter()->values()->all(),
        'contactPoint' => setting('whatsapp') ? [
            '@type' => 'ContactPoint',
            'telephone' => '+'.wa_number(),
            'contactType' => 'customer service',
            'availableLanguage' => ['Indonesian', 'English', 'Chinese'],
        ] : null,
    ];
@endphp
<script type="application/ld+json">{!! json_encode(array_filter($organization), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@stack('schema')

@if ($gaId = setting('ga_id'))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $gaId }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', @json($gaId));
    </script>
@endif
