@extends('layouts.app')
@section('title', ' (@' . $user->username . ') - Linera')

@section('content')
@php
    $allPosts = $user->posts;
    $userReels = $user->posts->filter(function ($item) {
        return ($item->post_type ?? null) === 'reels' || ($item->media_type ?? null) === 'video';
    });
@endphp

<main class="flex justify-center px-0 sm:px-4 md:px-10 py-5 md:py-8">
    <div class="w-full max-w-[935px] flex flex-col">

        @if(session('success'))
            <div class="mx-4 sm:mx-0 mb-4 p-3 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mx-4 sm:mx-0 mb-4 p-3 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-xs space-y-1">
                @foreach($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- Header Profil Dinamis -->
        <section class="flex flex-col sm:flex-row gap-5 sm:gap-14 md:gap-20 items-center sm:items-start px-4 sm:px-0 pb-6 md:pb-10">
            <div class="relative shrink-0">
                <span class="absolute -top-3 left-1/2 -translate-x-1/2 bg-[#262626] border border-navy-border text-unpam-blue font-semibold text-[10px] px-2.5 py-0.5 rounded-full shadow-lg whitespace-nowrap">
                    NIM {{ $user->nim }}
                </span>
                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}"
                     class="w-24 h-24 sm:w-36 sm:h-36 rounded-full object-cover ring-2 ring-unpam-blue/50">
            </div>

            <div class="flex-1 flex flex-col items-center sm:items-start gap-4 text-center sm:text-left w-full">
                <div class="flex flex-wrap justify-center sm:justify-start items-center gap-3">
                    <span class="text-lg md:text-xl font-semibold text-slate-100">{{ $user->username }}</span>

                    @if(Auth::id() === $user->id)
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="openEditProfileModal()"
                                    class="bg-[#363636] hover:bg-[#262626] text-slate-100 px-3.5 py-1.5 rounded-lg text-xs md:text-sm font-semibold transition">
                                Edit profile
                            </button>

                            <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Yakin ingin keluar dari akun?')">
                                @csrf
                                <button type="submit"
                                        class="bg-red-500/15 hover:bg-red-500/25 border border-red-500/30 text-red-400 px-3.5 py-1.5 rounded-lg text-xs md:text-sm font-semibold transition flex items-center gap-1.5">
                                    <i class="fa-solid fa-right-from-bracket"></i>
                                    <span>Logout</span>
                                </button>
                            </form>
                        </div>
                    @else
                        <div class="flex items-center gap-2">
                            <form action="{{ route('users.follow', $user) }}" method="POST">
                                @csrf
                                <button type="submit" class="{{ Auth::user()->isFollowing($user) ? 'bg-[#363636] text-white' : 'bg-unpam-blue hover:bg-unpam-hover text-white' }} px-5 py-1.5 rounded-lg text-xs md:text-sm font-semibold transition">
                                    {{ Auth::user()->isFollowing($user) ? 'Following' : 'Follow' }}
                                </button>
                            </form>

                            <button type="button"
                                    onclick="handleMessageTrigger(event, '{{ $user->username }}', '{{ route('messages', ['user' => $user->username]) }}')"
                                    class="bg-[#363636] hover:bg-[#262626] text-slate-100 px-4 py-1.5 rounded-lg text-xs md:text-sm font-semibold transition">
                                Message
                            </button>
                        </div>
                    @endif
                </div>

                <!-- Stats Asli dari Database -->
                <div class="flex justify-around sm:justify-start w-full sm:w-auto gap-6 md:gap-10 py-2 sm:py-0 border-y sm:border-none border-navy-border/60 text-xs md:text-sm">
                    <span><strong class="font-semibold text-white">{{ $allPosts->count() }}</strong> posts</span>

                    <button type="button"
                            onclick="openConnectionsModal('{{ route('users.connections', $user) }}', 'followers')"
                            class="hover:opacity-80 transition cursor-pointer">
                        <strong id="profileFollowersCount" class="font-semibold text-white">{{ $user->followers->count() }}</strong>
                        <span class="text-slate-300">followers</span>
                    </button>

                    <button type="button"
                            onclick="openConnectionsModal('{{ route('users.connections', $user) }}', 'following')"
                            class="hover:opacity-80 transition cursor-pointer">
                        <strong id="profileFollowingCount" class="font-semibold text-white">{{ $user->following->count() }}</strong>
                        <span class="text-slate-300">following</span>
                    </button>
                </div>

                <!-- Bio & Prodi -->
                <div class="text-xs md:text-sm leading-relaxed text-slate-100">
                    <div class="font-bold text-white">{{ $user->name }}</div>
                    <div class="text-xs text-unpam-blue font-medium mb-1">🎓 Mahasiswa {{ $user->prodi }} — Universitas Pamulang</div>
                    <p class="text-slate-300 whitespace-pre-line">{{ $user->bio ?: 'Belum ada bio.' }}</p>
                </div>
            </div>
        </section>

        <!-- TAB NAVIGASI PROFIL: 1. SEMUA POSTINGAN | 2. REELS -->
        <div class="border-t border-navy-border flex items-center justify-around">
            <button type="button"
                    id="tabAllPostsBtn"
                    onclick="switchProfileGridTab('posts')"
                    title="Semua Postingan"
                    class="flex-1 sm:flex-none sm:w-44 py-3.5 flex items-center justify-center gap-2 border-t-2 border-white -mt-px text-white transition cursor-pointer">
                <i class="fa-solid fa-table-cells text-lg"></i>
                <span class="hidden sm:inline text-xs font-semibold tracking-wider uppercase">Posts</span>
            </button>

            <button type="button"
                    id="tabReelsBtn"
                    onclick="switchProfileGridTab('reels')"
                    title="Reels"
                    class="flex-1 sm:flex-none sm:w-44 py-3.5 flex items-center justify-center gap-2 border-t-2 border-transparent -mt-px text-slate-500 hover:text-slate-300 transition cursor-pointer">
                <i class="fa-solid fa-clapperboard text-lg"></i>
                <span class="hidden sm:inline text-xs font-semibold tracking-wider uppercase">Reels</span>
            </button>
        </div>

        <!-- PANEL 1: GRID SEMUA POSTINGAN -->
        <section id="profilePostsGrid" class="grid grid-cols-3 gap-[2px]">
            @forelse($allPosts as $post)
            <div data-post-url="{{ route('posts.show', $post) }}" class="open-post-detail group relative aspect-square bg-navy-card overflow-hidden cursor-pointer">
                @if($post->media_type === 'video')
                    <video src="{{ asset('storage/' . $post->image) }}#t=0.5" muted preload="metadata" class="w-full h-full object-cover block"></video>
                    <span class="absolute top-2.5 right-2.5 text-white drop-shadow text-xs z-10">
                        <i class="fa-solid fa-clapperboard"></i>
                    </span>
                @else
                    <img src="{{ asset('storage/' . $post->image) }}" alt="Post" class="w-full h-full object-cover block">
                @endif

                <div class="absolute inset-0 bg-black/50 flex justify-center items-center gap-4 md:gap-7 text-white font-bold text-xs md:text-base opacity-0 group-hover:opacity-100 transition">
                    <span><i class="fa-solid fa-heart mr-1"></i> {{ $post->likes->count() }}</span>
                    <span><i class="fa-solid fa-comment mr-1"></i> {{ $post->comments->count() }}</span>
                </div>
            </div>
            @empty
            <div class="col-span-3 flex flex-col items-center justify-center py-20 px-4 text-center">
                <div class="w-16 h-16 rounded-full border border-slate-300/80 flex items-center justify-center mb-4 text-slate-200">
                    <i class="fa-solid fa-camera text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-white tracking-tight">Belum ada postingan</h3>
            </div>
            @endforelse
        </section>

        <!-- PANEL 2: GRID KHUSUS REELS -->
        <section id="profileReelsGrid" class="hidden grid-cols-3 gap-[2px]">
            @forelse($userReels as $reel)
            <div data-post-url="{{ route('posts.show', $reel) }}" class="open-post-detail group relative aspect-[9/14] sm:aspect-square bg-navy-card overflow-hidden cursor-pointer">
                <video src="{{ asset('storage/' . $reel->image) }}#t=0.5" muted preload="metadata" class="w-full h-full object-cover block"></video>
                <span class="absolute top-2.5 right-2.5 text-white drop-shadow text-xs z-10">
                    <i class="fa-solid fa-clapperboard"></i>
                </span>

                <div class="absolute inset-0 bg-black/50 flex justify-center items-center gap-4 md:gap-7 text-white font-bold text-xs md:text-base opacity-0 group-hover:opacity-100 transition">
                    <span><i class="fa-solid fa-heart mr-1"></i> {{ $reel->likes->count() }}</span>
                    <span><i class="fa-solid fa-comment mr-1"></i> {{ $reel->comments->count() }}</span>
                </div>
            </div>
            @empty
            <div class="col-span-3 flex flex-col items-center justify-center py-20 px-4 text-center">
                <div class="w-16 h-16 rounded-full border border-slate-300/80 flex items-center justify-center mb-4 text-slate-200">
                    <i class="fa-solid fa-clapperboard text-2xl"></i>
                </div>
                <h3 class="text-xl font-bold text-white tracking-tight">Belum ada reels</h3>
            </div>
            @endforelse
        </section>
    </div>
