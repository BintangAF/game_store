<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Game;
use App\Models\Tag;
use Illuminate\Support\Facades\Cache;

class NavMenu
{
    private const CACHE_KEY = 'nav_menu_v2';
    private const CACHE_SECONDS = 600;

    public static function get(): array
    {
        $raw = Cache::remember(self::CACHE_KEY, self::CACHE_SECONDS, fn () => self::build());

        return array_map(fn (array $rows) => array_map(fn (array $row) => (object) $row, $rows), $raw);
    }

    private static function build(): array
    {
        return [
            'newest' => self::newest(),
            'popular' => self::popular(),
            'categories' => self::categories(),
            'tags' => self::tags(),
        ];
    }

    private const GAME_FIELDS = ['game_id', 'slug', 'game_title', 'game_price', 'cover_image_path'];

    private static function newest(): array
    {
        return Game::active()
            ->where('release_date', '<=', now())
            ->latest('release_date')
            ->take(4)->get()
            ->map(fn (Game $g) => $g->only(self::GAME_FIELDS))->all();
    }

    private static function popular(): array
    {
        return Game::active()
            ->withCount(['orderItems as sold_count' => fn ($q) => $q->whereHas('order', fn ($o) => $o->where('status', 'paid'))])
            ->withCount('reviews')
            ->orderByDesc('sold_count')->orderByDesc('reviews_count')
            ->take(4)->get()
            ->map(fn (Game $g) => $g->only(self::GAME_FIELDS))->all();
    }

    private static function categories(): array
    {
        return Category::query()
            ->withCount(['games' => fn ($q) => $q->active()])
            ->orderByDesc('games_count')
            ->take(6)->get()
            ->filter(fn (Category $c) => $c->games_count > 0)
            ->map(fn (Category $c) => [
                'category_id' => $c->category_id,
                'slug' => $c->slug,
                'category_name' => $c->category_name,
                'cover_image_path' => Game::active()
                    ->whereNotNull('cover_image_path')
                    ->whereHas('categories', fn ($q) => $q->where('categories.category_id', $c->category_id))
                    ->latest('release_date')
                    ->value('cover_image_path'),
            ])
            ->values()->all();
    }

    private static function tags(): array
    {
        return Tag::query()
            ->withCount(['games' => fn ($q) => $q->active()])
            ->orderByDesc('games_count')
            ->take(12)->get()
            ->filter(fn (Tag $t) => $t->games_count > 0)
            ->map(fn (Tag $t) => ['tag_id' => $t->tag_id, 'slug' => $t->slug, 'tag_name' => $t->tag_name])
            ->values()->all();
    }
}
