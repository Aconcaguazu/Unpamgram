@extends('layouts.app')
@section('title', 'Linera - Explore')

@section('content')
<main class="flex flex-col items-center pb-12 px-0 sm:px-4 md:px-10 pt-3 md:pt-6">
    <div class="w-full max-w-[935px] flex flex-col">

        <!-- Search Bar & Dropdown Hasil Pencarian Akun -->
        <header class="w-full flex justify-center px-3 sm:px-0 mb-4 md:mb-6 sticky top-14 md:top-3 z-30">
            <div id="exploreSearchWrapper" class="relative w-full max-w-[460px]">
                <form action="{{ route('explore') }}" method="GET" class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" id="exploreSearchInput" name="q" value="{{ $search ?? '' }}"
                           autocomplete="off" placeholder="Search"
                           class="w-full bg-navy-search border border-navy-border rounded-xl py-2.5 pl-10 pr-9 text-xs md:text-sm text-slate-100 placeholder-slate-400 outline-none focus:border-unpam-blue shadow-lg transition">
                    <button type="button" id="clearExploreSearchBtn"
                            class="{{ empty($search) ? 'hidden' : '' }} absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-white text-xs">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </form>

                <!-- Dropdown Akun Mahasiswa -->
                <div id="exploreAccountDropdown"
                     class="hidden absolute left-0 right-0 mt-2 bg-navy-card border border-navy-border rounded-2xl shadow-2xl overflow-hidden z-40">
                    <div class="px-4 py-2.5 border-b border-navy-border/70 flex items-center justify-between bg-navy-sidebar/70">
                        <span id="exploreDropdownTitle" class="text-[11px] font-bold text-slate-300 uppercase tracking-wider">Akun Mahasiswa</span>
                        <span class="text-[10px] text-slate-500">Klik untuk buka profil</span>
                    </div>
                    <div id="exploreAccountResults" class="max-h-72 overflow-y-auto divide-y divide-navy-border/40"></div>
                </div>
            </div>
        </header>

        <!-- Grid Explore Rapat Seperti Instagram -->
        <section class="w-full grid grid-cols-3 gap-[2px]">
            @forelse($posts as $post)
            <div data-post-url="{{ route('posts.show', $post) }}"
                 class="open-post-detail group relative aspect-square bg-navy-card overflow-hidden cursor-pointer">
                @if($post->media_type === 'video')
                    <video src="{{ asset('storage/' . $post->image) }}#t=0.5" muted preload="metadata"
                           class="w-full h-full object-cover block group-hover:scale-105 transition duration-300"></video>
                    <span class="absolute top-2.5 right-2.5 text-white drop-shadow text-xs z-10">
                        <i class="fa-solid fa-play"></i>
                    </span>
                @else
                    <img src="{{ asset('storage/' . $post->image) }}" alt="Explore"
                         class="w-full h-full object-cover block group-hover:scale-105 transition duration-300">
                @endif

                <div class="absolute inset-0 bg-black/55 flex flex-col justify-center items-center opacity-0 group-hover:opacity-100 transition duration-200 p-2 text-center">
                    <div class="flex gap-4 md:gap-6 text-white font-bold text-xs md:text-sm">
                        <span><i class="fa-solid fa-heart mr-1"></i> {{ $post->likes->count() }}</span>
                        <span><i class="fa-solid fa-comment mr-1"></i> {{ $post->comments->count() }}</span>
                    </div>
                    <span class="text-[11px] font-semibold text-sky-400 mt-1 truncate max-w-full">{{ '@' . $post->user->username }}</span>
                </div>
            </div>
            @empty
            <div class="col-span-3 text-center py-16 text-xs text-slate-400">
                Belum ada postingan ditemukan.
            </div>
            @endforelse
        </section>

    </div>