</main>

<!-- Modal Followers & Following -->
<div id="connectionsModal" class="fixed inset-0 z-[75] bg-black/80 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-[#262626] border border-[#363636] rounded-2xl w-full max-w-[400px] h-[440px] flex flex-col overflow-hidden shadow-2xl">
        <div class="h-11 px-4 border-b border-[#363636] flex items-center justify-between shrink-0">
            <span class="w-6"></span>
            <div class="flex items-center gap-5 text-sm font-semibold">
                <button type="button" id="tabFollowersBtn" onclick="switchConnectionsTab('followers')"
                        class="py-2.5 border-b-2 border-white text-white transition">
                    Followers
                </button>
                <button type="button" id="tabFollowingBtn" onclick="switchConnectionsTab('following')"
                        class="py-2.5 border-b-2 border-transparent text-slate-400 hover:text-white transition">
                    Following
                </button>
            </div>
            <button type="button" onclick="closeConnectionsModal()" class="text-2xl leading-none text-slate-300 hover:text-white">×</button>
        </div>

        <div class="px-4 py-2.5 border-b border-[#363636]/70 shrink-0">
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" id="connectionsSearchInput" placeholder="Search"
                       class="w-full bg-[#363636] text-slate-100 placeholder-slate-400 text-xs rounded-lg pl-8 pr-3 py-2 outline-none focus:ring-1 focus:ring-slate-500">
            </div>
        </div>

        <div id="connectionsListBody" class="flex-1 overflow-y-auto px-4 py-2 divide-y divide-[#363636]/40">
            <div class="text-center text-xs text-slate-400 py-10">Memuat...</div>
        </div>
    </div>
