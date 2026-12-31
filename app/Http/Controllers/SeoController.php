<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Service;
use App\Support\Programs;
use Illuminate\Support\Facades\Cache;

class SeoController extends Controller
{
    public function sitemap()
    {
        $xml = Cache::remember('sitemap.xml', now()->addHour(), function () {
            $urls = collect([
                route('home'), route('about'), route('about.doctor'), route('treatments.panchabhoutik'), route('treatments.panchakarma'),
                route('treatments.yoga'), route('skinergy.index'), route('hair-regain.index'), route('shop.index'),
                route('contact'), route('appointment.create'), route('gallery'), route('reviews'),
            ])->map(fn ($u) => ['loc' => $u, 'lastmod' => null]);
            foreach (['skin-treatments', 'hair-treatments', 'facilities'] as $p) {
                $urls->push(['loc' => route('skinergy.page', $p), 'lastmod' => null]);
            }
            foreach (array_keys(Programs::ALL) as $p) {
                $urls->push(['loc' => route('programs.show', $p), 'lastmod' => null]);
            }
            foreach (['hair-loss-treatments', 'hair-wigs', 'hair-patches', 'hair-bonding', 'hair-extensions'] as $p) {
                $urls->push(['loc' => route('hair-regain.page', $p), 'lastmod' => null]);
            }
            foreach (array_keys(ProductCategory::collectionsInShop()) as $c) {
                $urls->push(['loc' => route('shop.collection', $c), 'lastmod' => null]);
            }
            ProductCategory::active()->whereHas('publishedProducts')->get()->each(fn ($c) => $urls->push(['loc' => route('shop.category', $c), 'lastmod' => $c->updated_at]));
            Product::published()->get()->each(fn ($p) => $urls->push(['loc' => route('shop.product', $p), 'lastmod' => $p->updated_at]));
            Service::where('is_published', true)->get()->each(fn ($s) => $urls->push(['loc' => route('services.show', $s), 'lastmod' => $s->updated_at]));
            $posts = BlogPost::published()->get();
            if ($posts->isNotEmpty()) {
                $urls->push(['loc' => route('blog.index'), 'lastmod' => null]);
            }
            $posts->each(fn ($p) => $urls->push(['loc' => route('blog.show', $p), 'lastmod' => $p->updated_at]));

            return view('seo.sitemap', ['urls' => $urls])->render();
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots()
    {
        $lines = app()->environment('production')
            ? ['User-agent: *', 'Disallow: /admin', 'Disallow: /account', 'Disallow: /cart', 'Disallow: /checkout', 'Disallow: /order/', '', 'Sitemap: '.route('sitemap')]
            : ['User-agent: *', 'Disallow: /']; // never index non-production environments

        return response(implode("\n", $lines)."\n", 200, ['Content-Type' => 'text/plain']);
    }
}
