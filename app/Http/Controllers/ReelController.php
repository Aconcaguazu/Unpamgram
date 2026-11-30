<?php

namespace App\Http\Controllers;

use App\Models\Post;

class ReelController extends Controller
{
    public function index()
    {
        $reels = Post::with(['user', 'likes', 'comments'])
            ->where('media_type', 'video')
            ->latest()
            ->get();

        return view('pages.reels', compact('reels'));
    }
}