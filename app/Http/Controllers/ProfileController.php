<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function show(?string $username = null)
    {
        $user = $username
            ? User::where('username', $username)->firstOrFail()
            : Auth::user();

        $user->load(['posts.likes', 'posts.comments', 'followers', 'following']);

        return view('pages.profile', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|alpha_dash|min:3|max:30|unique:users,username,' . $user->id,
            'prodi' => 'required|string|max:100',
            'bio' => 'nullable|string|max:250',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function toggleFollow(User $user)
    {
        $me = Auth::user();
        if ($me->id === $user->id) return back();

        if ($me->isFollowing($user)) {
            $me->following()->detach($user->id);
        } else {
            $me->following()->attach($user->id);

            UserNotification::firstOrCreate([
                'user_id' => $user->id,
                'actor_id' => $me->id,
                'type' => 'follow',
            ], [
                'message' => 'mulai mengikuti kamu.',
            ]);
        }

        return back();
    }
}