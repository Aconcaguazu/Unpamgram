@extends('layouts.app')
@section('title', 'Linera - Beranda')

@section('content')
<div class="max-w-[1020px] mx-auto px-3 sm:px-6 py-4 md:py-7 flex justify-center gap-12">

    <!-- CENTER FEED COLUMN -->
    <div class="w-full max-w-[470px]">

        @if(session('success'))
            <div class="mb-4 p-3 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-300 text-xs">
                {{ session('success') }}
            </div>
        @endif

        <!-- SNAPGRAM / STORY BAR -->
        <div id="storyTray" class="flex items-center gap-4 overflow-x-auto no-scrollbar pb-3 mb-4 border-b border-navy-border/60">

            <!-- 1. STORY KAMU (PALING KIRI) -->
            <div class="flex flex-col items-center gap-1.5 shrink-0 w-[68px]">
                <div class="relative">
                    <button type="button"
                            id="myStoryTriggerBtn"
                            data-has-story="{{ $myStoryBucket ? '1' : '0' }}"
                            class="p-[2.5px] rounded-full transition active:scale-95 {{ $myStoryBucket ? 'bg-gradient-to-tr from-amber-400 via-rose-500 to-fuchsia-600' : 'bg-navy-border' }}">
                        <div class="p-[2px] rounded-full bg-navy-bg">
                            <img src="{{ Auth::user()->avatar_url }}" alt="Kamu"
                                 class="w-14 h-14 rounded-full object-cover">
                        </div>
                    </button>

                    <!-- Tombol + Tambah Story -->
                    <button type="button"
                            data-create-mode="story"
                            title="Buat Story baru"
                            class="open-create-mode absolute -bottom-0.5 -right-0.5 w-5 h-5 rounded-full bg-unpam-blue hover:bg-unpam-hover text-white border-2 border-navy-bg flex items-center justify-center text-[10px] shadow">
                        <i class="fa-solid fa-plus"></i>
                    </button>
                </div>
                <span class="text-[11px] text-slate-200 truncate w-full text-center">Kamu</span>
            </div>

            <!-- 2. STORY TEMAN YANG DI-FOLLOW -->
            @foreach($friendStoryBuckets as $bucket)
                <button type="button"
                        data-story-user-id="{{ $bucket['user_id'] }}"
                        class="friend-story-btn flex flex-col items-center gap-1.5 shrink-0 w-[68px] group transition active:scale-95">
                    <div class="story-ring-wrap p-[2.5px] rounded-full transition {{ $bucket['has_unseen'] ? 'bg-gradient-to-tr from-amber-400 via-rose-500 to-fuchsia-600' : 'bg-slate-600/80' }}">
                        <div class="p-[2px] rounded-full bg-navy-bg">
                            <img src="{{ $bucket['avatar_url'] }}" alt="{{ $bucket['username'] }}"
                                 class="w-14 h-14 rounded-full object-cover">
                        </div>
                    </div>
                    <span class="story-username-label text-[11px] truncate w-full text-center {{ $bucket['has_unseen'] ? 'text-white font-medium' : 'text-slate-400' }}">
                        {{ $bucket['username'] }}
                    </span>
                </button>
            @endforeach
        </div>

        <!-- POSTS FEED -->
        <div class="space-y-6">
            @forelse($posts as $post)
            <article class="post-card border-b border-navy-border pb-5">
                <!-- Post Header -->
                <div class="flex items-center justify-between py-2.5">
                    <a href="{{ route('profile.user', $post->user->username) }}" class="flex items-center gap-2.5">
                        <img src="{{ $post->user->avatar_url }}" alt="{{ $post->user->username }}" class="w-8 h-8 rounded-full object-cover ring-1 ring-unpam-blue/50">
                        <div>
                            <div class="flex items-center gap-1.5">
                                <span class="text-xs font-bold text-slate-100 hover:text-unpam-blue">{{ $post->user->username }}</span>
                                <span class="text-slate-500 text-xs">•</span>
                                <span class="text-[11px] text-slate-400">{{ $post->created_at->diffForHumans(null, true, true) }}</span>
                            </div>
                            <span class="text-[10px] text-unpam-blue block">
                                {{ $post->location ?: $post->user->prodi }}
                            </span>
                        </div>
                    </a>

                    @if($post->user_id === Auth::id())
                    <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Hapus postingan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-slate-400 hover:text-red-400 text-xs px-2 py-1" title="Hapus Postingan">
                            <i class="fa-regular fa-trash-can"></i>
                        </button>
                    </form>
                    @endif
                </div>

                <!-- Post Media (Double-Tap Like Support) -->
                <div class="double-tap-like-target relative rounded-xl overflow-hidden border border-navy-border bg-black flex items-center justify-center max-h-[580px] select-none cursor-pointer"
                     data-like-url="{{ route('posts.like', $post) }}">
                    @if($post->media_type === 'video')
                        <video src="{{ asset('storage/' . $post->image) }}" controls playsinline preload="metadata" class="w-full max-h-[580px] object-contain"></video>
                    @else
                        <img src="{{ asset('storage/' . $post->image) }}" alt="Post" class="w-full max-h-[580px] object-cover">
                    @endif
                </div>

                <!-- Action Bar -->
                <div class="flex items-center justify-between pt-3 pb-1.5">
                    <div class="flex items-center gap-4 text-xl">
                        <button type="button" data-like-url="{{ route('posts.like', $post) }}" class="like-btn text-slate-100 hover:text-unpam-blue transition active:scale-110">
                            <i class="{{ $post->isLikedBy(Auth::user()) ? 'fa-solid text-unpam-blue' : 'fa-regular' }} fa-heart"></i>
                        </button>
                        <button type="button" data-post-url="{{ route('posts.show', $post) }}" class="open-comment-sheet text-slate-100 hover:text-unpam-blue transition">
                            <i class="fa-regular fa-comment"></i>
                        </button>
                        <button type="button"
                                data-post-id="{{ $post->id }}"
                                data-post-url="{{ route('posts.show', $post) }}"
                                class="open-share-modal text-slate-100 hover:text-unpam-blue transition"
                                title="Kirim ke DM">
                            <i class="fa-regular fa-paper-plane"></i>
                        </button>
                    </div>
                </div>

                <!-- Likes Count -->
                <div class="text-xs font-bold text-slate-100 mb-1">
                    <span class="likes-number">{{ $post->likes->count() }}</span> likes
                </div>

                <!-- Caption (Maksimal 50 kata + "... selengkapnya") -->
                @if($post->caption)
                    @php
                        $rawCaption = trim($post->caption);
                        $words = preg_split('/\s+/u', $rawCaption, -1, PREG_SPLIT_NO_EMPTY);
                        $isLongCaption = count($words) > 50;
                        $shortCaption = $isLongCaption ? implode(' ', array_slice($words, 0, 50)) : $rawCaption;
                    @endphp
                    <div class="caption-wrapper text-xs leading-relaxed text-slate-200 mb-1.5">
                        <a href="{{ route('profile.user', $post->user->username) }}" class="font-bold text-white mr-1">{{ $post->user->username }}</a>
                        @if($isLongCaption)
                            <span class="caption-short">{{ $shortCaption }}<button type="button" class="expand-caption-btn text-slate-400 hover:text-slate-200 font-medium ml-1 cursor-pointer">... selengkapnya</button></span>
                            <span class="caption-full hidden whitespace-pre-line">{{ $rawCaption }}</span>
                        @else
                            <span class="whitespace-pre-line">{{ $rawCaption }}</span>
                        @endif
                    </div>
                @endif

                <!-- Trigger Pop-up Semua Komentar -->
                <div class="mt-1">
                    <button type="button" data-post-url="{{ route('posts.show', $post) }}" class="open-comment-sheet text-xs text-slate-400 hover:text-slate-200 transition">
                        @if($post->comments->count() > 0)
                            Lihat semua <span class="comments-count-label">{{ $post->comments->count() }}</span> komentar...
                        @else
                            Tambahkan komentar...
                        @endif
                    </button>
                </div>
            </article>
            @empty
            <div class="text-center py-16 bg-navy-card border border-navy-border rounded-2xl p-6">
                <i class="fa-solid fa-camera-retro text-4xl text-unpam-blue mb-3"></i>
                <h3 class="text-base font-bold text-white">Belum ada postingan kampus</h3>
                <p class="text-xs text-slate-400 mt-1 mb-4">Jadilah mahasiswa UNPAM pertama yang membagikan foto atau video kegiatanmu!</p>
                <button type="button" data-create-mode="post" class="open-create-mode bg-unpam-blue hover:bg-unpam-hover text-white text-xs font-semibold px-4 py-2 rounded-lg">
                    Buat Postingan Pertama
                </button>
            </div>
            @endforelse
        </div>
    </div>

    <!-- RIGHT SIDEBAR (Desktop Only) -->
    <aside class="hidden lg:block w-[300px] shrink-0 pt-2">
        <div class="flex items-center justify-between mb-5">
            <a href="{{ route('profile') }}" class="flex items-center gap-3">
                <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->username }}" class="w-11 h-11 rounded-full object-cover ring-2 ring-unpam-blue/60">
                <div>
                    <div class="text-xs font-bold text-white">{{ Auth::user()->username }}</div>
                    <div class="text-[11px] text-slate-400">{{ Auth::user()->name }}</div>
                </div>
            </a>
            <a href="{{ route('profile') }}" class="text-xs font-semibold text-unpam-blue hover:text-white">Profil</a>
        </div>

        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-bold text-slate-400">Mahasiswa UNPAM Lainnya</span>
            <a href="{{ route('explore') }}" class="text-[11px] font-semibold text-slate-200 hover:text-unpam-blue">Lihat Semua</a>
        </div>

        <div class="space-y-3">
            @foreach($suggestedUsers as $sUser)
            <div class="flex items-center justify-between">
                <a href="{{ route('profile.user', $sUser->username) }}" class="flex items-center gap-2.5">
                    <img src="{{ $sUser->avatar_url }}" alt="{{ $sUser->username }}" class="w-8 h-8 rounded-full object-cover">
                    <div>
                        <div class="text-xs font-semibold text-slate-100 hover:underline">{{ $sUser->username }}</div>
                        <div class="text-[10px] text-slate-400">{{ $sUser->prodi }}</div>
                    </div>
                </a>
                <form action="{{ route('users.follow', $sUser) }}" method="POST">
                    @csrf
                    <button type="submit" class="text-[11px] font-bold text-unpam-blue hover:text-white">
                        Follow
                    </button>
                </form>
            </div>
            @endforeach
        </div>

        <div class="mt-8 text-[11px] text-slate-500 leading-relaxed">
            © 2026 Linera • Jejaring Sosial Mahasiswa Universitas Pamulang
        </div>
    </aside>
