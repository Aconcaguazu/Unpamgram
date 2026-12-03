@extends('layouts.app')
@section('title', 'Postingan @' . ($post->user->username ?? 'user') . ' - Linera')

@section('content')
<main class="min-h-[calc(100dvh-56px)] md:min-h-screen flex items-center justify-center px-3 md:px-8 py-6">
    <div class="w-full max-w-[920px] bg-navy-card border border-navy-border rounded-2xl overflow-hidden flex flex-col md:flex-row shadow-2xl">

        <!-- Media Postingan -->
        <div class="w-full md:w-[56%] bg-black flex items-center justify-center min-h-[280px] max-h-[55vh] md:max-h-[78vh]">
            @if($post->media_type === 'video')
                <video src="{{ asset('storage/' . $post->image) }}" controls playsinline preload="metadata"
                       class="max-w-full max-h-full object-contain"></video>
            @else
                <img src="{{ asset('storage/' . $post->image) }}" alt="Post"
                     class="max-w-full max-h-full object-contain">
            @endif
        </div>

        <!-- Detail, Komentar & Aksi -->
        <div class="flex-1 flex flex-col justify-between bg-navy-card max-h-[65vh] md:max-h-[78vh]">
            <div class="px-4 py-3 border-b border-navy-border flex items-center justify-between shrink-0">
                <a href="{{ route('profile.user', $post->user->username) }}" class="flex items-center gap-3 min-w-0">
                    <img src="{{ $post->user->avatar_url }}" alt="{{ $post->user->username }}"
                         class="w-9 h-9 rounded-full object-cover shrink-0">
                    <div class="min-w-0">
                        <div class="text-xs font-bold text-white truncate">{{ $post->user->username }}</div>
                        <div class="text-[10px] text-unpam-blue truncate">{{ $post->user->prodi }}</div>
                    </div>
                </a>
                <a href="{{ url()->previous() }}" title="Kembali"
                class="text-slate-400 hover:text-white text-lg leading-none transition">
                    <i class="fa-solid fa-xmark"></i>
                </a>
            </div>

            <div class="flex-1 overflow-y-auto px-4 py-3 space-y-3 text-xs">
                @if($post->caption)
                    <div class="flex items-start gap-2.5 pb-3 border-b border-navy-border/60 leading-relaxed">
                        <img src="{{ $post->user->avatar_url }}" alt="{{ $post->user->username }}"
                             class="w-7 h-7 rounded-full object-cover shrink-0 mt-0.5">
                        <div>
                            <a href="{{ route('profile.user', $post->user->username) }}" class="font-bold text-white hover:underline mr-1.5">
                                {{ $post->user->username }}
                            </a>
                            <span class="text-slate-200 whitespace-pre-line">{{ $post->caption }}</span>
                            <div class="text-[10px] text-slate-500 mt-1">{{ $post->created_at->diffForHumans() }}</div>
                        </div>
                    </div>
                @endif

                <div id="detailPageCommentsList" class="space-y-2.5">
                    @forelse($post->comments as $comment)
                        <div class="leading-relaxed">
                            <a href="{{ route('profile.user', $comment->user->username) }}" class="font-bold text-white hover:underline mr-1.5">
                                {{ $comment->user->username }}
                            </a>
                            <span class="text-slate-200">{{ $comment->body }}</span>
                        </div>
                    @empty
                        <div id="emptyDetailComments" class="text-slate-400 text-center py-6">
                            Belum ada komentar.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="p-3.5 border-t border-navy-border bg-navy-sidebar/40 space-y-2.5 shrink-0">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <button type="button" id="detailPageLikeBtn"
                                data-like-url="{{ route('posts.like', $post) }}"
                                class="text-xl text-slate-100 hover:text-unpam-blue transition">
                            <i class="{{ $post->isLikedBy(Auth::user()) ? 'fa-solid text-unpam-blue' : 'fa-regular' }} fa-heart"></i>
                        </button>
                        <button type="button"
                                data-post-id="{{ $post->id }}"
                                data-post-url="{{ route('posts.show', $post) }}"
                                class="open-share-modal text-xl text-slate-100 hover:text-unpam-blue transition"
                                title="Kirim ke DM">
                            <i class="fa-regular fa-paper-plane"></i>
                        </button>
                    </div>
                    <span class="text-xs font-bold text-white">
                        <span id="detailPageLikesCount">{{ $post->likes->count() }}</span> likes
                    </span>
                </div>

                <form id="detailPageCommentForm" action="{{ route('posts.comment', $post) }}" method="POST"
                      class="flex items-center gap-2 pt-1">
                    @csrf
                    <input type="text" id="detailPageCommentInput" name="body" required maxlength="500"
                           placeholder="Tambahkan komentar..."
                           class="flex-1 bg-navy-search border border-navy-border rounded-full px-3.5 py-2 text-xs text-white outline-none focus:border-unpam-blue">
                    <button type="submit" id="detailPageCommentBtn"
                            class="text-unpam-blue hover:text-white font-semibold text-xs px-2 transition">
                        Post
                    </button>
                </form>
            </div>
        </div>
    </div>
</main>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const likeBtn = document.getElementById('detailPageLikeBtn');
    const likesCountEl = document.getElementById('detailPageLikesCount');
    const commentForm = document.getElementById('detailPageCommentForm');
    const commentInput = document.getElementById('detailPageCommentInput');
    const commentBtn = document.getElementById('detailPageCommentBtn');
    const commentsList = document.getElementById('detailPageCommentsList');

    likeBtn?.addEventListener('click', async () => {
        const url = likeBtn.dataset.likeUrl;
        if (!url) return;

        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            if (!res.ok) return;
            const data = await res.json();
            const icon = likeBtn.querySelector('i');
            if (icon) {
                icon.classList.toggle('fa-solid', Boolean(data.liked));
                icon.classList.toggle('fa-regular', !data.liked);
                icon.classList.toggle('text-unpam-blue', Boolean(data.liked));
            }
            if (likesCountEl && typeof data.count !== 'undefined') {
                likesCountEl.textContent = data.count;
            }
        } catch (err) {
            console.error(err);
        }
    });

    commentForm?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const body = (commentInput?.value || '').trim();
        if (!body) return;

        commentBtn.disabled = true;
        try {
            const res = await fetch(commentForm.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ body })
            });
            if (!res.ok) return;
            const data = await res.json();

            document.getElementById('emptyDetailComments')?.remove();
            const row = document.createElement('div');
            row.className = 'leading-relaxed';
            row.innerHTML = `<span class="font-bold text-white mr-1.5">${data.username}</span><span class="text-slate-200">${data.body}</span>`;
            commentsList.appendChild(row);
            commentInput.value = '';
            commentsList.scrollTop = commentsList.scrollHeight;
        } catch (err) {
            console.error(err);
        } finally {
            commentBtn.disabled = false;
        }
    });
});
</script>
@endpush
@endsection