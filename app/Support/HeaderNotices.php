<?php

namespace App\Support;

use App\Models\Game;
use App\Models\OrderItem;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class HeaderNotices
{
    private const CACHE_KEY = 'header_notices_v2';
    private const CACHE_SECONDS = 600;

    public static function get(): array
    {
        $raw = Cache::remember(self::CACHE_KEY, self::CACHE_SECONDS, fn () => self::build());

        return array_map(function (array $notice) {
            $notice['href'] = route('games.show', $notice['slug']);
            unset($notice['slug']);

            return $notice;
        }, $raw);
    }

    private static function build(): array
    {
        return self::interleave(self::popular(), self::upcoming());
    }

    private static function popular(): array
    {
        $rows = OrderItem::query()
            ->join('orders', 'orders.order_id', '=', 'order_items.order_id')
            ->where('orders.status', 'paid')
            ->groupBy('order_items.game_id')
            ->selectRaw('order_items.game_id, count(distinct orders.user_id) as buyers')
            ->orderByDesc('buyers')
            ->take(3)
            ->get();

        $games = Game::active()->whereIn('game_id', $rows->pluck('game_id'))->get()->keyBy('game_id');

        $notices = [];
        foreach ($rows as $row) {
            if (! $game = $games->get($row->game_id)) {
                continue;
            }

            $notices[] = [
                'label' => 'Popular',
                'tone' => 'green',
                'text' => number_format($row->buyers).' '.($row->buyers == 1 ? 'person owns ' : 'people own ').$game->game_title,
                'slug' => $game->slug,
            ];
        }

        return $notices;
    }

    private static function upcoming(): array
    {
        $today = Carbon::today();

        return Game::active()
            ->where('release_date', '>', $today->toDateString())
            ->orderBy('release_date')
            ->take(3)
            ->get()
            ->map(function (Game $game) use ($today) {
                $days = (int) abs($today->diffInDays($game->release_date->startOfDay()));
                $when = $days <= 1 ? 'tomorrow' : "in {$days} days";

                return [
                    'label' => 'Soon',
                    'tone' => 'accent',
                    'text' => "{$game->game_title} releases {$when} ({$game->release_date->format('d M Y')})",
                    'slug' => $game->slug,
                ];
            })
            ->all();
    }

    private static function interleave(array $a, array $b): array
    {
        $result = [];
        for ($i = 0, $max = max(count($a), count($b)); $i < $max; $i++) {
            foreach ([$a, $b] as $list) {
                if (isset($list[$i])) {
                    $result[] = $list[$i];
                }
            }
        }

        return $result;
    }
}