</div>

<!-- FULLSCREEN SNAPGRAM / STORY VIEWER ALA INSTAGRAM -->
<div id="storyViewerOverlay" class="fixed inset-0 z-[95] bg-[#121212] hidden flex-col items-center justify-center select-none">

    <!-- Top Brand & Close Button (Desktop) -->
    <div class="hidden md:flex fixed top-5 left-6 right-6 items-center justify-between z-30 pointer-events-none">
        <div class="flex items-center gap-2 pointer-events-auto">
            <i class="fa-solid fa-graduation-cap text-xl text-unpam-blue"></i>
            <span class="text-lg font-extrabold text-white tracking-tight">Linera</span>
        </div>
        <button type="button" id="closeStoryViewerBtn"
                class="pointer-events-auto w-10 h-10 rounded-full hover:bg-white/10 text-white text-3xl leading-none flex items-center justify-center transition">
            ×
        </button>
    </div>

    <!-- Main Stage -->
    <div class="w-full h-full flex items-center justify-center gap-6 px-2 md:px-10 relative">

        <!-- Preview Kartu Sebelumnya (Desktop) -->
        <div id="prevStoryPreviewCard"
             class="hidden lg:flex w-[190px] h-[340px] rounded-2xl bg-neutral-900 border border-white/10 overflow-hidden relative cursor-pointer opacity-60 hover:opacity-90 transition items-center justify-center shrink-0">
            <img id="prevPreviewMedia" src="" alt="" class="w-full h-full object-cover blur-[1px] brightness-50">
            <div class="absolute inset-0 flex flex-col items-center justify-center gap-2 p-3 text-center">
                <img id="prevPreviewAvatar" src="" alt="" class="w-12 h-12 rounded-full object-cover ring-2 ring-rose-500">
                <span id="prevPreviewUsername" class="text-xs font-bold text-white truncate max-w-full"></span>
                <span id="prevPreviewTime" class="text-[10px] text-slate-300"></span>
            </div>
        </div>

        <!-- Tombol Navigasi Kiri (Desktop) -->
        <button type="button" id="storyPrevArrowBtn"
                class="hidden md:flex w-9 h-9 rounded-full bg-white/85 hover:bg-white text-black items-center justify-center shadow-lg transition shrink-0 z-20">
            <i class="fa-solid fa-chevron-left text-xs"></i>
        </button>

        <!-- KARTU STORY UTAMA -->
        <div id="activeStoryCard"
             class="relative w-full h-full md:w-[400px] md:h-[88vh] md:max-h-[740px] md:rounded-2xl overflow-hidden bg-black shadow-2xl flex flex-col justify-between">

            <!-- Progress Bars + User Header -->
            <div class="relative z-20 pt-3 px-3 bg-gradient-to-b from-black/75 via-black/35 to-transparent">
                <div id="storyProgressBars" class="flex items-center gap-1 mb-2.5"></div>

                <div class="flex items-center justify-between gap-2">
                    <a id="storyHeaderUserLink" href="#" class="flex items-center gap-2.5 min-w-0">
                        <img id="storyHeaderAvatar" src="" alt="" class="w-8 h-8 rounded-full object-cover border border-white/40 shrink-0">
                        <div class="flex items-center gap-1.5 min-w-0">
                            <span id="storyHeaderUsername" class="text-xs font-bold text-white truncate"></span>
                            <span id="storyHeaderTime" class="text-[11px] text-white/75 shrink-0"></span>
                        </div>
                    </a>

                    <div class="flex items-center gap-1.5 text-white shrink-0">
                        <button type="button" id="storyMuteToggleBtn" class="hidden w-8 h-8 rounded-full hover:bg-white/15 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-volume-xmark"></i>
                        </button>
                        <button type="button" id="storyPauseToggleBtn" class="w-8 h-8 rounded-full hover:bg-white/15 flex items-center justify-center text-xs">
                            <i class="fa-solid fa-pause"></i>
                        </button>
                        <button type="button" id="storyDeleteBtn" title="Hapus Story" class="hidden w-8 h-8 rounded-full hover:bg-red-500/30 text-red-300 flex items-center justify-center text-xs">
                            <i class="fa-regular fa-trash-can"></i>
                        </button>
                        <button type="button" id="mobileCloseStoryBtn" class="md:hidden w-8 h-8 rounded-full hover:bg-white/15 flex items-center justify-center text-xl leading-none">
                            ×
                        </button>
                    </div>
                </div>
            </div>

            <!-- Area Tap Kiri / Kanan untuk Prev & Next -->
            <div class="absolute inset-y-16 inset-x-0 z-10 flex">
                <div id="storyTapLeftZone" class="w-1/3 h-full cursor-pointer"></div>
                <div id="storyTapRightZone" class="w-2/3 h-full cursor-pointer"></div>
            </div>

            <!-- Media Foto / Video Story -->
            <div class="absolute inset-0 flex items-center justify-center bg-black">
                <img id="storyMediaImg" src="" alt="Story" class="w-full h-full object-contain hidden">
                <video id="storyMediaVideo" src="" playsinline class="w-full h-full object-contain hidden"></video>
            </div>

            <!-- Bottom Overlay: Caption + Quick Reactions + Controls -->
            <div class="relative z-30 p-3.5 bg-gradient-to-t from-black/85 via-black/45 to-transparent space-y-2.5">
                <p id="storyCaptionText" class="text-xs text-white text-center drop-shadow px-2 hidden"></p>

                <!-- Quick Reactions Overlay -->
                <div id="storyQuickReactionsBox" class="hidden flex-col items-center gap-3 pb-3">
                    <span class="text-xs font-bold text-white drop-shadow">Quick Reactions</span>
                    <div class="grid grid-cols-4 gap-4 text-3xl">
                        <button type="button" data-emoji="😂" class="quick-reaction-btn hover:scale-125 active:scale-95 transition">😂</button>
                        <button type="button" data-emoji="😮" class="quick-reaction-btn hover:scale-125 active:scale-95 transition">😮</button>
                        <button type="button" data-emoji="😍" class="quick-reaction-btn hover:scale-125 active:scale-95 transition">😍</button>
                        <button type="button" data-emoji="😢" class="quick-reaction-btn hover:scale-125 active:scale-95 transition">😢</button>
                        <button type="button" data-emoji="👏" class="quick-reaction-btn hover:scale-125 active:scale-95 transition">👏</button>
                        <button type="button" data-emoji="🔥" class="quick-reaction-btn hover:scale-125 active:scale-95 transition">🔥</button>
                        <button type="button" data-emoji="🎉" class="quick-reaction-btn hover:scale-125 active:scale-95 transition">🎉</button>
                        <button type="button" data-emoji="💯" class="quick-reaction-btn hover:scale-125 active:scale-95 transition">💯</button>
                    </div>
                </div>

                <!-- Footer Mode A: Untuk VIEWER -->
                <div id="storyViewerFooter" class="flex items-center gap-2.5">
                    <form id="storyReplyForm" class="flex-1 flex items-center border border-white/60 focus-within:border-white rounded-full px-4 py-1.5 bg-black/40 backdrop-blur-xs">
                        <input type="text" id="storyReplyInput" maxlength="1000"
                               placeholder="Reply..."
                               class="flex-1 bg-transparent text-xs text-white placeholder-white/80 outline-none">
                        <button type="submit" id="storySendReplyBtn"
                                class="hidden text-xs font-bold text-white hover:text-unpam-blue pl-2 shrink-0">
                            Send
                        </button>
                    </form>

                    <button type="button" id="storyLikeBtn" class="w-9 h-9 flex items-center justify-center text-xl text-white active:scale-125 transition shrink-0" title="Suka Story">
                        <i class="fa-regular fa-heart"></i>
                    </button>

                    <button type="button" id="storyShareBtn" class="w-9 h-9 flex items-center justify-center text-lg text-white active:scale-110 transition shrink-0" title="Bagikan Story ke DM">
                        <i class="fa-regular fa-paper-plane"></i>
                    </button>
                </div>

                <!-- Footer Mode B: Untuk OWNER -->
                <div id="storyOwnerFooter" class="hidden items-center justify-between pt-1">
                    <button type="button" id="openStoryViewersBtn"
                            class="flex items-center gap-2 text-xs font-semibold text-white hover:text-unpam-blue transition">
                        <i class="fa-regular fa-eye"></i>
                        <span id="storyViewsCountLabel">Dilihat oleh 0 orang</span>
                    </button>

                    <button type="button" data-create-mode="story"
                            class="open-create-mode text-xs font-semibold bg-white/15 hover:bg-white/25 text-white px-3 py-1.5 rounded-full transition">
                        + Tambah Story
                    </button>
                </div>
            </div>

            <!-- Drawer Daftar Viewers & Likers -->
            <div id="storyViewersDrawer"
                 class="absolute inset-x-0 bottom-0 z-40 bg-navy-card border-t border-navy-border rounded-t-2xl max-h-[65%] flex flex-col hidden">
                <div class="px-4 py-3 border-b border-navy-border flex items-center justify-between">
                    <div class="flex items-center gap-3 text-xs font-bold text-white">
                        <span><i class="fa-regular fa-eye mr-1 text-unpam-blue"></i> <span id="drawerTotalViews">0</span> Dilihat</span>
                        <span><i class="fa-solid fa-heart mr-1 text-rose-500"></i> <span id="drawerTotalLikes">0</span> Suka</span>
                    </div>
                    <button type="button" id="closeStoryViewersBtn" class="text-slate-400 hover:text-white text-xl leading-none">×</button>
                </div>
                <div id="storyViewersList" class="flex-1 overflow-y-auto p-3 space-y-2.5"></div>
            </div>
        </div>

        <!-- Tombol Navigasi Kanan (Desktop) -->
        <button type="button" id="storyNextArrowBtn"
                class="hidden md:flex w-9 h-9 rounded-full bg-white/85 hover:bg-white text-black items-center justify-center shadow-lg transition shrink-0 z-20">
            <i class="fa-solid fa-chevron-right text-xs"></i>
        </button>

        <!-- Preview Kartu Berikutnya (Desktop) -->
        <div id="nextStoryPreviewCard"
             class="hidden lg:flex w-[190px] h-[340px] rounded-2xl bg-neutral-900 border border-white/10 overflow-hidden relative cursor-pointer opacity-60 hover:opacity-90 transition items-center justify-center shrink-0">
            <img id="nextPreviewMedia" src="" alt="" class="w-full h-full object-cover blur-[1px] brightness-50">
            <div class="absolute inset-0 flex flex-col items-center justify-center gap-2 p-3 text-center">
                <img id="nextPreviewAvatar" src="" alt="" class="w-12 h-12 rounded-full object-cover ring-2 ring-rose-500">
                <span id="nextPreviewUsername" class="text-xs font-bold text-white truncate max-w-full"></span>
                <span id="nextPreviewTime" class="text-[10px] text-slate-300"></span>
            </div>
        </div>
    </div>