</div>

<!-- Modal Edit Profile -->
@if(Auth::id() === $user->id)
<div id="editProfileModal" class="fixed inset-0 z-50 bg-black/80 hidden items-center justify-center p-4">
    <div class="bg-navy-card border border-navy-border rounded-2xl w-full max-w-md p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-base font-bold text-white">Edit Profil Mahasiswa</h3>
            <button type="button" onclick="closeEditProfileModal()" class="text-2xl leading-none text-slate-400 hover:text-white">×</button>
        </div>

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-3 text-xs">
            @csrf
            <div>
                <label class="block text-slate-400 mb-1">Foto Profil (JPG, JPEG, PNG - maks. 5MB)</label>
                <div class="flex items-center gap-3">
                    <img id="avatarPreview" src="{{ $user->avatar_url }}" alt="Preview" class="w-12 h-12 rounded-full object-cover border border-navy-border shrink-0">
                    <input type="file" id="avatarInput" name="avatar" accept=".jpg,.jpeg,.png,image/jpeg,image/png" class="w-full bg-navy-search border border-navy-border rounded-lg p-2 text-slate-200">
                </div>
            </div>
            <div>
                <label class="block text-slate-400 mb-1">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full bg-navy-search border border-navy-border rounded-lg px-3 py-2 text-white outline-none focus:border-unpam-blue">
            </div>
            <div>
                <label class="block text-slate-400 mb-1">Username</label>
                <input type="text" name="username" value="{{ old('username', $user->username) }}" required class="w-full bg-navy-search border border-navy-border rounded-lg px-3 py-2 text-white outline-none focus:border-unpam-blue">
            </div>
            <div>
                <label class="block text-slate-400 mb-1">Program Studi</label>
                <input type="text" name="prodi" value="{{ old('prodi', $user->prodi) }}" required class="w-full bg-navy-search border border-navy-border rounded-lg px-3 py-2 text-white outline-none focus:border-unpam-blue">
            </div>
            <div>
                <label class="block text-slate-400 mb-1">Bio</label>
                <textarea name="bio" rows="3" maxlength="250" class="w-full bg-navy-search border border-navy-border rounded-lg px-3 py-2 text-white outline-none focus:border-unpam-blue">{{ old('bio', $user->bio) }}</textarea>
            </div>
            <button type="submit" class="w-full bg-unpam-blue hover:bg-unpam-hover text-white font-semibold py-2.5 rounded-xl transition">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>
