<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\OrderItem;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class GameController extends Controller
{
    public function show(Game $game)
    {
        $game->load([
            'operatingSystems',
            'images',
        ]);

        // Hitung avg dan count secara manual dan set ke model agar bisa dipakai di blade
        $game->setAttribute('reviews_avg_star', $game->reviews()->avg('star') ?? 0);
        $game->setAttribute('reviews_count', $game->reviews()->count());

        $user = auth()->user();

        $userId = $user?->user_id;

        $owned = $userId ? $this->userOwns($userId, $game->game_id) : false;
        $inCart = $user ? $user->cart()->where('game_id', $game->game_id)->exists() : false;
        $wishlisted = $user ? $user->wishlist()->where('game_id', $game->game_id)->exists() : false;

        // Hasil agregat per bintang: [5 => n, 4 => n, ..., 1 => n]
        $counts = $game->reviews()->selectRaw('star, count(*) as total')->groupBy('star')->pluck('total', 'star');
        $ratingBreakdown = collect([5, 4, 3, 2, 1])->mapWithKeys(fn($s) => [$s => (int) ($counts[$s] ?? 0)])->all();

        // guest | must_buy | allowed | reviewed
        $reviewAccess = match (true) {
            ! $user => 'guest',
            Review::where('user_id', $user->user_id)->where('game_id', $game->game_id)->exists() => 'reviewed',
            ! $owned => 'must_buy',
            default => 'allowed',
        };

        $categoryIds = $game->categories->pluck('category_id');
        $similarGames = HomeController::storeGames()
            ->where('game_id', '!=', $game->game_id)
            ->whereHas('categories', fn($q) => $q->whereIn('categories.category_id', $categoryIds))
            ->inRandomOrder()->take(4)->get();

        return view('games.show', [
            'game' => $game,
            'reviews' => $game->reviews()->with('user')->latest()->paginate(5, ['*'], 'reviews')->fragment('reviews'),
            'ratingBreakdown' => $ratingBreakdown,
            'reviewAccess' => $reviewAccess,
            'owned' => $owned,
            'inCart' => $inCart,
            'wishlisted' => $wishlisted,
            'similarGames' => $similarGames,
        ]);
    }

    public static function userOwns(int $userId, int $gameId): bool
    {
        // Kepemilikan = ada di library (diisi saat order paid atau klaim game gratis)
        return \App\Models\Library::where('user_id', $userId)->where('game_id', $gameId)->exists();
    }

    public function download(Game $game)
    {        
        $user = auth()->user();
        $userId = $user?->user_id;
        $owned = $userId ? $this->userOwns($userId, $game->game_id) : false;

        if (!$owned) {
            return back()->with('status', "Buy the game first!");
        }
        
        // ambil path dari database
        $path = $game->game_file_path;

        // cek apakah ada di Storage
        if ($path == null || ! Storage::disk('local')->exists($path)) {
            return back()->with('status', "Game's file not found, please contact the admin");            
            // abort(404, "Game's file not found, please contact the admin");
        }

        // contoh nama file dari path: games/files/12345_game.zip
        // ambil nama file saja (basename)
        $filename = basename($path);        

        return Storage::disk('local')->download($path, $filename);
    }
}
