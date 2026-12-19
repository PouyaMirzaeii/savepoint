<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function __invoke()
    {
        $xml = Cache::remember('sitemap.xml.'.md5(url('/')), 3600, function () {
            $urls = [];

            foreach (['/', '/articles', '/news', '/reviews', '/community', '/polls', '/about', '/contact', '/privacy', '/terms'] as $path) {
                $urls[] = [url($path), null];
            }

            foreach (Article::published()->select('slug', 'updated_at')->orderByDesc('updated_at')->cursor() as $article) {
                $urls[] = [route('articles.show', $article->slug), $article->updated_at];
            }

            if (class_exists(\App\Models\Discussion::class)) {
                try {
                    foreach (\App\Models\Discussion::select('slug', 'updated_at')->cursor() as $discussion) {
                        $urls[] = [url('/community/'.$discussion->slug), $discussion->updated_at];
                    }
                } catch (\Throwable $e) {
                    // discussions are optional in the sitemap
                }
            }

            $out = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
            foreach ($urls as [$loc, $modified]) {
                $out .= '  <url><loc>'.e($loc).'</loc>'.($modified ? '<lastmod>'.$modified->toAtomString().'</lastmod>' : '').'</url>'."\n";
            }

            return $out.'</urlset>'."\n";
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
