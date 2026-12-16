{!! '<'.'?xml version="1.0" encoding="UTF-8"?>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
@foreach ($urls as $url)
    <url>
        <loc>{{ $url['loc'] }}</loc>
@foreach ($locales as $code)
        <xhtml:link rel="alternate" hreflang="{{ $code === 'zh' ? 'zh-Hans' : $code }}" href="{{ $url['loc'] }}?lang={{ $code }}"/>
@endforeach
        <lastmod>{{ \Illuminate\Support\Carbon::parse($url['lastmod'])->toAtomString() }}</lastmod>
        <priority>{{ $url['priority'] }}</priority>
    </url>
@endforeach
</urlset>
