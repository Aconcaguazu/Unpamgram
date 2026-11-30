@extends('layouts.app')
@section('title', 'Unpamgram - Home')

@section('content')
<div class="flex justify-center px-0 sm:px-4 py-4 md:py-8">
    <main class="w-full max-w-[470px]">
        @if(session('success'))
            <div class="mx-3 sm:mx-0 mb-4 p-3 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mx-3 sm:mx-0 mb-4 p-3 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-xs">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- Mahasiswa UNPAM Aktif (Stories Bar Dinamis) -->
        <section class="flex gap-4 overflow-x-auto no-scrollbar px-4 sm:px-0 pb-4 border-b border-navy-border/60 sm:border-none">
            <a href="{{ route('profile') }}" class="flex flex-col items-center gap-1.5 min-w-[66px]">
                <div class="w-16 h-16 rounded-full p-[2px] bg-gradient-to-tr from-unpam-blue to-sky-400">
                    <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->username }}" class="w-full h-full rounded-full object-cover border-2 border-navy-bg">
                </div>
                <span class="text-[11px] text-slate-300 max-w-[66px] truncate">Kamu</span>
            </a>

            @foreach($suggestedUsers as $mhs)
            <a href="{{ route('profile.user', $mhs->username) }}" class="flex flex-col items-center gap-1.5 min-w-[66px] group">
                <div class="w-16 h-16 rounded-full p-[2px] bg-gradient-to-tr from-unpam-blue via-[#41B06E] to-[#1E3E62] group-hover:scale-105 transition">
                    <img src="{{ $mhs->avatar_url }}" alt="{{ $mhs->username }}" class="w-full h-full rounded-full object-cover border-2 border-navy-bg">
                </div>
                <span class="text-[11px] text-slate-400 max-w-[66px] truncate">{{ $mhs->username }}</span>
            </a>
            @endforeach
        </section>

        <!-- Feed Posts Stream (Semua Foto & Video) -->
        <div id="postsStream" class="mt-2 sm:mt-4">
            @forelse($posts as $post)
            <article class="post-card border-b border-navy-border pb-6 mb-6" data-post-id="{{ $post->id }}">
                <div class="flex justify-between items-center px-3 sm:px-0 py-2.5">
                    <a href="{{ route('profile.user', $post->user->username) }}" class="flex items-center gap-2.5">
                        <img src="{{ $post->user->avatar_url }}" alt="{{ $post->user->username }}" class="w-8 h-8 rounded-full object-cover">
                        <div>
                            <div class="text-xs flex items-center gap-1.5">
                                <span class="font-semibold text-slate-100">{{ $post->user->username }}</span>
                                <span class="text-[10px] px-1.5 py-0.5 rounded bg-unpam-blue/15 text-unpam-blue font-medium">{{ $post->user->prodi }}</span>
                                <span class="text-slate-400">• {{ $post->created_at->diffForHumans(null, true, true) }}</span>
                            </div>
                            @if($post->location)
                                <div class="text-[11px] text-slate-400">{{ $post->location }}</div>
                            @endif
                        </div>
                    </a>
                </div>

                <!-- Media Post (Foto atau Video) -->
                <div class="w-full sm:rounded overflow-hidden border-y sm:border border-navy-border bg-black">
                    @if($post->media_type === 'video')
                        <video src="{{ asset('storage/' . $post->image) }}" controls playsinline preload="metadata" class="w-full max-h-[580px] object-contain block bg-black"></video>
                    @else
                        <img src="{{ asset('storage/' . $post->image) }}" alt="Post" class="w-full max-h-[580px] object-cover block">
                    @endif
                </div>

                <!-- Action Icons -->
                <div class="flex justify-between items-center px-3 sm:px-0 py-2.5">
                    <div class="flex items-center gap-4">
                        <button type="button" class="like-btn text-[22px] text-slate-100 hover:text-slate-400 transition" data-url="{{ route('posts.like', $post) }}">
                            <i class="{{ $post->isLikedBy(Auth::user()) ? 'fa-solid text-unpam-blue' : 'fa-regular' }} fa-heart"></i>
                        </button>
                        <button type="button" data-post-url="{{ route('posts.show', $post) }}" class="open-comment-sheet text-[22px] text-slate-100 hover:text-slate-400 transition">
                            <i class="fa-regular fa-comment"></i>
                        </button>
                    </div>
                </div>

                <!-- Likes, Caption & Komentar -->
                <div class="post-details px-3 sm:px-0 text-xs leading-relaxed">
                    <p class="mb-1.5">
                        <strong><span class="likes-number">{{ $post->likes->count() }}</span> likes</strong>
                    </p>

                    @if($post->caption)
                    <div class="caption mb-1.5">
                        <a href="{{ route('profile.user', $post->user->username) }}" class="font-semibold mr-1.5">{{ $post->user->username }}</a>
                        {{ $post->caption }}
                    </div>
                    @endif

                    @if($post->comments->count() > 0)
                        <button type="button" data-post-url="{{ route('posts.show', $post) }}" class="open-comment-sheet text-slate-400 hover:text-slate-200 text-[11px] block mb-1">
                            Lihat semua <span class="comments-count-label">{{ $post->comments->count() }}</span> komentar
                        </button>
                    @endif

                    <div class="comments-list space-y-1 mt-1">
                        @foreach($post->comments->take(2) as $comment)
                        <div>
                            <a href="{{ route('profile.user', $comment->user->username) }}" class="font-semibold mr-1.5 hover:underline">{{ $comment->user->username }}</a>
                            <span class="text-slate-200">{{ $comment->body }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>
            </article>
            @empty
            <div class="text-center py-16 px-4 bg-navy-card/50 border border-navy-border rounded-2xl mx-3 sm:mx-0">
                <i class="fa-regular fa-images text-4xl text-unpam-blue mb-3"></i>
                <h3 class="text-sm font-bold text-white">Belum ada postingan</h3>
                <p class="text-xs text-slate-400 mt-1 mb-4">Jadilah mahasiswa UNPAM pertama yang membagikan momen hari ini!</p>
                <button type="button" class="open-upload-trigger bg-unpam-blue hover:bg-unpam-hover text-white text-xs font-semibold px-4 py-2 rounded-lg">
                    Buat Postingan Pertama
                </button>
            </div>
            @endforelse
        </div>
    </main>

    <!-- Sidebar Kanan (Data Mahasiswa Login Asli) -->
    <aside class="hidden lg:flex w-80 pl-10 pt-4 flex-col gap-5">
        <a href="{{ route('profile') }}" class="flex items-center gap-3">
            <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="w-11 h-11 rounded-full object-cover ring-1 ring-unpam-blue">
            <div class="flex-1 min-w-0">
                <div class="text-xs font-semibold truncate">{{ Auth::user()->username }}</div>
                <div class="text-xs text-slate-400 truncate">{{ Auth::user()->name }}</div>
                <div class="text-[10px] text-unpam-blue font-medium">NIM {{ Auth::user()->nim }} • {{ Auth::user()->prodi }}</div>
            </div>
        </a>

        @if($suggestedUsers->count() > 0)
        <div class="flex flex-col gap-3">
            <span class="text-xs font-semibold text-slate-400">Mahasiswa UNPAM Lainnya</span>
            @foreach($suggestedUsers as $mhs)
            <div class="flex items-center justify-between gap-2">
                <a href="{{ route('profile.user', $mhs->username) }}" class="flex items-center gap-2.5 min-w-0">
                    <img src="{{ $mhs->avatar_url }}" alt="{{ $mhs->username }}" class="w-9 h-9 rounded-full object-cover shrink-0">
                    <div class="min-w-0">
                        <div class="text-xs font-semibold truncate">{{ $mhs->username }}</div>
                        <div class="text-[11px] text-slate-400 truncate">{{ $mhs->prodi }}</div>
                    </div>
                </a>
                <form action="{{ route('users.follow', $mhs) }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs font-semibold {{ Auth::user()->isFollowing($mhs) ? 'text-slate-400' : 'text-unpam-blue hover:text-white' }}">
                        {{ Auth::user()->isFollowing($mhs) ? 'Following' : 'Follow' }}
                    </button>
                </form>
            </div>
            @endforeach
        </div>
        @endif

        <footer class="text-[11px] text-slate-500 leading-relaxed pt-2">
            <div class="uppercase">© 2026 UNPAMGRAM FROM UNPAM TI</div>
        </footer>
    </aside>
</div>
@endsection