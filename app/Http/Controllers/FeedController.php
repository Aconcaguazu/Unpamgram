<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Like;
use App\Models\Post;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class FeedController extends Controller
{
    public function index()
    {
        $posts = Post::with(['user', 'likes', 'comments.user'])->latest()->get();
        $suggestedUsers = User::where('id', '!=', Auth::id())
            ->whereNotNull('email_verified_at')
            ->latest()
            ->take(5)
            ->get();

        return view('pages.home', compact('posts', 'suggestedUsers'));
    }

    public function explore(Request $request)
    {
        $search = $request->query('q');
        $posts = Post::with(['user', 'likes', 'comments'])
            ->when($search, function ($query, $search) {
                $query->where('caption', 'like', "%{$search}%")
                    ->orWhereHas('user', fn($u) => $u->where('username', 'like', "%{$search}%"));
            })
            ->latest()
            ->get();

        return view('pages.explore', compact('posts', 'search'));
    }

    public function storePost(Request $request)
    {
        $request->validate([
            'image' => 'required|file|mimes:jpg,jpeg,png,webp,mp4,mov,webm',
            'caption' => 'nullable|string|max:2200',
            'location' => 'nullable|string|max:100',
        ]);

        $file = $request->file('image');
        $mediaType = str_starts_with($file->getMimeType(), 'video/') ? 'video' : 'image';
        $path = $file->store('posts', 'public');

        Post::create([
            'user_id' => Auth::id(),
            'image' => $path,
            'media_type' => $mediaType,
            'caption' => $request->caption,
            'location' => $request->location,
        ]);

        $message = $mediaType === 'video'
            ? 'Video berhasil diposting ke Beranda, Profil, & Reels!'
            : 'Foto berhasil dibagikan!';

        if ($request->expectsJson()) {
            session()->flash('success', $message);
            return response()->json(['status' => 'ok', 'message' => $message]);
        }

        return back()->with('success', $message);
    }

    public function toggleLike(Post $post)
    {
        $userId = Auth::id();
        $existing = Like::where('user_id', $userId)->where('post_id', $post->id)->first();

        if ($existing) {
            $existing->delete();
            $liked = false;
        } else {
            Like::create(['user_id' => $userId, 'post_id' => $post->id]);
            $liked = true;

            if ($post->user_id !== $userId) {
                UserNotification::firstOrCreate([
                    'user_id' => $post->user_id,
                    'actor_id' => $userId,
                    'type' => 'like',
                    'post_id' => $post->id,
                ], [
                    'message' => 'menyukai postingan kamu.',
                ]);
            }
        }

        return response()->json([
            'liked' => $liked,
            'count' => $post->likes()->count(),
        ]);
    }

    public function storeComment(Request $request, Post $post)
    {
        $request->validate(['body' => 'required|string|max:500']);

        $comment = Comment::create([
            'user_id' => Auth::id(),
            'post_id' => $post->id,
            'body' => $request->body,
        ]);

        if ($post->user_id !== Auth::id()) {
            UserNotification::create([
                'user_id' => $post->user_id,
                'actor_id' => Auth::id(),
                'type' => 'comment',
                'post_id' => $post->id,
                'message' => 'mengomentari: "' . Str::limit($request->body, 40) . '"',
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'username' => Auth::user()->username,
                'body' => $comment->body,
            ]);
        }

        return back();
    }

    public function showPost(Post $post)
    {
        $post->load(['user', 'likes', 'comments.user']);

        return response()->json([
            'id' => $post->id,
            'image' => asset('storage/' . $post->image),
            'media_type' => $post->media_type,
            'caption' => $post->caption,
            'location' => $post->location,
            'created_at' => $post->created_at->diffForHumans(),
            'liked' => $post->isLikedBy(Auth::user()),
            'likes_count' => $post->likes->count(),
            'like_url' => route('posts.like', $post),
            'comment_url' => route('posts.comment', $post),
            'user' => [
                'username' => $post->user->username,
                'prodi' => $post->user->prodi,
                'avatar_url' => $post->user->avatar_url,
                'profile_url' => route('profile.user', $post->user->username),
            ],
            'comments' => $post->comments->map(fn($c) => [
                'username' => $c->user->username,
                'body' => $c->body,
            ]),
        ]);
    }

    public function markNotificationsRead()
    {
        UserNotification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['status' => 'ok']);
    }
}