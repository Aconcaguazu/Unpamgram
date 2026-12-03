<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show(?string $username = null)
    {
        /** @var User $user */
        $user = $username
            ? User::where('username', $username)->firstOrFail()
            : Auth::user();

        $user->load(['posts.likes', 'posts.comments', 'followers', 'following']);

        return view('pages.profile', compact('user'));
    }

    public function connections(User $user)
    {
        /** @var User $me */
        $me = Auth::user();

        $myFollowingIds = $me->following()->pluck('users.id')->flip();
        $myFollowerIds = $me->followers()->pluck('users.id')->flip();

        $mapUser = function (User $target) use ($me, $myFollowingIds, $myFollowerIds) {
            $isMe = $target->id === $me->id;
            $iFollowThem = $myFollowingIds->has($target->id);
            $theyFollowMe = $myFollowerIds->has($target->id);

            return [
                'id' => $target->id,
                'name' => $target->name,
                'username' => $target->username,
                'prodi' => $target->prodi,
                'avatar_url' => $target->avatar_url,
                'profile_url' => route('profile.user', $target->username),
                'follow_url' => route('users.follow', $target->id),
                'message_url' => route('messages', ['user' => $target->username]),
                'is_me' => $isMe,
                'is_following' => $iFollowThem,
                'follows_me' => $theyFollowMe,
                'show_blue_follow_badge' => !$isMe && $theyFollowMe && !$iFollowThem,
            ];
        };

        $followers = $user->followers()->get()->map($mapUser)->values();
        $following = $user->following()->get()->map($mapUser)->values();

        return response()->json([
            'username' => $user->username,
            'followers_count' => $followers->count(),
            'following_count' => $following->count(),
            'followers' => $followers,
            'following' => $following,
        ]);
    }

    public function update(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|alpha_dash|min:3|max:30|unique:users,username,' . $user->id,
            'prodi' => 'required|string|max:100',
            'bio' => 'nullable|string|max:250',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $validated['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }

        $user->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }

    public function toggleFollow(Request $request, User $user)
    {
        /** @var User $me */
        $me = Auth::user();
        if ($me->id === $user->id) {
            return $request->wantsJson()
                ? response()->json(['status' => 'ignored'], 200)
                : back();
        }

        $nowFollowing = false;

        if ($me->isFollowing($user)) {
            $me->following()->detach($user->id);
            $nowFollowing = false;
        } else {
            $me->following()->attach($user->id);
            $nowFollowing = true;

            UserNotification::firstOrCreate([
                'user_id' => $user->id,
                'actor_id' => $me->id,
                'type' => 'follow',
            ], [
                'message' => 'mulai mengikuti kamu.',
            ]);
        }

        if ($request->wantsJson()) {
            return response()->json([
                'is_following' => $nowFollowing,
                'target_followers_count' => $user->followers()->count(),
                'my_following_count' => $me->following()->count(),
            ]);
        }

        return back();
    }
}