@endif

@push('scripts')
<script>
    function switchProfileGridTab(tab) {
        const postsBtn = document.getElementById('tabAllPostsBtn');
        const reelsBtn = document.getElementById('tabReelsBtn');
        const postsGrid = document.getElementById('profilePostsGrid');
        const reelsGrid = document.getElementById('profileReelsGrid');

        const activeClasses = 'flex-1 sm:flex-none sm:w-44 py-3.5 flex items-center justify-center gap-2 border-t-2 border-white -mt-px text-white transition cursor-pointer';
        const inactiveClasses = 'flex-1 sm:flex-none sm:w-44 py-3.5 flex items-center justify-center gap-2 border-t-2 border-transparent -mt-px text-slate-500 hover:text-slate-300 transition cursor-pointer';

        if (tab === 'reels') {
            reelsBtn.className = activeClasses;
            postsBtn.className = inactiveClasses;

            postsGrid.classList.add('hidden');
            postsGrid.classList.remove('grid');

            reelsGrid.classList.remove('hidden');
            reelsGrid.classList.add('grid');
        } else {
            postsBtn.className = activeClasses;
            reelsBtn.className = inactiveClasses;

            reelsGrid.classList.add('hidden');
            reelsGrid.classList.remove('grid');

            postsGrid.classList.remove('hidden');
            postsGrid.classList.add('grid');
        }
    }

    const csrfTokenConn = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const profileOwnerId = {{ $user->id }};
    const loggedInUserId = {{ Auth::id() }};

    let connectionsData = { followers: [], following: [] };
    let activeConnectionsTab = 'followers';
    let currentConnectionsUrl = '';

    function openEditProfileModal() {
        const modal = document.getElementById('editProfileModal');
        if (!modal) return;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditProfileModal() {
        const modal = document.getElementById('editProfileModal');
        if (!modal) return;
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    const avatarInput = document.getElementById('avatarInput');
    const avatarPreview = document.getElementById('avatarPreview');

    avatarInput?.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = (event) => {
            if (avatarPreview) {
                avatarPreview.src = event.target.result;
            }
        };
        reader.readAsDataURL(file);
    });

    async function openConnectionsModal(url, initialTab = 'followers') {
        const modal = document.getElementById('connectionsModal');
        const listBody = document.getElementById('connectionsListBody');
        const searchInput = document.getElementById('connectionsSearchInput');

        currentConnectionsUrl = url;
        activeConnectionsTab = initialTab;
        if (searchInput) searchInput.value = '';

        updateTabStyles(initialTab);
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        listBody.innerHTML = '<div class="text-center text-xs text-slate-400 py-10">Memuat...</div>';

        try {
            const res = await fetch(url, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            });
            if (!res.ok) throw new Error('Gagal memuat data');
            const data = await res.json();
            connectionsData = {
                followers: data.followers || [],
                following: data.following || []
            };
            renderConnectionsList();
        } catch (err) {
            listBody.innerHTML = '<div class="text-center text-xs text-red-400 py-10">Gagal memuat daftar pengguna.</div>';
        }
    }

    function closeConnectionsModal() {
        const modal = document.getElementById('connectionsModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function switchConnectionsTab(tab) {
        activeConnectionsTab = tab;
        updateTabStyles(tab);
        renderConnectionsList();
    }

    function updateTabStyles(tab) {
        const fBtn = document.getElementById('tabFollowersBtn');
        const fgBtn = document.getElementById('tabFollowingBtn');

        if (tab === 'followers') {
            fBtn.className = 'py-2.5 border-b-2 border-white text-white transition';
            fgBtn.className = 'py-2.5 border-b-2 border-transparent text-slate-400 hover:text-white transition';
        } else {
            fgBtn.className = 'py-2.5 border-b-2 border-white text-white transition';
            fBtn.className = 'py-2.5 border-b-2 border-transparent text-slate-400 hover:text-white transition';
        }
    }

    function renderConnectionsList() {
        const listBody = document.getElementById('connectionsListBody');
        const keyword = (document.getElementById('connectionsSearchInput')?.value || '').trim().toLowerCase();
        const items = (connectionsData[activeConnectionsTab] || []).filter(item => {
            if (!keyword) return true;
            return (item.username || '').toLowerCase().includes(keyword) ||
                   (item.name || '').toLowerCase().includes(keyword);
        });

        if (items.length === 0) {
            listBody.innerHTML = `<div class="text-center text-xs text-slate-400 py-10">Tidak ada pengguna ditemukan.</div>`;
            return;
        }

        listBody.innerHTML = items.map(item => {
            const blueBadgeHtml = item.show_blue_follow_badge
                ? `<button type="button" onclick="toggleConnectionFollow('${item.follow_url}', ${item.id})" class="text-[#0095f6] hover:underline font-semibold text-xs ml-1">· Follow</button>`
                : '';

            const actionBtnHtml = item.is_me
                ? ''
                : `
                <div class="flex items-center gap-1.5 shrink-0">
                    <button type="button"
                            onclick="toggleConnectionFollow('${item.follow_url}', ${item.id})"
                            class="${item.is_following ? 'bg-[#363636] hover:bg-[#424242] text-white' : 'bg-[#0095f6] hover:bg-[#1877f2] text-white'} px-3.5 py-1.5 rounded-lg text-xs font-semibold transition">
                        ${item.is_following ? 'Following' : 'Follow'}
                    </button>
                    <button type="button"
                            title="Kirim pesan"
                            onclick="handleMessageTrigger(event, '${item.username}', '${item.message_url}')"
                            class="w-8 h-8 rounded-lg bg-[#363636] hover:bg-[#424242] text-slate-200 flex items-center justify-center transition">
                        <i class="fa-regular fa-paper-plane text-xs"></i>
                    </button>
                </div>
                `;

            return `
                <div class="flex items-center justify-between gap-3 py-2.5">
                    <a href="${item.profile_url}" class="flex items-center gap-3 min-w-0 flex-1">
                        <img src="${item.avatar_url}" alt="${item.username}" class="w-11 h-11 rounded-full object-cover shrink-0">
                        <div class="min-w-0 text-left">
                            <div class="flex items-center text-xs font-semibold text-slate-100 truncate">
                                <span class="truncate">${item.username}</span>
                                ${blueBadgeHtml}
                            </div>
                            <div class="text-xs text-slate-400 truncate">${item.name}</div>
                        </div>
                    </a>
                    ${actionBtnHtml}
                </div>
            `;
        }).join('');
    }

    async function toggleConnectionFollow(followUrl, targetId) {
        try {
            const res = await fetch(followUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfTokenConn,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            if (!res.ok) return;

            const result = await res.json();

            ['followers', 'following'].forEach(listKey => {
                connectionsData[listKey] = connectionsData[listKey].map(u => {
                    if (u.id === targetId) {
                        const nowFollowing = Boolean(result.is_following);
                        return {
                            ...u,
                            is_following: nowFollowing,
                            show_blue_follow_badge: !u.is_me && u.follows_me && !nowFollowing
                        };
                    }
                    return u;
                });
            });

            const followersCountEl = document.getElementById('profileFollowersCount');
            const followingCountEl = document.getElementById('profileFollowingCount');

            if (profileOwnerId === targetId && followersCountEl && typeof result.target_followers_count !== 'undefined') {
                followersCountEl.textContent = result.target_followers_count;
            }
            if (profileOwnerId === loggedInUserId && followingCountEl && typeof result.my_following_count !== 'undefined') {
                followingCountEl.textContent = result.my_following_count;
            }

            renderConnectionsList();
        } catch (err) {
            console.error(err);
        }
    }

    function handleMessageTrigger(event, username, fallbackUrl) {
        if (window.innerWidth >= 768 && typeof window.openDesktopMessagePopup === 'function') {
            event.preventDefault();
            closeConnectionsModal();
            window.openDesktopMessagePopup(username);
            return;
        }
        window.location.href = fallbackUrl;
    }

    document.getElementById('connectionsSearchInput')?.addEventListener('input', renderConnectionsList);
    document.getElementById('connectionsModal')?.addEventListener('click', (e) => {
        if (e.target.id === 'connectionsModal') closeConnectionsModal();
    });
</script>
@endpush
@endsection