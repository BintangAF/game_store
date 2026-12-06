<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'game_id' => ['required', 'exists:games,game_id'],
            'star' => ['required', 'integer', 'between:1,5'],
            'body' => ['nullable', 'string', 'max:2000'],
        ]);
        $user = auth()->user();

        // Aturan ada di backend: hanya pembeli (order paid), satu ulasan per game
        abort_unless(GameController::userOwns($user->user_id, $data['game_id']), 403, 'Buy this game first to write a review.');

        if (Review::where('user_id', $user->user_id)->where('game_id', $data['game_id'])->exists()) {
            return back()->with('status', 'You have already reviewed this game.');
        }

        Review::create([
            'user_id' => $user->user_id,
            'game_id' => $data['game_id'],
            'star' => $data['star'],
            'body' => $data['body'] ?? null,
        ]);

        return back()->with('status', 'Thanks, your review has been saved.');
    }

    /** Ubah ulasan. Hanya pemilik ulasan. */
    public function update(Request $request, Review $review)
    {
        abort_unless($review->user_id === auth()->user()->user_id, 403, 'You can only edit your own review.');

        $data = $request->validate([
            'star' => ['required', 'integer', 'between:1,5'],
            'body' => ['nullable', 'string', 'max:2000'],
        ]);

        $review->update([
            'star' => $data['star'],
            'body' => $data['body'] ?? null,
        ]);

        return redirect()->to(route('games.show', $review->game->slug).'#reviews')->with('status', 'Your review has been updated.');
    }

    /** Hapus ulasan. Pemilik ulasan, atau admin (role_id 1). */
    public function destroy(Review $review)
    {
        $user = auth()->user();
        abort_unless($review->user_id === $user->user_id || $user->role_id === 1, 403, 'You are not allowed to delete this review.');

        $gameSlug = $review->game->slug;
        $review->delete();

        return redirect()->to(route('games.show', $gameSlug).'#reviews')->with('status', 'Review deleted.');
    }
}
