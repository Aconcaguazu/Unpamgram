<!DOCTYPE html>
<html lang="id" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Unpamgram')</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif']
                    },
                    colors: {
                        navy: {
                            bg: '#070d19',
                            sidebar: '#0b1324',
                            card: '#0f172a',
                            search: '#111c30',
                            border: '#1e293b'
                        },
                        unpam: {
                            blue: '#008DDA',
                            hover: '#0071b3'
                        }
                    }
                }
            }
        }
    </script>

    <style>
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        @media (min-width: 768px) {
            .sidebar-expandable {
                width: 72px;
                transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1), background-color 0.3s ease;
            }

            .sidebar-expandable:hover {
                width: 240px;
                background-color: #0b1324;
                box-shadow: 10px 0 30px rgba(0, 0, 0, 0.6);
            }

            .sidebar-expandable .nav-label {
                opacity: 0;
                visibility: hidden;
                transition: opacity 0.2s ease;
            }

            .sidebar-expandable:hover .nav-label {
                opacity: 1;
                visibility: visible;
            }
        }
    </style>
</head>

<body class="bg-navy-bg text-slate-50 font-sans antialiased overflow-x-hidden selection:bg-unpam-blue selection:text-white">

    @php
        $notifications = \App\Models\UserNotification::with('actor')
            ->where('user_id', Auth::id())
            ->latest()
            ->take(20)
            ->get();
        $unreadNotifCount = $notifications->where('is_read', false)->count();
    @endphp

    <!-- MOBILE TOP HEADER -->
    @if(!request()->routeIs('messages') && !request()->routeIs('reels'))
    <header class="md:hidden sticky top-0 z-40 h-14 bg-navy-bg/95 backdrop-blur-md border-b border-navy-border px-4 flex items-center justify-between">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <i class="fa-solid fa-graduation-cap text-xl text-unpam-blue"></i>
            <span class="text-lg font-extrabold bg-gradient-to-r from-white via-slate-100 to-unpam-blue bg-clip-text text-transparent">
                Unpamgram
            </span>
        </a>

        <div class="flex items-center gap-4">
            <button type="button" class="open-notif-trigger relative text-xl text-slate-100 hover:text-unpam-blue transition">
                <i class="fa-regular fa-heart"></i>
                @if($unreadNotifCount > 0)
                    <span class="notif-dot absolute -top-0.5 -right-0.5 w-2 h-2 bg-red-500 rounded-full"></span>
                @endif
            </button>
            <a href="{{ route('messages') }}" class="relative text-xl text-slate-100 hover:text-unpam-blue transition">
                <i class="fa-regular fa-paper-plane"></i>
            </a>
        </div>
    </header>
    @endif

    <div class="flex min-h-screen">
        <!-- DESKTOP LEFT SIDEBAR -->
        <aside class="hidden md:flex sidebar-expandable fixed top-0 left-0 h-screen border-r border-navy-border bg-navy-bg z-50 flex-col justify-between py-5 px-3 overflow-hidden whitespace-nowrap">
            <div>
                <div class="px-1.5 pb-6">
                    <a href="{{ route('home') }}" class="flex items-center gap-3.5">
                        <i class="fa-solid fa-graduation-cap text-2xl text-unpam-blue min-w-[24px] text-center"></i>
                        <span class="nav-label text-xl font-extrabold bg-gradient-to-r from-white to-unpam-blue bg-clip-text text-transparent">
                            Unpamgram
                        </span>
                    </a>
                </div>

                <nav class="flex flex-col gap-1.5">
                    <a href="{{ route('home') }}" class="flex items-center gap-4 px-2.5 py-3 rounded-lg text-sm transition hover:bg-white/10 {{ request()->routeIs('home') ? 'font-bold text-white bg-white/5' : 'font-medium text-slate-200' }}">
                        <i class="fa-solid fa-house text-xl min-w-[24px] text-center"></i>
                        <span class="nav-label">Home</span>
                    </a>

                    <a href="{{ route('explore') }}" class="flex items-center gap-4 px-2.5 py-3 rounded-lg text-sm transition hover:bg-white/10 {{ request()->routeIs('explore') ? 'font-bold text-white bg-white/5' : 'font-medium text-slate-200' }}">
                        <i class="fa-regular fa-compass text-xl min-w-[24px] text-center"></i>
                        <span class="nav-label">Explore</span>
                    </a>

                    <a href="{{ route('reels') }}" class="flex items-center gap-4 px-2.5 py-3 rounded-lg text-sm transition hover:bg-white/10 {{ request()->routeIs('reels') ? 'font-bold text-white bg-white/5' : 'font-medium text-slate-200' }}">
                        <i class="fa-solid fa-clapperboard text-xl min-w-[24px] text-center"></i>
                        <span class="nav-label">Reels</span>
                    </a>

                    <a href="{{ route('messages') }}" class="relative flex items-center gap-4 px-2.5 py-3 rounded-lg text-sm transition hover:bg-white/10 {{ request()->routeIs('messages') ? 'font-bold text-white bg-white/5' : 'font-medium text-slate-200' }}">
                        <i class="fa-regular fa-paper-plane text-xl min-w-[24px] text-center"></i>
                        <span class="nav-label">Messages</span>
                    </a>

                    <button type="button" class="open-notif-trigger relative flex items-center gap-4 px-2.5 py-3 rounded-lg text-sm font-medium text-slate-200 transition hover:bg-white/10 text-left w-full">
                        <div class="relative min-w-[24px] text-center">
                            <i class="fa-regular fa-heart text-xl"></i>
                            @if($unreadNotifCount > 0)
                                <span class="notif-dot absolute -top-0.5 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                            @endif
                        </div>
                        <span class="nav-label">Notifications</span>
                    </button>

                    <button type="button" class="open-upload-trigger flex items-center gap-4 px-2.5 py-3 rounded-lg text-sm font-medium text-slate-200 transition hover:bg-white/10 text-left w-full">
                        <i class="fa-regular fa-square-plus text-xl min-w-[24px] text-center"></i>
                        <span class="nav-label">Create</span>
                    </button>

                    <a href="{{ route('profile') }}" class="flex items-center gap-4 px-2.5 py-3 rounded-lg text-sm transition hover:bg-white/10 {{ request()->routeIs('profile') ? 'font-bold text-white bg-white/5' : 'font-medium text-slate-200' }}">
                        <img src="{{ Auth::user()->avatar_url }}" alt="Profile" class="w-6 h-6 rounded-full object-cover min-w-[24px] ring-1 ring-unpam-blue">
                        <span class="nav-label">{{ Auth::user()->username }}</span>
                    </a>
                </nav>
            </div>

            <div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center gap-4 px-2.5 py-3 rounded-lg text-sm font-medium text-red-400 transition hover:bg-red-500/10 w-full text-left">
                        <i class="fa-solid fa-right-from-bracket text-xl min-w-[24px] text-center"></i>
                        <span class="nav-label">Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- MAIN CONTENT AREA -->
        <div class="flex-1 md:ml-[72px] pb-16 md:pb-0 w-full">
            @yield('content')
        </div>
    </div>

    <!-- MOBILE BOTTOM NAVIGATION BAR -->
    <nav class="md:hidden fixed bottom-0 inset-x-0 z-40 h-14 bg-navy-bg/95 backdrop-blur-md border-t border-navy-border flex items-center justify-around px-2">
        <a href="{{ route('home') }}" class="flex flex-col items-center justify-center p-2 {{ request()->routeIs('home') ? 'text-unpam-blue' : 'text-slate-300' }}">
            <i class="fa-solid fa-house text-xl"></i>
        </a>
        <a href="{{ route('explore') }}" class="flex flex-col items-center justify-center p-2 {{ request()->routeIs('explore') ? 'text-unpam-blue' : 'text-slate-300' }}">
            <i class="fa-regular fa-compass text-xl"></i>
        </a>
        <button type="button" class="open-upload-trigger flex flex-col items-center justify-center p-2 text-slate-200 active:scale-95 transition">
            <i class="fa-regular fa-square-plus text-2xl"></i>
        </button>
        <a href="{{ route('reels') }}" class="flex flex-col items-center justify-center p-2 {{ request()->routeIs('reels') ? 'text-unpam-blue' : 'text-slate-300' }}">
            <i class="fa-solid fa-clapperboard text-xl"></i>
        </a>
        <a href="{{ route('profile') }}" class="flex flex-col items-center justify-center p-2">
            <img src="{{ Auth::user()->avatar_url }}" alt="Profile" class="w-6 h-6 rounded-full object-cover {{ request()->routeIs('profile') ? 'ring-2 ring-unpam-blue' : 'ring-1 ring-slate-600' }}">
        </a>
    </nav>

    <!-- MODAL CREATE POST (FOTO & VIDEO TANPA BATAS) -->
    <div id="uploadModal" class="fixed inset-0 z-[70] bg-black/85 backdrop-blur-sm hidden items-center justify-center p-3">
        <button type="button" id="closeUploadBtn" class="fixed top-4 right-5 text-white text-3xl leading-none hover:text-slate-300 z-50">×</button>

        <form id="modalBoxCreate" action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data"
            class="bg-[#262626] rounded-xl overflow-hidden w-full max-w-[460px] flex flex-col border border-[#363636] shadow-2xl max-h-[90vh]">
            @csrf
            <div class="h-11 border-b border-[#363636] flex justify-between items-center px-4 text-sm font-semibold shrink-0">
                <button type="button" id="modalBackBtn" class="invisible text-slate-200 hover:text-white text-base">
                    <i class="fa-solid fa-arrow-left"></i>
                </button>
                <span id="modalHeaderTitle" class="text-white">Create new post</span>
                <button type="submit" id="submitPostBtn" class="invisible text-[#0095f6] hover:text-white font-semibold">
                    Share
                </button>
            </div>

            <!-- Step 1: Pilih Foto atau Video -->
            <div id="createStep1" class="h-80 md:h-[420px] flex flex-col justify-center items-center gap-4 p-6 text-center">
                <div class="text-5xl md:text-6xl text-white/90">
                    <i class="fa-regular fa-images"></i>
                </div>
                <p class="text-base md:text-lg font-light text-slate-100">Pilih foto atau video kegiatan kampusmu</p>
                <input type="file" name="image" id="imageInput" accept="image/*,video/mp4,video/webm,video/quicktime" required class="hidden">
                <button type="button" id="triggerSelectFile" class="bg-[#0095f6] hover:bg-[#1877f2] text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                    Select from device
                </button>
            </div>

            <!-- Step 2: Preview Foto/Video & Caption -->
            <div id="createStep2" class="hidden flex-col md:flex-row w-full overflow-y-auto md:h-[500px]">
                <div class="w-full md:w-[500px] h-64 md:h-full bg-black flex items-center justify-center relative border-b md:border-b-0 md:border-r border-[#363636] shrink-0">
                    <img id="editorPreviewImg" src="" alt="Preview" class="max-w-full max-h-full object-contain hidden">
                    <video id="editorPreviewVideo" src="" controls playsinline class="max-w-full max-h-full object-contain hidden"></video>
                </div>

                <div class="flex-1 flex flex-col p-4 gap-3 bg-[#262626] min-w-[260px]">
                    <div class="flex items-center gap-2.5">
                        <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->username }}" class="w-7 h-7 rounded-full object-cover">
                        <span class="text-xs font-semibold text-white">{{ Auth::user()->username }}</span>
                    </div>

                    <textarea name="caption" id="captionInput" placeholder="Tulis caption untuk teman-teman UNPAM..." maxlength="2200"
                        class="w-full h-28 md:h-40 bg-transparent border-none text-slate-100 text-xs md:text-sm leading-relaxed resize-none outline-none"></textarea>

                    <div class="flex justify-between text-xs text-slate-400 border-b border-[#363636] pb-2">
                        <span>Foto / Video (MP4, WEBM, MOV)</span>
                        <span id="charCounter">0/2,200</span>
                    </div>

                    <div class="flex justify-between items-center pt-1">
                        <input type="text" name="location" placeholder="Tambah lokasi (cth: Kampus Viktor)"
                            class="bg-transparent border-none text-slate-100 text-xs outline-none w-full">
                        <i class="fa-solid fa-location-dot text-slate-400"></i>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- BOTTOM-SHEET COMMENT DRAWER (POP-UP DARI BAWAH KE ATAS) -->
    <div id="commentSheetBackdrop" class="fixed inset-0 z-[75] bg-black/70 backdrop-blur-xs hidden opacity-0 transition-opacity duration-300"></div>
    <div id="commentSheetPanel"
         class="fixed inset-x-0 bottom-0 md:inset-x-auto md:left-1/2 md:-translate-x-1/2 md:w-full md:max-w-[520px] z-[80] bg-navy-card border-t md:border border-navy-border rounded-t-2xl shadow-2xl flex flex-col h-[75dvh] md:h-[70vh] translate-y-full transition-transform duration-300 ease-out">
        <!-- Drag Handle & Header -->
        <div class="pt-2.5 pb-3 px-4 border-b border-navy-border flex flex-col items-center shrink-0">
            <div class="w-10 h-1 rounded-full bg-slate-600 mb-2.5"></div>
            <div class="w-full flex items-center justify-between">
                <span class="w-6"></span>
                <h3 class="text-sm font-bold text-white">Komentar <span id="sheetCommentsCount" class="text-slate-400 font-normal"></span></h3>
                <button type="button" id="closeCommentSheetBtn" class="text-slate-400 hover:text-white text-2xl leading-none">×</button>
            </div>
        </div>

        <!-- Caption Pemilik Postingan -->
        <div id="sheetPostCaptionBox" class="px-4 py-3 border-b border-navy-border/60 bg-navy-sidebar/50 flex items-start gap-3 shrink-0 hidden">
            <img id="sheetOwnerAvatar" src="" alt="Owner" class="w-8 h-8 rounded-full object-cover shrink-0 mt-0.5">
            <div class="text-xs leading-relaxed">
                <a id="sheetOwnerUsername" href="#" class="font-bold text-white hover:underline mr-1.5"></a>
                <span id="sheetOwnerCaption" class="text-slate-200"></span>
            </div>
        </div>

        <!-- Daftar Semua Komentar -->
        <div id="sheetCommentsList" class="flex-1 overflow-y-auto px-4 py-3 space-y-3.5 text-xs">
            <div class="text-center text-slate-400 py-10">Memuat komentar...</div>
        </div>

        <!-- Input Ketik & Upload Komentar -->
        <form id="sheetCommentForm" class="p-3 border-t border-navy-border bg-navy-sidebar flex items-center gap-2.5 shrink-0">
            <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->username }}" class="w-8 h-8 rounded-full object-cover shrink-0">
            <input type="text" id="sheetCommentInput" required maxlength="500"
                   placeholder="Tambahkan komentar sebagai {{ Auth::user()->username }}..."
                   class="flex-1 bg-navy-search border border-navy-border rounded-full px-4 py-2 text-xs text-white outline-none focus:border-unpam-blue">
            <button type="submit" id="sheetCommentSubmitBtn"
                    class="bg-unpam-blue hover:bg-unpam-hover text-white font-semibold text-xs px-4 py-2 rounded-full transition shrink-0">
                Kirim
            </button>
        </form>
    </div>

    <!-- MODAL DETAIL POST (Untuk Profile & Explore) -->
    <div id="postDetailModal" class="fixed inset-0 z-[70] bg-black/85 backdrop-blur-sm hidden items-center justify-center p-3 md:p-6">
        <button type="button" id="closePostDetailBtn" class="fixed top-4 right-5 text-white text-3xl leading-none hover:text-slate-300 z-50">×</button>

        <div class="bg-navy-card border border-navy-border rounded-2xl overflow-hidden w-full max-w-[860px] max-h-[90vh] flex flex-col md:flex-row shadow-2xl">
            <div class="w-full md:w-[55%] bg-black flex items-center justify-center max-h-[45vh] md:max-h-[85vh]">
                <img id="detailPostImg" src="" alt="Post" class="max-w-full max-h-full object-contain hidden">
                <video id="detailPostVideo" src="" controls playsinline class="max-w-full max-h-full object-contain hidden"></video>
            </div>

            <div class="flex-1 flex flex-col justify-between p-4 bg-navy-card min-h-[260px] max-h-[45vh] md:max-h-[85vh]">
                <div class="flex items-center gap-3 pb-3 border-b border-navy-border">
                    <img id="detailUserAvatar" src="" alt="Avatar" class="w-8 h-8 rounded-full object-cover">
                    <div>
                        <a id="detailUsername" href="#" class="text-xs font-bold text-white hover:underline block"></a>
                        <span id="detailUserProdi" class="text-[10px] text-unpam-blue"></span>
                    </div>
                </div>

                <div class="flex-1 overflow-y-auto py-3 space-y-2.5 text-xs">
                    <p id="detailCaption" class="text-slate-200 leading-relaxed"></p>
                    <div id="detailCommentsList" class="space-y-2 pt-2 border-t border-navy-border/50"></div>
                </div>

                <div class="pt-3 border-t border-navy-border space-y-2">
                    <div class="flex items-center gap-3">
                        <button type="button" id="detailLikeBtn" class="text-xl text-slate-100 hover:text-unpam-blue transition">
                            <i class="fa-regular fa-heart"></i>
                        </button>
                        <span class="text-xs font-bold text-white"><span id="detailLikesCount">0</span> likes</span>
                        <span id="detailTime" class="text-[11px] text-slate-400 ml-auto"></span>
                    </div>

                    <form id="detailCommentForm" class="flex items-center gap-2 pt-1">
                        <input type="text" id="detailCommentInput" required placeholder="Tulis komentar..."
                            class="flex-1 bg-navy-search border border-navy-border rounded-lg px-3 py-2 text-xs text-white outline-none focus:border-unpam-blue">
                        <button type="submit" class="text-unpam-blue font-semibold text-xs px-2 hover:text-white">Post</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- NOTIFICATIONS FLYOUT PANEL -->
    <div id="notifBackdrop" class="fixed inset-0 bg-black/50 z-[60] hidden"></div>
    <aside id="notifPopupPanel" class="fixed top-0 left-0 md:left-[72px] w-full sm:w-[390px] h-screen bg-navy-card border-r border-navy-border shadow-2xl z-[70] flex flex-col -translate-x-full invisible transition-all duration-300">
        <div class="px-5 pt-6 pb-4 flex justify-between items-center border-b border-navy-border">
            <h2 class="text-xl font-bold text-slate-50">Notifications</h2>
            <button type="button" id="closeNotifBtn" class="text-slate-200 text-2xl leading-none hover:text-white">×</button>
        </div>
        <div class="flex-1 overflow-y-auto p-4 space-y-3">
            @forelse($notifications as $notif)
                <div class="flex items-center gap-3 p-2.5 rounded-xl {{ $notif->is_read ? 'bg-transparent' : 'bg-unpam-blue/10 border border-unpam-blue/20' }}">
                    <img src="{{ $notif->actor->avatar_url ?? '' }}" alt="Actor" class="w-9 h-9 rounded-full object-cover shrink-0">
                    <div class="text-xs leading-snug flex-1">
                        <a href="{{ route('profile.user', $notif->actor->username ?? '') }}" class="font-bold text-white hover:underline">
                            {{ $notif->actor->username ?? 'Mahasiswa' }}
                        </a>
                        <span class="text-slate-300">{{ $notif->message }}</span>
                        <div class="text-[10px] text-slate-400 mt-0.5">{{ $notif->created_at->diffForHumans() }}</div>
                    </div>
                </div>
            @empty
                <div class="text-xs text-slate-400 text-center py-8">
                    Selamat datang di Unpamgram, <strong class="text-white">{{ Auth::user()->name }}</strong>! Aktivitas interaksi mahasiswa akan muncul di sini.
                </div>
            @endforelse
        </div>
    </aside>

    <script src="{{ asset('Template/script.js') }}"></script>
    @stack('scripts')
</body>

</html>