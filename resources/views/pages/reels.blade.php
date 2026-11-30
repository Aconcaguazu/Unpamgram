@extends('layouts.app')
@section('title', 'Unpamgram - Reels')

@section('content')
<main class="h-[calc(100dvh-56px)] md:h-screen w-full flex justify-center items-center relative overflow-hidden bg-black md:bg-navy-bg">

    @if(session('success'))
        <div class="fixed top-4 left-4 right-36 md:left-24 md:right-auto z-40 p-3 rounded-xl bg-emerald-500/20 border border-emerald-500/40 text-emerald-300 text-xs backdrop-blur-md">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tombol Pintas ke Modal Create Utama -->
    <button type="button"
            class="open-upload-trigger fixed top-4 right-4 md:top-6 md:right-8 z-30 bg-unpam-blue hover:bg-unpam-hover text-white text-xs font-semibold px-3.5 py-2 rounded-full shadow-lg flex items-center gap-2 transition">
        <i class="fa-solid fa-plus"></i> <span>Buat Video</span>
    </button>

    <div id="reelsFeed" class="h-full w-full max-w-[900px] overflow-y-scroll snap-y snap-mandatory no-scrollbar">
        @forelse($reels as $reel)
        <section class="reel-card h-full w-full snap-center flex justify-center items-center md:gap-4 relative md:py-5">
            <div class="relative w-full h-full md:w-[400px] md:h-[88vh] md:rounded-xl overflow-hidden bg-black shadow-2xl flex items-center justify-center">
                <video src="{{ asset('storage/' . $reel->image) }}" preload="metadata" class="reel-video w-full h-full object-cover cursor-pointer" loop muted playsinline></video>

                <div class="absolute bottom-4 left-4 right-16 z-20 text-white drop-shadow">
                    <a href="{{ route('profile.user', $reel->user->username) }}" class="flex items-center gap-2 mb-2">
                        <img src="{{ $reel->user->avatar_url }}" alt="{{ $reel->user->username }}" class="w-8 h-8 rounded-full object-cover">
                        <span class="text-xs font-bold">{{ $reel->user->username }}</span>
                        <span class="text-[10px] bg-unpam-blue/80 px-2 py-0.5 rounded">{{ $reel->user->prodi }}</span>
                    </a>
                    @if($reel->caption)
                        <p class="text-xs leading-relaxed">{{ $reel->caption }}</p>
                    @endif
                </div>
            </div>

            <!-- Action Buttons (Terhubung ke Like & Bottom-Sheet Komentar) -->
            <div class="absolute right-3 bottom-20 md:static flex flex-col items-center gap-5 z-20 text-white">
                <button type="button" data-like-url="{{ route('posts.like', $reel) }}" class="reel-like-btn flex flex-col items-center gap-1 text-xl active:scale-110 transition">
                    <i class="{{ $reel->isLikedBy(Auth::user()) ? 'fa-solid text-unpam-blue' : 'fa-regular' }} fa-heart"></i>
                    <span class="text-[11px] font-semibold reel-like-count">{{ $reel->likes->count() }}</span>
                </button>

                <button type="button" data-post-url="{{ route('posts.show', $reel) }}" class="open-comment-sheet flex flex-col items-center gap-1 text-xl active:scale-110 transition">
                    <i class="fa-regular fa-comment"></i>
                    <span class="text-[11px] font-semibold comments-count-label">{{ $reel->comments->count() }}</span>
                </button>

                <a href="{{ route('profile.user', $reel->user->username) }}">
                    <img src="{{ $reel->user->avatar_url }}" alt="Creator" class="w-7 h-7 rounded-md border-2 border-white object-cover">
                </a>
            </div>
        </section>
        @empty
        <div class="h-full flex flex-col items-center justify-center text-center px-6">
            <i class="fa-solid fa-clapperboard text-4xl text-unpam-blue mb-3"></i>
            <h3 class="text-sm font-bold text-white">Belum ada video Reels</h3>
            <p class="text-xs text-slate-400 mt-1 mb-4">Upload video lewat tombol Create untuk muncul di Reels, Beranda, dan Profil sekaligus.</p>
            <button type="button" class="open-upload-trigger bg-unpam-blue hover:bg-unpam-hover text-white text-xs font-semibold px-4 py-2 rounded-lg">
                Upload Video Pertama
            </button>
        </div>
        @endforelse
    </div>

    <!-- Desktop Up/Down Controls -->
    @if($reels->count() > 1)
    <div class="hidden md:flex fixed right-8 top-1/2 -translate-y-1/2 flex-col gap-3 z-30">
        <button type="button" id="prevReelBtn" class="bg-navy-card hover:bg-unpam-blue border border-navy-border text-white w-9 h-9 rounded-full flex items-center justify-center transition">
            <i class="fa-solid fa-chevron-up"></i>
        </button>
        <button type="button" id="nextReelBtn" class="bg-navy-card hover:bg-unpam-blue border border-navy-border text-white w-9 h-9 rounded-full flex items-center justify-center transition">
            <i class="fa-solid fa-chevron-down"></i>
        </button>
    </div>
    @endif
</main>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

        // Putar hanya video yang sedang tampil di layar agar ringan di HP/ngrok
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                const video = entry.target;
                if (entry.isIntersecting) {
                    video.play().catch(() => {});
                } else {
                    video.pause();
                }
            });
        }, { threshold: 0.65 });

        document.querySelectorAll('.reel-video').forEach(video => {
            observer.observe(video);
            video.addEventListener('click', () => {
                video.muted = !video.muted;
            });
        });

        // Toggle Like/Unlike Reel via AJAX (Terhubung ke posts.like)
        document.querySelectorAll('.reel-like-btn').forEach(btn => {
            btn.addEventListener('click', async () => {
                const url = btn.dataset.likeUrl;
                if (!url) return;

                const res = await fetch(url, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
                });
                const data = await res.json();
                const icon = btn.querySelector('i');

                if (data.liked) {
                    icon.classList.replace('fa-regular', 'fa-solid');
                    icon.classList.add('text-unpam-blue');
                } else {
                    icon.classList.replace('fa-solid', 'fa-regular');
                    icon.classList.remove('text-unpam-blue');
                }
                btn.querySelector('.reel-like-count').textContent = data.count;
            });
        });

        // Navigasi tombol atas/bawah Desktop
        const reelsFeed = document.getElementById('reelsFeed');
        document.getElementById('nextReelBtn')?.addEventListener('click', () => {
            reelsFeed.scrollBy({ top: reelsFeed.clientHeight, behavior: 'smooth' });
        });
        document.getElementById('prevReelBtn')?.addEventListener('click', () => {
            reelsFeed.scrollBy({ top: -reelsFeed.clientHeight, behavior: 'smooth' });
        });
    });
</script>
@endpush
@endsection