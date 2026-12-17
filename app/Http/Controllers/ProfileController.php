<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();

        \App\Services\OrderFulfillment::expireStale($user->user_id);

        return view('profile.show', [
            'user' => $user,
            'library' => LibraryController::libraryFor($user->user_id),
            'orders' => \App\Models\Order::with('items.game')
                ->where('user_id', $user->user_id)
                ->latest('created_at')->latest('order_id')
                ->paginate(5, ['*'], 'orders_page')
                ->fragment('orders'),
        ]);
    }

    public function edit()
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'username' => ['required', 'string', 'max:40', Rule::unique('users', 'username')->ignore($user->user_id, 'user_id')],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }
            $data['avatar_path'] = $request->file('avatar')->store('avatars', 'public');
        } elseif ($request->boolean('remove_avatar') && $user->avatar_path) {
            Storage::disk('public')->delete($user->avatar_path);
            $data['avatar_path'] = null;
        }

        unset($data['avatar']);
        $user->update($data);

        return redirect()->route('profile')->with('status', 'Profile updated.');
    }
}