</div>

<!-- MODAL SHARE STORY KE DM -->
<div id="shareStoryModal" class="fixed inset-0 z-[100] bg-black/80 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-navy-card border border-navy-border rounded-2xl w-full max-w-[400px] max-h-[80vh] flex flex-col overflow-hidden shadow-2xl">
        <div class="h-12 px-4 bg-navy-sidebar border-b border-navy-border flex items-center justify-between shrink-0">
            <span class="w-6"></span>
            <h3 class="text-sm font-bold text-white">Bagikan Story ke DM</h3>
            <button type="button" id="closeShareStoryModalBtn" class="text-slate-400 hover:text-white text-2xl leading-none">×</button>
        </div>

        <div class="px-4 py-2.5 border-b border-navy-border/70 shrink-0">
            <input type="text" id="shareStorySearchInput" placeholder="Cari teman..."
                   class="w-full bg-navy-search border border-navy-border text-slate-100 placeholder-slate-400 text-xs rounded-xl px-3 py-2 outline-none focus:border-unpam-blue">
        </div>

        <div id="shareStoryContactsList" class="flex-1 overflow-y-auto px-3 py-2 space-y-1">
            <div class="text-center text-xs text-slate-400 py-8">Memuat kontak...</div>
        </div>

        <div class="p-3 border-t border-navy-border bg-navy-sidebar space-y-2 shrink-0">
            <input type="text" id="shareStoryNoteInput" maxlength="1000" placeholder="Tulis pesan..."
                   class="w-full bg-navy-search border border-navy-border rounded-xl px-3.5 py-2 text-xs text-white outline-none focus:border-unpam-blue">
            <button type="button" id="submitShareStoryBtn" disabled
                    class="w-full bg-unpam-blue hover:bg-unpam-hover disabled:opacity-40 disabled:cursor-not-allowed text-white font-semibold text-xs py-2.5 rounded-xl transition">
                Kirim Story
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    // --- EXPAND CAPTION (> 50 KATA) ---
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('.expand-caption-btn');
        if (!btn) return;
        const wrapper = btn.closest('.caption-wrapper');
        if (!wrapper) return;
        wrapper.querySelector('.caption-short')?.classList.add('hidden');
        wrapper.querySelector('.caption-full')?.classList.remove('hidden');
    });

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';

    const myStoryBucket = @json($myStoryBucket);
    const friendStoryBuckets = @json($friendStoryBuckets);

    const allBuckets = [];
    if (myStoryBucket) allBuckets.push(myStoryBucket);
    friendStoryBuckets.forEach(b => allBuckets.push(b));

    let currentBucketIdx = 0;
    let currentItemIdx = 0;
    let isPaused = false;
    let isMuted = false;
    let timerReqId = null;
    let slideStartTs = 0;
    let pausedElapsed = 0;
    const IMAGE_DURATION_MS = 5000;

    const overlay = document.getElementById('storyViewerOverlay');
    const progressBarsEl = document.getElementById('storyProgressBars');
    const headerUserLink = document.getElementById('storyHeaderUserLink');
    const headerAvatar = document.getElementById('storyHeaderAvatar');
    const headerUsername = document.getElementById('storyHeaderUsername');
    const headerTime = document.getElementById('storyHeaderTime');
    const mediaImg = document.getElementById('storyMediaImg');
    const mediaVideo = document.getElementById('storyMediaVideo');
    const captionText = document.getElementById('storyCaptionText');

    const muteBtn = document.getElementById('storyMuteToggleBtn');
    const pauseBtn = document.getElementById('storyPauseToggleBtn');
    const deleteBtn = document.getElementById('storyDeleteBtn');

    const quickReactionsBox = document.getElementById('storyQuickReactionsBox');
    const viewerFooter = document.getElementById('storyViewerFooter');
    const replyForm = document.getElementById('storyReplyForm');
    const replyInput = document.getElementById('storyReplyInput');
    const storySendReplyBtn = document.getElementById('storySendReplyBtn');
    const likeBtn = document.getElementById('storyLikeBtn');
    const shareBtn = document.getElementById('storyShareBtn');

    const ownerFooter = document.getElementById('storyOwnerFooter');
    const openViewersBtn = document.getElementById('openStoryViewersBtn');
    const viewsCountLabel = document.getElementById('storyViewsCountLabel');
    const viewersDrawer = document.getElementById('storyViewersDrawer');
    const viewersListEl = document.getElementById('storyViewersList');

    const prevPreviewCard = document.getElementById('prevStoryPreviewCard');
    const nextPreviewCard = document.getElementById('nextStoryPreviewCard');

    function getCurrentBucket() {
        return allBuckets[currentBucketIdx] || null;
    }

    function getCurrentItem() {
        const b = getCurrentBucket();
        return b ? (b.items[currentItemIdx] || null) : null;
    }

    function hideQuickReactions() {
        quickReactionsBox?.classList.add('hidden');
        quickReactionsBox?.classList.remove('flex');
        storySendReplyBtn?.classList.add('hidden');
        likeBtn?.classList.remove('hidden');
        shareBtn?.classList.remove('hidden');
    }

    function markBucketAsSeenInTray(userId) {
        const tray = document.getElementById('storyTray');
        const btn = tray?.querySelector(`.friend-story-btn[data-story-user-id="${userId}"]`);
        if (!btn) return;

        const ring = btn.querySelector('.story-ring-wrap');
        const label = btn.querySelector('.story-username-label');

        if (ring) {
            ring.classList.remove('bg-gradient-to-tr', 'from-amber-400', 'via-rose-500', 'to-fuchsia-600');
            ring.classList.add('bg-slate-600/80');
        }
        if (label) {
            label.classList.remove('text-white', 'font-medium');
            label.classList.add('text-slate-400');
        }

        tray.appendChild(btn);
    }

    function updateSidePreviews() {
        const prevB = allBuckets[currentBucketIdx - 1] || null;
        const nextB = allBuckets[currentBucketIdx + 1] || null;

        if (prevB && prevB.items.length > 0) {
            const sample = prevB.items[0];
            document.getElementById('prevPreviewMedia').src = sample.media_type === 'image' ? sample.media_url : prevB.avatar_url;
            document.getElementById('prevPreviewAvatar').src = prevB.avatar_url;
            document.getElementById('prevPreviewUsername').textContent = prevB.username;
            document.getElementById('prevPreviewTime').textContent = sample.time_ago;
            prevPreviewCard.classList.remove('lg:hidden');
            prevPreviewCard.classList.add('lg:flex');
        } else {
            prevPreviewCard.classList.add('lg:hidden');
            prevPreviewCard.classList.remove('lg:flex');
        }

        if (nextB && nextB.items.length > 0) {
            const sample = nextB.items[0];
            document.getElementById('nextPreviewMedia').src = sample.media_type === 'image' ? sample.media_url : nextB.avatar_url;
            document.getElementById('nextPreviewAvatar').src = nextB.avatar_url;
            document.getElementById('nextPreviewUsername').textContent = nextB.username;
            document.getElementById('nextPreviewTime').textContent = sample.time_ago;
            nextPreviewCard.classList.remove('lg:hidden');
            nextPreviewCard.classList.add('lg:flex');
        } else {
            nextPreviewCard.classList.add('lg:hidden');
            nextPreviewCard.classList.remove('lg:flex');
        }
    }

    function renderProgressBars(total, activeIdx) {
        progressBarsEl.innerHTML = Array.from({ length: total }, (_, idx) => {
            const initialWidth = idx < activeIdx ? '100%' : '0%';
            return `
                <div class="flex-1 h-[2.5px] bg-white/30 rounded-full overflow-hidden">
                    <div id="storyBarFill_${idx}" class="h-full bg-white rounded-full" style="width: ${initialWidth}"></div>
                </div>
            `;
        }).join('');
    }

    function stopProgressLoop() {
        if (timerReqId) {
            cancelAnimationFrame(timerReqId);
            timerReqId = null;
        }
    }

    function startProgressLoop(durationMs) {
        stopProgressLoop();
        slideStartTs = performance.now() - pausedElapsed;

        function tick(now) {
            if (isPaused) return;
            const elapsed = now - slideStartTs;
            const pct = Math.min((elapsed / durationMs) * 100, 100);
            const fillEl = document.getElementById(`storyBarFill_${currentItemIdx}`);
            if (fillEl) fillEl.style.width = `${pct}%`;

            if (pct >= 100) {
                nextSlide();
            } else {
                timerReqId = requestAnimationFrame(tick);
            }
        }

        timerReqId = requestAnimationFrame(tick);
    }

    function syncLikeHeartUI(isLiked) {
        const icon = likeBtn?.querySelector('i');
        if (!icon) return;
        if (isLiked) {
            icon.classList.replace('fa-regular', 'fa-solid');
            icon.classList.add('text-rose-500');
        } else {
            icon.classList.replace('fa-solid', 'fa-regular');
            icon.classList.remove('text-rose-500');
        }
    }

    async function recordStoryView(bucket, item) {
        if (bucket.is_me) return;
        item.is_viewed = true;

        const allSeen = bucket.items.every(i => i.is_viewed);
        if (allSeen) {
            bucket.has_unseen = false;
            markBucketAsSeenInTray(bucket.user_id);
        }

        try {
            await fetch(`/stories/${item.id}/view`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
            });
        } catch (err) {
            console.error(err);
        }
    }

    function renderCurrentStory() {
        const bucket = getCurrentBucket();
        const item = getCurrentItem();
        if (!bucket || !item) {
            closeStoryViewer();
            return;
        }

        stopProgressLoop();
        hideQuickReactions();
        pausedElapsed = 0;
        isPaused = false;
        pauseBtn.innerHTML = '<i class="fa-solid fa-pause"></i>';
        viewersDrawer.classList.add('hidden');

        headerUserLink.href = bucket.profile_url;
        headerAvatar.src = bucket.avatar_url;
        headerUsername.textContent = bucket.username;
        headerTime.textContent = item.time_ago;

        renderProgressBars(bucket.items.length, currentItemIdx);
        updateSidePreviews();

        if (item.caption) {
            captionText.textContent = item.caption;
            captionText.classList.remove('hidden');
        } else {
            captionText.classList.add('hidden');
        }

        if (bucket.is_me) {
            viewerFooter.classList.add('hidden');
            ownerFooter.classList.remove('hidden');
            ownerFooter.classList.add('flex');
            deleteBtn.classList.remove('hidden');
            viewsCountLabel.textContent = `Dilihat oleh ${item.views_count} orang`;
        } else {
            ownerFooter.classList.add('hidden');
            ownerFooter.classList.remove('flex');
            viewerFooter.classList.remove('hidden');
            deleteBtn.classList.add('hidden');
            replyInput.value = '';
            replyInput.placeholder = `Reply to ${bucket.username}...`;
            syncLikeHeartUI(item.is_liked);
        }

        mediaVideo.pause();
        mediaVideo.removeAttribute('src');
        mediaImg.classList.add('hidden');
        mediaVideo.classList.add('hidden');
        muteBtn.classList.add('hidden');

        if (item.media_type === 'video') {
            mediaVideo.src = item.media_url;
            mediaVideo.muted = isMuted;
            mediaVideo.classList.remove('hidden');
            muteBtn.classList.remove('hidden');
            muteBtn.innerHTML = isMuted
                ? '<i class="fa-solid fa-volume-xmark"></i>'
                : '<i class="fa-solid fa-volume-high"></i>';

            mediaVideo.onloadedmetadata = () => {
                const dur = (mediaVideo.duration && isFinite(mediaVideo.duration))
                    ? mediaVideo.duration * 1000
                    : 10000;
                mediaVideo.play().catch(() => {});
                startProgressLoop(dur);
            };
        } else {
            mediaImg.src = item.media_url;
            mediaImg.classList.remove('hidden');
            startProgressLoop(IMAGE_DURATION_MS);
        }

        recordStoryView(bucket, item);
    }

    function openStoryViewer(bucketIdx, itemIdx = 0) {
        if (!allBuckets[bucketIdx]) return;
        currentBucketIdx = bucketIdx;
        currentItemIdx = itemIdx;
        overlay.classList.remove('hidden');
        overlay.classList.add('flex');
        document.body.style.overflow = 'hidden';
        renderCurrentStory();
    }

    function closeStoryViewer() {
        stopProgressLoop();
        hideQuickReactions();
        mediaVideo.pause();
        overlay.classList.add('hidden');
        overlay.classList.remove('flex');
        document.body.style.overflow = '';
    }

    function nextSlide() {
        const bucket = getCurrentBucket();
        if (!bucket) return closeStoryViewer();

        if (currentItemIdx + 1 < bucket.items.length) {
            currentItemIdx += 1;
            renderCurrentStory();
        } else if (currentBucketIdx + 1 < allBuckets.length) {
            currentBucketIdx += 1;
            currentItemIdx = 0;
            renderCurrentStory();
        } else {
            closeStoryViewer();
        }
    }

    function prevSlide() {
        if (currentItemIdx > 0) {
            currentItemIdx -= 1;
            renderCurrentStory();
        } else if (currentBucketIdx > 0) {
            currentBucketIdx -= 1;
            const prevB = getCurrentBucket();
            currentItemIdx = prevB ? Math.max(0, prevB.items.length - 1) : 0;
            renderCurrentStory();
        } else {
            currentItemIdx = 0;
            renderCurrentStory();
        }
    }

    document.getElementById('myStoryTriggerBtn')?.addEventListener('click', () => {
        if (myStoryBucket) {
            openStoryViewer(0, 0);
        } else {
            const createStoryBtn = document.querySelector('.open-create-mode[data-create-mode="story"]');
            createStoryBtn?.click();
        }
    });

    document.querySelectorAll('.friend-story-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const uid = Number(btn.dataset.storyUserId);
            const idx = allBuckets.findIndex(b => Number(b.user_id) === uid);
            if (idx !== -1) {
                openStoryViewer(idx, 0);
            }
        });
    });

    document.getElementById('closeStoryViewerBtn')?.addEventListener('click', closeStoryViewer);
    document.getElementById('mobileCloseStoryBtn')?.addEventListener('click', closeStoryViewer);
    document.getElementById('storyNextArrowBtn')?.addEventListener('click', nextSlide);
    document.getElementById('storyPrevArrowBtn')?.addEventListener('click', prevSlide);
    document.getElementById('storyTapRightZone')?.addEventListener('click', () => {
        if (!quickReactionsBox.classList.contains('hidden')) {
            hideQuickReactions();
            if (isPaused) pauseBtn?.click();
            return;
        }
        nextSlide();
    });
    document.getElementById('storyTapLeftZone')?.addEventListener('click', () => {
        if (!quickReactionsBox.classList.contains('hidden')) {
            hideQuickReactions();
            if (isPaused) pauseBtn?.click();
            return;
        }
        prevSlide();
    });
    prevPreviewCard?.addEventListener('click', () => {
        if (currentBucketIdx > 0) openStoryViewer(currentBucketIdx - 1, 0);
    });
    nextPreviewCard?.addEventListener('click', () => {
        if (currentBucketIdx + 1 < allBuckets.length) openStoryViewer(currentBucketIdx + 1, 0);
    });

    pauseBtn?.addEventListener('click', () => {
        isPaused = !isPaused;
        if (isPaused) {
            pausedElapsed = performance.now() - slideStartTs;
            stopProgressLoop();
            mediaVideo.pause();
            pauseBtn.innerHTML = '<i class="fa-solid fa-play"></i>';
        } else {
            pauseBtn.innerHTML = '<i class="fa-solid fa-pause"></i>';
            const item = getCurrentItem();
            if (item?.media_type === 'video') {
                mediaVideo.play().catch(() => {});
                const dur = (mediaVideo.duration && isFinite(mediaVideo.duration)) ? mediaVideo.duration * 1000 : 10000;
                startProgressLoop(dur);
            } else {
                startProgressLoop(IMAGE_DURATION_MS);
            }
        }
    });

    muteBtn?.addEventListener('click', () => {
        isMuted = !isMuted;
        mediaVideo.muted = isMuted;
        muteBtn.innerHTML = isMuted
            ? '<i class="fa-solid fa-volume-xmark"></i>'
            : '<i class="fa-solid fa-volume-high"></i>';
    });

    likeBtn?.addEventListener('click', async () => {
        const item = getCurrentItem();
        if (!item) return;

        item.is_liked = !item.is_liked;
        syncLikeHeartUI(item.is_liked);

        try {
            const res = await fetch(`/stories/${item.id}/like`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
            });
            if (res.ok) {
                const data = await res.json();
                item.is_liked = Boolean(data.liked);
                syncLikeHeartUI(item.is_liked);
            }
        } catch (err) {
            console.error(err);
        }
    });

    async function sendStoryReplyText(text) {
        const item = getCurrentItem();
        if (!item || !text) return;

        replyInput.disabled = true;
        storySendReplyBtn.disabled = true;

        try {
            const res = await fetch(`/stories/${item.id}/reply`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({ body: text })
            });

            const data = await res.json().catch(() => ({}));

            if (res.ok) {
                replyInput.value = '';
                hideQuickReactions();
                replyInput.placeholder = 'Sent';
                setTimeout(() => {
                    const b = getCurrentBucket();
                    replyInput.placeholder = b ? `Reply to ${b.username}...` : 'Reply...';
                }, 1400);
            } else {
                hideQuickReactions();
                replyInput.placeholder = data.message || `Gagal (${res.status})`;
                setTimeout(() => {
                    const b = getCurrentBucket();
                    replyInput.placeholder = b ? `Reply to ${b.username}...` : 'Reply...';
                }, 2200);
            }
        } catch (err) {
            console.error(err);
            replyInput.placeholder = 'Error koneksi';
        } finally {
            replyInput.disabled = false;
            storySendReplyBtn.disabled = false;
            if (isPaused) pauseBtn?.click();
        }
    }

    replyInput?.addEventListener('focus', () => {
        if (!isPaused) pauseBtn?.click();
        quickReactionsBox?.classList.remove('hidden');
        quickReactionsBox?.classList.add('flex');
        likeBtn?.classList.add('hidden');
        shareBtn?.classList.add('hidden');
        if (replyInput.value.trim().length > 0) {
            storySendReplyBtn?.classList.remove('hidden');
        }
    });

    replyInput?.addEventListener('input', () => {
        if (replyInput.value.trim().length > 0) {
            storySendReplyBtn?.classList.remove('hidden');
            quickReactionsBox?.classList.add('hidden');
            quickReactionsBox?.classList.remove('flex');
        } else {
            storySendReplyBtn?.classList.add('hidden');
            quickReactionsBox?.classList.remove('hidden');
            quickReactionsBox?.classList.add('flex');
        }
    });

    replyInput?.addEventListener('keydown', (e) => {
        e.stopPropagation();
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            const text = (replyInput.value || '').trim();
            if (text) sendStoryReplyText(text);
        }
    });

    document.querySelectorAll('.quick-reaction-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const emoji = btn.dataset.emoji;
            if (emoji) sendStoryReplyText(emoji);
        });
    });

    replyForm?.addEventListener('submit', (e) => {
        e.preventDefault();
        e.stopPropagation();
        const text = (replyInput?.value || '').trim();
        if (text) sendStoryReplyText(text);
    });

    openViewersBtn?.addEventListener('click', () => {
        const item = getCurrentItem();
        if (!item) return;

        if (!isPaused) pauseBtn?.click();

        document.getElementById('drawerTotalViews').textContent = item.views_count;
        document.getElementById('drawerTotalLikes').textContent = item.likes_count;

        if (!item.viewers || item.viewers.length === 0) {
            viewersListEl.innerHTML = `<div class="text-center text-xs text-slate-400 py-8">Belum ada yang melihat Story ini.</div>`;
        } else {
            viewersListEl.innerHTML = item.viewers.map(v => `
                <div class="flex items-center justify-between gap-3">
                    <a href="/profile/${v.username}" class="flex items-center gap-2.5 min-w-0">
                        <img src="${v.avatar_url}" alt="${v.username}" class="w-9 h-9 rounded-full object-cover shrink-0">
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-white truncate">${v.username}</div>
                            <div class="text-[10px] text-slate-400 truncate">${v.name} • ${v.time}</div>
                        </div>
                    </a>
                    ${v.liked
                        ? '<i class="fa-solid fa-heart text-rose-500 text-sm shrink-0" title="Menyukai Story ini"></i>'
                        : ''}
                </div>
            `).join('');
        }

        viewersDrawer.classList.remove('hidden');
    });

    document.getElementById('closeStoryViewersBtn')?.addEventListener('click', () => {
        viewersDrawer.classList.add('hidden');
        if (isPaused) pauseBtn?.click();
    });

    deleteBtn?.addEventListener('click', async () => {
        const item = getCurrentItem();
        if (!item || !confirm('Hapus Story ini?')) return;

        try {
            const res = await fetch(`/stories/${item.id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
            });
            if (res.ok) {
                window.location.reload();
            }
        } catch (err) {
            console.error(err);
        }
    });

    const shareStoryModal = document.getElementById('shareStoryModal');
    const shareStoryContactsList = document.getElementById('shareStoryContactsList');
    const shareStorySearchInput = document.getElementById('shareStorySearchInput');
    const shareStoryNoteInput = document.getElementById('shareStoryNoteInput');
    const submitShareStoryBtn = document.getElementById('submitShareStoryBtn');
    let storyShareContacts = [];
    let selectedStoryRecipientIds = new Set();

    function renderStoryShareContacts() {
        const kw = (shareStorySearchInput.value || '').trim().toLowerCase();
        const filtered = storyShareContacts.filter(c =>
            !kw || (c.name || '').toLowerCase().includes(kw) || (c.username || '').toLowerCase().includes(kw)
        );

        if (filtered.length === 0) {
            shareStoryContactsList.innerHTML = `<div class="text-center text-xs text-slate-400 py-8">Tidak ada kontak ditemukan.</div>`;
            return;
        }

        shareStoryContactsList.innerHTML = filtered.map(c => {
            const checked = selectedStoryRecipientIds.has(Number(c.id));
            return `
                <button type="button" data-uid="${c.id}"
                        class="story-share-contact w-full flex items-center justify-between gap-3 px-2.5 py-2 rounded-xl text-left transition hover:bg-white/5 ${checked ? 'bg-unpam-blue/15' : ''}">
                    <div class="flex items-center gap-3 min-w-0">
                        <img src="${c.avatar_url}" alt="${c.username}" class="w-9 h-9 rounded-full object-cover shrink-0">
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-white truncate">${c.name}</div>
                            <div class="text-[11px] text-slate-400 truncate">@${c.username}</div>
                        </div>
                    </div>
                    <span class="w-5 h-5 rounded-full border flex items-center justify-center shrink-0 ${checked ? 'bg-unpam-blue border-unpam-blue text-white' : 'border-slate-500 text-transparent'}">
                        <i class="fa-solid fa-check text-[10px]"></i>
                    </span>
                </button>
            `;
        }).join('');

        shareStoryContactsList.querySelectorAll('.story-share-contact').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = Number(btn.dataset.uid);
                if (selectedStoryRecipientIds.has(id)) selectedStoryRecipientIds.delete(id);
                else selectedStoryRecipientIds.add(id);

                submitShareStoryBtn.disabled = selectedStoryRecipientIds.size === 0;
                submitShareStoryBtn.textContent = selectedStoryRecipientIds.size > 0
                    ? `Kirim Story (${selectedStoryRecipientIds.size})`
                    : 'Kirim Story';
                renderStoryShareContacts();
            });
        });
    }

    shareBtn?.addEventListener('click', async () => {
        if (!isPaused) pauseBtn?.click();
        selectedStoryRecipientIds.clear();
        shareStorySearchInput.value = '';
        shareStoryNoteInput.value = '';
        submitShareStoryBtn.disabled = true;
        submitShareStoryBtn.textContent = 'Kirim Story';

        shareStoryModal.classList.remove('hidden');
        shareStoryModal.classList.add('flex');

        if (storyShareContacts.length === 0) {
            const res = await fetch('{{ route('messages.popup.contacts') }}', {
                headers: { 'Accept': 'application/json' }
            });
            if (res.ok) {
                const data = await res.json();
                storyShareContacts = data.contacts || [];
            }
        }
        renderStoryShareContacts();
    });

    document.getElementById('closeShareStoryModalBtn')?.addEventListener('click', () => {
        shareStoryModal.classList.add('hidden');
        shareStoryModal.classList.remove('flex');
        if (isPaused) pauseBtn?.click();
    });

    shareStorySearchInput?.addEventListener('input', renderStoryShareContacts);

    submitShareStoryBtn?.addEventListener('click', async () => {
        const item = getCurrentItem();
        if (!item || selectedStoryRecipientIds.size === 0) return;

        submitShareStoryBtn.disabled = true;
        submitShareStoryBtn.textContent = 'Mengirim...';

        try {
            const res = await fetch(`/stories/${item.id}/share`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    recipient_ids: Array.from(selectedStoryRecipientIds),
                    body: shareStoryNoteInput.value.trim() || null,
                })
            });

            if (res.ok) {
                shareStoryModal.classList.add('hidden');
                shareStoryModal.classList.remove('flex');
                if (isPaused) pauseBtn?.click();
            }
        } catch (err) {
            console.error(err);
        }
    });

    document.addEventListener('keydown', (e) => {
        if (overlay.classList.contains('hidden')) return;
        if (document.activeElement === replyInput) return;

        if (e.key === 'Escape') closeStoryViewer();
        if (e.key === 'ArrowRight') nextSlide();
        if (e.key === 'ArrowLeft') prevSlide();
    });
});
</script>
@endpush
@endsection