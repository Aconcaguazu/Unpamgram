<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Post;
use App\Models\Story;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    private function buildContacts($me)
    {
        return User::where('id', '!=', $me->id)
            ->whereNotNull('email_verified_at')
            ->get()
            ->map(function ($user) use ($me) {
                $lastMsg = Message::with(['sharedPost', 'story'])
                    ->where(function ($q) use ($me, $user) {
                        $q->where('sender_id', $me->id)->where('receiver_id', $user->id);
                    })->orWhere(function ($q) use ($me, $user) {
                        $q->where('sender_id', $user->id)->where('receiver_id', $me->id);
                    })->latest()->first();

                $unreadCount = Message::where('sender_id', $user->id)
                    ->where('receiver_id', $me->id)
                    ->whereNull('read_at')
                    ->count();

                $user->last_message = $lastMsg;
                $user->unread_count = $unreadCount;
                return $user;
            });
    }

    private function formatSharedPost(?Post $post): ?array
    {
        if (!$post) {
            return null;
        }

        $post->loadMissing('user');

        return [
            'id' => $post->id,
            'media_type' => $post->media_type,
            'media_url' => asset('storage/' . $post->image),
            'caption' => $post->caption,
            'detail_url' => route('posts.show', $post),
            'user' => [
                'name' => $post->user->name ?? 'Mahasiswa',
                'username' => $post->user->username ?? 'mahasiswa',
                'avatar_url' => $post->user->avatar_url ?? '',
                'profile_url' => $post->user ? route('profile.user', $post->user->username) : '#',
            ],
        ];
    }

    private function formatStory(?Story $story): ?array
    {
        if (!$story) {
            return null;
        }

        $story->loadMissing('user');

        return [
            'id' => $story->id,
            'media_type' => $story->media_type,
            'media_url' => asset('storage/' . $story->media_path),
            'username' => $story->user->username ?? 'user',
        ];
    }

    public function index(Request $request)
    {
        $me = Auth::user();
        $contacts = $this->buildContacts($me);

        $activeUser = null;
        $messages = collect();

        if ($request->filled('user')) {
            $activeUser = User::where('username', $request->user)->first();
        } elseif ($contacts->isNotEmpty()) {
            $activeUser = $contacts->first();
        }

        if ($activeUser) {
            Message::where('sender_id', $activeUser->id)
                ->where('receiver_id', $me->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);

            $messages = Message::with(['sharedPost.user', 'story.user'])
                ->where(function ($q) use ($me, $activeUser) {
                    $q->where('sender_id', $me->id)->where('receiver_id', $activeUser->id);
                })->orWhere(function ($q) use ($me, $activeUser) {
                    $q->where('sender_id', $activeUser->id)->where('receiver_id', $me->id);
                })->orderBy('created_at')->get();
        }

        return view('pages.messages', compact('contacts', 'activeUser', 'messages'));
    }

    public function popupContacts()
    {
        $me = Auth::user();
        $contacts = $this->buildContacts($me);

        $totalUnread = $contacts->sum('unread_count');

        $list = $contacts->map(function ($user) use ($me) {
            $preview = 'Mulai obrolan dengan @' . $user->username;
            if ($user->last_message) {
                $prefix = $user->last_message->sender_id === $me->id ? 'You: ' : '';
                if ($user->last_message->body) {
                    $bodyText = $user->last_message->body;
                } elseif ($user->last_message->story_id) {
                    $bodyText = 'Membalas Story';
                } elseif ($user->last_message->shared_post_id) {
                    $bodyText = 'Mengirim kiriman';
                } else {
                    $bodyText = '📎 Mengirim lampiran foto';
                }
                $preview = $prefix . $bodyText;
            }

            return [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'prodi' => $user->prodi,
                'avatar_url' => $user->avatar_url,
                'preview' => $preview,
                'unread_count' => $user->unread_count,
                'full_chat_url' => route('messages', ['user' => $user->username]),
            ];
        })->values();

        return response()->json([
            'total_unread' => $totalUnread,
            'contacts' => $list,
        ]);
    }

    public function popupThread(User $user)
    {
        $me = Auth::user();

        Message::where('sender_id', $user->id)
            ->where('receiver_id', $me->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = Message::with(['sharedPost.user', 'story.user'])
            ->where(function ($q) use ($me, $user) {
                $q->where('sender_id', $me->id)->where('receiver_id', $user->id);
            })->orWhere(function ($q) use ($me, $user) {
                $q->where('sender_id', $user->id)->where('receiver_id', $me->id);
            })->orderBy('created_at')->get()->map(function ($msg) use ($me) {
                return [
                    'id' => $msg->id,
                    'body' => $msg->body,
                    'attachment_url' => $msg->attachment ? asset('storage/' . $msg->attachment) : null,
                    'shared_post' => $this->formatSharedPost($msg->sharedPost),
                    'story' => $this->formatStory($msg->story),
                    'is_me' => $msg->sender_id === $me->id,
                    'time' => $msg->created_at->format('H:i'),
                ];
            });

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'prodi' => $user->prodi,
                'avatar_url' => $user->avatar_url,
                'profile_url' => route('profile.user', $user->username),
                'full_chat_url' => route('messages', ['user' => $user->username]),
            ],
            'messages' => $messages,
        ]);
    }

    public function popupSend(Request $request, User $user)
    {
        $request->validate([
            'body' => 'nullable|string|max:1000',
            'attachment' => 'nullable|image|max:4096',
        ]);

        if (!$request->filled('body') && !$request->hasFile('attachment')) {
            return response()->json(['error' => 'Pesan atau lampiran wajib diisi'], 422);
        }

        $attachmentPath = $request->hasFile('attachment')
            ? $request->file('attachment')->store('chat_attachments', 'public')
            : null;

        $msg = Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $user->id,
            'body' => $request->body,
            'attachment' => $attachmentPath,
        ]);

        return response()->json([
            'message' => [
                'id' => $msg->id,
                'body' => $msg->body,
                'attachment_url' => $attachmentPath ? asset('storage/' . $attachmentPath) : null,
                'shared_post' => null,
                'story' => null,
                'is_me' => true,
                'time' => $msg->created_at->format('H:i'),
            ],
        ], 201);
    }

    public function sharePost(Request $request, Post $post)
    {
        $data = $request->validate([
            'recipient_ids' => 'required|array|min:1',
            'recipient_ids.*' => 'integer|exists:users,id',
            'body' => 'nullable|string|max:1000',
        ]);

        $me = Auth::user();
        $recipientIds = collect($data['recipient_ids'])
            ->map(fn ($id) => (int) $id)
            ->filter(fn ($id) => $id !== $me->id)
            ->unique()
            ->values();

        if ($recipientIds->isEmpty()) {
            return response()->json(['error' => 'Pilih minimal satu penerima'], 422);
        }

        $recipients = User::whereIn('id', $recipientIds)
            ->whereNotNull('email_verified_at')
            ->get();

        foreach ($recipients as $recipient) {
            Message::create([
                'sender_id' => $me->id,
                'receiver_id' => $recipient->id,
                'body' => $data['body'] ?? null,
                'shared_post_id' => $post->id,
            ]);
        }

        return response()->json([
            'ok' => true,
            'sent_count' => $recipients->count(),
            'first_username' => $recipients->first()?->username,
        ]);
    }

    public function send(Request $request, User $user)
    {
        $request->validate([
            'body' => 'nullable|string|max:1000',
            'attachment' => 'nullable|image|max:4096',
        ]);

        if (!$request->filled('body') && !$request->hasFile('attachment')) {
            return back();
        }

        $attachmentPath = $request->hasFile('attachment')
            ? $request->file('attachment')->store('chat_attachments', 'public')
            : null;

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $user->id,
            'body' => $request->body,
            'attachment' => $attachmentPath,
        ]);

        return redirect()->route('messages', ['user' => $user->username]);
    }
}