<!DOCTYPE html>
<html lang="id" class="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Linera')</title>
    <link rel="icon" type="image/png" href="{{ asset('img/linera.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('img/linera.png') }}">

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
        @keyframes igHeartPop {
            0% {
                opacity: 0;
                transform: translate(-50%, -50%) scale(0.4);
            }
            20% {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1.18);
            }
            35% {
                transform: translate(-50%, -50%) scale(0.96);
            }
            55% {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1.05);
            }
            100% {
                opacity: 0;
                transform: translate(-50%, -50%) scale(1.3);
            }
        }

        .ig-double-tap-heart {
            position: absolute;
            top: 50%;
            left: 50%;
            z-index: 30;
            pointer-events: none;
            color: #008DDA;
            font-size: 5.5rem;
            filter: drop-shadow(0 8px 24px rgba(0, 0, 0, 0.65));
            animation: igHeartPop 0.85s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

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

    <!-- MODAL SHARE POSTINGAN / REELS KE DM -->
    <div id="sharePostModal" class="fixed inset-0 z-[90] bg-black/80 backdrop-blur-xs hidden items-center justify-center p-4">
        <div class="bg-navy-card border border-navy-border rounded-2xl w-full max-w-[420px] max-h-[82vh] flex flex-col overflow-hidden shadow-2xl">
            <div class="h-12 px-4 bg-navy-sidebar border-b border-navy-border flex items-center justify-between shrink-0">
                <span class="w-6"></span>
                <h3 class="text-sm font-bold text-white">Share</h3>
                <button type="button" id="closeShareModalBtn" class="text-slate-400 hover:text-white text-2xl leading-none">×</button>
            </div>

            <div class="px-4 py-2.5 border-b border-navy-border/70 shrink-0">
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" id="shareSearchInput" placeholder="Search"
                           class="w-full bg-navy-search border border-navy-border text-slate-100 placeholder-slate-400 text-xs rounded-xl pl-8 pr-3 py-2 outline-none focus:border-unpam-blue">
                </div>
            </div>

            <div id="shareContactsList" class="flex-1 overflow-y-auto px-3 py-2 space-y-1">
                <div class="text-center text-xs text-slate-400 py-8">Memuat kontak...</div>
            </div>

            <div class="p-3 border-t border-navy-border bg-navy-sidebar space-y-2.5 shrink-0">
                <input type="text" id="shareNoteInput" maxlength="1000" placeholder="Tulis pesan..."
                       class="w-full bg-navy-search border border-navy-border rounded-xl px-3.5 py-2 text-xs text-white outline-none focus:border-unpam-blue">

                <div class="flex items-center gap-2">
                    <button type="button" id="copyShareLinkBtn"
                            class="flex-1 bg-navy-search hover:bg-white/10 border border-navy-border text-slate-200 font-semibold text-xs py-2.5 rounded-xl flex items-center justify-center gap-1.5 transition">
                        <i class="fa-solid fa-link"></i>
                        <span id="copyShareLinkLabel">Copy link</span>
                    </button>

                    <button type="button" id="submitSharePostBtn" disabled
                            class="flex-1 bg-unpam-blue hover:bg-unpam-hover disabled:opacity-40 disabled:cursor-not-allowed text-white font-semibold text-xs py-2.5 rounded-xl transition">
                        Send
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- DESKTOP FLOATING MESSAGES WIDGET (HANYA TAMPIL DI DESKTOP md+) -->
    @if(!request()->routeIs('messages'))
    <div id="desktopMsgWidget" class="hidden md:block fixed bottom-5 right-6 z-[85]">

        <button type="button" id="desktopMsgPillBtn"
                class="flex items-center gap-3 bg-navy-card hover:bg-navy-sidebar border border-navy-border rounded-full px-4 py-2.5 shadow-2xl transition cursor-pointer">
            <div class="relative flex items-center justify-center w-7 h-7 rounded-full bg-navy-search border border-navy-border text-slate-200">
                <i class="fa-regular fa-paper-plane text-xs"></i>
                <span id="desktopPillUnreadBadge"
                    class="hidden -top-1.5 -right-1.5 absolute min-w-[16px] h-4 px-1 rounded-full bg-red-500 text-white text-[10px] font-bold items-center justify-center">
                    0
                </span>
            </div>
            <span class="text-xs font-bold text-white tracking-wide">Messages</span>
            <div id="desktopPillAvatars" class="flex -space-x-2 ml-1"></div>
        </button>

        <div id="desktopMsgPanel"
            class="hidden w-[345px] h-[470px] bg-navy-card border border-navy-border rounded-2xl shadow-2xl flex-col overflow-hidden relative">

            <div id="popupListHeader" class="h-12 px-4 bg-navy-sidebar border-b border-navy-border flex items-center justify-between shrink-0">
                <div class="flex items-center gap-2">
                    <span class="text-sm font-bold text-white">Messages</span>
                    <span id="popupHeaderUnreadBadge"
                        class="hidden px-1.5 py-0.5 rounded-full bg-red-500 text-white text-[10px] font-bold">
                        0
                    </span>
                </div>
                <div class="flex items-center gap-2">
                    <a id="popupExpandAllLink" href="{{ route('messages') }}" title="Buka halaman Messages penuh"
                    class="w-7 h-7 rounded-lg hover:bg-white/10 text-slate-300 hover:text-white flex items-center justify-center text-xs transition">
                        <i class="fa-solid fa-up-right-from-square"></i>
                    </a>
                    <button type="button" id="popupMinimizeBtn" title="Kecilkan ke bar Messages"
                            class="w-7 h-7 rounded-lg hover:bg-white/10 text-slate-300 hover:text-white flex items-center justify-center text-lg leading-none transition">
                        ×
                    </button>
                </div>
            </div>

            <div id="popupThreadHeader" class="hidden h-12 px-3 bg-navy-sidebar border-b border-navy-border items-center justify-between shrink-0">
                <div class="flex items-center gap-2 min-w-0">
                    <button type="button" id="popupBackToListBtn" title="Kembali ke daftar pesan"
                            class="w-7 h-7 rounded-lg hover:bg-white/10 text-slate-300 hover:text-white flex items-center justify-center text-xs shrink-0 transition">
                        <i class="fa-solid fa-arrow-left"></i>
                    </button>
                    <a id="popupThreadProfileLink" href="#" class="flex items-center gap-2 min-w-0">
                        <img id="popupThreadAvatar" src="" alt="User" class="hidden w-8 h-8 rounded-full object-cover shrink-0">
                        <div class="min-w-0">
                            <div id="popupThreadName" class="text-xs font-bold text-white truncate"></div>
                            <div id="popupThreadSub" class="text-[10px] text-slate-400 truncate"></div>
                        </div>
                    </a>
                </div>
                <div class="flex items-center gap-1.5 shrink-0">
                    <a id="popupThreadExpandLink" href="#" title="Buka halaman Messages penuh"
                    class="w-7 h-7 rounded-lg hover:bg-white/10 text-slate-300 hover:text-white flex items-center justify-center text-xs transition">
                        <i class="fa-solid fa-up-right-from-square"></i>
                    </a>
                    <button type="button" id="popupThreadMinimizeBtn" title="Kecilkan ke bar Messages"
                            class="w-7 h-7 rounded-lg hover:bg-white/10 text-slate-300 hover:text-white flex items-center justify-center text-lg leading-none transition">
                        ×
                    </button>
                </div>
            </div>

            <div id="popupContactsView" class="flex-1 overflow-y-auto divide-y divide-navy-border/40">
                <div class="p-8 text-center text-xs text-slate-400">Memuat percakapan...</div>
            </div>

            <a id="popupComposeBtn" href="{{ route('messages') }}" title="Pesan baru"
            class="absolute bottom-4 right-4 z-10 w-10 h-10 rounded-xl bg-navy-sidebar hover:bg-unpam-blue border border-navy-border text-white shadow-xl flex items-center justify-center transition">
                <i class="fa-regular fa-pen-to-square text-sm"></i>
            </a>

            <div id="popupThreadView" class="hidden flex-1 flex-col min-h-0">
                <div id="popupMessagesBody" class="flex-1 p-3.5 overflow-y-auto flex flex-col gap-2">
                    <div class="m-auto text-xs text-slate-400">Memuat percakapan...</div>
                </div>

                <form id="popupChatForm" method="POST" enctype="multipart/form-data"
                    class="p-2.5 border-t border-navy-border/60 bg-navy-bg shrink-0">
                    <div class="flex items-center border border-navy-border rounded-full px-3.5 py-1.5 bg-navy-search gap-2.5">
                        <label class="cursor-pointer text-slate-300 hover:text-unpam-blue shrink-0" title="Kirim Foto">
                            <i class="fa-regular fa-image text-sm"></i>
                            <input type="file" id="popupAttachmentInput" name="attachment" accept="image/*" class="hidden">
                        </label>
                        <input type="text" id="popupBodyInput" name="body" autocomplete="off"
                            placeholder="Tulis pesan..."
                            class="flex-1 bg-transparent border-none text-slate-100 text-xs outline-none">
                        <button type="submit" id="popupSubmitBtn"
                                class="text-unpam-blue hover:text-white font-semibold text-xs shrink-0 transition">
                            Kirim
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
    @endif

    @php
        $notifications = \App\Models\UserNotification::with('actor')
            ->where('user_id', Auth::id())
            ->latest()
            ->take(20)
            ->get();
        $unreadNotifCount = $notifications->where('is_read', false)->count();
    @endphp

    <!-- MOBILE TOP HEADER (FIXED AT TOP + IG SCROLL HIDE/SHOW) -->
    @if(!request()->routeIs('messages') && !request()->routeIs('reels'))
    <header id="mobileTopHeader"
            class="md:hidden fixed top-0 inset-x-0 z-40 h-14 bg-navy-bg/95 backdrop-blur-md border-b border-navy-border px-4 flex items-center justify-between transition-transform duration-300 ease-out translate-y-0 will-change-transform">
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <img src="{{ asset('img/linera.png') }}" alt="Linera Logo" class="w-7 h-7 object-contain shrink-0">
            <span class="text-lg font-extrabold bg-gradient-to-r from-white via-slate-100 to-unpam-blue bg-clip-text text-transparent">
                Linera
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
                        <img src="{{ asset('img/linera.png') }}" alt="Linera Logo" class="w-8 h-8 min-w-[32px] object-contain">
                        <span class="nav-label text-xl font-extrabold bg-gradient-to-r from-white to-unpam-blue bg-clip-text text-transparent">
                            Linera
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

                    <button type="button" id="desktopCreateMenuBtn"
                            class="flex items-center gap-4 px-2.5 py-3 rounded-lg text-sm font-medium text-slate-200 transition hover:bg-white/10 text-left w-full">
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
        <div class="flex-1 md:ml-[72px] {{ (!request()->routeIs('messages') && !request()->routeIs('reels')) ? 'pt-14 md:pt-0' : '' }} pb-16 md:pb-0 w-full">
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
        <button type="button" id="mobileCreateMenuBtn" class="flex flex-col items-center justify-center p-2 text-slate-200 active:scale-95 transition">
            <i class="fa-regular fa-square-plus text-2xl"></i>
        </button>
        <a href="{{ route('reels') }}" class="flex flex-col items-center justify-center p-2 {{ request()->routeIs('reels') ? 'text-unpam-blue' : 'text-slate-300' }}">
            <i class="fa-solid fa-clapperboard text-xl"></i>
        </a>
        <a href="{{ route('profile') }}" class="flex flex-col items-center justify-center p-2">
            <img src="{{ Auth::user()->avatar_url }}" alt="Profile" class="w-6 h-6 rounded-full object-cover {{ request()->routeIs('profile') ? 'ring-2 ring-unpam-blue' : 'ring-1 ring-slate-600' }}">
        </a>
    </nav>

    <!-- POPOVER PILIHAN CREATE: POST, REELS, STORY -->
    <div id="createTypeBackdrop" class="fixed inset-0 z-[65] hidden"></div>
    <div id="createTypeMenu"
         class="fixed bottom-16 left-1/2 -translate-x-1/2 md:translate-x-0 md:bottom-auto md:top-[355px] md:left-[76px] z-[68] w-56 bg-[#262626] border border-[#363636] rounded-2xl shadow-2xl overflow-hidden hidden">
        <button type="button" data-create-mode="post"
                class="open-create-mode w-full flex items-center justify-between px-4 py-3 text-sm font-medium text-slate-100 hover:bg-white/10 transition">
            <span>Post</span>
            <i class="fa-regular fa-images text-base text-slate-200"></i>
        </button>
        <div class="h-px bg-[#363636]"></div>
        <button type="button" data-create-mode="reels"
                class="open-create-mode w-full flex items-center justify-between px-4 py-3 text-sm font-medium text-slate-100 hover:bg-white/10 transition">
            <span>Reels</span>
            <i class="fa-solid fa-clapperboard text-base text-slate-200"></i>
        </button>
        <div class="h-px bg-[#363636]"></div>
        <button type="button" data-create-mode="story"
                class="open-create-mode w-full flex items-center justify-between px-4 py-3 text-sm font-medium text-slate-100 hover:bg-white/10 transition">
            <span>Story</span>
            <i class="fa-solid fa-circle-plus text-base text-slate-200"></i>
        </button>
    </div>

    <button type="button" id="hiddenUploadModalTrigger" class="open-upload-trigger hidden"></button>

    <!-- MODAL CREATE POST -->
    <div id="uploadModal" class="fixed inset-0 z-[70] bg-black/85 backdrop-blur-sm hidden items-center justify-center p-3">
        <button type="button" id="closeUploadBtn" class="fixed top-4 right-5 text-white text-3xl leading-none hover:text-slate-300 z-50">×</button>

        <form id="modalBoxCreate" action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data"
            class="bg-[#262626] rounded-xl overflow-hidden w-full max-w-[460px] flex flex-col border border-[#363636] shadow-2xl max-h-[90vh]">
            @csrf
            <input type="hidden" name="post_type" id="createPostTypeInput" value="post">
            <div class="h-11 border-b border-[#363636] flex justify-between items-center px-4 text-sm font-semibold shrink-0">
                <button type="button" id="modalBackBtn" class="invisible text-slate-200 hover:text-white text-base">
                    <i class="fa-solid fa-arrow-left"></i>
                </button>
                <span id="modalHeaderTitle" class="text-white">Create new post</span>
                <button type="submit" id="submitPostBtn" class="invisible text-[#0095f6] hover:text-white font-semibold">
                    Share
                </button>
            </div>

            <div id="createStep1" class="h-80 md:h-[420px] flex flex-col justify-center items-center gap-4 p-6 text-center">
                <div id="createStep1Icon" class="text-5xl md:text-6xl text-white/90">
                    <i class="fa-regular fa-images"></i>
                </div>
                <p id="createStep1Text" class="text-base md:text-lg font-light text-slate-100">Pilih foto atau video kegiatan kampusmu</p>
                <input type="file" name="image" id="imageInput" accept="image/*,video/mp4,video/webm,video/quicktime" required class="hidden">
                <button type="button" id="triggerSelectFile" class="bg-[#0095f6] hover:bg-[#1877f2] text-white px-4 py-2 rounded-lg text-sm font-semibold transition">
                    Select from device
                </button>
            </div>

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

    <!-- BOTTOM-SHEET COMMENT DRAWER -->
    <div id="commentSheetBackdrop" class="fixed inset-0 z-[75] bg-black/70 backdrop-blur-xs hidden opacity-0 transition-opacity duration-300"></div>
    <div id="commentSheetPanel"
         class="fixed inset-x-0 bottom-0 md:inset-x-auto md:left-1/2 md:-translate-x-1/2 md:w-full md:max-w-[520px] z-[80] bg-navy-card border-t md:border border-navy-border rounded-t-2xl shadow-2xl flex flex-col h-[75dvh] md:h-[70vh] translate-y-full transition-transform duration-300 ease-out">
        <div class="pt-2.5 pb-3 px-4 border-b border-navy-border flex flex-col items-center shrink-0">
            <div class="w-10 h-1 rounded-full bg-slate-600 mb-2.5"></div>
            <div class="w-full flex items-center justify-between">
                <span class="w-6"></span>
                <h3 class="text-sm font-bold text-white">Komentar <span id="sheetCommentsCount" class="text-slate-400 font-normal"></span></h3>
                <button type="button" id="closeCommentSheetBtn" class="text-slate-400 hover:text-white text-2xl leading-none">×</button>
            </div>
        </div>

        <div id="sheetPostCaptionBox" class="px-4 py-3 border-b border-navy-border/60 bg-navy-sidebar/50 flex items-start gap-3 shrink-0 hidden">
            <img id="sheetOwnerAvatar" src="" alt="Owner" class="w-8 h-8 rounded-full object-cover shrink-0 mt-0.5">
            <div class="text-xs leading-relaxed">
                <a id="sheetOwnerUsername" href="#" class="font-bold text-white hover:underline mr-1.5"></a>
                <span id="sheetOwnerCaption" class="text-slate-200"></span>
            </div>
        </div>

        <div id="sheetCommentsList" class="flex-1 overflow-y-auto px-4 py-3 space-y-3.5 text-xs">
            <div class="text-center text-slate-400 py-10">Memuat komentar...</div>
        </div>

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

    <!-- MODAL DETAIL POST -->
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
                    Selamat datang di Linera, <strong class="text-white">{{ Auth::user()->name }}</strong>! Aktivitas interaksi mahasiswa akan muncul di sini.
                </div>
            @endforelse
        </div>
    </aside>

    <!-- SCRIPT UTAMA: MOBILE HEADER SCROLL, CREATE MENU, DOUBLE-TAP LIKE, SHARE MODAL & DESKTOP MESSAGES POPUP -->
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        const TAP_WINDOW_MS = 320;
        const tapTracker = new WeakMap();

        // --- MOBILE HEADER HIDE ON SCROLL DOWN, SHOW ON SCROLL UP (ALA IG) ---
        const mobileHeader = document.getElementById('mobileTopHeader');
        if (mobileHeader) {
            let lastScrollY = Math.max(window.scrollY || 0, 0);
            let headerHidden = false;
            let ticking = false;
            const headerHeight = mobileHeader.offsetHeight || 56;
            const revealThreshold = 14;
            let upAccumulator = 0;

            function setMobileHeaderVisible(visible) {
                if (!visible && !headerHidden) {
                    mobileHeader.classList.remove('translate-y-0');
                    mobileHeader.classList.add('-translate-y-full');
                    headerHidden = true;
                } else if (visible && headerHidden) {
                    mobileHeader.classList.remove('-translate-y-full');
                    mobileHeader.classList.add('translate-y-0');
                    headerHidden = false;
                }
            }

            function handleMobileScroll() {
                if (window.innerWidth >= 768) {
                    setMobileHeaderVisible(true);
                    ticking = false;
                    return;
                }

                const currentY = Math.max(window.scrollY || 0, 0);
                const delta = currentY - lastScrollY;

                if (currentY <= headerHeight) {
                    upAccumulator = 0;
                    setMobileHeaderVisible(true);
                } else if (delta > 3) {
                    upAccumulator = 0;
                    setMobileHeaderVisible(false);
                } else if (delta < 0) {
                    upAccumulator += Math.abs(delta);
                    if (upAccumulator >= revealThreshold) {
                        setMobileHeaderVisible(true);
                    }
                }

                lastScrollY = currentY;
                ticking = false;
            }

            window.addEventListener('scroll', () => {
                if (!ticking) {
                    window.requestAnimationFrame(handleMobileScroll);
                    ticking = true;
                }
            }, { passive: true });

            window.addEventListener('resize', () => {
                if (window.innerWidth >= 768) {
                    setMobileHeaderVisible(true);
                }
                lastScrollY = Math.max(window.scrollY || 0, 0);
            }, { passive: true });
        }

        // --- POPOVER MENU CREATE: POST, REELS, STORY ---
        const desktopCreateBtn = document.getElementById('desktopCreateMenuBtn');
        const mobileCreateBtn = document.getElementById('mobileCreateMenuBtn');
        const createMenu = document.getElementById('createTypeMenu');
        const createBackdrop = document.getElementById('createTypeBackdrop');
        const hiddenTrigger = document.getElementById('hiddenUploadModalTrigger');

        const postTypeInput = document.getElementById('createPostTypeInput');
        const modalTitle = document.getElementById('modalHeaderTitle');
        const step1Icon = document.getElementById('createStep1Icon');
        const step1Text = document.getElementById('createStep1Text');
        const imageInput = document.getElementById('imageInput');

        function toggleCreateMenu(forceShow = null) {
            if (!createMenu || !createBackdrop) return;
            const isHidden = createMenu.classList.contains('hidden');
            const shouldShow = forceShow !== null ? forceShow : isHidden;

            createMenu.classList.toggle('hidden', !shouldShow);
            createBackdrop.classList.toggle('hidden', !shouldShow);

            if (shouldShow && desktopCreateBtn && window.innerWidth >= 768) {
                const rect = desktopCreateBtn.getBoundingClientRect();
                createMenu.style.top = `${Math.min(rect.bottom + 6, window.innerHeight - 175)}px`;
                createMenu.style.left = `${Math.max(rect.left, 16)}px`;
            }
        }

        desktopCreateBtn?.addEventListener('click', (e) => {
            e.stopPropagation();
            toggleCreateMenu();
        });

        mobileCreateBtn?.addEventListener('click', (e) => {
            e.stopPropagation();
            toggleCreateMenu();
        });

        createBackdrop?.addEventListener('click', () => toggleCreateMenu(false));

        function applyCreateMode(mode) {
            if (postTypeInput) postTypeInput.value = mode;

            if (mode === 'reels') {
                if (modalTitle) modalTitle.textContent = 'Create new Reel';
                if (step1Icon) step1Icon.innerHTML = '<i class="fa-solid fa-clapperboard"></i>';
                if (step1Text) step1Text.textContent = 'Pilih video vertikal atau kegiatan kampus untuk Reels';
                if (imageInput) imageInput.setAttribute('accept', 'video/mp4,video/webm,video/quicktime');
            } else if (mode === 'story') {
                if (modalTitle) modalTitle.textContent = 'Create new Story';
                if (step1Icon) step1Icon.innerHTML = '<i class="fa-solid fa-circle-plus"></i>';
                if (step1Text) step1Text.textContent = 'Pilih foto atau video singkat untuk Story kampusmu';
                if (imageInput) imageInput.setAttribute('accept', 'image/*,video/mp4,video/webm,video/quicktime');
            } else {
                if (modalTitle) modalTitle.textContent = 'Create new post';
                if (step1Icon) step1Icon.innerHTML = '<i class="fa-regular fa-images"></i>';
                if (step1Text) step1Text.textContent = 'Pilih foto atau video kegiatan kampusmu';
                if (imageInput) imageInput.setAttribute('accept', 'image/*,video/mp4,video/webm,video/quicktime');
            }
        }

        document.addEventListener('click', (e) => {
            const modeBtn = e.target.closest('.open-create-mode');
            if (!modeBtn) return;

            const mode = modeBtn.dataset.createMode || 'post';
            toggleCreateMenu(false);
            applyCreateMode(mode);
            hiddenTrigger?.click();
        });

        // --- DOUBLE TAP LIKE ---
        function spawnHeartAnimation(container) {
            const heart = document.createElement('i');
            heart.className = 'fa-solid fa-heart ig-double-tap-heart';
            container.appendChild(heart);
            heart.addEventListener('animationend', () => heart.remove(), { once: true });
        }

        function syncLikeUI(container, data) {
            if (!data) return;

            const article = container.closest('.post-card');
            if (article) {
                const btn = article.querySelector('.like-btn');
                const icon = btn?.querySelector('i');
                const countEl = article.querySelector('.likes-number');

                if (icon) {
                    icon.classList.toggle('fa-solid', Boolean(data.liked));
                    icon.classList.toggle('fa-regular', !data.liked);
                    icon.classList.toggle('text-unpam-blue', Boolean(data.liked));
                }
                if (countEl && typeof data.count !== 'undefined') {
                    countEl.textContent = data.count;
                }
            }

            const reelCard = container.closest('.reel-card');
            if (reelCard) {
                const reelBtn = reelCard.querySelector('.reel-like-btn');
                const icon = reelBtn?.querySelector('i');
                const countEl = reelBtn?.querySelector('.reel-like-count');

                if (icon) {
                    icon.classList.toggle('fa-solid', Boolean(data.liked));
                    icon.classList.toggle('fa-regular', !data.liked);
                    icon.classList.toggle('text-unpam-blue', Boolean(data.liked));
                }
                if (countEl && typeof data.count !== 'undefined') {
                    countEl.textContent = data.count;
                }
            }
        }

        async function triggerAutoLike(container) {
            const url = container.dataset.likeUrl;
            if (!url) return;

            spawnHeartAnimation(container);

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                if (!response.ok) return;

                const data = await response.json();

                if (data.liked === false) {
                    const reLikedRes = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    if (reLikedRes.ok) {
                        const reLikedData = await reLikedRes.json();
                        syncLikeUI(container, reLikedData);
                        return;
                    }
                }

                syncLikeUI(container, data);
            } catch (err) {
                console.error(err);
            }
        }

        document.querySelectorAll('.double-tap-like-target').forEach(container => {
            container.addEventListener('pointerup', (e) => {
                if (e.target.closest('button, a, input, textarea, select, label')) return;

                const now = Date.now();
                const state = tapTracker.get(container) || { count: 0, lastTime: 0, timer: null };

                if (now - state.lastTime <= TAP_WINDOW_MS) {
                    state.count += 1;
                } else {
                    state.count = 1;
                }
                state.lastTime = now;

                if (state.timer) clearTimeout(state.timer);

                if (state.count >= 2) {
                    triggerAutoLike(container);
                    state.count = 0;
                    state.lastTime = 0;
                    tapTracker.set(container, state);
                    return;
                }

                state.timer = setTimeout(() => {
                    if (state.count === 1 && e.pointerType === 'mouse') {
                        const video = container.querySelector('video.reel-video');
                        if (video) {
                            video.muted = !video.muted;
                        }
                    }
                    state.count = 0;
                    tapTracker.set(container, state);
                }, TAP_WINDOW_MS);

                tapTracker.set(container, state);
            });
        });

        // --- DESKTOP POPUP MESSAGES & SHARE MODAL ---
        const widgetEl = document.getElementById('desktopMsgWidget');
        const pillBtn = document.getElementById('desktopMsgPillBtn');
        const panelEl = document.getElementById('desktopMsgPanel');
        const pillUnreadBadge = document.getElementById('desktopPillUnreadBadge');
        const headerUnreadBadge = document.getElementById('popupHeaderUnreadBadge');
        const pillAvatars = document.getElementById('desktopPillAvatars');

        const listHeader = document.getElementById('popupListHeader');
        const threadHeader = document.getElementById('popupThreadHeader');
        const contactsView = document.getElementById('popupContactsView');
        const threadView = document.getElementById('popupThreadView');
        const composeBtn = document.getElementById('popupComposeBtn');

        const messagesBody = document.getElementById('popupMessagesBody');
        const chatForm = document.getElementById('popupChatForm');
        const attachmentInput = document.getElementById('popupAttachmentInput');
        const bodyInput = document.getElementById('popupBodyInput');
        const submitBtn = document.getElementById('popupSubmitBtn');

        const shareModal = document.getElementById('sharePostModal');
        const closeShareModalBtn = document.getElementById('closeShareModalBtn');
        const shareSearchInput = document.getElementById('shareSearchInput');
        const shareContactsList = document.getElementById('shareContactsList');
        const shareNoteInput = document.getElementById('shareNoteInput');
        const copyShareLinkBtn = document.getElementById('copyShareLinkBtn');
        const copyShareLinkLabel = document.getElementById('copyShareLinkLabel');
        const submitSharePostBtn = document.getElementById('submitSharePostBtn');

        let activePopupUsername = null;
        let cachedContacts = [];
        let activeSharePostId = null;
        let activeSharePostUrl = '';
        let selectedShareIds = new Set();

        function isDesktop() {
            return window.innerWidth >= 768;
        }

        function showPill() {
            if (!panelEl || !pillBtn) return;
            panelEl.classList.add('hidden');
            panelEl.classList.remove('flex');
            pillBtn.classList.remove('hidden');
            pillBtn.classList.add('flex');
        }

        function showPanel() {
            if (!isDesktop() || !panelEl || !pillBtn) return;
            pillBtn.classList.add('hidden');
            pillBtn.classList.remove('flex');
            panelEl.classList.remove('hidden');
            panelEl.classList.add('flex');
        }

        function showContactsMode() {
            if (!threadHeader || !threadView || !listHeader || !contactsView || !composeBtn) return;
            activePopupUsername = null;
            threadHeader.classList.add('hidden');
            threadHeader.classList.remove('flex');
            threadView.classList.add('hidden');
            threadView.classList.remove('flex');

            listHeader.classList.remove('hidden');
            listHeader.classList.add('flex');
            contactsView.classList.remove('hidden');
            composeBtn.classList.remove('hidden');

            loadPopupContacts();
        }

        function showThreadMode() {
            if (!threadHeader || !threadView || !listHeader || !contactsView || !composeBtn) return;
            listHeader.classList.add('hidden');
            listHeader.classList.remove('flex');
            contactsView.classList.add('hidden');
            composeBtn.classList.add('hidden');

            threadHeader.classList.remove('hidden');
            threadHeader.classList.add('flex');
            threadView.classList.remove('hidden');
            threadView.classList.add('flex');
        }

        function updateUnreadBadges(totalUnread) {
            const count = Number(totalUnread || 0);
            [pillUnreadBadge, headerUnreadBadge].forEach(badge => {
                if (!badge) return;
                if (count > 0) {
                    badge.textContent = count;
                    badge.classList.remove('hidden');
                    badge.classList.add('inline-flex');
                } else {
                    badge.classList.add('hidden');
                    badge.classList.remove('inline-flex');
                }
            });
        }

        async function loadPopupContacts() {
            if (!widgetEl) return;
            try {
                const res = await fetch('{{ route('messages.popup.contacts') }}', {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                if (!res.ok) throw new Error(`HTTP ${res.status}`);
                const data = await res.json();
                cachedContacts = data.contacts || [];

                updateUnreadBadges(data.total_unread || 0);

                if (pillAvatars) {
                    pillAvatars.innerHTML = cachedContacts.slice(0, 3).map(c =>
                        `<img src="${c.avatar_url}" alt="${c.username}" class="w-5 h-5 rounded-full object-cover ring-1 ring-navy-card">`
                    ).join('');
                }

                if (contactsView) {
                    if (cachedContacts.length === 0) {
                        contactsView.innerHTML = `<div class="p-8 text-center text-xs text-slate-400">Belum ada mahasiswa lain yang terdaftar.</div>`;
                    } else {
                        contactsView.innerHTML = cachedContacts.map(c => `
                            <button type="button"
                                    onclick="window.openDesktopMessagePopup('${c.username}')"
                                    class="w-full flex items-center gap-3 px-4 py-3 text-left transition hover:bg-white/5">
                                <img src="${c.avatar_url}" alt="${c.username}" class="w-11 h-11 rounded-full object-cover shrink-0">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-xs font-semibold text-slate-100 truncate">${c.name}</span>
                                        <span class="text-[10px] text-slate-500 shrink-0">${c.prodi || ''}</span>
                                    </div>
                                    <div class="text-xs ${c.unread_count > 0 ? 'text-white font-semibold' : 'text-slate-400'} truncate mt-0.5">
                                        ${c.preview || ''}
                                    </div>
                                </div>
                                ${c.unread_count > 0
                                    ? `<span class="bg-unpam-blue text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full shrink-0">${c.unread_count}</span>`
                                    : ''}
                            </button>
                        `).join('');
                    }
                }

                if (shareModal && !shareModal.classList.contains('hidden')) {
                    renderShareContacts();
                }
            } catch (err) {
                console.error('loadPopupContacts error:', err);
                if (contactsView) {
                    contactsView.innerHTML = `<div class="p-6 text-center text-xs text-red-400">Gagal memuat daftar pesan.</div>`;
                }
            }
        }

        function createSharedStoryCard(st) {
            const card = document.createElement('div');
            card.className = 'w-36 rounded-2xl overflow-hidden bg-navy-sidebar border border-navy-border mb-1 text-left';

            const head = document.createElement('div');
            head.className = 'flex items-center gap-1.5 px-2.5 py-1.5 border-b border-navy-border/60';
            head.innerHTML = `
                <i class="fa-solid fa-circle-notch text-[10px] text-rose-500 shrink-0"></i>
                <span class="text-[10px] font-bold text-slate-200 truncate">Story @${st.username || 'user'}</span>
            `;
            card.appendChild(head);

            const mediaBox = document.createElement('div');
            mediaBox.className = 'bg-black aspect-[9/14] w-full overflow-hidden flex items-center justify-center';
            if (st.media_type === 'video') {
                const vid = document.createElement('video');
                vid.src = `${st.media_url}#t=0.5`;
                vid.muted = true;
                vid.preload = 'metadata';
                vid.className = 'w-full h-full object-cover';
                mediaBox.appendChild(vid);
            } else {
                const img = document.createElement('img');
                img.src = st.media_url;
                img.alt = 'Story';
                img.className = 'w-full h-full object-cover';
                mediaBox.appendChild(img);
            }
            card.appendChild(mediaBox);

            return card;
        }

        function createSharedPostCard(sp) {
            const card = document.createElement('a');
            card.href = sp.detail_url || '#';
            card.className = 'w-48 rounded-2xl overflow-hidden bg-navy-sidebar border border-navy-border hover:border-unpam-blue/60 transition mb-1 text-left block';

            const head = document.createElement('div');
            head.className = 'flex items-center gap-2 px-2.5 py-1.5 border-b border-navy-border/60';
            head.innerHTML = `
                <img src="${sp.user?.avatar_url || ''}" alt="${sp.user?.username || 'User'}" class="w-5 h-5 rounded-full object-cover shrink-0">
                <span class="text-[11px] font-bold text-white truncate">${sp.user?.username || 'mahasiswa'}</span>
                ${sp.media_type === 'video' ? '<span class="ml-auto text-[10px] text-unpam-blue font-semibold">Reel</span>' : ''}
            `;
            card.appendChild(head);

            const mediaBox = document.createElement('div');
            mediaBox.className = 'bg-black aspect-square w-full overflow-hidden flex items-center justify-center';
            if (sp.media_type === 'video') {
                const vid = document.createElement('video');
                vid.src = `${sp.media_url}#t=0.5`;
                vid.muted = true;
                vid.preload = 'metadata';
                vid.className = 'w-full h-full object-cover';
                mediaBox.appendChild(vid);
            } else {
                const img = document.createElement('img');
                img.src = sp.media_url;
                img.alt = 'Shared Post';
                img.className = 'w-full h-full object-cover';
                mediaBox.appendChild(img);
            }
            card.appendChild(mediaBox);

            if (sp.caption) {
                const cap = document.createElement('div');
                cap.className = 'px-2.5 py-1.5 text-[10px] text-slate-300 line-clamp-2';
                cap.textContent = sp.caption;
                card.appendChild(cap);
            }

            return card;
        }

        function appendMessageBubble(msg) {
            if (!messagesBody || !msg) return;
            const wrap = document.createElement('div');
            wrap.className = `max-w-[82%] flex flex-col ${msg.is_me ? 'self-end items-end' : 'self-start items-start'}`;

            if (msg.story) {
                const label = document.createElement('span');
                label.className = 'text-[10px] text-slate-400 mb-1';
                label.textContent = msg.is_me
                    ? `You replied to @${msg.story.username || 'user'}'s story`
                    : `Replied to your story`;
                wrap.appendChild(label);
                wrap.appendChild(createSharedStoryCard(msg.story));
            }

            if (msg.shared_post) {
                wrap.appendChild(createSharedPostCard(msg.shared_post));
            }

            if (msg.attachment_url) {
                const img = document.createElement('img');
                img.src = msg.attachment_url;
                img.alt = 'Attachment';
                img.className = 'w-44 rounded-xl border border-navy-border mb-1';
                wrap.appendChild(img);
            }

            if (msg.body) {
                const bubble = document.createElement('div');
                bubble.className = `${msg.is_me ? 'bg-unpam-blue text-white rounded-br-sm' : 'bg-navy-card border border-navy-border text-slate-100 rounded-bl-sm'} px-3.5 py-2 rounded-2xl text-xs leading-relaxed break-words`;
                bubble.textContent = msg.body;
                wrap.appendChild(bubble);
            }

            const timeEl = document.createElement('span');
            timeEl.className = 'text-[10px] text-slate-500 mt-0.5';
            timeEl.textContent = msg.time || '';
            wrap.appendChild(timeEl);

            messagesBody.appendChild(wrap);
        }

        window.openDesktopMessagePopup = async function(username) {
            if (!isDesktop() || !username || !panelEl || !messagesBody) return;

            showPanel();
            showThreadMode();
            activePopupUsername = username;

            const avatarEl = document.getElementById('popupThreadAvatar');
            if (avatarEl) avatarEl.classList.add('hidden');
            document.getElementById('popupThreadName').textContent = username;
            document.getElementById('popupThreadSub').textContent = 'Memuat...';

            if (bodyInput) bodyInput.placeholder = `Tulis pesan ke ${username}...`;
            messagesBody.innerHTML = '<div class="m-auto text-xs text-slate-400">Memuat percakapan...</div>';

            try {
                const res = await fetch(`/messages/popup/${encodeURIComponent(username)}`, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                const data = await res.json().catch(() => ({}));
                if (!res.ok) {
                    throw new Error(data.error || `HTTP ${res.status}`);
                }

                if (avatarEl && data.user?.avatar_url) {
                    avatarEl.src = data.user.avatar_url;
                    avatarEl.classList.remove('hidden');
                }
                document.getElementById('popupThreadName').textContent = data.user?.name || username;
                document.getElementById('popupThreadSub').textContent = `@${data.user?.username || username}${data.user?.prodi ? ' • ' + data.user.prodi : ''}`;
                if (data.user?.profile_url) document.getElementById('popupThreadProfileLink').href = data.user.profile_url;
                if (data.user?.full_chat_url) document.getElementById('popupThreadExpandLink').href = data.user.full_chat_url;

                messagesBody.innerHTML = '';
                if (!Array.isArray(data.messages) || data.messages.length === 0) {
                    messagesBody.innerHTML = `<div class="m-auto text-center text-xs text-slate-400">Kirim pesan pertama ke <strong class="text-white">${data.user?.name || username}</strong></div>`;
                } else {
                    data.messages.forEach(appendMessageBubble);
                    messagesBody.scrollTop = messagesBody.scrollHeight;
                }

                loadPopupContacts();
                bodyInput?.focus();
            } catch (err) {
                console.error('openDesktopMessagePopup error:', err);
                messagesBody.innerHTML = `<div class="m-auto text-center text-xs text-red-400 px-4">Gagal memuat percakapan (${err.message || 'error'}).</div>`;
            }
        };

        window.closeDesktopMessagePopup = function() {
            showPill();
            loadPopupContacts();
        };

        async function sendPopupMessage() {
            if (!activePopupUsername) return;
            const text = (bodyInput?.value || '').trim();
            const file = attachmentInput?.files?.[0] || null;

            if (!text && !file) return;

            const formData = new FormData();
            if (text) formData.append('body', text);
            if (file) formData.append('attachment', file);

            submitBtn.disabled = true;
            submitBtn.textContent = '...';

            try {
                const res = await fetch(`/messages/popup/${encodeURIComponent(activePopupUsername)}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });
                if (!res.ok) throw new Error(`HTTP ${res.status}`);

                const data = await res.json();
                if (messagesBody.querySelector('.m-auto')) {
                    messagesBody.innerHTML = '';
                }
                appendMessageBubble(data.message);
                if (bodyInput) bodyInput.value = '';
                if (attachmentInput) attachmentInput.value = '';
                messagesBody.scrollTop = messagesBody.scrollHeight;
                loadPopupContacts();
            } catch (err) {
                console.error('sendPopupMessage error:', err);
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Kirim';
                bodyInput?.focus();
            }
        }

        function updateShareSendButton() {
            if (!submitSharePostBtn) return;
            submitSharePostBtn.disabled = selectedShareIds.size === 0;
            submitSharePostBtn.textContent = selectedShareIds.size > 0
                ? `Send (${selectedShareIds.size})`
                : 'Send';
        }

        function renderShareContacts() {
            if (!shareContactsList) return;
            const kw = (shareSearchInput?.value || '').trim().toLowerCase();
            const filtered = cachedContacts.filter(c =>
                !kw ||
                (c.name || '').toLowerCase().includes(kw) ||
                (c.username || '').toLowerCase().includes(kw)
            );

            if (filtered.length === 0) {
                shareContactsList.innerHTML = `<div class="text-center text-xs text-slate-400 py-8">Tidak ada kontak ditemukan.</div>`;
                return;
            }

            shareContactsList.innerHTML = filtered.map(c => {
                const checked = selectedShareIds.has(Number(c.id));
                return `
                    <button type="button" data-share-user-id="${c.id}"
                            class="share-contact-item w-full flex items-center justify-between gap-3 px-2.5 py-2 rounded-xl text-left transition hover:bg-white/5 ${checked ? 'bg-unpam-blue/15' : ''}">
                        <div class="flex items-center gap-3 min-w-0">
                            <img src="${c.avatar_url}" alt="${c.username}" class="w-10 h-10 rounded-full object-cover shrink-0">
                            <div class="min-w-0">
                                <div class="text-xs font-semibold text-slate-100 truncate">${c.name}</div>
                                <div class="text-[11px] text-slate-400 truncate">${'@' + c.username}</div>
                            </div>
                        </div>
                        <span class="w-5 h-5 rounded-full border flex items-center justify-center shrink-0 ${checked ? 'bg-unpam-blue border-unpam-blue text-white' : 'border-slate-500 text-transparent'}">
                            <i class="fa-solid fa-check text-[10px]"></i>
                        </span>
                    </button>
                `;
            }).join('');

            shareContactsList.querySelectorAll('.share-contact-item').forEach(btn => {
                btn.addEventListener('click', () => {
                    const id = Number(btn.dataset.shareUserId);
                    if (selectedShareIds.has(id)) {
                        selectedShareIds.delete(id);
                    } else {
                        selectedShareIds.add(id);
                    }
                    renderShareContacts();
                    updateShareSendButton();
                });
            });
        }

        async function openShareModal(postId, postUrl) {
            if (!shareModal || !postId) return;
            activeSharePostId = Number(postId);
            activeSharePostUrl = postUrl || window.location.href;
            selectedShareIds.clear();
            if (shareSearchInput) shareSearchInput.value = '';
            if (shareNoteInput) shareNoteInput.value = '';
            if (copyShareLinkLabel) copyShareLinkLabel.textContent = 'Copy link';
            updateShareSendButton();

            shareModal.classList.remove('hidden');
            shareModal.classList.add('flex');

            if (cachedContacts.length === 0) {
                shareContactsList.innerHTML = `<div class="text-center text-xs text-slate-400 py-8">Memuat kontak...</div>`;
                await loadPopupContacts();
            }
            renderShareContacts();
        }

        function closeShareModal() {
            if (!shareModal) return;
            shareModal.classList.add('hidden');
            shareModal.classList.remove('flex');
            activeSharePostId = null;
        }

        document.querySelectorAll('.open-share-modal').forEach(btn => {
            btn.addEventListener('click', () => {
                openShareModal(btn.dataset.postId, btn.dataset.postUrl);
            });
        });

        closeShareModalBtn?.addEventListener('click', closeShareModal);
        shareModal?.addEventListener('click', (e) => {
            if (e.target === shareModal) closeShareModal();
        });
        shareSearchInput?.addEventListener('input', renderShareContacts);

        copyShareLinkBtn?.addEventListener('click', async () => {
            if (!activeSharePostUrl) return;
            try {
                await navigator.clipboard.writeText(activeSharePostUrl);
                if (copyShareLinkLabel) copyShareLinkLabel.textContent = 'Copied!';
                setTimeout(() => {
                    if (copyShareLinkLabel) copyShareLinkLabel.textContent = 'Copy link';
                }, 1800);
            } catch (err) {
                console.error(err);
            }
        });

        submitSharePostBtn?.addEventListener('click', async () => {
            if (!activeSharePostId || selectedShareIds.size === 0) return;

            submitSharePostBtn.disabled = true;
            submitSharePostBtn.textContent = 'Sending...';

            try {
                const res = await fetch(`/messages/share/${activeSharePostId}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        recipient_ids: Array.from(selectedShareIds),
                        body: (shareNoteInput?.value || '').trim() || null,
                    })
                });
                if (!res.ok) throw new Error(`HTTP ${res.status}`);

                const result = await res.json();
                closeShareModal();
                await loadPopupContacts();

                if (isDesktop() && result.first_username && typeof window.openDesktopMessagePopup === 'function') {
                    window.openDesktopMessagePopup(result.first_username);
                }
            } catch (err) {
                console.error(err);
                updateShareSendButton();
            }
        });

        pillBtn?.addEventListener('click', () => {
            if (!isDesktop()) return;
            showPanel();
            showContactsMode();
        });

        document.getElementById('popupMinimizeBtn')?.addEventListener('click', showPill);
        document.getElementById('popupThreadMinimizeBtn')?.addEventListener('click', showPill);
        document.getElementById('popupBackToListBtn')?.addEventListener('click', showContactsMode);

        attachmentInput?.addEventListener('change', () => {
            if (attachmentInput.files && attachmentInput.files.length > 0) {
                sendPopupMessage();
            }
        });

        chatForm?.addEventListener('submit', (e) => {
            e.preventDefault();
            sendPopupMessage();
        });

        window.addEventListener('resize', () => {
            if (!isDesktop() && panelEl) {
                panelEl.classList.add('hidden');
                panelEl.classList.remove('flex');
            }
        });

        if (widgetEl && isDesktop()) {
            loadPopupContacts();
        }
    });
    </script>
    <script src="{{ asset('Template/script.js') }}"></script>
    @stack('scripts')
</body>

</html>