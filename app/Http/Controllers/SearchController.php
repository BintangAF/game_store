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

        // Boleh banyak: ?category[]=action&category[]=strategy&tag[]=roguelike.
        $categorySlugs = array_values(array_filter(Arr::wrap($request->query('category'))));
        $tagSlugs = array_values(array_filter(Arr::wrap($request->query('tag'))));
        $categoryNot = array_values(array_filter(Arr::wrap($request->query('category_not'))));
        $tagNot = array_values(array_filter(Arr::wrap($request->query('tag_not'))));
        $categorySlugs = $this->resolveFilterSlugs($categorySlugs, Category::class, 'category_id');
        $tagSlugs = $this->resolveFilterSlugs($tagSlugs, Tag::class, 'tag_id');
        $categoryNot = $this->resolveFilterSlugs($categoryNot, Category::class, 'category_id');
        $tagNot = $this->resolveFilterSlugs($tagNot, Tag::class, 'tag_id');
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

        // Kategori + tag: mode "salah satu" (whereIn) atau "semua" (satu whereHas per pilihan)
        foreach ([['categories', 'categories.slug', $categorySlugs], ['tags', 'tags.slug', $tagSlugs]] as [$relation, $column, $slugs]) {
            if (! $slugs) {
                continue;
            }
            if ($matchAll) {
                foreach ($slugs as $slug) {
                    $games->whereHas($relation, fn ($c) => $c->where($column, $slug));
                }
            } else {
                $games->whereHas($relation, fn ($c) => $c->whereIn($column, $slugs));
            }
        }

        // Dikecualikan: game yang punya kategori/tag ini disembunyikan
        if ($categoryNot) {
            $games->whereDoesntHave('categories', fn ($c) => $c->whereIn('categories.slug', $categoryNot));
        }
        if ($tagNot) {
            $games->whereDoesntHave('tags', fn ($c) => $c->whereIn('tags.slug', $tagNot));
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
                'category' => $categorySlugs,
                'tag' => $tagSlugs,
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

    private function resolveFilterSlugs(array $values, string $modelClass, string $idColumn): array
    {
        $numericIds = array_values(array_filter($values, fn ($value) => is_scalar($value) && ctype_digit((string) $value)));
        if (! $numericIds) {
            return $values;
        }

        $rows = $modelClass::query()
            ->where(fn ($query) => $query->whereIn('slug', $values)->orWhereIn($idColumn, $numericIds))
            ->get([$idColumn, 'slug']);
        $knownSlugs = array_flip($rows->pluck('slug')->all());
        $slugsById = $rows->mapWithKeys(fn ($row) => [(string) $row->{$idColumn} => $row->slug])->all();

        return array_map(fn ($value) => isset($knownSlugs[$value]) ? $value : ($slugsById[(string) $value] ?? $value), $values);
    }
}