</main>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const wrapper = document.getElementById('exploreSearchWrapper');
    const input = document.getElementById('exploreSearchInput');
    const clearBtn = document.getElementById('clearExploreSearchBtn');
    const dropdown = document.getElementById('exploreAccountDropdown');
    const dropdownTitle = document.getElementById('exploreDropdownTitle');
    const resultsBox = document.getElementById('exploreAccountResults');

    const initialUsers = {{ \Illuminate\Support\Js::from($initialUsersData) }};
    const RECENT_KEY = 'linera_explore_recent_accounts';
    let allKnownUsers = [...initialUsers];
    let debounceTimer = null;
    let activeFetchId = 0;

    function mergeKnownUsers(list) {
        if (!Array.isArray(list)) return;
        const map = new Map(allKnownUsers.map(u => [String(u.id), u]));
        list.forEach(u => {
            if (u && u.id) {
                map.set(String(u.id), u);
            }
        });
        allKnownUsers = Array.from(map.values());
    }

    function getRecentAccounts() {
        try {
            const raw = localStorage.getItem(RECENT_KEY);
            const parsed = raw ? JSON.parse(raw) : [];
            return Array.isArray(parsed) ? parsed : [];
        } catch (err) {
            return [];
        }
    }

    function saveRecentAccount(acc) {
        try {
            const current = getRecentAccounts().filter(item => item.username !== acc.username);
            current.unshift(acc);
            localStorage.setItem(RECENT_KEY, JSON.stringify(current.slice(0, 6)));
        } catch (err) {
            console.error(err);
        }
    }

    function filterLocalUsers(kw) {
        const q = kw.toLowerCase();
        return allKnownUsers
            .filter(u =>
                (u.username || '').toLowerCase().includes(q) ||
                (u.name || '').toLowerCase().includes(q) ||
                (u.prodi || '').toLowerCase().includes(q)
            )
            .sort((a, b) => {
                const aStart = (a.username || '').toLowerCase().startsWith(q) ? 0 : 1;
                const bStart = (b.username || '').toLowerCase().startsWith(q) ? 0 : 1;
                return aStart - bStart;
            });
    }

    function renderAccountList(users, titleText) {
        if (!resultsBox || !dropdownTitle) return;
        dropdownTitle.textContent = titleText;

        if (!users || users.length === 0) {
            resultsBox.innerHTML = `<div class="p-6 text-center text-xs text-slate-400">Akun mahasiswa tidak ditemukan.</div>`;
            return;
        }

        resultsBox.innerHTML = users.map(u => `
            <a href="${u.profile_url}"
               data-account='${JSON.stringify(u).replace(/'/g, "&#39;")}'
               class="explore-account-link flex items-center gap-3 px-4 py-2.5 hover:bg-white/5 transition">
                <img src="${u.avatar_url}" alt="${u.username}" class="w-10 h-10 rounded-full object-cover shrink-0 ring-1 ring-navy-border">
                <div class="min-w-0 flex-1">
                    <div class="text-xs font-bold text-white truncate">${u.username}</div>
                    <div class="text-[11px] text-slate-400 truncate">${u.name} • ${u.prodi}</div>
                </div>
                <i class="fa-solid fa-chevron-right text-[11px] text-slate-500 shrink-0"></i>
            </a>
        `).join('');

        resultsBox.querySelectorAll('.explore-account-link').forEach(link => {
            link.addEventListener('click', () => {
                try {
                    const data = JSON.parse(link.dataset.account);
                    saveRecentAccount(data);
                } catch (err) {
                    console.error(err);
                }
            });
        });
    }

    async function fetchUsers(query) {
        const currentFetchId = ++activeFetchId;
        try {
            const res = await fetch(`{{ route('explore') }}?q=${encodeURIComponent(query)}`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            if (!res.ok || currentFetchId !== activeFetchId) return;
            const data = await res.json();
            const users = data.users || [];
            mergeKnownUsers(users);
            if ((input?.value || '').trim() === query) {
                renderAccountList(users, `Hasil untuk "${query}"`);
            }
        } catch (err) {
            console.error(err);
        }
    }

    function openAccountDropdown() {
        if (!dropdown) return;
        const kw = (input?.value || '').trim();
        if (kw === '') {
            const recent = getRecentAccounts();
            renderAccountList(recent.length > 0 ? recent : allKnownUsers, recent.length > 0 ? 'Baru Dicari' : 'Akun Mahasiswa');
        } else {
            renderAccountList(filterLocalUsers(kw), `Hasil untuk "${kw}"`);
            fetchUsers(kw);
        }
        dropdown.classList.remove('hidden');
    }

    input?.addEventListener('focus', openAccountDropdown);
    input?.addEventListener('click', openAccountDropdown);

    input?.addEventListener('input', () => {
        const val = input.value.trim();
        clearBtn?.classList.toggle('hidden', val.length === 0);
        dropdown?.classList.remove('hidden');

        if (val === '') {
            clearTimeout(debounceTimer);
            const recent = getRecentAccounts();
            renderAccountList(recent.length > 0 ? recent : allKnownUsers, recent.length > 0 ? 'Baru Dicari' : 'Akun Mahasiswa');
            return;
        }

        // Tampilkan hasil lokal langsung saat ketik 1 huruf, lalu sinkronkan dengan query DB
        renderAccountList(filterLocalUsers(val), `Hasil untuk "${val}"`);

        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => {
            fetchUsers(val);
        }, 80);
    });

    clearBtn?.addEventListener('click', () => {
        if (!input) return;
        input.value = '';
        clearBtn.classList.add('hidden');
        const recent = getRecentAccounts();
        renderAccountList(recent.length > 0 ? recent : allKnownUsers, recent.length > 0 ? 'Baru Dicari' : 'Akun Mahasiswa');
        dropdown?.classList.remove('hidden');
        input.focus();
    });

    document.addEventListener('click', (e) => {
        if (wrapper && !wrapper.contains(e.target)) {
            dropdown?.classList.add('hidden');
        }
    });
});
</script>
@endpush
@endsection