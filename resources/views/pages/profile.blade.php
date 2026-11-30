@extends('layouts.app')
@section('title', $user->name . ' (@' . $user->username . ') - Unpamgram')

@section('content')
<main class="flex justify-center px-4 md:px-10 py-5 md:py-8">
    <div class="w-full max-w-[935px] flex flex-col">

        @if(session('success'))
            <div class="mb-4 p-3 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-xs">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 p-3 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-xs space-y-1">
                @foreach($errors->all() as $error)
                    <div>• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        <!-- Header Profil Dinamis -->
        <section class="flex flex-col sm:flex-row gap-5 sm:gap-14 md:gap-20 items-center sm:items-start pb-6 md:pb-10 border-b border-navy-border">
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
                            <a href="{{ route('messages', ['user' => $user->username]) }}"
                               class="bg-[#363636] hover:bg-[#262626] text-slate-100 px-4 py-1.5 rounded-lg text-xs md:text-sm font-semibold transition">
                                Message
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Stats Asli dari Database -->
                <div class="flex justify-around sm:justify-start w-full sm:w-auto gap-6 md:gap-10 py-2 sm:py-0 border-y sm:border-none border-navy-border/60 text-xs md:text-sm">
                    <span><strong class="font-semibold text-white">{{ $user->posts->count() }}</strong> posts</span>
                    <span><strong class="font-semibold text-white">{{ $user->followers->count() }}</strong> followers</span>
                    <span><strong class="font-semibold text-white">{{ $user->following->count() }}</strong> following</span>
                </div>

                <!-- Bio & Prodi -->
                <div class="text-xs md:text-sm leading-relaxed text-slate-100">
                    <div class="font-bold text-white">{{ $user->name }}</div>
                    <div class="text-xs text-unpam-blue font-medium mb-1">🎓 Mahasiswa {{ $user->prodi }} — Universitas Pamulang</div>
                    <p class="text-slate-300 whitespace-pre-line">{{ $user->bio ?: 'Belum ada bio.' }}</p>
                </div>
            </div>
        </section>

        <!-- Grid Semua Postingan User (Foto & Video) -->
        <section class="grid grid-cols-3 gap-1 sm:gap-5 md:gap-7 mt-6">
            @forelse($user->posts as $post)
            <div data-post-url="{{ route('posts.show', $post) }}" class="open-post-detail group relative aspect-square bg-navy-card rounded-sm sm:rounded overflow-hidden cursor-pointer border border-navy-border">
                @if($post->media_type === 'video')
                    <video src="{{ asset('storage/' . $post->image) }}#t=0.5" muted preload="metadata" class="w-full h-full object-cover block"></video>
                    <span class="absolute top-2 right-2 text-white drop-shadow text-xs z-10">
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
            <div class="col-span-3 text-center py-14 text-slate-400 text-xs">
                Belum ada foto atau video yang diposting.
            </div>
            @endforelse
        </section>
    </div>
</main>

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
                <label class="block text-slate-400 mb-1">Foto Profil</label>
                <input type="file" name="avatar" accept="image/*" class="w-full bg-navy-search border border-navy-border rounded-lg p-2 text-slate-200">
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

@push('scripts')
<script>
    function openEditProfileModal() {
        const modal = document.getElementById('editProfileModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeEditProfileModal() {
        const modal = document.getElementById('editProfileModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush
@endif
@endsection