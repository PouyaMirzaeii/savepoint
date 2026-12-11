<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim(str_replace(['%', '_'], ' ', (string) $request->query('q', '')));

        $type = in_array($request->query('type'), [
            Article::TYPE_ARTICLE,
            Article::TYPE_NEWS,
            Article::TYPE_REVIEW
        ], true) ? $request->query('type') : null;

        $results = null;

        if (mb_strlen($q) >= 2) {
            // یکسان‌سازی عبارت جست‌وجو
            $normalize = function ($value) {
                $value = mb_strtolower($value);
                $value = str_replace(['ي', 'ك'], ['ی', 'ک'], $value);
                return preg_replace('/[\s\p{Z}\x{200c}\x{200d}\-_]+/u', '', $value);
            };

            $term = $normalize($q);

            $terms = [$term];

            // پشتیبانی از شکل فارسی و انگلیسی GTA
            if (str_contains($term, 'جیتیا')) {
                $terms[] = 'gta';
            }

            if (str_contains($term, 'gta')) {
                $terms[] = 'جیتیا';
            }

            $terms = array_unique(array_filter($terms));

            // نرمال‌سازی متن ذخیره‌شده در دیتابیس
            $normalizedColumn = function ($column) {
                return "LOWER(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(
                    {$column},
                    '‌', ''),
                    ' ', ''),
                    '-', ''),
                    'ي', 'ی'),
                    'ك', 'ک'))";
            };

            $results = Article::published()
                ->when($type, fn ($x) => $x->where('type', $type))
                ->where(function ($w) use ($terms, $normalizedColumn) {
                    foreach ($terms as $term) {
                        $like = '%' . addcslashes($term, '%_\\') . '%';

                        $w->orWhere(function ($group) use ($like, $normalizedColumn) {
                            foreach (['title', 'subtitle', 'excerpt', 'content'] as $column) {
                                $group->orWhereRaw(
                                    $normalizedColumn($column) . ' LIKE ?',
                                    [$like]
                                );
                            }

                            $group->orWhereHas('game', fn ($g) =>
                                $g->whereRaw($normalizedColumn('title') . ' LIKE ?', [$like])
                            );

                            $group->orWhereHas('tags', fn ($t) =>
                                $t->whereRaw($normalizedColumn('name') . ' LIKE ?', [$like])
                            );

                            $group->orWhereHas('author', fn ($a) =>
                                $a->where(function ($author) use ($like, $normalizedColumn) {
                                    $author->whereRaw(
                                        $normalizedColumn('name') . ' LIKE ?',
                                        [$like]
                                    )->orWhereRaw(
                                        $normalizedColumn('username') . ' LIKE ?',
                                        [$like]
                                    );
                                })
                            );
                        });
                    }
                })
                ->with(['category', 'game', 'author'])
                ->latestPublished()
                ->paginate(9)
                ->withQueryString();
        }

        return view('search.index', compact('q', 'type', 'results'));
    }
}
