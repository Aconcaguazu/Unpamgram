<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $me = Auth::user();

        // Daftar kontak mahasiswa lain yang terverifikasi
        $contacts = User::where('id', '!=', $me->id)
            ->whereNotNull('email_verified_at')
            ->get()
            ->map(function ($user) use ($me) {
                $lastMsg = Message::where(function ($q) use ($me, $user) {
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

        $activeUser = null;
        $messages = collect();

        if ($request->filled('user')) {
            $activeUser = User::where('username', $request->user)->first();
        } elseif ($contacts->isNotEmpty()) {
            $activeUser = $contacts->first();
        }

        if ($activeUser) {
            // Tandai pesan masuk sebagai sudah dibaca
            Message::where('sender_id', $activeUser->id)
                ->where('receiver_id', $me->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);

            $messages = Message::where(function ($q) use ($me, $activeUser) {
                $q->where('sender_id', $me->id)->where('receiver_id', $activeUser->id);
            })->orWhere(function ($q) use ($me, $activeUser) {
                $q->where('sender_id', $activeUser->id)->where('receiver_id', $me->id);
            })->orderBy('created_at')->get();
        }

        return view('pages.messages', compact('contacts', 'activeUser', 'messages'));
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