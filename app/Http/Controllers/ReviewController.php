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
        abort_unless(GameController::userOwns($user->user_id, $data['game_id']), 403, 'Beli game ini dulu untuk menulis ulasan.');

        if (Review::where('user_id', $user->user_id)->where('game_id', $data['game_id'])->exists()) {
            return back()->with('status', 'Kamu sudah menulis ulasan untuk game ini.');
        }

        Review::create([
            'user_id' => $user->user_id,
            'game_id' => $data['game_id'],
            'star' => $data['star'],
            'body' => $data['body'] ?? null,
        ]);

        return back()->with('status', 'Terima kasih, ulasanmu tersimpan.');
    }

    /** Ubah ulasan. Hanya pemilik ulasan. */
    public function update(Request $request, Review $review)
    {
        abort_unless($review->user_id === auth()->user()->user_id, 403, 'Kamu hanya bisa mengubah ulasanmu sendiri.');

        $data = $request->validate([
            'star' => ['required', 'integer', 'between:1,5'],
            'body' => ['nullable', 'string', 'max:2000'],
        ]);

        $review->update([
            'star' => $data['star'],
            'body' => $data['body'] ?? null,
        ]);

        return redirect()->to(route('games.show', $review->game_id).'#ulasan')->with('status', 'Ulasanmu diperbarui.');
    }

    /** Hapus ulasan. Pemilik ulasan, atau admin (role_id 1). */
    public function destroy(Review $review)
    {
        $user = auth()->user();
        abort_unless($review->user_id === $user->user_id || $user->role_id === 1, 403, 'Kamu tidak boleh menghapus ulasan ini.');

        $gameId = $review->game_id;
        $review->delete();

        return redirect()->to(route('games.show', $gameId).'#ulasan')->with('status', 'Ulasan dihapus.');
    }
}
