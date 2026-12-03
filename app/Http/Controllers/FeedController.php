<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Like;
use App\Models\Post;
use App\Models\User;
use App\Models\Story;
use App\Models\StoryView;
use App\Models\StoryLike;
use App\Models\Message;
use App\Models\UserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class FeedController extends Controller
{
    public function index()
    {
        /** @var \App\Models\User $authUser */
        $authUser = Auth::user();
        $followingIds =$authUser->following()->pluck('users.id')->toArray();

        $posts = Post::with(['user', 'likes', 'comments.user'])
            ->latest()
            ->get();

        $storyUserIds = array_unique(array_merge([$authUser->id],$followingIds));

        $activeStories = Story::with(['user', 'views.user', 'likes.user'])
            ->whereIn('user_id', $storyUserIds)
            ->active()
            ->orderBy('created_at', 'asc')
            ->get();

        $groupedByUser =$activeStories->groupBy('user_id');

        $myStories = $groupedByUser->get($authUser->id, collect());

        $buildStoryBucket = function ($user, $storiesCollection) use ($authUser) {
            $items =$storiesCollection->map(function ($s) use ($authUser) {
                $likedUserIds =$s->likes->pluck('user_id')->toArray();
                $viewers =$s->views
                    ->where('user_id', '!=', $s->user_id)
                    ->sortByDesc('viewed_at')
                    ->values()
                    ->map(fn ($v) => [
                        'id' => $v->user->id,
                        'name' => $v->user->name,
                        'username' => $v->user->username,
                        'avatar_url' => $v->user->avatar_url,
                        'liked' => in_array($v->user_id,$likedUserIds),
                        'time' => $v->viewed_at ? $v->viewed_at->diffForHumans() : '',
                    ]);

                return [
                    'id' => $s->id,
                    'media_url' => asset('storage/' . $s->media_path),
                    'media_type' => $s->media_type,
                    'caption' => $s->caption,
                    'time_ago' => $s->created_at->diffForHumans(null, true, true),
                    'is_viewed' => $s->views->contains('user_id',$authUser->id),
                    'is_liked' => in_array($authUser->id,$likedUserIds),
                    'views_count' => $viewers->count(),
                    'likes_count' => $s->likes->count(),
                    'viewers' => $viewers,
                ];
            })->values();

            $hasUnseen =$items->contains(fn ($item) => !$item['is_viewed']);
            $latestTimestamp =$storiesCollection->max('created_at')?->timestamp ?? 0;

            return [
                'user_id' => $user->id,
                'username' => $user->username,
                'name' => $user->name,
                'avatar_url' => $user->avatar_url,
                'profile_url' => route('profile.user', $user->username),
                'is_me' => $user->id ===$authUser->id,
                'has_unseen' => $hasUnseen,
                'latest_ts' => $latestTimestamp,
                'items' => $items,
            ];
        };

        $myStoryBucket =$myStories->isNotEmpty()
            ? $buildStoryBucket($authUser,$myStories)
            : null;

        $friendStoryBuckets = collect();
        foreach ($groupedByUser as $uid =>$userStories) {
            if ((int) $uid === (int)$authUser->id) {
                continue;
            }
            $storyOwner =$userStories->first()->user;
            if ($storyOwner) {
                $friendStoryBuckets->push($buildStoryBucket($storyOwner,$userStories));
            }
        }

        $friendStoryBuckets =$friendStoryBuckets->sort(function ($a,$b) {
            if ($a['has_unseen'] !==$b['has_unseen']) {
                return $a['has_unseen'] ? -1 : 1;
            }
            return $b['latest_ts'] <=>$a['latest_ts'];
        })->values();

        $suggestedUsers = User::where('id', '!=',$authUser->id)
            ->whereNotIn('id', $followingIds)
            ->inRandomOrder()
            ->take(5)
            ->get();

        return view('pages.home', compact(
            'posts',
            'myStoryBucket',
            'friendStoryBuckets',
            'suggestedUsers'
        ));
    }

    public function explore(Request $request)
    {
        $search = trim((string)$request->query('q', ''));

        $posts = Post::with(['user', 'likes', 'comments'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where('caption', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('username', 'like', "%{$search}%")
                            ->orWhere('name', 'like', "%{$search}%")
                            ->orWhere('prodi', 'like', "%{$search}%");
                    });
            })
            ->latest()
            ->get();

        $usersQuery = User::where('id', '!=', Auth::id());

        if ($search !== '') {$usersQuery->where(function ($q) use ($search) {
                $q->where('username', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('prodi', 'like', "%{$search}%");
            })
            ->orderByRaw(
                'CASE WHEN username LIKE ? THEN 0 WHEN name LIKE ? THEN 1 ELSE 2 END',
                ["{$search}%", "{$search}%"]
            );
        } else {
            $usersQuery->latest();
        }

        $searchUsers =$usersQuery->take(25)->get();

        $initialUsersData = $searchUsers->map(fn($u) => [
            'id' => $u->id,
            'name' => $u->name,
            'username' => $u->username,
            'prodi' => $u->prodi,
            'avatar_url' => $u->avatar_url,
            'profile_url' => route('profile.user', $u->username),
        ])->values();

        if ($request->expectsJson()) {
            return response()->json([
                'users' => $initialUsersData,
            ]);
        }

        return view('pages.explore', compact('posts', 'search', 'searchUsers', 'initialUsersData'));
    }

    public function storePost(Request $request)
    {
        if ($request->input('post_type') === 'story') {
            return $this->storeStory($request);
        }

        $request->validate([
            'image' => 'required|file|mimes:jpg,jpeg,png,webp,mp4,mov,webm',
            'post_type' => 'nullable|in:post,reels,story',
            'caption' => 'nullable|string|max:2200',
            'location' => 'nullable|string|max:100',
        ]);

        $postType =$request->input('post_type', 'post');
        $file =$request->file('image');
        $mediaType = str_starts_with($file->getMimeType(), 'video/') ? 'video' : 'image';

        if ($postType === 'reels' && $mediaType !== 'video') {$errMsg = 'Untuk Reels, silakan pilih file video (MP4, WEBM, atau MOV).';
            if ($request->expectsJson()) {
                return response()->json(['message' => $errMsg], 422);
            }
            return back()->withErrors(['image' => $errMsg]);
        }

        $path =$file->store('posts', 'public');

        Post::create([
            'user_id' => Auth::id(),
            'image' => $path,
            'media_type' => $mediaType,
            'caption' => $request->caption,
            'location' => $request->location,
        ]);

        $message =$postType === 'reels'
            ? 'Reels berhasil diposting!'
            : ($mediaType === 'video' ? 'Video berhasil diposting!' : 'Foto berhasil dibagikan!');

        if ($request->expectsJson()) {
            session()->flash('success', $message);
            return response()->json(['status' => 'ok', 'message' => $message]);
        }

        return back()->with('success', $message);
    }

    public function storeStory(Request $request)
    {
        $request->validate([
            'image' => 'required|file|mimes:jpg,jpeg,png,webp,mp4,mov,webm',
            'caption' => 'nullable|string|max:500',
        ]);

        $file =$request->file('image');
        $mediaType = str_starts_with($file->getMimeType(), 'video/') ? 'video' : 'image';
        $path =$file->store('stories', 'public');

        Story::create([
            'user_id' => Auth::id(),
            'media_path' => $path,
            'media_type' => $mediaType,
            'caption' => $request->caption,
            'expires_at' => now()->addHours(24),
        ]);

        $message = 'Story berhasil diunggah dan aktif selama 24 jam!';

        if ($request->expectsJson()) {
            session()->flash('success', $message);
            return response()->json(['status' => 'ok', 'message' => $message]);
        }

        return redirect()->route('home')->with('success', $message);
    }

    public function viewStory(Story $story)
    {
        if ($story->user_id !== Auth::id()) {
            StoryView::firstOrCreate(
                ['story_id' => $story->id, 'user_id' => Auth::id()],
                ['viewed_at' => now()]
            );
        }

        return response()->json(['status' => 'ok']);
    }

    public function toggleStoryLike(Story $story)
    {
        $existing = StoryLike::where('story_id',$story->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existing) {
            $existing->delete();$liked = false;
        } else {
            StoryLike::create([
                'story_id' => $story->id,
                'user_id' => Auth::id(),
            ]);
            $liked = true;

            if ($story->user_id !== Auth::id()) {
                UserNotification::create([
                    'user_id' => $story->user_id,
                    'actor_id' => Auth::id(),
                    'type' => 'like',
                    'message' => 'menyukai Story kamu.',
                ]);
            }
        }

        return response()->json([
            'liked' => $liked,
            'count' => $story->likes()->count(),
        ]);
    }

    public function replyStory(Request $request, Story$story)
    {
        $request->validate([
            'body' => 'required|string|max:1000',
        ]);

        if ((int) $story->user_id === (int) Auth::id()) {
            return response()->json(['message' => 'Tidak bisa membalas Story sendiri'], 422);
        }

        $body = trim($request->body);

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $story->user_id,
            'story_id' => $story->id,
            'body' => $body,
        ]);

        UserNotification::create([
            'user_id' => $story->user_id,
            'actor_id' => Auth::id(),
            'type' => 'comment',
            'message' => 'membalas Story kamu: "' . Str::limit($body, 40) . '"',
        ]);

        return response()->json([
            'status' => 'ok',
            'recipient_username' => $story->user->username ?? null,
        ], 201);
    }

    public function shareStory(Request $request, Story$story)
    {
        $request->validate([
            'recipient_ids' => 'required|array|min:1',
            'recipient_ids.*' => 'integer|exists:users,id',
            'body' => 'nullable|string|max:1000',
        ]);

        $recipients = User::whereIn('id',$request->recipient_ids)
            ->where('id', '!=', Auth::id())
            ->get();

        foreach ($recipients as$recipient) {
            Message::create([
                'sender_id' => Auth::id(),
                'receiver_id' => $recipient->id,
                'story_id' => $story->id,
                'body' => $request->body ?: 'Membagikan Story @' . ($story->user->username ?? 'user'),
            ]);
        }

        return response()->json([
            'status' => 'ok',
            'first_username' => $recipients->first()?->username,
        ]);
    }

    public function destroyStory(Story $story)
    {
        abort_if((int) $story->user_id !== (int) Auth::id(), 403);

        if ($story->media_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($story->media_path);
        }

        $story->delete();

        return response()->json(['status' => 'ok']);
    }

    public function destroyPost(Post $post)
    {
        abort_if((int) $post->user_id !== (int) Auth::id(), 403);

        if ($post->image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($post->image);
        }

        $post->delete();

        return back()->with('success', 'Postingan berhasil dihapus!');
    }

    public function toggleLike(Post $post)
    {
        $userId = Auth::id();$existing = Like::where('user_id', $userId)->where('post_id',$post->id)->first();

        if ($existing) {
            $existing->delete();$liked = false;
        } else {
            Like::create(['user_id' => $userId, 'post_id' => $post->id]);$liked = true;

            if ($post->user_id !==$userId) {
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

    public function storeComment(Request $request, Post$post)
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

    public function showPost(Request $request, Post$post)
    {
        $post->load(['user', 'likes', 'comments.user']);

        if (!$request->expectsJson()) {
            return view('pages.post-detail', compact('post'));
        }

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