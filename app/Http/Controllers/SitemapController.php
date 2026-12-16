<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use App\Models\Post;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $xml = Cache::remember('sitemap.xml', now()->addHour(), function () {
            $urls = collect([
                ['loc' => route('home'), 'lastmod' => now(), 'priority' => '1.0'],
                ['loc' => route('blog.index'), 'lastmod' => Post::published()->max('updated_at') ?? now(), 'priority' => '0.8'],
            ]);

            Portfolio::active()->ordered()->get(['slug', 'updated_at'])
                ->each(fn ($p) => $urls->push([
                    'loc' => route('portfolio.show', $p->slug), 'lastmod' => $p->updated_at, 'priority' => '0.7',
                ]));

            Post::published()->latest('published_at')->get(['slug', 'updated_at'])
                ->each(fn ($p) => $urls->push([
                    'loc' => route('blog.show', $p->slug), 'lastmod' => $p->updated_at, 'priority' => '0.6',
                ]));

            return view('seo.sitemap', ['urls' => $urls, 'locales' => array_keys(config('site.locales'))])->render();
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $lines = app()->isProduction()
            ? ['User-agent: *', 'Disallow: /admin', 'Disallow: /login', 'Allow: /', '', 'Sitemap: '.route('sitemap')]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}
