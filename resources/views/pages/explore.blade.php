@extends('layouts.app')
@section('title', 'Unpamgram - Explore')

@section('content')
<main class="flex flex-col items-center pb-10">
    <header class="w-full px-4 py-3 md:py-4 flex justify-center sticky top-14 md:top-0 bg-navy-bg/95 backdrop-blur-md z-30">
        <form action="{{ route('explore') }}" method="GET" class="relative w-full max-w-md">
            <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
            <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari postingan atau username mahasiswa..."
                   class="w-full bg-navy-search border border-navy-border rounded-full py-2.5 pl-11 pr-10 text-sm text-slate-100 outline-none focus:border-unpam-blue transition">
            @if(!empty($search))
                <a href="{{ route('explore') }}" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white text-xs">
                    <i class="fa-solid fa-xmark"></i>
                </a>
            @endif
        </form>
    </header>

    <!-- Grid Explore (Foto & Video) -->
    <section class="w-full max-w-[935px] px-2 sm:px-5 pt-2 grid grid-cols-2 sm:grid-cols-3 gap-1.5 sm:gap-4">
        @forelse($posts as $post)
        <div data-post-url="{{ route('posts.show', $post) }}" class="open-post-detail group relative aspect-square rounded-md sm:rounded-lg overflow-hidden cursor-pointer bg-navy-card border border-navy-border">
            @if($post->media_type === 'video')
                <video src="{{ asset('storage/' . $post->image) }}#t=0.5" muted preload="metadata" class="w-full h-full object-cover block group-hover:scale-105 transition duration-300"></video>
                <span class="absolute top-2 right-2 text-white drop-shadow text-xs z-10">
                    <i class="fa-solid fa-clapperboard"></i>
                </span>
            @else
                <img src="{{ asset('storage/' . $post->image) }}" alt="Explore" class="w-full h-full object-cover block group-hover:scale-105 transition duration-300">
            @endif

            <div class="absolute inset-0 bg-navy-bg/70 flex flex-col justify-center items-center opacity-0 group-hover:opacity-100 transition duration-200 p-3 text-center">
                <div class="flex gap-5 text-white font-bold text-sm">
                    <span><i class="fa-solid fa-heart mr-1"></i> {{ $post->likes->count() }}</span>
                    <span><i class="fa-solid fa-comment mr-1"></i> {{ $post->comments->count() }}</span>
                </div>
                <span class="text-xs font-semibold text-unpam-blue mt-1.5">{{ '@' . $post->user->username }}</span>
                @if($post->caption)
                    <p class="text-[11px] text-slate-300 line-clamp-2 mt-1">{{ $post->caption }}</p>
                @endif
            </div>
        </div>
        @empty
        <div class="col-span-2 sm:col-span-3 text-center py-16 text-xs text-slate-400">
            Belum ada postingan ditemukan.
        </div>
        @endforelse
    </section>
</main>
@endsection