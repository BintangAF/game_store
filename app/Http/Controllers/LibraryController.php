<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Library;
use App\Services\OrderFulfillment;
use Illuminate\Http\Request;

class LibraryController extends Controller
{
    /**
     * Game milik user = baris di tabel libraries. Baris dibuat hanya saat order PAID
     * (OrderFulfillment::markPaid) atau saat klaim game gratis. Terbaru ditampilkan lebih dulu.
     */
    public static function libraryFor(int $userId)
    {
        $ids = Library::where('user_id', $userId)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->pluck('game_id')
            ->all();

        if (! $ids) {
            return collect();
        }

        $games = Game::query()
            ->with(['categories', 'tags'])
            ->withAvg('reviews', 'star')
            ->withCount('reviews')
            ->whereIn('game_id', $ids)
            ->get()
            ->keyBy('game_id');

        return collect($ids)->map(fn ($id) => $games->get($id))->filter()->values();
    }

    public function index()
    {
        return view('collection.index', ['library' => static::libraryFor(auth()->user()->user_id)]);
    }

    /** Klaim game gratis: otomatis masuk library dan Koleksi, tercatat sebagai order senilai 0. */
    public function claim(Request $request)
    {
        $data = $request->validate(['game_id' => ['required', 'exists:games,game_id']]);
        $user = auth()->user();
        $game = Game::findOrFail($data['game_id']);

        if (GameController::userOwns($user->user_id, $game->game_id)) {
            return back()->with('status', 'This game is already in your collection.');
        }

        if (CartController::unitPrice($game) > 0) {
            return back()->with('status', 'This game is not free. Add it to your cart to buy it.');
        }

        OrderFulfillment::claimFree($user, $game);

        return redirect()->route('collection')->with('status', $game->game_title.' was added to your collection.');
    }
}
