<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\OperatingSystem;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        // Boleh banyak: ?category[]=1&category[]=2&tag[]=5. Link lama (?category=1) tetap jalan.
        $categoryIds = array_values(array_filter(Arr::wrap($request->query('category'))));
        $tagIds = array_values(array_filter(Arr::wrap($request->query('tag'))));
        $categoryNot = array_values(array_filter(Arr::wrap($request->query('category_not'))));
        $tagNot = array_values(array_filter(Arr::wrap($request->query('tag_not'))));
        $matchAll = $request->query('match') === 'all'; // all = harus cocok semua yang dipilih, any = salah satu
        $minRating = (float) $request->query('min_rating', 0);

        $games = HomeController::storeGames()
            ->when($q !== '', fn ($query) => $query->where(function ($w) use ($q) {
                $w->where('game_title', 'like', "%{$q}%")
                    ->orWhere('developer_name', 'like', "%{$q}%")
                    ->orWhere('game_desc', 'like', "%{$q}%");
            }))
            ->when($request->filled('os'), fn ($query) => $query->whereHas('operatingSystems',
                fn ($o) => $o->where('operating_systems.os_id', $request->query('os'))))
            ->when($request->filled('max_price'), fn ($query) => $query->where('game_price', '<=', (float) $request->query('max_price')))
            ->when($minRating > 0, fn ($query) => $query->whereRaw(
                '(select avg(star) from reviews where reviews.game_id = games.game_id) >= ?', [$minRating]));

                // Kategori + tag.
        // "Semua": game harus punya SEMUA kategori & tag yang dipilih.
        // "Salah satu": game cukup punya SALAH SATU kategori ATAU tag yang dipilih (lintas kategori dan tag).
        if ($matchAll) {
            foreach ($categoryIds as $id) {
                $games->whereHas('categories', fn ($c) => $c->where('categories.category_id', $id));
            }
            foreach ($tagIds as $id) {
                $games->whereHas('tags', fn ($c) => $c->where('tags.tag_id', $id));
            }
        } elseif ($categoryIds || $tagIds) {
            $games->where(function ($w) use ($categoryIds, $tagIds) {
                if ($categoryIds) {
                    $w->orWhereHas('categories', fn ($c) => $c->whereIn('categories.category_id', $categoryIds));
                }
                if ($tagIds) {
                    $w->orWhereHas('tags', fn ($c) => $c->whereIn('tags.tag_id', $tagIds));
                }
            });
        }

        // Dikecualikan: game yang punya kategori/tag ini disembunyikan
        if ($categoryNot) {
            $games->whereDoesntHave('categories', fn ($c) => $c->whereIn('categories.category_id', $categoryNot));
        }
        if ($tagNot) {
            $games->whereDoesntHave('tags', fn ($c) => $c->whereIn('tags.tag_id', $tagNot));
        }

        match ($request->query('sort')) {
            'newest' => $games->latest('release_date'),
            'cheapest' => $games->orderBy('game_price'),
            'expensive' => $games->orderByDesc('game_price'),
            // Rating tertinggi (yang belum diulas di paling bawah)
            'rating' => $games->orderByDesc('reviews_avg_star')->orderByDesc('reviews_count'),
            // Terpopuler = paling banyak dibeli (order berstatus paid)
            'popular', 'bestseller' => $games->withCount(['orderItems as sold_count' => fn ($q) => $q->whereHas('order', fn ($o) => $o->where('status', 'paid'))])
                ->orderByDesc('sold_count')->orderByDesc('reviews_count'),
            // relevant: judul yang cocok di atas
            default => $q !== ''
                ? $games->orderByRaw('CASE WHEN game_title LIKE ? THEN 0 ELSE 1 END', ["%{$q}%"])->orderBy('game_title')
                : $games->orderBy('game_title'),
        };

        return view('search.index', [
            'games' => $games->paginate(9)->withQueryString(),
            'query' => $q ?: null,
            'filters' => [
                'q' => $q,
                'category' => $categoryIds,
                'tag' => $tagIds,
                'category_not' => $categoryNot,
                'tag_not' => $tagNot,
                'match' => $matchAll ? 'all' : 'any',
                'min_rating' => $minRating ?: null,
                'os' => $request->query('os'),
                'max_price' => $request->query('max_price'),
                'sort' => $request->query('sort'),
            ],
            'categories' => Category::orderBy('category_name')->get(),
            'tags' => Tag::orderBy('tag_name')->get(),
            'operatingSystems' => OperatingSystem::orderBy('os_name')->get(),
        ]);
    }
}